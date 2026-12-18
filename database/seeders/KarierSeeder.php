<?php
namespace Database\Seeders;
use App\Models\Perawat;
use Illuminate\Database\Seeder;

class KarierSeeder extends Seeder
{
    public function run(): void
    {
        $nama = ['Andi Rahmawati','Muh. Fadli','Nur Aisyah','Sitti Hajar','Ahmad Ridwan','Dewi Lestari','Irfan Hakim','Rosmini','Kurniawati','Baharuddin','Fitriani','Yusril Mahendra'];
        foreach ($nama as $i => $n) Perawat::create(['nip' => 'PRW-'.(1001 + $i), 'nama' => $n,
            'unit' => ['ICU','IGD','NICU','Rawat Inap','Bedah'][$i % 5], 'jenjang' => ['PK I','PK II','PK III','PK IV','PK V'][$i % 5],
            'kompetensi' => $i % 4 == 3 ? 'Perlu asesmen' : 'Kompeten', 'pendidikan' => $i % 3 ? 'Ners' : 'D3 Keperawatan', 'jam_pelatihan' => 15 + ($i * 11) % 45, 'skor' => 70 + ($i * 7) % 28,
            'tmt_jenjang' => now()->subMonths(14 + ($i * 7) % 34), 'berkas_lengkap' => $i % 5 != 0,
            'str_berlaku' => $i % 6 == 5 ? null : now()->addDays(($i * 97) % 500 - 40), 'sip_berlaku' => now()->addDays(($i * 61) % 400 - 20)]);
    }
}
