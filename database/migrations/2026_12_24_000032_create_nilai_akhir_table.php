<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_akhir', function (Blueprint $t) {
            $t->id();
            $t->foreignId('penugasan_guru_id')->constrained('penugasan_guru')->cascadeOnDelete();
            $t->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $t->decimal('nilai_tugas', 5, 2)->default(0);
            $t->decimal('nilai_kuis', 5, 2)->default(0);
            $t->decimal('nilai_akhir', 5, 2)->default(0);
            $t->dateTime('dihitung_pada');
            $t->unique(['penugasan_guru_id', 'siswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_akhir');
    }
};
