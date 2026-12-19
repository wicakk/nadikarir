@extends('layout') @section('isi')
<div class="flex flex-wrap items-start justify-between gap-3"><div><h1 class="text-3xl font-extrabold">Pengguna</h1><p class="text-slate-500">Kelola akun yang boleh masuk ke NadiKarier.</p></div><a class="btn" href="{{ route('pengguna.create') }}">Tambah Pengguna</a></div>
<section class="bg-white"><form class="p-6 pb-3"><input name="q" value="{{ request('q') }}" placeholder="Cari nama atau email" aria-label="Cari"></form>
<div class="overflow-x-auto"><table class="w-full whitespace-nowrap text-left text-sm"><thead><tr>@foreach(['Nama','Email','Peran','Status','Aksi'] as $h)<th class="p-4">{{ $h }}</th>@endforeach</tr></thead><tbody>
@forelse($list as $u)<tr><td class="p-4"><b>{{ $u->name }}</b></td><td class="p-4">{{ $u->email }}</td><td class="p-4"><span class="chip">{{ \App\Models\Akses::ROLE[$u->role] ?? $u->role }}</span></td><td class="p-4"><span class="chip {{ $u->aktif ? 'ok' : 'bad' }}">{{ $u->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
<td class="flex gap-3 p-4"><a class="font-bold text-blue-600" href="{{ route('pengguna.edit', $u) }}">Ubah</a>@if($u->id !== auth()->id())<form method="post" action="{{ route('pengguna.hapus', $u) }}" onsubmit="return confirm('Hapus {{ $u->name }}?')">@csrf @method('DELETE')<button class="font-bold text-red-600">Hapus</button></form>@endif</td></tr>
@empty<tr><td colspan="5" class="p-8 text-center text-slate-500">Tidak ada pengguna.</td></tr>@endforelse</tbody></table></div></section>
{{ $list->links('pagination::tailwind') }}
@endsection
