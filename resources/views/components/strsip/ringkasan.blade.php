@props(['semua', 'status'])

@php
    // status => [judul, ikon, warna]
    $kartu = [
        'habis'   => ['Akan habis',         'clock', 'warn'],
        'lewat'   => ['Kedaluwarsa',        'alert', 'bad'],
        'berlaku' => ['Masih berlaku',      'ok',    'ok'],
        'kosong'  => ['Data belum lengkap', 'clip',  'info'],
    ];
@endphp

<div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    @foreach($kartu as $kunci => [$judul, $ikon, $warna])
        @php
            $dokumen = $semua->where('status', $kunci);
            $jumlahStr = $dokumen->where('jenis', 'STR')->count();
            $jumlahSip = $dokumen->where('jenis', 'SIP')->count();
        @endphp

        <x-ui.stat :href="request()->fullUrlWithQuery(['status' => $kunci, 'page' => 1])"
                   :aktif="$status === $kunci"
                   :label="$judul" :nilai="$dokumen->count()" :i="$ikon" :t="$warna">
            <span class="mt-1 block text-xs text-mute">{{ $jumlahStr }} STR, {{ $jumlahSip }} SIP</span>
        </x-ui.stat>
    @endforeach
</div>
