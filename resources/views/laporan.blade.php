@extends('layout') @section('isi')
<div class="flex flex-wrap items-start justify-between gap-3"><div><h1 class="text-3xl font-extrabold">Laporan Keperawatan</h1><p class="text-slate-500">Rekap kesiapan kenaikan jenjang per unit kerja hari ini.</p></div>
<div class="flex gap-2"><button class="btn2" onclick="print()">Cetak</button><a class="btn" href="{{ route('ekspor','perawat') }}">Ekspor Excel</a></div></div>
<section class="bg-white"><div class="flex items-center justify-between p-6"><h2 class="text-xl font-extrabold">Rekap unit kerja</h2><span class="font-semibold">{{ today()->locale('id')->translatedFormat('d F Y') }}</span></div>
<div class="overflow-x-auto"><table class="w-full whitespace-nowrap text-left text-sm"><thead><tr>@foreach(['Unit Kerja','Total','Siap diusulkan','Perlu dilengkapi','Menunggu masa kerja','Jenjang tertinggi','Persentase siap'] as $h)<th class="p-4">{{ $h }}</th>@endforeach</tr></thead><tbody>
@forelse($baris as $b)<tr><td class="p-4"><a class="font-bold text-blue-600" href="{{ route('perawat.index',['unit'=>$b['unit']]) }}">{{ $b['unit'] }}</a></td><td class="p-4">{{ $b['total'] }}</td><td class="p-4">{{ $b['siap'] }}</td><td class="p-4">{{ $b['lengkapi'] }}</td><td class="p-4">{{ $b['tunggu'] }}</td><td class="p-4">{{ $b['tertinggi'] }}</td><td class="p-4">{{ str_replace('.',',',$b['persen']) }}%</td></tr>
@empty<tr><td colspan="7" class="p-8 text-center text-slate-500">Belum ada data perawat.</td></tr>@endforelse</tbody></table></div></section>
@endsection
