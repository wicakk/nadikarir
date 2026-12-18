{{-- Bilah capaian terhadap target. Hijau bila terpenuhi, kuning bila belum. --}}
@props(['nilai', 'target', 'satuan' => '', 'warna' => null])
@php
    $persen = $target > 0 ? min(100, max(0, $nilai / $target * 100)) : 100;
    $warna ??= $target === null ? 'bg-brand' : ($nilai >= $target ? 'bg-ok' : 'bg-warn');
@endphp
<div class="w-36">
    <div class="h-2 overflow-hidden rounded-sm bg-raised"><div class="h-full {{ $warna }}" style="width: {{ $persen }}%"></div></div>
    <p class="mt-1.5 text-xs font-semibold">{{ $nilai }} <span class="font-normal text-mute">{{ $target === null ? $satuan : "dari $target $satuan" }}</span></p>
</div>
