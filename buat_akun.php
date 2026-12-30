<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$file = 'storage/app/akun-perawat.csv';
$baru = ! file_exists($file);
$out = fopen($file, 'a');
if ($baru) fputcsv($out, ['Nama', 'Unit', 'Email login', 'Password'], ';');
$huruf = 'abcdefghjkmnpqrstuvwxyz23456789';
$jumlah = 0;
foreach (App\Models\Perawat::orderBy('id')->get() as $p) {
    $email = strtolower(str_replace(' ', '', $p->nip)).'@perawat.local';
    if (App\Models\User::where('perawat_id', $p->id)->orWhere('email', $email)->exists()) continue;
    $pass = '';
    for ($i = 0; $i < 10; $i++) $pass .= $huruf[random_int(0, strlen($huruf) - 1)];
    App\Models\User::create(['name' => mb_substr($p->nama, 0, 100), 'email' => $email, 'password' => $pass, 'role' => 'perawat', 'aktif' => true, 'perawat_id' => $p->id]);
    fputcsv($out, [$p->nama, $p->unit, $email, $pass], ';');
    $jumlah++;
}
echo "$jumlah akun dibuat. Daftar password: $file\n";
