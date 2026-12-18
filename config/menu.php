<?php

/*
 | Menu sidebar. Tambah halaman baru cukup dengan menambah satu baris di sini.
 | 'aktif' adalah pola nama rute (mendukung wildcard) untuk menandai menu yang sedang dibuka.
 */
return [
    'Menu utama' => [
        ['rute' => 'dashboard',     'label' => 'Dashboard',        'ikon' => 'grid',    'aktif' => 'dashboard'],
        ['rute' => 'perawat.index', 'label' => 'Data Perawat',     'ikon' => 'users',   'aktif' => 'perawat.*'],
        ['rute' => 'pengajuan',     'label' => 'Pengajuan Karier', 'ikon' => 'clip',    'aktif' => 'pengajuan*'],
    ],
    'Pemantauan' => [
        ['rute' => 'strsip',   'label' => 'STR & SIP',        'ikon' => 'shield', 'aktif' => 'strsip'],
        ['rute' => 'proyeksi', 'label' => 'Proyeksi Karier',  'ikon' => 'trend',  'aktif' => 'proyeksi'],
    ],
    'Pengaturan' => [
        ['rute' => 'laporan',  'label' => 'Laporan',          'ikon' => 'file',    'aktif' => 'laporan'],
        ['rute' => 'kriteria', 'label' => 'Kriteria Jenjang', 'ikon' => 'sliders', 'aktif' => 'kriteria*'],
    ],
];
