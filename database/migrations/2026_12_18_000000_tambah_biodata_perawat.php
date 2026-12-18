<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private array $kolom = [
        'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'telepon', 'email', 'nomor_pegawai',
        'status_kepegawaian', 'jabatan', 'tanggal_mulai', 'no_str', 'str_seumur_hidup', 'no_sip',
    ];

    public function up(): void
    {
        Schema::table('perawat', function (Blueprint $t) {
            $t->string('jenis_kelamin', 20)->nullable();
            $t->string('tempat_lahir', 60)->nullable();
            $t->date('tanggal_lahir')->nullable();
            $t->string('telepon', 20)->nullable();
            $t->string('email', 100)->nullable();
            $t->string('nomor_pegawai', 30)->nullable();
            $t->string('status_kepegawaian', 50)->nullable();
            $t->string('jabatan', 60)->nullable();
            $t->date('tanggal_mulai')->nullable();
            $t->string('no_str', 50)->nullable();
            $t->boolean('str_seumur_hidup')->default(false);
            $t->string('no_sip', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('perawat', fn (Blueprint $t) => $t->dropColumn($this->kolom));
    }
};
