<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        Schema::table('perawat', fn (Blueprint $t) => $t->unsignedSmallInteger('jam_pelatihan')->default(0));
        Schema::create('kriteria', function (Blueprint $t) {
            $t->id(); $t->string('dari')->unique(); $t->string('ke');
            $t->unsignedSmallInteger('bulan'); $t->unsignedTinyInteger('nilai'); $t->unsignedSmallInteger('jam'); $t->boolean('asesmen');
        });
        foreach ([['PK I','PK II',24,75,20], ['PK II','PK III',36,80,30], ['PK III','PK IV',36,80,40], ['PK IV','PK V',48,85,50]] as [$a,$b,$m,$n,$j])
            DB::table('kriteria')->insert(['dari'=>$a,'ke'=>$b,'bulan'=>$m,'nilai'=>$n,'jam'=>$j,'asesmen'=>true]);
    }
    public function down(): void
    {
        Schema::dropIfExists('kriteria');
        Schema::table('perawat', fn (Blueprint $t) => $t->dropColumn('jam_pelatihan'));
    }
};
