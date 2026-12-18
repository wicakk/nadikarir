{{--
    Kartu angka bergaya "folder": ikon pastel, angka besar, dan bilah progres opsional.
    Pemakaian: <x-ui.stat label="Siap" :nilai="12" i="ok" t="ok" :persen="25" />
--}}
@props(['label', 'nilai', 'satuan' => null, 'i', 't' => 'brand', 'href' => null, 'aktif' => false, 'persen' => null])

@php
    $lembut = ['brand' => 'bg-brand/15 text-brand-ink', 'ok' => 'bg-ok/15 text-ok', 'warn' => 'bg-warn/15 text-warn', 'bad' => 'bg-bad/15 text-bad', 'info' => 'bg-info/15 text-info'];
    $bilah  = ['brand' => 'bg-brand ring-brand', 'ok' => 'bg-ok ring-ok', 'warn' => 'bg-warn ring-warn', 'bad' => 'bg-bad ring-bad', 'info' => 'bg-info ring-info'];
    $tag    = $href ? 'a' : 'section';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" @endif
    @if($aktif) aria-current="true" @endif
    {{ $attributes->class(['block rounded-3xl border bg-surface p-5 shadow-card', $aktif ? 'border-brand ring-2 ring-brand/30' : 'border-line']) }}>

    <span class="grid h-12 w-12 place-items-center rounded-2xl {{ $lembut[$t] ?? $lembut['brand'] }}">
        <x-icon :n="$i" class="h-6 w-6" />
    </span>

    <p class="mt-4 text-sm font-semibold">{{ $label }}</p>

    <p class="mt-1 flex items-baseline justify-between gap-2">
        <b class="text-3xl font-extrabold leading-none">{{ $nilai }}</b>
        @if($satuan)<span class="text-xs text-brand-ink">{{ $satuan }}</span>@endif
    </p>

    @if($persen !== null)
        <div class="mt-4 h-1.5 rounded-full bg-raised">
            <div class="relative h-full rounded-full {{ explode(' ', $bilah[$t] ?? $bilah['brand'])[0] }}" style="width: {{ min(100, max(0, $persen)) }}%">
                <i class="absolute right-0 top-1/2 h-2.5 w-2.5 -translate-y-1/2 rounded-full bg-surface ring-2 {{ explode(' ', $bilah[$t] ?? $bilah['brand'])[1] }}"></i>
            </div>
        </div>
    @endif

    {{ $slot }}
</{{ $tag }}>
