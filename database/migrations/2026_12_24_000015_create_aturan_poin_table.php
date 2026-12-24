<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturan_poin', function (Blueprint $t) {
            $t->id();
            $t->foreignId('konfigurasi_id')->constrained('konfigurasi_gamifikasi')->cascadeOnDelete();
            $t->unsignedInteger('poin');
            $t->decimal('skor_min', 5, 2)->nullable(); // dipakai untuk kuis
            $t->decimal('skor_maks', 5, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan_poin');
    }
};
