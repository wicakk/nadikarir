<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Perawat extends Model
{
    protected $table = 'perawat';
    protected $guarded = [];
    public const JENJANG = ['PK I', 'PK II', 'PK III', 'PK IV', 'PK V'];
    public const MASA_TAHUN = 3; // contoh, sesuaikan kebijakan RS

    // Pilihan awal untuk formulir; nilai lain yang sudah tersimpan tetap ikut tampil.
    public const JENIS_KELAMIN = ['Laki-laki', 'Perempuan'];
    public const STATUS = ['PNS', 'PPPK', 'Kontrak BLUD', 'Honorer'];
    public const JABATAN = ['Perawat Pelaksana', 'Perawat Penanggung Jawab', 'Ketua Tim', 'Kepala Ruangan', 'Perawat Pendidik'];
    public const PENDIDIKAN = ['D3 Keperawatan', 'D4 Keperawatan', 'S1 Keperawatan', 'Ners', 'S2 Keperawatan', 'Spesialis'];
    public const UNIT = ['ICU', 'IGD', 'NICU', 'Rawat Inap', 'Rawat Jalan', 'Bedah', 'Kamar Operasi'];

    protected $casts = [
        'tmt_jenjang' => 'date', 'str_berlaku' => 'date', 'sip_berlaku' => 'date',
        'tanggal_lahir' => 'date', 'tanggal_mulai' => 'date',
        'berkas_lengkap' => 'boolean', 'str_seumur_hidup' => 'boolean',
    ];
    public function kriteria() { return once(fn () => Kriteria::all()->keyBy('dari'))->get($this->jenjang); }
    public function jatuhTempo() { return $this->tmt_jenjang->copy()->addMonths($this->kriteria()?->bulan ?? 1200); }
    public function syaratOk(): bool
    {
        $k = $this->kriteria();
        return $k && $this->skor >= $k->nilai && $this->jam_pelatihan >= $k->jam && $this->berkas_lengkap
            && (! $k->asesmen || $this->kompetensi === 'Kompeten');
    }
    public function pengajuan() { return $this->hasMany(Pengajuan::class); }
}