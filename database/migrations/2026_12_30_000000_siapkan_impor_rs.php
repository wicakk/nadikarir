<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Kolom biodata dipakai aplikasi tetapi belum ada di migrasi sebelumnya. Hanya ditambah jika belum ada.
        $kolom = ['jenis_kelamin' => 'string', 'tempat_lahir' => 'string', 'tanggal_lahir' => 'date', 'telepon' => 'string', 'email' => 'string',
            'nomor_pegawai' => 'string', 'status_kepegawaian' => 'string', 'jabatan' => 'string', 'tanggal_mulai' => 'date', 'nomor_str' => 'string', 'nomor_sip' => 'string'];
        foreach ($kolom as $nama => $tipe)
            if (! Schema::hasColumn('perawat', $nama)) Schema::table('perawat', fn (Blueprint $t) => $t->{$tipe}($nama)->nullable());
        if (! Schema::hasColumn('perawat', 'str_seumur_hidup')) Schema::table('perawat', fn (Blueprint $t) => $t->boolean('str_seumur_hidup')->default(false));
        Schema::table('perawat', fn (Blueprint $t) => $t->date('tmt_jenjang')->nullable()->change());
    }
    public function down(): void {}
};
