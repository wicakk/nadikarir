# Panduan komponen NadiKarier

## Struktur
| Lokasi | Isi | Aturan |
|---|---|---|
| `public/css/theme.css` | Token warna terang/gelap, gaya `.input` | Ganti warna cukup di sini |
| `public/js/tailwind.config.js` | Menghubungkan token ke utilitas Tailwind | Jarang diubah |
| `public/js/app.js` | Tema, drawer sidebar, pencarian menu | Tidak ada JS inline di halaman |
| `config/menu.php` | Daftar menu sidebar | Tambah halaman = tambah satu baris |
| `components/ui/*` | Komponen umum (card, button, badge, status, stat, table, alert, empty) | Tidak tahu apa pun soal perawat |
| `components/layout/*` | Kerangka halaman (head, sidebar, header, flash) | |
| `components/<fitur>/*` | Potongan khusus satu halaman (perawat, strsip, pengajuan, ...) | Memakai komponen `ui/*` |
| `*.blade.php` di root views | Halaman: hanya menyusun komponen | Tanpa gaya dan logika berat |

## Aturan
1. Halaman hanya merangkai komponen; gaya ada di komponen.
2. Satu aturan, satu tempat. Pemetaan status ke warna ada di `ui/status`, menu di `config/menu.php`.
3. Warna selalu lewat token (`bg-brand`, `text-mute`), jangan kode hex.
4. Komponen baru yang dipakai lebih dari satu halaman masuk `ui/`.
5. Satu atribut per baris bila tag panjang; indentasi 4 spasi.
