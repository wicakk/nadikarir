@extends('layout') @section('isi')
<div><h1 class="text-2xl font-extrabold">Kriteria Jenjang</h1><p class="text-slate-500">Atur syarat setiap perpindahan jenjang klinis.</p></div>
<form method="post" action="{{ route('kriteria.simpan') }}" class="card overflow-x-auto bg-white p-5">@csrf @method('PUT')
<table class="w-full whitespace-nowrap text-left text-sm"><thead><tr>@foreach(['Jenjang','Masa minimal (bulan)','Nilai minimal','Pelatihan minimal (jam)','Wajib lulus asesmen'] as $h)<th class="p-3">{{ $h }}</th>@endforeach</tr></thead>
@foreach($list as $k)<tr class="border-t"><td class="p-3 font-bold">{{ $k->dari }} → <span class="text-blue-600">{{ $k->ke }}</span></td>@foreach(['bulan','nilai','jam'] as $f)<td class="p-3"><input type="number" required class="w-28" name="k[{{ $k->id }}][{{ $f }}]" value="{{ $k->$f }}" aria-label="{{ $f }} {{ $k->dari }}"></td>@endforeach<td class="p-3"><input type="checkbox" class="h-5 w-5" name="k[{{ $k->id }}][asesmen]" value="1" @checked($k->asesmen)></td></tr>@endforeach</table>
<button class="btn mt-4">Simpan kriteria</button></form>
@endsection
