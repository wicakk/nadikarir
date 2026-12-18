<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    public const TAHAP = ['Diajukan', 'Verifikasi berkas', 'Asesmen', 'Komite Keperawatan', 'SK Direktur'];
    protected $table = 'pengajuan';
    protected $fillable = ['perawat_id', 'alasan'];
    protected $attributes = ['tahap' => 0];
    public function perawat() { return $this->belongsTo(Perawat::class); }
}
