@extends('layout') @section('isi')
<div><h1 class="text-3xl font-extrabold">Master {{ $judul }}</h1><p class="text-slate-500">Daftar acuan yang dipakai pada data perawat. Mengubah nama otomatis memperbarui data perawat terkait.</p></div>
<section class="bg-white p-6"><form method="post" action="{{ route('master.simpan', $slug) }}" class="flex flex-wrap gap-3">@csrf<input name="nama" required maxlength="100" placeholder="Tambah {{ strtolower($judul) }} baru" class="min-w-0 flex-1" aria-label="Nama"><button class="btn">Tambah</button></form></section>
<section class="bg-white"><form class="p-6 pb-3"><input name="q" value="{{ request('q') }}" placeholder="Cari {{ strtolower($judul) }}" aria-label="Cari"></form>
<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead><tr><th class="p-4">Nama</th><th class="p-4">Dipakai</th><th class="p-4">Aksi</th></tr></thead><tbody>
@forelse($list as $row)<tr><td class="p-4"><form id="u{{ $row->id }}" method="post" action="{{ route('master.ubah', [$slug, $row->id]) }}">@csrf @method('PUT')<input name="nama" value="{{ $row->nama }}" required maxlength="100" class="w-full" aria-label="Nama {{ $row->nama }}"></form></td>
<td class="p-4"><span class="chip">{{ $dipakai[$row->nama] ?? 0 }} perawat</span></td>
<td class="flex gap-2 p-4"><button form="u{{ $row->id }}" class="btn2">Simpan</button>
<form method="post" action="{{ route('master.hapus', [$slug, $row->id]) }}" onsubmit="return confirm('Hapus {{ $row->nama }}?')">@csrf @method('DELETE')<button class="btn2 text-red-600">Hapus</button></form></td></tr>
@empty<tr><td colspan="3" class="p-8 text-center text-slate-500">Belum ada data.</td></tr>@endforelse</tbody></table></div></section>
{{ $list->links('pagination::tailwind') }}
@endsection
