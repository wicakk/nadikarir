<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AksesSeeder extends Seeder
{
    public function run(): void
    {
        $izin = [
            'komite' => ['dashboard', 'perawat', 'strsip', 'proyeksi', 'laporan', 'pengajuan'],
            'staf' => ['dashboard', 'perawat', 'strsip'],
        ];
        foreach ($izin as $role => $moduls)
            foreach ($moduls as $modul)
                DB::table('akses')->updateOrInsert(['role' => $role, 'modul' => $modul]);
    }
}
