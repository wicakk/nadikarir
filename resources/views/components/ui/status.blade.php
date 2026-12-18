{{--
    Badge status. Semua pemetaan nilai -> warna/label ada di sini, bukan di tiap halaman.
    Pemakaian: <x-ui.status jenis="kompetensi" :nilai="$p->kompetensi" />
               <x-ui.status jenis="dokumen" :nilai="$d->status" />
--}}
@props(['nilai', 'jenis' => 'kompetensi'])

@php
    $peta = [
        'kompetensi' => [
            'Kompeten'      => ['ok',   'Kompeten'],
            'Perlu asesmen' => ['warn', 'Perlu asesmen'],
            'Kedaluwarsa'   => ['bad',  'Kedaluwarsa'],
        ],
        'dokumen' => [
            'habis'   => ['warn',    'Akan habis'],
            'lewat'   => ['bad',     'Kedaluwarsa'],
            'berlaku' => ['ok',      'Berlaku'],
            'kosong'  => ['neutral', 'Belum diisi'],
        ],
    ];

    [$tone, $label] = $peta[$jenis][$nilai] ?? ['neutral', $nilai];
@endphp

<x-ui.badge :t="$tone">{{ $label }}</x-ui.badge>
