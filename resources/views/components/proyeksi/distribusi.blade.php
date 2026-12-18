@props(['semua', 'siap'])
<div class="space-y-3"><h2 class="font-bold">Simulasi distribusi setelah kenaikan</h2>
<div class="grid gap-5 sm:grid-cols-3 xl:grid-cols-5">@foreach(\App\Models\Perawat::JENJANG as $i=>$j)
@php
    $n = $semua->where('jenjang', $j)->count();
    $naik = $siap->where('jenjang', $j)->count();
    $masuk = $i ? $siap->where('jenjang', \App\Models\Perawat::JENJANG[$i-1])->count() : 0;
@endphp
<x-ui.card><b class="text-brand-ink">{{ $j }}</b><p class="mt-2 flex items-baseline gap-2 text-2xl text-mute">{{ $n }} <x-icon n="arrow" class="h-4 w-4 self-center"/> <b class="text-ink">{{ $n-$naik+$masuk }}</b></p><p class="mt-1 text-sm text-mute">{{ $i<4 ? $naik.' naik jenjang' : 'Jenjang tertinggi' }}</p></x-ui.card>@endforeach</div></div>
