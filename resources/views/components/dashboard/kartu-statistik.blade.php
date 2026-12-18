@props(['total', 'a'])

@php
    $persen = fn ($n) => $total ? round($n / $total * 100) : 0;

    $siap     = $a ? count($a['layak']) : null;
    $lengkapi = $a['lengkapi'] ?? null;
    $tunggu   = $a['tunggu'] ?? null;
@endphp

<div class="grid gap-5 sm:grid-cols-3">
    <x-ui.stat label="Siap Diusulkan" :nilai="$siap ?? '-'" satuan="perawat" i="ok" t="ok"
               :persen="$siap !== null ? $persen($siap) : null" />

    <x-ui.stat label="Perlu Dilengkapi" :nilai="$lengkapi ?? '-'" satuan="perawat" i="clip" t="warn"
               :persen="$lengkapi !== null ? $persen($lengkapi) : null" />

    <x-ui.stat label="Menunggu Masa Kerja" :nilai="$tunggu ?? '-'" satuan="perawat" i="clock" t="info"
               :persen="$tunggu !== null ? $persen($tunggu) : null" />
</div>
