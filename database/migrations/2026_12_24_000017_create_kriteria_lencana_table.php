<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kriteria_lencana', function (Blueprint $t) {
            $t->id();
            $t->foreignId('konfigurasi_id')->constrained('konfigurasi_gamifikasi')->cascadeOnDelete();
            $t->foreignId('lencana_id')->constrained('lencana')->cascadeOnDelete();
            $t->string('jenis_kriteria', 30); // jumlah_aktivitas, total_poin
            $t->unsignedInteger('nilai_minimal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kriteria_lencana');
    }
};
