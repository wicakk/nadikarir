<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Akses extends Model
{
    public const ROLE = ['admin' => 'Administrator', 'komite' => 'Komite Keperawatan', 'staf' => 'Staf', 'perawat' => 'Perawat'];
    public const MODUL = ['dashboard' => 'Dashboard', 'perawat' => 'Data Perawat', 'strsip' => 'STR & SIP', 'proyeksi' => 'Proyeksi Karier',
        'laporan' => 'Laporan & Ekspor', 'pengajuan' => 'Pengajuan Karier', 'master' => 'Master Data', 'impor' => 'Impor Data', 'kriteria' => 'Kriteria Jenjang', 'pengguna' => 'Pengguna & Akses', 'profil' => 'Profil Saya'];
    protected $table = 'akses';
    protected $guarded = [];
    public $timestamps = false;
}
