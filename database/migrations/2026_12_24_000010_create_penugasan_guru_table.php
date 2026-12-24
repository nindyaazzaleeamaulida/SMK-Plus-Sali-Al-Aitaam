<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penugasan_guru', function (Blueprint $t) {
            $t->id();
            $t->foreignId('guru_id')->constrained('users');
            $t->foreignId('kelas_id')->constrained('kelas');
            $t->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran');
            $t->foreignId('semester_id')->constrained('semester');
            $t->string('status', 10)->default('aktif');
            $t->timestamps();
            $t->unique(['kelas_id', 'mata_pelajaran_id', 'semester_id'], 'penugasan_unik');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penugasan_guru');
    }
};
