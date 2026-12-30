<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['no_urut' => 'string', 'no_urut_ruang' => 'string', 'no_urut_unit' => 'string', 'institusi_pendidikan' => 'string',
            'jabatan_internal' => 'string', 'masa_kerja' => 'string', 'tanggal_pensiun' => 'date'] as $nama => $tipe)
            if (! Schema::hasColumn('perawat', $nama)) Schema::table('perawat', fn (Blueprint $t) => $t->{$tipe}($nama)->nullable());
    }
    public function down(): void {}
};
