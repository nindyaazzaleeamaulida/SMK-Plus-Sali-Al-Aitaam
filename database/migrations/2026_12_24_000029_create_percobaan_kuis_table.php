<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('percobaan_kuis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();
            $t->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $t->dateTime('mulai_pada');
            $t->dateTime('selesai_pada')->nullable();
            $t->decimal('skor', 5, 2)->nullable();
            $t->unique(['kuis_id', 'siswa_id']); // kuis hanya sekali
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('percobaan_kuis');
    }
};
