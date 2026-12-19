<?php
namespace App\Http\Controllers;

use App\Models\{Pendidikan, Perawat, Unit};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MasterController extends Controller
{
    private const KONFIG = ['unit' => [Unit::class, 'Unit Kerja'], 'pendidikan' => [Pendidikan::class, 'Pendidikan']];

    private function k(string $slug): array { abort_unless(isset(self::KONFIG[$slug]), 404); return self::KONFIG[$slug]; }

    public function index(Request $r, string $slug)
    {
        [$m, $judul] = $this->k($slug);
        $list = $m::when($r->q, fn ($q, $v) => $q->where('nama', 'like', "%$v%"))->orderBy('nama')->paginate(10)->withQueryString();
        $dipakai = Perawat::selectRaw("$slug as nama, count(*) as n")->groupBy($slug)->pluck('n', 'nama');
        return view('master', compact('list', 'judul', 'slug', 'dipakai'));
    }

    public function simpan(Request $r, string $slug)
    {
        [$m] = $this->k($slug);
        $d = $r->validate(['nama' => ['required', 'max:100', Rule::unique((new $m)->getTable(), 'nama')]]);
        $m::create($d);
        return back()->with('ok', 'Data ditambahkan.');
    }

    public function ubah(Request $r, string $slug, int $id)
    {
        [$m] = $this->k($slug);
        $row = $m::findOrFail($id);
        $d = $r->validate(['nama' => ['required', 'max:100', Rule::unique($row->getTable(), 'nama')->ignore($id)]]);
        DB::transaction(function () use ($row, $d, $slug) {
            Perawat::where($slug, $row->nama)->update([$slug => $d['nama']]);
            $row->update($d);
        });
        return back()->with('ok', 'Data diperbarui, termasuk data perawat terkait.');
    }

    public function hapus(string $slug, int $id)
    {
        [$m] = $this->k($slug);
        $row = $m::findOrFail($id);
        if (Perawat::where($slug, $row->nama)->exists()) return back()->withErrors(['nama' => 'Masih dipakai data perawat, tidak bisa dihapus.']);
        $row->delete();
        return back()->with('ok', 'Data dihapus.');
    }
}
