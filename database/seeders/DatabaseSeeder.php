<?php

namespace Database\Seeders;

use App\Models\Perawat;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([MasterSeeder::class, AksesSeeder::class, UserSeeder::class]);

        // Data perawat contoh hanya diisi jika tabelnya masih kosong
        if (Perawat::count() === 0) $this->call(KarierSeeder::class);
    }
}
