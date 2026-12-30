<?php
namespace App\Http\Controllers;

use App\Support\{Impor, ImporRS, Xlsx};
use Illuminate\Http\Request;

class ImporController extends Controller
{
    public function index() { return view('impor', ['master' => Impor::konfig()]); }

    public function unduh(Request $r)
    {
        $m = $r->query('master', 'semua');
        $jenis = $r->query('jenis') === 'data' ? 'data' : 'template';
        $slugs = $m === 'semua' ? Impor::URUT : [$m];
        abort_if(array_diff($slugs, Impor::URUT), 404);
        $sheets = [];
        foreach ($slugs as $s) $sheets[Impor::konfig()[$s]['sheet']] = Impor::baris($s, $jenis);
        return response()->download(Xlsx::buatBanyak($sheets), "nadikarier-$jenis-$m.xlsx")->deleteFileAfterSend();
    }

    public function proses(Request $r)
    {
        $r->validate(['berkas' => 'required|file|mimes:xlsx|max:20480', 'master' => 'required|in:semua,'.implode(',', Impor::URUT)]);
        try {
            $sheets = Xlsx::baca($r->file('berkas')->getRealPath());
        } catch (\Throwable $e) {
            return back()->withErrors(['berkas' => 'Gagal membaca file: '.$e->getMessage()]);
        }
        $hasil = [];
        $pertama = reset($sheets) ?: [];
        if ($r->master === 'semua' && ImporRS::cocok($pertama) && ! array_intersect(array_keys($sheets), array_column(Impor::konfig(), 'sheet'))) {
            $hasil['perawat'] = ImporRS::proses($pertama);
        } elseif ($r->master === 'semua') {
            foreach (Impor::URUT as $s) {
                $nama = Impor::konfig()[$s]['sheet'];
                $hasil[$s] = isset($sheets[$nama]) ? Impor::proses($s, $sheets[$nama]) : ['status' => 'lewat', 'jumlah' => 0, 'galat' => ["Sheet \"$nama\" tidak ada di file."]];
            }
        } else {
            $hasil[$r->master] = Impor::proses($r->master, $sheets[Impor::konfig()[$r->master]['sheet']] ?? (reset($sheets) ?: []));
        }
        return back()->with('hasil', $hasil);
    }
}
