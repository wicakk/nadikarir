@props(['judul' => null, 'ket' => null, 'pad' => true])
<section {{ $attributes->class(['rounded-3xl border border-line bg-surface shadow-card']) }}>
@if($judul || isset($aksi))
<header class="flex flex-wrap items-center justify-between gap-3 px-6 pt-6"><div class="min-w-0">@if($judul)<h2 class="text-lg font-bold">{{ $judul }}</h2>@endif @if($ket)<p class="text-sm text-mute">{{ $ket }}</p>@endif</div>{{ $aksi ?? '' }}</header>
@endif
<div @class(['p-6' => $pad])>{{ $slot }}</div>
</section>
