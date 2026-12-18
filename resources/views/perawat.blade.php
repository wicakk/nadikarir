@extends('layout') @section('isi')
<div class="flex flex-wrap items-start justify-between gap-3"><div><h1 class="text-3xl font-extrabold">Data Perawat</h1><p class="text-slate-500">Kelola biodata, kepegawaian, dan riwayat karier perawat.</p></div>
<div class="flex flex-wrap gap-2"><a class="btn2" href="{{ route('ekspor','perawat') }}">Ekspor Excel</a><a class="btn inline-flex items-center gap-2" href="{{ route('perawat.create') }}"><x-icon n="plus" class="h-4 w-4"/>Tambah Perawat</a></div></div>
<section class="bg-white"><div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-6">
<nav>@foreach(['biodata'=>'Biodata & Kepegawaian','karier'=>'Kesiapan Karier'] as $k=>$t)<a class="tab" href="{{ request()->fullUrlWithQuery(['tab'=>$k,'page'=>1]) }}" @if($tab===$k) aria-current="page" @endif>{{ $t }}</a>@endforeach</nav><span class="chip">{{ $list->total() }} perawat</span></div>
<form class="grid gap-3 p-6 md:grid-cols-3"><input type="hidden" name="tab" value="{{ $tab }}"><input name="q" value="{{ request('q') }}" placeholder="Cari nama, ID, NIP, STR, atau SIP" class="md:col-span-1">
<select name="unit"><option value="">Semua Unit</option>@foreach($units as $u)<option @selected(request('unit')===$u)>{{ $u }}</option>@endforeach</select>
<select name="jenjang"><option value="">Semua Jenjang</option>@foreach(\App\Models\Perawat::JENJANG as $j)<option @selected(request('jenjang')===$j)>{{ $j }}</option>@endforeach</select></form>
<div class="overflow-x-auto"><table class="w-full whitespace-nowrap text-left text-sm"><thead><tr>@foreach($tab==='karier' ? ['Nama Perawat','Unit','Jenjang','Skor','Jam pelatihan','Masa kerja terpenuhi','Status'] : ['Nama Perawat','Unit','Pendidikan','Jenjang','Nomor STR & SIP','Aksi'] as $h)<th class="p-4">{{ $h }}</th>@endforeach</tr></thead><tbody>
@forelse($list as $p)@php($av=['bg-violet-100 text-violet-700','bg-teal-100 text-teal-700','bg-blue-100 text-blue-700','bg-amber-100 text-amber-700','bg-pink-100 text-pink-700'][$p->id % 5])
<tr><td class="p-4"><a href="{{ route('perawat.show',$p) }}" class="flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-full text-sm font-bold {{ $av }}">{{ collect(explode(' ',$p->nama))->take(2)->map(fn($x)=>mb_substr($x,0,1))->join('') }}</span><span><b class="block">{{ $p->nama }}</b><span class="text-slate-500">{{ $p->nip }}</span></span></a></td><td class="p-4">{{ $p->unit }}</td>
@if($tab==='karier')@php($siap=$p->kriteria() && $p->jatuhTempo()->lte(today()) && $p->syaratOk())@php($tunggu=$p->kriteria() && $p->jatuhTempo()->gt(today()))
<td class="p-4"><span class="chip">{{ $p->jenjang }}</span></td><td class="p-4">{{ $p->skor }}</td><td class="p-4">{{ $p->jam_pelatihan }} jam</td><td class="p-4">{{ $p->kriteria() ? $p->jatuhTempo()->locale('id')->translatedFormat('d M Y') : '-' }}</td><td class="p-4"><span class="chip {{ $siap ? 'ok' : ($tunggu ? '' : 'warn') }}">{{ $siap ? 'Siap diusulkan' : ($tunggu ? 'Menunggu masa kerja' : ($p->kriteria() ? 'Perlu dilengkapi' : 'Jenjang tertinggi')) }}</span></td>
@else<td class="p-4">{{ $p->pendidikan }}</td><td class="p-4"><span class="chip">{{ $p->jenjang }}</span></td>
<td class="p-4">@php($strOk=$p->str_berlaku||$p->str_seumur_hidup)@if($strOk && $p->sip_berlaku)<span class="font-medium text-green-700">✓ Lengkap</span>@else<span class="font-medium text-amber-700">ⓘ {{ !$strOk && !$p->sip_berlaku ? 'STR & SIP' : (!$p->sip_berlaku ? 'SIP' : 'STR') }} kosong</span>@endif</td>
<td class="p-4"><a class="font-bold text-blue-600" href="{{ route('perawat.edit',$p) }}">Ubah</a></td>@endif</tr>
@empty<tr><td colspan="7" class="p-8 text-center text-slate-500">Tidak ada data. Ubah kata kunci atau filter.</td></tr>@endforelse</tbody></table></div></section>
{{ $list->links() }}
@isset($model)<x-perawat.modal :p="$model" :units="$units"/>@endisset
@endsection
