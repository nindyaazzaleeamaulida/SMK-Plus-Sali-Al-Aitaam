<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penempatan_siswa', function (Blueprint $t) {
            $t->id();
            $t->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('kelas_id')->constrained('kelas');
            $t->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran');
            $t->timestamp('ditetapkan_pada');
            $t->unique(['siswa_id', 'tahun_ajaran_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penempatan_siswa');
    }
};
