<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;
    protected $fillable = ['name', 'email', 'password', 'role', 'aktif', 'perawat_id'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed', 'aktif' => 'boolean']; }

    public function perawat() { return $this->belongsTo(Perawat::class); }

    /** Staf dan perawat hanya boleh melihat serta mengisi data miliknya sendiri. */
    public function mandiri(): bool { return in_array($this->role, ['staf', 'perawat']); }

    public function bisa(string $modul): bool
    {
        if ($this->mandiri()) return in_array($modul, ['profil', 'strsip']);
        return $this->role === 'admin' || in_array($modul, once(fn () => Akses::where('role', $this->role)->pluck('modul')->all()));
    }
}
