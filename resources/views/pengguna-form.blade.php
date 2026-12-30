@extends('layout') @section('isi')
<h1 class="text-3xl font-extrabold">{{ $u->exists ? 'Ubah pengguna' : 'Tambah pengguna' }}</h1>
<section class="bg-white p-6"><form method="post" action="{{ $u->exists ? route('pengguna.update', $u) : route('pengguna.store') }}" class="grid max-w-xl gap-4">@csrf @if($u->exists) @method('PUT') @endif
<label class="text-sm font-semibold">Nama<input name="name" value="{{ old('name', $u->name) }}" required class="mt-1 w-full font-normal"></label>
<label class="text-sm font-semibold">Email<input type="email" name="email" value="{{ old('email', $u->email) }}" required class="mt-1 w-full font-normal"></label>
<label class="text-sm font-semibold">Password {{ $u->exists ? '(kosongkan jika tidak diganti)' : '' }}<input type="password" name="password" minlength="10" autocomplete="new-password" @if(!$u->exists) required @endif class="mt-1 w-full font-normal"><span class="text-xs font-normal text-slate-500">Minimal 10 karakter.</span></label>
<label class="text-sm font-semibold">Peran<select name="role" class="mt-1 w-full font-normal" @disabled($u->id === auth()->id())>@foreach(\App\Models\Akses::ROLE as $k => $t)<option value="{{ $k }}" @selected(old('role', $u->role ?? 'staf') === $k)>{{ $t }}</option>@endforeach</select></label>
<label class="text-sm font-semibold">Hubungkan ke data perawat (untuk Staf/Perawat)<select name="perawat_id" class="mt-1 w-full font-normal"><option value="">Belum dihubungkan</option>@foreach($daftarPerawat as $p)<option value="{{ $p->id }}" @selected((string) old('perawat_id', $u->perawat_id) === (string) $p->id)>{{ $p->nama }} ({{ $p->nip }})</option>@endforeach</select></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $u->exists ? $u->aktif : true)) @disabled($u->id === auth()->id())> Akun aktif</label>
<button class="btn w-fit">Simpan</button></form></section>
@endsection
