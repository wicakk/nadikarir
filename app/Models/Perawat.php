<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Perawat extends Model
{
    protected $table = 'perawat';
    protected $guarded = [];
    public const JENJANG = ['PK I', 'PK II', 'PK III', 'PK IV', 'PK V'];
    public static function idBaru(): string
    {
        $n = max(1000, (int) static::pluck('nip')->map(fn ($x) => (int) preg_replace('/\\D/', '', (string) $x))->max());
        do { $kode = 'PRW-'.++$n; } while (static::where('nip', $kode)->exists());
        return $kode;
    }

    public const STATUS = ['PNS', 'PPPK', 'Pegawai tetap', 'Kontrak'];
    public const JABATAN = ['Perawat pelaksana', 'Ketua tim', 'Kepala ruangan', 'Supervisor'];
    public const MASA_TAHUN = 3; // contoh, sesuaikan kebijakan RS
    protected $casts = ['tmt_jenjang' => 'date', 'str_berlaku' => 'date', 'sip_berlaku' => 'date', 'berkas_lengkap' => 'boolean', 'tanggal_lahir' => 'date', 'tanggal_mulai' => 'date', 'str_seumur_hidup' => 'boolean'];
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
