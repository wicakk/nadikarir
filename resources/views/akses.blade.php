@extends('layout') @section('isi')
<div><h1 class="text-3xl font-extrabold">Peran &amp; Akses</h1><p class="text-slate-500">Tentukan modul yang boleh dibuka tiap peran. Administrator selalu memiliki akses penuh. Staf dan Perawat hanya bisa membuka data miliknya sendiri.</p></div>
<section class="bg-white"><form method="post" action="{{ route('akses.simpan') }}">@csrf @method('PUT')
<div class="overflow-x-auto"><table class="w-full text-left text-sm"><thead><tr><th class="p-4">Modul</th><th class="p-4">Administrator</th><th class="p-4">Komite Keperawatan</th></tr></thead><tbody>
@foreach(\App\Models\Akses::MODUL as $m => $t)<tr><td class="p-4 font-semibold">{{ $t }}</td><td class="p-4"><input type="checkbox" checked disabled aria-label="{{ $t }} Administrator"></td>
@foreach(['komite'] as $role)<td class="p-4"><input type="checkbox" class="h-5 w-5" name="akses[{{ $role }}][]" value="{{ $m }}" @checked(in_array($m, (array) ($punya[$role] ?? []))) aria-label="{{ $t }} {{ $role }}"></td>@endforeach</tr>@endforeach</tbody></table></div>
<div class="p-6"><button class="btn">Simpan akses</button></div></form></section>
@endsection
