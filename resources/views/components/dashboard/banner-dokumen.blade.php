@props(['habis', 'lewat', 'kosong'])

@php
    // [judul, jumlah, warna, ikon, status pada halaman STR & SIP]
    $item = [
        ['Habis dalam 90 hari', $habis,  'warn', 'clock', 'habis'],
        ['Kedaluwarsa',         $lewat,  'bad',  'alert', 'lewat'],
        ['Belum lengkap',       $kosong, 'info', 'clip',  'kosong'],
    ];
@endphp

<section>
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold">Dokumen STR &amp; SIP</h2>
            <p class="text-sm text-mute">Pantau masa berlaku dokumen perawat.</p>
        </div>
        <x-ui.button :href="route('strsip')" v="soft">Lihat rincian</x-ui.button>
    </div>

    <div class="mt-4 grid gap-4 md:grid-cols-3">
        @foreach($item as [$judul, $jumlah, $warna, $ikon, $status])
            <a href="{{ route('strsip', ['status' => $status]) }}"
               class="flex items-center gap-4 rounded-2xl border border-line bg-surface px-5 py-4 shadow-card">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-lg bg-{{ $warna }}/15 text-{{ $warna }}">
                    <x-icon :n="$ikon" class="h-5 w-5" />
                </span>
                <span class="min-w-0 flex-1">
                    <b class="block text-sm">{{ $judul }}</b>
                    <span class="text-xs text-mute">STR &amp; SIP</span>
                </span>
                <b class="text-2xl">{{ $jumlah }}</b>
            </a>
        @endforeach
    </div>
</section>
