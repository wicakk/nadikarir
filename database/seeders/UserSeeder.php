<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['admin', env('SEED_ADMIN_EMAIL', 'admin@nadikarier.test'), 'Administrator'],
            ['komite', 'komite@nadikarier.test', 'Komite Keperawatan'],
            ['staf', 'staf@nadikarier.test', 'Staf Keperawatan'],
        ];
        $baru = [];
        foreach ($akun as [$role, $email, $nama]) {
            if (User::where('email', $email)->exists()) continue; // akun yang sudah ada tidak ditimpa
            $password = Str::password(16, symbols: false);
            User::create(['name' => $nama, 'email' => $email, 'password' => $password, 'role' => $role, 'aktif' => true]);
            $baru[] = [$role, $email, $password];
        }
        if ($baru) {
            $this->command->warn('Catat password ini sekarang, tidak akan ditampilkan lagi:');
            $this->command->table(['Peran', 'Email', 'Password'], $baru);
        }
    }
}
