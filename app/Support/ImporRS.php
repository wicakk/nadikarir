<?php
namespace App\Support;

use App\Models\{Pendidikan, Perawat, Unit};
use Illuminate\Support\Facades\DB;

/** Impor data perawat dengan format "Data Perawat Bidan" milik rumah sakit. */
class ImporRS
{
    public const KOLOM = ['No Urut', 'No Urut Ruang', 'NO', 'NAMA', 'NIP', 'PENDIDIKAN', 'INSTITUSI PENDIDIKAN', 'SATUAN KERJA', 'JABATAN INTERNAL',
        'TMT AKTIF DI RSF', 'MASA KERJA RSF THN', 'SK PENGANGKATAN PK', 'TMT SK PK', 'Pensiun', 'Status',
        'kompetensi', 'skor', 'jam_pelatihan', 'str_berlaku', 'sip_berlaku', 'berkas_lengkap'];

    private static function rapi(string $v): string { return trim(preg_replace('/\s+/u', ' ', $v)); }

    /** Format rumah sakit: ada kolom NAMA dan bukan format lama (yang memakai kolom "unit"). */
    public static function cocok(array $rows): bool
    {
        $h = array_map(fn ($x) => strtolower(self::rapi($x)), $rows[0] ?? []);
        return in_array('nama', $h) && ! in_array('unit', $h);
    }

    public static function data(): array
    {
        $tgl = fn ($d) => $d ? date('d-m-Y', strtotime((string) $d)) : '';
        return Perawat::orderBy('nama')->get()->map(fn ($p) => [(string) $p->no_urut, (string) $p->no_urut_ruang, (string) $p->no_urut_unit, $p->nama, $p->nip,
            $p->pendidikan, (string) $p->institusi_pendidikan, $p->unit, (string) $p->jabatan_internal, $tgl($p->tanggal_mulai), (string) $p->masa_kerja,
            $p->jenjang, $tgl($p->tmt_jenjang), $tgl($p->tanggal_pensiun), (string) $p->status_kepegawaian,
            $p->kompetensi, (int) $p->skor, (int) $p->jam_pelatihan, $tgl($p->str_berlaku), $tgl($p->sip_berlaku), $p->berkas_lengkap ? 'ya' : 'tidak'])->all();
    }

    /** Teks tanggal ke Y-m-d. Null jika kosong, hanya tahun, atau tidak terbaca (tidak ditebak). */
    public static function tanggal(string $v): ?string
    {
        $v = preg_replace('/^SK\s+/i', '', self::rapi($v));
        if (is_numeric($v)) return $v > 20000 && $v < 80000 ? gmdate('Y-m-d', ((int) $v - 25569) * 86400) : null;
        if (preg_match('#^(\d{1,2})[-/](\d{1,2})[-/](\d{4})$#', $v, $m)) [, $h, $b, $t] = $m;
        elseif (preg_match('#^(\d{4})-(\d{2})-(\d{2})#', $v, $m)) [, $t, $b, $h] = $m;
        elseif (preg_match('#^(\d{1,2}) ([a-z]+)\.? (\d{4})$#i', $v, $m)) {
            [, $h, $nama, $t] = $m;
            $b = ['jan' => 1, 'feb' => 2, 'peb' => 2, 'mar' => 3, 'apr' => 4, 'mei' => 5, 'may' => 5, 'jun' => 6, 'jul' => 7,
                'agu' => 8, 'agt' => 8, 'aug' => 8, 'sep' => 9, 'okt' => 10, 'oct' => 10, 'nov' => 11, 'nop' => 11, 'des' => 12, 'dec' => 12][strtolower(substr($nama, 0, 3))] ?? 0;
        } else return null;
        return checkdate((int) $b, (int) $h, (int) $t) ? sprintf('%04d-%02d-%02d', $t, $b, $h) : null;
    }

    public static function jenjang(string $v): ?string
    {
        $v = strtoupper(self::rapi($v));
        if (preg_match('/^PK ?([1-5])$/', $v, $m)) return Perawat::JENJANG[$m[1] - 1];
        return in_array($v, [...Perawat::JENJANG, ...Perawat::LAIN]) ? $v : null;
    }

    public static function proses(array $rows): array
    {
        $head = array_map(fn ($x) => strtolower(self::rapi($x)), array_shift($rows) ?? []);
        if (! in_array('nama', $head)) return ['status' => 'gagal', 'jumlah' => 0, 'galat' => ['Kolom NAMA tidak ditemukan.']];
        if (! $rows) return ['status' => 'lewat', 'jumlah' => 0, 'galat' => ['Hanya berisi template, dilewati.']];
        if (count($rows) > 5000) return ['status' => 'gagal', 'jumlah' => 0, 'galat' => ['Maksimal 5000 baris.']];

        $siap = []; $galat = []; $catatan = []; $tanpaTmt = 0; $asing = 0;
        foreach ($rows as $i => $r) {
            $a = [];
            foreach ($head as $c => $nama) if ($nama !== '') $a[$nama] = self::rapi((string) ($r[$c] ?? ''));
            $t = fn ($k) => $a[$k] ?? '';
            $isi = fn ($k) => $t($k) === '' ? null : $t($k);
            $no = $i + 2;
            if ($t('nama') === '') { if (count($galat) < 20) $galat[] = "Baris $no: NAMA wajib diisi"; continue; }

            $nip = str_replace(' ', '', strtoupper($t('nip')));
            $jenjang = self::jenjang($t('sk pengangkatan pk'));
            if (! $jenjang && $t('sk pengangkatan pk') !== '') $asing++;
            $pendidikan = $isi('pendidikan');
            $status = ['pns' => 'PNS', 'pppk' => 'PPPK', 'pegawai tetap' => 'Pegawai tetap', 'pegawai tetap blu' => 'Pegawai tetap', 'kontrak' => 'Kontrak'][strtolower($t('status'))] ?? $isi('status');
            // Hanya kolom yang terisi yang ditulis, supaya data lama tidak tertimpa kosong.
            $v = array_filter(['nama' => $t('nama'), 'unit' => $isi('satuan kerja'), 'jenjang' => $jenjang,
                'pendidikan' => $pendidikan === null ? null : preg_replace('/^D ([34])\b/i', 'D$1', $pendidikan),
                'no_urut' => $isi('no urut'), 'no_urut_ruang' => $isi('no urut ruang'), 'no_urut_unit' => $isi('no'),
                'institusi_pendidikan' => $isi('institusi pendidikan'), 'jabatan_internal' => $isi('jabatan internal'), 'masa_kerja' => $isi('masa kerja rsf thn'),
                'tanggal_pensiun' => self::tanggal($t('pensiun')),
                'tmt_jenjang' => self::tanggal($t('tmt sk pk')), 'tanggal_mulai' => self::tanggal($t('tmt aktif di rsf')), 'status_kepegawaian' => $status,
                'kompetensi' => in_array($t('kompetensi'), ['Kompeten', 'Perlu asesmen', 'Kedaluwarsa']) ? $t('kompetensi') : null,
                'str_berlaku' => self::tanggal($t('str_berlaku')), 'sip_berlaku' => self::tanggal($t('sip_berlaku'))], fn ($x) => $x !== null);
            if (is_numeric($t('skor'))) $v['skor'] = max(0, min(100, (int) $t('skor')));
            if (is_numeric($t('jam_pelatihan'))) $v['jam_pelatihan'] = max(0, min(1000, (int) $t('jam_pelatihan')));
            if ($t('berkas_lengkap') !== '') $v['berkas_lengkap'] = in_array(strtolower($t('berkas_lengkap')), ['ya', 'y', '1']);
            if (! isset($v['tmt_jenjang'])) $tanpaTmt++;
            if ($nip !== '' && isset($siap[$nip])) $catatan[] = "NIP $nip muncul lebih dari sekali (baris $no dipakai).";
            $siap[$nip !== '' ? $nip : "#$no"] = $v;
        }
        if ($galat) return ['status' => 'gagal', 'jumlah' => 0, 'galat' => $galat];
        @set_time_limit(300);
        try {
            DB::transaction(function () use ($siap) {
                foreach (collect($siap)->pluck('unit')->filter()->unique() as $n) Unit::firstOrCreate(['nama' => $n]);
                foreach (collect($siap)->pluck('pendidikan')->filter()->unique() as $n) Pendidikan::firstOrCreate(['nama' => $n]);
                foreach ($siap as $kunci => $v) {
                    $kunci = (string) $kunci;
                    if ($kunci[0] !== '#') $p = Perawat::firstOrNew(['nip' => $kunci]);
                    else { // tanpa NIP: cocokkan lewat nama bila hanya ada satu, selain itu buat ID otomatis
                        $sama = Perawat::where('nama', $v['nama'])->limit(2)->get();
                        $p = $sama->count() === 1 ? $sama->first() : new Perawat(['nip' => Perawat::idBaru()]);
                    }
                    if (! $p->exists) $p->fill(['unit' => '', 'jenjang' => '', 'pendidikan' => '', 'kompetensi' => 'Perlu asesmen', 'skor' => 0, 'jam_pelatihan' => 0, 'berkas_lengkap' => false]);
                    $p->fill($v)->save();
                }
            });
        } catch (\Throwable $e) {
            report($e);
            return ['status' => 'gagal', 'jumlah' => 0, 'galat' => ['Gagal menyimpan ke database, semua baris dibatalkan.']];
        }
        if ($asing) $catatan[] = "$asing orang dengan jenjang yang tidak dikenali, dikosongkan.";
        if ($tanpaTmt) $catatan[] = "$tanpaTmt orang tanpa tanggal TMT SK PK lengkap.";
        return ['status' => 'ok', 'jumlah' => count($siap), 'galat' => $catatan];
    }
}
