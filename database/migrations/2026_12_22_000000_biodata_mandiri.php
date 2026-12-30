<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        Schema::table('perawat', function (Blueprint $t) {
            $t->string('verifikasi')->default('terverifikasi');
            $t->timestamp('diisi_mandiri_at')->nullable();
        });
        Schema::table('users', fn (Blueprint $t) => $t->foreignId('perawat_id')->nullable()->unique()->constrained('perawat')->nullOnDelete());
        DB::table('akses')->updateOrInsert(['role' => 'perawat', 'modul' => 'profil']);
    }
    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) { $t->dropForeign(['perawat_id']); $t->dropColumn('perawat_id'); });
        Schema::table('perawat', fn (Blueprint $t) => $t->dropColumn(['verifikasi', 'diisi_mandiri_at']));
        DB::table('akses')->where('role', 'perawat')->delete();
    }
};
