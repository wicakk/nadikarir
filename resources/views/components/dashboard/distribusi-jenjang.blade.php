@props(['total', 'a'])

@php
    // Warna tile bergilir per jenjang: [latar, teks, ikon]
    $warna = [
        ['bg-brand/15', 'text-brand-ink'],
        ['bg-info/15', 'text-info'],
        ['bg-ok/15', 'text-ok'],
        ['bg-warn/15', 'text-warn'],
        ['bg-bad/15', 'text-bad'],
    ];
@endphp

<section>
    <h2 class="text-lg font-bold">Distribusi Jenjang</h2>
    <p class="text-sm text-mute">Sebaran {{ $total }} perawat per jenjang klinis.</p>

    <ul class="mt-4 space-y-3">
        @foreach(\App\Models\Perawat::JENJANG as $i => $jenjang)
            @php
                $jumlah = $a ? ($a['jenjang'][$jenjang] ?? 0) : \App\Models\Perawat::where('jenjang', $jenjang)->count();
                $persen = $total ? round($jumlah / $total * 100, 1) : 0;
                [$latar, $teks] = $warna[$i % count($warna)];
            @endphp

            <li class="flex items-center gap-4 rounded-3xl px-5 py-4 {{ $latar }}">
                <x-icon n="users" class="h-6 w-6 shrink-0 {{ $teks }}" />
                <div class="min-w-0 flex-1">
                    <p class="font-semibold {{ $teks }}">{{ $jenjang }}</p>
                    <p class="text-xs text-mute">{{ $jumlah }} perawat</p>
                </div>
                <b class="text-sm {{ $teks }}">{{ $persen }}%</b>
            </li>
        @endforeach
    </ul>
</section>
