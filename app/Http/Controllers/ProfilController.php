<?php
namespace App\Http\Controllers;

use App\Models\{Pendidikan, Perawat, Unit};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfilController extends Controller
{
    public function form(Request $r)
    {
        abort_unless($r->user()->mandiri(), 403);
        $p = $r->user()->perawat ?? new Perawat(['nama' => $r->user()->name, 'email' => $r->user()->email]);
        return view('biodata', ['p' => $p, 'units' => Unit::orderBy('nama')->pluck('nama'), 'pend' => Pendidikan::orderBy('nama')->pluck('nama')]);
    }

    public function simpan(Request $r)
    {
        abort_unless($r->user()->mandiri(), 403);
        // Hanya biodata dan dokumen yang boleh diisi sendiri; jenjang, kompetensi, skor, dan berkas dikelola admin.
        $d = $r->validate([
            'nama' => 'required|max:100', 'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan', 'tempat_lahir' => 'nullable|max:100', 'tanggal_lahir' => 'nullable|date',
            'telepon' => 'nullable|max:30', 'email' => 'nullable|email|max:150', 'nomor_pegawai' => 'nullable|max:50',
            'status_kepegawaian' => 'nullable|in:'.implode(',', Perawat::STATUS), 'unit' => 'required|exists:unit,nama', 'jabatan' => 'nullable|in:'.implode(',', Perawat::JABATAN),
            'tanggal_mulai' => 'required|date', 'pendidikan' => 'required|exists:pendidikan,nama',
            'nomor_str' => 'nullable|max:60', 'str_berlaku' => 'nullable|date', 'nomor_sip' => 'nullable|max:60', 'sip_berlaku' => 'nullable|date']);
        $d['str_seumur_hidup'] = $r->boolean('str_seumur_hidup');
        if ($d['str_seumur_hidup']) $d['str_berlaku'] = null;
        $u = $r->user();
        $p = $u->perawat ?? new Perawat($d + ['nip' => Perawat::idBaru(), 'jenjang' => 'PK I', 'kompetensi' => 'Perlu asesmen', 'skor' => 0,
            'jam_pelatihan' => 0, 'tmt_jenjang' => $d['tanggal_mulai'], 'berkas_lengkap' => false]);
        if ($p->exists) $p->fill($d);
        $p->verifikasi = 'menunggu';
        $p->diisi_mandiri_at = now();
        DB::transaction(function () use ($p, $u) {
            $p->save();
            if (! $u->perawat_id) { $u->perawat_id = $p->id; $u->save(); }
        });
        return back()->with('ok', 'Biodata tersimpan dan menunggu verifikasi admin.');
    }
}
