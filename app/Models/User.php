<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    protected $fillable = ['name', 'email', 'password', 'role', 'aktif'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed', 'aktif' => 'boolean']; }

    public function bisa(string $modul): bool
    {
        return $this->role === 'admin' || in_array($modul, once(fn () => Akses::where('role', $this->role)->pluck('modul')->all()));
    }
}
