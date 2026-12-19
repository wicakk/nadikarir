<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) { $t->string('role')->default('staf'); $t->boolean('aktif')->default(true); });
        foreach (['unit', 'pendidikan'] as $tb) Schema::create($tb, function (Blueprint $t) { $t->id(); $t->string('nama')->unique(); $t->timestamps(); });
        Schema::create('akses', function (Blueprint $t) { $t->id(); $t->string('role'); $t->string('modul'); $t->unique(['role', 'modul']); });
        $isi = ['unit' => ['ICU', 'IGD', 'NICU', 'Rawat Inap', 'Bedah'], 'pendidikan' => ['D3 Keperawatan', 'D4 Keperawatan', 'Ners', 'S2 Keperawatan']];
        foreach ($isi as $tb => $default)
            foreach (collect($default)->merge(DB::table('perawat')->pluck($tb))->unique() as $n)
                DB::table($tb)->insert(['nama' => $n, 'created_at' => now(), 'updated_at' => now()]);
        $izin = ['komite' => ['dashboard', 'perawat', 'strsip', 'proyeksi', 'laporan', 'pengajuan'], 'staf' => ['dashboard', 'perawat', 'strsip']];
        foreach ($izin as $role => $moduls) foreach ($moduls as $m) DB::table('akses')->insert(['role' => $role, 'modul' => $m]);
    }
    public function down(): void
    {
        foreach (['akses', 'pendidikan', 'unit'] as $tb) Schema::dropIfExists($tb);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'aktif']));
    }
};
