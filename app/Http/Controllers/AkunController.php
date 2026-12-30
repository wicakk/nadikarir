<?php
namespace App\Http\Controllers;

use App\Models\{Akses, Perawat, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AkunController extends Controller
{
    public function index(Request $r)
    {
        $list = User::when($r->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('name', 'like', "%$v%")->orWhere('email', 'like', "%$v%")))
            ->orderBy('name')->paginate(10)->withQueryString();
        return view('pengguna', compact('list'));
    }

    public function form(?User $user = null) { return view('pengguna-form', ['u' => $user ?? new User, 'daftarPerawat' => Perawat::orderBy('nama')->get(['id', 'nama', 'nip'])]); }

    public function simpan(Request $r, ?User $user = null)
    {
        $d = $r->validate([
            'name' => 'required|max:100', 'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'min:10'], 'role' => ['required', Rule::in(array_keys(Akses::ROLE))],
            'perawat_id' => ['nullable', 'exists:perawat,id', Rule::unique('users', 'perawat_id')->ignore($user?->id)]]);
        $d['perawat_id'] = in_array($d['role'], ['staf', 'perawat']) ? ($d['perawat_id'] ?? null) : null;
        $d['aktif'] = $r->boolean('aktif');
        if (! $d['password']) unset($d['password']);
        $user ??= new User;
        if ($user->id === $r->user()->id) unset($d['role'], $d['aktif']);
        $user->fill($d)->save();
        return redirect()->route('pengguna')->with('ok', 'Pengguna disimpan.');
    }

    public function hapus(Request $r, User $user)
    {
        if ($user->id === $r->user()->id) return back()->withErrors(['x' => 'Akun yang sedang dipakai tidak bisa dihapus.']);
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) return back()->withErrors(['x' => 'Administrator terakhir tidak bisa dihapus.']);
        $user->delete();
        return back()->with('ok', 'Pengguna dihapus.');
    }

    public function akses() { return view('akses', ['punya' => Akses::all()->groupBy('role')->map(fn ($g) => $g->pluck('modul')->all())->all()]); }

    public function simpanAkses(Request $r)
    {
        $r->validate(['akses' => 'array', 'akses.*' => 'array', 'akses.*.*' => Rule::in(array_keys(Akses::MODUL))]);
        foreach (['komite'] as $role) {
            Akses::where('role', $role)->delete();
            foreach ($r->input("akses.$role", []) as $m) Akses::create(['role' => $role, 'modul' => $m]);
        }
        return back()->with('ok', 'Hak akses disimpan.');
    }
}
