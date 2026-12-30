<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Izin
{
    public function handle(Request $request, Closure $next, string $modul)
    {
        if ($modul === 'dashboard' && $request->user()?->mandiri()) return redirect()->route('profil');
        abort_unless($request->user()?->bisa($modul), 403, 'Anda tidak memiliki akses ke modul ini.');
        return $next($request);
    }
}
