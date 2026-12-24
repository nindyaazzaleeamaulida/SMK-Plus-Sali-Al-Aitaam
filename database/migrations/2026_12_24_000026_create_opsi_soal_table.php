<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opsi_soal', function (Blueprint $t) {
            $t->id();
            $t->foreignId('soal_id')->constrained('soal')->cascadeOnDelete();
            $t->text('teks'); // untuk isian singkat: satu baris per kunci jawaban yang diterima
            $t->boolean('benar')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opsi_soal');
    }
};
