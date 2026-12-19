<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $isi = ['unit' => ['ICU', 'IGD', 'NICU', 'Rawat Inap', 'Bedah'], 'pendidikan' => ['D3 Keperawatan', 'D4 Keperawatan', 'Ners', 'S2 Keperawatan']];
        foreach ($isi as $tabel => $daftar)
            foreach ($daftar as $nama)
                DB::table($tabel)->updateOrInsert(['nama' => $nama], ['updated_at' => now(), 'created_at' => now()]);

        foreach ([['PK I', 'PK II', 24, 75, 20], ['PK II', 'PK III', 36, 80, 30], ['PK III', 'PK IV', 36, 80, 40], ['PK IV', 'PK V', 48, 85, 50]] as [$dari, $ke, $bulan, $nilai, $jam])
            DB::table('kriteria')->updateOrInsert(['dari' => $dari], ['ke' => $ke, 'bulan' => $bulan, 'nilai' => $nilai, 'jam' => $jam, 'asesmen' => true]);
    }
}
