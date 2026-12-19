<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Perawat extends Model
{
    protected $table = 'perawat';
    protected $guarded = [];
    public const JENJANG = ['PK I', 'PK II', 'PK III', 'PK IV', 'PK V'];
    public const MASA_TAHUN = 3; // contoh, sesuaikan kebijakan RS
    protected $casts = ['tmt_jenjang' => 'date', 'str_berlaku' => 'date', 'sip_berlaku' => 'date', 'berkas_lengkap' => 'boolean'];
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
