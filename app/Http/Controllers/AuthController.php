<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, RateLimiter};
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function form() { return view('login'); }

    public function masuk(Request $r)
    {
        $d = $r->validate(['email' => 'required|email', 'password' => 'required']);
        $kunci = Str::lower($d['email']).'|'.$r->ip();
        if (RateLimiter::tooManyAttempts($kunci, 5))
            return back()->withErrors(['email' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.']);
        if (! Auth::attempt($d + ['aktif' => true], $r->boolean('ingat'))) {
            RateLimiter::hit($kunci, 60);
            return back()->withErrors(['email' => 'Email atau password salah, atau akun nonaktif.'])->onlyInput('email');
        }
        RateLimiter::clear($kunci);
        $r->session()->regenerate();
        return $r->user()->mandiri() ? redirect()->route('profil') : redirect()->intended(route('dashboard'));
    }

    public function keluar(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
