@extends('layout') @section('isi')
<div class="flex flex-wrap items-start justify-between gap-3"><div><h1 class="text-3xl font-extrabold">Profil Saya</h1><p class="text-slate-500">Lengkapi biodata Anda sendiri. Data yang disimpan akan diperiksa admin sebelum dinyatakan terverifikasi.</p></div>
@if($p->exists)<span class="chip {{ $p->verifikasi === 'menunggu' ? 'warn' : 'ok' }}">{{ $p->verifikasi === 'menunggu' ? 'Menunggu verifikasi' : 'Terverifikasi' }}</span>@endif</div>
<form method="post" action="{{ route('profil.simpan') }}" class="space-y-4">@csrf @method('PUT')
<section class="bg-white p-6"><h2 class="mb-4 font-bold">Identitas</h2><div class="grid gap-4 md:grid-cols-2">
<x-field f="nama" label="Nama lengkap" :p="$p" req/><x-field f="jenis_kelamin" label="Jenis kelamin" :p="$p" :opts="['Laki-laki','Perempuan']"/>
<x-field f="tempat_lahir" label="Tempat lahir" :p="$p"/><x-field f="tanggal_lahir" label="Tanggal lahir" type="date" :p="$p"/>
<x-field f="telepon" label="No. telepon" type="tel" :p="$p"/><x-field f="email" label="Email" type="email" :p="$p"/></div></section>
<section class="bg-white p-6"><h2 class="mb-4 font-bold">Kepegawaian</h2><div class="grid gap-4 md:grid-cols-2">
<x-field f="nomor_pegawai" label="NIP / Nomor pegawai" :p="$p"/><x-field f="status_kepegawaian" label="Status kepegawaian" :p="$p" :opts="\App\Models\Perawat::STATUS"/>
<x-field f="unit" label="Unit kerja" :p="$p" :opts="$units" req/><x-field f="jabatan" label="Jabatan" :p="$p" :opts="\App\Models\Perawat::JABATAN"/>
<x-field f="tanggal_mulai" label="Tanggal mulai bekerja" type="date" :p="$p" req/><x-field f="pendidikan" label="Pendidikan terakhir" :p="$p" :opts="$pend" req/></div></section>
<section class="bg-white p-6"><h2 class="mb-4 font-bold">Masa berlaku dokumen</h2><div class="grid gap-4 md:grid-cols-2">
<x-field f="nomor_str" label="Nomor STR" :p="$p"/><x-field id="wrapStr" f="str_berlaku" label="STR berlaku sampai" type="date" :p="$p"/>
<label class="flex items-center gap-2 text-sm font-bold md:col-start-2"><input type="checkbox" name="str_seumur_hidup" value="1" @checked(old('str_seumur_hidup', $p->str_seumur_hidup))> STR seumur hidup</label>
<x-field f="nomor_sip" label="Nomor SIP" :p="$p"/><x-field f="sip_berlaku" label="SIP berlaku sampai" type="date" :p="$p"/></div>
<p class="mt-3 text-sm text-slate-500">Kosongkan tanggal jika belum diketahui. Pilih STR seumur hidup jika sesuai.</p></section>
@if($p->exists)<section class="bg-white p-6"><h2 class="mb-1 font-bold">Data karier</h2><p class="mb-4 text-sm text-slate-500">Dikelola oleh admin atau komite keperawatan, tidak dapat diubah di sini.</p>
<dl class="grid gap-4 sm:grid-cols-4">@foreach(['ID perawat' => $p->nip, 'Jenjang' => $p->jenjang, 'Kompetensi' => $p->kompetensi, 'Jam pelatihan' => $p->jam_pelatihan.' jam'] as $k => $v)<div><dt class="text-sm text-slate-500">{{ $k }}</dt><dd class="font-bold">{{ $v }}</dd></div>@endforeach</dl></section>@endif
<div class="flex justify-end"><button class="btn">Simpan Biodata</button></div></form>
<script>
(()=>{const s=document.querySelector('[name=str_seumur_hidup]'),t=document.querySelector('[name=str_berlaku]'),w=document.getElementById('wrapStr'),u=()=>{w.hidden=s.checked;t.disabled=s.checked};s.onchange=u;u()})();
</script>
@endsection
