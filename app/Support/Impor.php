<?php
namespace App\Support;

use App\Models\{Kriteria, Pendidikan, Perawat, Unit};
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\{DB, Validator};
use Illuminate\Validation\Rule;

class Impor
{
    public const URUT = ['unit', 'pendidikan', 'kriteria', 'perawat'];
    private const MAKS_BARIS = 5000;

    public static function konfig(): array
    {
        return [
            'unit' => ['label' => 'Unit Kerja', 'sheet' => 'Unit Kerja', 'kolom' => ['nama'], 'kunci' => 'nama', 'model' => Unit::class, 'info' => 'nama (wajib, unik)'],
            'pendidikan' => ['label' => 'Pendidikan', 'sheet' => 'Pendidikan', 'kolom' => ['nama'], 'kunci' => 'nama', 'model' => Pendidikan::class, 'info' => 'nama (wajib, unik)'],
            'kriteria' => ['label' => 'Kriteria Jenjang', 'sheet' => 'Kriteria Jenjang', 'kolom' => ['dari', 'ke', 'bulan', 'nilai', 'jam', 'asesmen'], 'kunci' => 'dari', 'model' => Kriteria::class,
                'info' => 'dari (PK I–PK IV), ke, bulan (1–240), nilai (0–100), jam (0–1000), asesmen (ya/tidak)'],
            'perawat' => ['label' => 'Perawat', 'sheet' => 'Perawat', 'kolom' => ['nip', 'nama', 'unit', 'pendidikan', 'jenjang', 'kompetensi', 'skor', 'jam_pelatihan', 'tmt_jenjang', 'str_berlaku', 'sip_berlaku', 'berkas_lengkap'], 'kunci' => 'nip', 'model' => Perawat::class,
                'info' => 'NAMA (wajib). Opsional: No Urut, No Urut Ruang, NO, NIP, PENDIDIKAN, INSTITUSI PENDIDIKAN, SATUAN KERJA, JABATAN INTERNAL, TMT AKTIF DI RSF, MASA KERJA RSF THN, SK PENGANGKATAN PK, TMT SK PK, Pensiun, Status, kompetensi, skor, jam_pelatihan, str_berlaku, sip_berlaku, berkas_lengkap.'],
        ];
    }

    public static function baris(string $slug, string $jenis): array
    {
        if ($slug === 'perawat') return array_merge([ImporRS::KOLOM], $jenis === 'data' ? ImporRS::data() : []);
        $baris = [self::konfig()[$slug]['kolom']];
        if ($jenis !== 'data') return $baris;
        $tgl = fn ($d) => $d?->format('Y-m-d') ?? '';
        $ya = fn ($b) => $b ? 'ya' : 'tidak';
        $isi = match ($slug) {
            'unit' => Unit::orderBy('nama')->get()->map(fn ($x) => [$x->nama]),
            'pendidikan' => Pendidikan::orderBy('nama')->get()->map(fn ($x) => [$x->nama]),
            'kriteria' => Kriteria::orderBy('id')->get()->map(fn ($k) => [$k->dari, $k->ke, (int) $k->bulan, (int) $k->nilai, (int) $k->jam, $ya($k->asesmen)]),
            'perawat' => Perawat::orderBy('nip')->get()->map(fn ($p) => [$p->nip, $p->nama, $p->unit, $p->pendidikan, $p->jenjang, $p->kompetensi, (int) $p->skor, (int) $p->jam_pelatihan,
                $tgl($p->tmt_jenjang), $tgl($p->str_berlaku), $tgl($p->sip_berlaku), $ya($p->berkas_lengkap)]),
        };
        return array_merge($baris, $isi->all());
    }

    /** Mengimpor satu sheet dalam satu transaksi: jika ada baris salah, seluruh sheet dibatalkan. */
    public static function proses(string $slug, array $rows): array
    {
        if ($slug === 'perawat' && ImporRS::cocok($rows)) return ImporRS::proses($rows);
        $k = self::konfig()[$slug];
        $head = array_map(fn ($h) => strtolower(trim($h)), array_shift($rows) ?? []);
        $hilang = array_diff($k['kolom'], $head);
        if ($hilang) return ['status' => 'gagal', 'jumlah' => 0, 'galat' => ['Kolom tidak ditemukan: '.implode(', ', $hilang)]];
        if (! $rows) return ['status' => 'lewat', 'jumlah' => 0, 'galat' => ['Hanya berisi template, dilewati.']];
        if (count($rows) > self::MAKS_BARIS) return ['status' => 'gagal', 'jumlah' => 0, 'galat' => ['Maksimal '.self::MAKS_BARIS.' baris per sheet.']];

        $pesan = ['required' => ':attribute wajib diisi', 'in' => ':attribute tidak valid', 'exists' => ':attribute belum ada di master', 'integer' => ':attribute harus angka bulat',
            'between' => ':attribute di luar rentang', 'date' => ':attribute bukan tanggal valid (pakai YYYY-MM-DD)', 'max' => ':attribute terlalu panjang', 'boolean' => ':attribute harus ya atau tidak'];
        $siap = []; $galat = [];
        foreach ($rows as $i => $r) {
            $a = [];
            foreach ($head as $c => $nama) $a[$nama] = $r[$c] ?? '';
            [$vals, $aturan] = self::siapkan($slug, $a);
            $v = Validator::make($vals, $aturan, $pesan);
            if ($v->fails()) { if (count($galat) < 20) $galat[] = 'Baris '.($i + 2).': '.implode('; ', $v->errors()->all()); continue; }
            $siap[] = $vals;
        }
        if ($galat) return ['status' => 'gagal', 'jumlah' => 0, 'galat' => $galat];
        try {
            DB::transaction(fn () => collect($siap)->each(fn ($vals) => $k['model']::updateOrCreate([$k['kunci'] => $vals[$k['kunci']]], $vals)));
        } catch (\Throwable $e) {
            report($e);
            return ['status' => 'gagal', 'jumlah' => 0, 'galat' => ['Gagal menyimpan ke database, sheet dibatalkan.']];
        }
        return ['status' => 'ok', 'jumlah' => count($siap), 'galat' => []];
    }

    private static function siapkan(string $s, array $a): array
    {
        $t = fn ($k) => trim((string) ($a[$k] ?? ''));
        $J = Perawat::JENJANG;
        return match ($s) {
            'unit', 'pendidikan' => [['nama' => $t('nama')], ['nama' => 'required|max:100']],
            'kriteria' => [['dari' => $t('dari'), 'ke' => $t('ke'), 'bulan' => self::bil($t('bulan')), 'nilai' => self::bil($t('nilai')), 'jam' => self::bil($t('jam')), 'asesmen' => self::ya($t('asesmen'), true)],
                ['dari' => ['required', Rule::in(array_slice($J, 0, 4))], 'ke' => ['required', Rule::in(array_slice($J, 1))], 'bulan' => 'required|integer|between:1,240',
                    'nilai' => 'required|integer|between:0,100', 'jam' => 'required|integer|between:0,1000', 'asesmen' => 'boolean']],
            'perawat' => [['nip' => $t('nip'), 'nama' => $t('nama'), 'unit' => $t('unit'), 'pendidikan' => $t('pendidikan'), 'jenjang' => $t('jenjang'), 'kompetensi' => $t('kompetensi'),
                'skor' => self::bil($t('skor')), 'jam_pelatihan' => self::bil($t('jam_pelatihan')), 'tmt_jenjang' => self::tgl($t('tmt_jenjang')),
                'str_berlaku' => self::tgl($t('str_berlaku')), 'sip_berlaku' => self::tgl($t('sip_berlaku')), 'berkas_lengkap' => self::ya($t('berkas_lengkap'), false)],
                ['nip' => 'required|max:30', 'nama' => 'required|max:100', 'unit' => 'required|exists:unit,nama', 'pendidikan' => 'required|exists:pendidikan,nama',
                    'jenjang' => ['required', Rule::in($J)], 'kompetensi' => ['required', Rule::in(['Kompeten', 'Perlu asesmen', 'Kedaluwarsa'])],
                    'skor' => 'required|integer|between:0,100', 'jam_pelatihan' => 'required|integer|between:0,1000', 'tmt_jenjang' => 'required|date',
                    'str_berlaku' => 'nullable|date', 'sip_berlaku' => 'nullable|date', 'berkas_lengkap' => 'boolean']],
        };
    }

    private static function bil(string $v): int|float|string
    {
        if (! is_numeric($v)) return $v;
        return floor((float) $v) == (float) $v ? (int) $v : (float) $v;
    }

    private static function ya(string $v, bool $default): bool|string
    {
        $l = strtolower($v);
        return $l === '' ? $default : (in_array($l, ['ya', 'y', '1', 'true', 'benar', 'x']) ? true : (in_array($l, ['tidak', 't', '0', 'false', 'salah']) ? false : $v));
    }

    private static function tgl(string $v): ?string
    {
        if ($v === '') return null;
        if (is_numeric($v) && $v > 20000 && $v < 80000) return Carbon::create(1899, 12, 30)->addDays((int) $v)->format('Y-m-d');
        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y'] as $f) {
            $d = \DateTime::createFromFormat('!'.$f, $v);
            if ($d && $d->format($f) === $v) return $d->format('Y-m-d');
        }
        return $v; // dibiarkan agar ditolak oleh validasi tanggal
    }
}
