<?php
namespace App\Http\Controllers;

use App\Models\{Pengajuan, Perawat};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class KarierController extends Controller
{
    private function analisis(): ?array
    {
        try {
            return Http::timeout(2)->post('http://127.0.0.1:8081/analisis',
                Perawat::all()->map(fn ($p) => $p->only('id', 'jenjang', 'kompetensi') + ['syarat_ok' => $p->syaratOk()]
                    + ['masa_ok' => $p->jatuhTempo()->lte(today())])->all())->throw()->json();
        } catch (\Throwable $e) {
            report($e);
            return null;
        }
    }

    public function dashboard(Request $r)
    {
        $tahun = $r->integer('tahun', now()->year + 1);
        $semua = Perawat::all();
        $proyeksi = [array_fill(0, 12, 0), array_fill(0, 12, 0)];
        foreach ($semua->where('jenjang', '!=', 'PK V') as $p) {
            $t = $p->jatuhTempo();
            if ($t->year !== $tahun) continue;
            $proyeksi[0][$t->month - 1]++;
            if ($p->syaratOk()) $proyeksi[1][$t->month - 1]++;
        }
        $dok = $semua->flatMap(fn ($p) => [$p->str_seumur_hidup ? today()->addYears(100) : $p->str_berlaku, $p->sip_berlaku]);
        return view('dashboard', ['extra' => $this->ringkas($semua), 'a' => $this->analisis(), 'total' => $semua->count(), 'tahun' => $tahun, 'proyeksi' => $proyeksi,
            'habis' => $dok->filter(fn ($d) => $d && $d->between(today(), today()->addDays(90)))->count(),
            'lewat' => $dok->filter(fn ($d) => $d && $d->lt(today()))->count(),
            'kosong' => $dok->filter(fn ($d) => !$d)->count()]);
    }

    public function strsip()
    {
        return view('strsip', ['list' => Perawat::orderByRaw('str_berlaku is not null, str_berlaku')->paginate(10)]);
    }

    public function form(?Perawat $perawat = null)
    {
        return view('form', ['p' => $perawat ?? new Perawat]);
    }

    public function simpan(Request $r, ?Perawat $perawat = null)
    {
        $data = $r->validate([
            'nama' => 'required|max:100', 'unit' => 'nullable|max:150',
            'jenjang' => 'nullable|in:'.implode(',', [...Perawat::JENJANG, ...Perawat::LAIN]), 'kompetensi' => 'nullable|in:Kompeten,Perlu asesmen,Kedaluwarsa',
            'pendidikan' => 'nullable|max:150', 'skor' => 'nullable|integer|between:0,100', 'jam_pelatihan' => 'nullable|integer|between:0,1000', 'tmt_jenjang' => 'nullable|date',
            'str_berlaku' => 'nullable|date', 'sip_berlaku' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan', 'tempat_lahir' => 'nullable|max:100', 'tanggal_lahir' => 'nullable|date', 'telepon' => 'nullable|max:30',
            'email' => 'nullable|email|max:150', 'nomor_pegawai' => 'nullable|max:50', 'status_kepegawaian' => 'nullable|in:'.implode(',', Perawat::STATUS),
            'jabatan' => 'nullable|in:'.implode(',', Perawat::JABATAN), 'tanggal_mulai' => 'nullable|date', 'nomor_str' => 'nullable|max:60', 'nomor_sip' => 'nullable|max:60']);
        foreach (['unit', 'jenjang', 'pendidikan'] as $k) $data[$k] ??= '';
        $data['kompetensi'] ??= 'Perlu asesmen';
        $data['skor'] ??= 0;
        $data['jam_pelatihan'] ??= 0;
        $data['berkas_lengkap'] = $r->boolean('berkas_lengkap');
        $data['verifikasi'] = 'terverifikasi';
        $data['str_seumur_hidup'] = $r->boolean('str_seumur_hidup');
        if ($data['str_seumur_hidup']) $data['str_berlaku'] = null;
        $perawat ??= new Perawat;
        if (! $perawat->exists) $data['nip'] = Perawat::idBaru(); // ID perawat dibuat otomatis, tidak diisi manual
        $perawat->fill($data)->save();
        return redirect()->route('perawat.show', $perawat)->with('ok', 'Data perawat disimpan.');
    }

    private function ringkas($semua): array
    {
        $tempo = $semua->where('jenjang', '!=', 'PK V')->filter(fn ($p) => $p->kriteria())->map(fn ($p) => $p->jatuhTempo());
        $aj = Pengajuan::with('perawat')->latest('id')->get();
        return [
            'tempo30' => $tempo->filter(fn ($t) => $t->between(today(), today()->addDays(30)))->count(),
            'tempo90' => $tempo->filter(fn ($t) => $t->between(today(), today()->addDays(90)))->count(),
            'menunggu' => $aj->where('tahap', '<', 5)->count(),
            'selesaiBulan' => $aj->where('tahap', '>=', 5)->filter(fn ($a) => $a->updated_at->isCurrentMonth())->count(),
            'aj' => ['Berkas' => $aj->where('tahap', '<=', 1)->count(), 'Penilaian' => $aj->whereBetween('tahap', [2, 4])->count(), 'Selesai' => $aj->where('tahap', '>=', 5)->count()],
            'daftar' => $aj->take(30)->map(fn ($a) => ['nama' => $a->perawat->nama, 'unit' => $a->perawat->unit,
                'tahap' => Pengajuan::TAHAP[$a->tahap] ?? 'Selesai', 'selesai' => $a->tahap >= 5, 'tgl' => $a->created_at->format('d/m/y')])->values()->all(),
        ];
    }

    public function cari(Request $r)
    {
        $q = trim((string) $r->query('q'));
        if (mb_strlen($q) < 2) return response()->json([]);
        return response()->json(Perawat::where(fn ($w) => $w->where('nama', 'like', "%$q%")->orWhere('nip', 'like', "%$q%")->orWhere('unit', 'like', "%$q%"))
            ->orderBy('nama')->limit(6)->get()
            ->map(fn ($p) => ['t' => $p->nama, 's' => "$p->nip, $p->unit, $p->jenjang", 'u' => route('perawat.show', $p)])->all());
    }

    public function index(Request $r, ?Perawat $perawat = null)
    {
        $list = Perawat::when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('nama', 'like', "%$v%")->orWhere('nip', 'like', "%$v%")))
            ->when($r->unit, fn ($q, $v) => $q->where('unit', $v))
            ->when($r->jenjang, fn ($q, $v) => $q->where('jenjang', $v))
            ->orderBy('nama')->paginate(8)->withQueryString();
        $daftar = fn (string $kolom, array $dasar) => collect($dasar)->merge(Perawat::distinct()->pluck($kolom))->filter()->unique()->sort()->values();
        return view('perawat', ['p' => $perawat ?? new Perawat, 'buka' => $r->route('mode') ?: ($perawat ? 'ubah' : null),
            'unitMaster' => $daftar('unit', ['ICU', 'IGD', 'NICU', 'Rawat Inap', 'Bedah']),
            'pendMaster' => $daftar('pendidikan', ['D3 Keperawatan', 'D4 Keperawatan', 'Ners', 'S2 Keperawatan']), 'tab' => $r->input('tab') === 'karier' ? 'karier' : 'biodata', 'list' => $list, 'units' => Perawat::distinct()->pluck('unit')]);
    }

    public function verifikasi(Perawat $perawat)
    {
        $perawat->update(['verifikasi' => 'terverifikasi']);
        return back()->with('ok', 'Data '.$perawat->nama.' diverifikasi.');
    }

    public function show(Perawat $perawat)
    {
        return view('profil', ['p' => $perawat->load('pengajuan')]);
    }

    private function layak()
    {
        return Perawat::whereIn('id', $this->analisis()['layak'] ?? [])
            ->whereDoesntHave('pengajuan', fn ($q) => $q->where('tahap', '<', 5))->get();
    }

    public function pengajuan()
    {
        return view('pengajuan', ['list' => Pengajuan::with('perawat')->latest('id')->paginate(5), 'layak' => $this->layak()]);
    }

    public function ajukan(Request $r)
    {
        $data = $r->validate(['perawat_id' => 'required|integer', 'alasan' => 'required|string|max:500']);
        abort_unless($this->layak()->contains('id', (int) $data['perawat_id']), 422, 'Perawat belum memenuhi syarat.');
        Pengajuan::create($data);
        return back()->with('ok', 'Pengajuan dikirim.');
    }

    public function setujui(Pengajuan $pengajuan)
    {
        if ($pengajuan->tahap < 5) {
            $pengajuan->increment('tahap');
            $p = $pengajuan->perawat;
            $i = array_search($p->jenjang, Perawat::JENJANG);
            if ($pengajuan->tahap == 5 && $i < 4) $p->update(['jenjang' => Perawat::JENJANG[$i + 1], 'tmt_jenjang' => today()]);
        }
        return back()->with('ok', 'Tahap disetujui.');
    }
}
