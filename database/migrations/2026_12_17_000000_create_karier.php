<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('perawat', function (Blueprint $t) {
            $t->id(); $t->string('nip')->unique();
            foreach (['nama', 'unit', 'jenjang', 'kompetensi', 'pendidikan'] as $c) $t->string($c);
            $t->unsignedTinyInteger('skor'); $t->date('tmt_jenjang'); $t->date('str_berlaku')->nullable(); $t->date('sip_berlaku')->nullable();
            $t->boolean('berkas_lengkap')->default(false); $t->timestamps();
        });
        Schema::create('pengajuan', function (Blueprint $t) {
            $t->id(); $t->foreignId('perawat_id')->constrained('perawat');
            $t->text('alasan'); $t->unsignedTinyInteger('tahap')->default(0); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('pengajuan'); Schema::dropIfExists('perawat'); }
};
