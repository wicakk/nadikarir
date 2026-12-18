{{-- Kartu sorotan: donut kesiapan dengan dua kartu warna di belakangnya. --}}
@props(['total', 'a'])

@php
    $siap     = $a ? count($a['layak']) : 0;
    $lengkapi = $a['lengkapi'] ?? 0;

    $pSiap     = $total ? round($siap / $total * 100) : 0;
    $pLengkapi = $total ? round($lengkapi / $total * 100) : 0;

    $keliling = 2 * M_PI * 54;
    $ruasSiap = $keliling * $pSiap / 100;
    $ruasLengkapi = $keliling * $pLengkapi / 100;
@endphp

<div class="relative pt-3">
    <div aria-hidden="true" class="absolute inset-x-8 top-0 h-full rotate-3 rounded-3xl bg-warn/70"></div>
    <div aria-hidden="true" class="absolute inset-x-4 top-1 h-full -rotate-2 rounded-3xl bg-side/60"></div>

    <section class="relative rounded-3xl bg-gradient-to-br from-g1 to-g2 p-6 text-white shadow-xl shadow-brand/30">
        <h2 class="text-center text-sm font-semibold text-white/85">Kesiapan kenaikan jenjang</h2>

        <div class="relative mx-auto mt-4 h-44 w-44">
            <svg viewBox="0 0 130 130" class="h-full w-full -rotate-90" role="img"
                 aria-label="{{ $pSiap }} persen perawat siap diusulkan, {{ $pLengkapi }} persen perlu dilengkapi">
                <circle cx="65" cy="65" r="54" fill="none" stroke="rgba(255,255,255,.22)" stroke-width="14" />
                <circle cx="65" cy="65" r="54" fill="none" stroke="#fbbf6a" stroke-width="14"
                        stroke-dasharray="{{ $ruasSiap }} {{ $keliling }}" />
                <circle cx="65" cy="65" r="54" fill="none" stroke="#f87171" stroke-width="14"
                        stroke-dasharray="{{ $ruasLengkapi }} {{ $keliling }}" stroke-dashoffset="-{{ $ruasSiap }}" />
            </svg>

            <div class="absolute inset-0 grid place-content-center text-center">
                <b class="text-4xl font-extrabold">{{ $a ? $pSiap.'%' : '-' }}</b>
                <span class="text-sm text-white/85">Siap diusulkan</span>
            </div>
        </div>

        <dl class="mt-5 flex justify-between text-sm">
            <div>
                <dt class="text-white/80">Total perawat</dt>
                <dd class="text-lg font-bold">{{ $total }}</dd>
            </div>
            <div class="text-right">
                <dt class="text-white/80">Siap diusulkan</dt>
                <dd class="text-lg font-bold">{{ $a ? $siap : '-' }}</dd>
            </div>
        </dl>
    </section>
</div>
