<?php
namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class BuatAdmin extends Command
{
    protected $signature = 'buat:admin {email} {--nama=Administrator}';
    protected $description = 'Membuat atau mengatur ulang akun administrator';

    public function handle(): int
    {
        $pw = (string) $this->secret('Password (minimal 10 karakter)');
        if (strlen($pw) < 10) { $this->error('Password terlalu pendek.'); return self::FAILURE; }
        User::updateOrCreate(['email' => $this->argument('email')], ['name' => $this->option('nama'), 'password' => $pw, 'role' => 'admin', 'aktif' => true]);
        $this->info('Administrator siap dipakai.');
        return self::SUCCESS;
    }
}
