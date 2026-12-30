<?php
namespace App\Http\Controllers;

use App\Models\{Kriteria, Pengajuan, Perawat};
use App\Support\Xlsx;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    private function dokumen(int $batas)
    {
        return Perawat::all()->flatMap(fn ($p) => collect(['STR' => $p->str_seumur_hidup ? 'hidup' : $p->str_berlaku, 'SIP' => $p->sip_berlaku])->map(fn ($d, $jenis) => (object) [
            'p' => $p, 'jenis' => $jenis, 'hidup' => $d === 'hidup', 'tgl' => $d === 'hidup' ? null : $d,
            'status' => $d === 'hidup' ? 'berlaku' : (! $d ? 'kosong' : ($d->lt(today()) ? 'lewat' : ($d->lte(today()->addDays($batas)) ? 'habis' : 'berlaku'))),
        ])->values())->sortBy('tgl')->values();
    }

    public function strsip(Request $r)
    {
        $batas = in_array($r->integer('batas'), [30, 60, 90, 180]) ? $r->integer('batas') : 90;
        $u = $r->user();
        if ($u->mandiri() && ! $u->perawat_id) return redirect()->route('profil')->with('ok', 'Lengkapi data Anda dulu untuk melihat status STR dan SIP.');
        $semua = $this->dokumen($batas)->when($u->mandiri(), fn ($c) => $c->where('p.id', $u->perawat_id))->when($r->unit, fn ($c, $u) => $c->where('p.unit', $u));
        $status = $r->input('status', 'habis');
        $list = $semua->where('status', $status)->when($r->jenis, fn ($c, $j) => $c->where('jenis', $j))
            ->when($r->q, fn ($c, $q) => $c->filter(fn ($d) => str_contains(strtolower($d->p->nama.' '.$d->p->nip), strtolower($q))));
        $hal = LengthAwarePaginator::resolveCurrentPage();
        $list = new LengthAwarePaginator($list->forPage($hal, 8), $list->count(), 8, $hal, ['path' => $r->url(), 'query' => $r->query()]);
        return view('strsip', compact('semua', 'list', 'batas', 'status') + ['units' => Perawat::distinct()->pluck('unit')]);
    }

    private function simulasi(Request $r): array
    {
        $r->validate(['tanggal' => 'nullable|date']);
        $tgl = $r->filled('tanggal') ? Carbon::parse($r->tanggal) : today()->addYear();
        $semua = Perawat::when($r->unit, fn ($q, $u) => $q->where('unit', $u))->get();
        $siap = $semua->filter(fn ($p) => $p->kriteria() && $p->jatuhTempo()->lte($tgl) && ($r->skenario === 'lengkap' || $p->syaratOk()));
        return [$tgl, $semua, $siap];
    }

    public function proyeksi(Request $r)
    {
        [$tgl, $semua, $siap] = $this->simulasi($r);
        return view('proyeksi', compact('tgl', 'semua', 'siap') + ['units' => Perawat::distinct()->pluck('unit'),
            'kini' => $semua->filter(fn ($p) => $p->kriteria() && $p->jatuhTempo()->lte(today()) && $p->syaratOk())->count()]);
    }

    public function laporan()
    {
        $baris = Perawat::all()->groupBy('unit')->map(function ($g, $unit) {
            $aktif = $g->where('jenjang', '!=', 'PK V')->filter(fn ($p) => $p->kriteria());
            $masa = $aktif->filter(fn ($p) => $p->jatuhTempo()->lte(today()));
            $siap = $masa->filter(fn ($p) => $p->syaratOk())->count();
            return ['unit' => $unit, 'total' => $g->count(), 'siap' => $siap, 'lengkapi' => $masa->count() - $siap,
                'tunggu' => $aktif->count() - $masa->count(), 'tertinggi' => $g->where('jenjang', 'PK V')->count(), 'persen' => round($siap / max(1, $g->count()) * 100, 1)];
        })->sortKeys()->values();
        return view('laporan', compact('baris'));
    }

    public function kriteria() { return view('kriteria', ['list' => Kriteria::orderBy('id')->get()]); }

    public function simpanKriteria(Request $r)
    {
        $data = $r->validate(['k' => 'required|array', 'k.*.bulan' => 'required|integer|between:1,240',
            'k.*.nilai' => 'required|integer|between:0,100', 'k.*.jam' => 'required|integer|between:0,1000']);
        foreach ($data['k'] as $id => $v) Kriteria::whereKey($id)->update($v + ['asesmen' => $r->boolean("k.$id.asesmen")]);
        return back()->with('ok', 'Kriteria disimpan.');
    }

    public function ekspor(Request $r, string $jenis)
    {
        $perawat = fn ($c) => $c->map(fn ($p) => [$p->nip, $p->nama, $p->unit, $p->jenjang, $p->kompetensi, (int) $p->skor, (int) $p->jam_pelatihan])
            ->prepend(['NIP', 'Nama', 'Unit', 'Jenjang', 'Kompetensi', 'Skor', 'Jam pelatihan'])->all();
        $baris = match ($jenis) {
            'perawat' => $perawat(Perawat::orderBy('nama')->get()),
            'proyeksi' => $perawat($this->simulasi($r)[2]->values()),
            'strsip' => $this->dokumen(90)->map(fn ($d) => [$d->p->nip, $d->p->nama, $d->p->unit, $d->jenis, $d->tgl?->format('d-m-Y') ?? '', $d->status])
                ->prepend(['NIP', 'Nama', 'Unit', 'Dokumen', 'Berlaku sampai', 'Status'])->all(),
            'pengajuan' => Pengajuan::with('perawat')->get()->map(fn ($a) => [$a->perawat->nama, $a->alasan, Pengajuan::TAHAP[$a->tahap] ?? 'Selesai', $a->created_at->format('d-m-Y')])
                ->prepend(['Nama', 'Alasan', 'Tahap', 'Tanggal'])->all(),
            default => abort(404),
        };
        return response()->download(Xlsx::buat($baris), "nadikarier-$jenis.xlsx")->deleteFileAfterSend();
    }
}
