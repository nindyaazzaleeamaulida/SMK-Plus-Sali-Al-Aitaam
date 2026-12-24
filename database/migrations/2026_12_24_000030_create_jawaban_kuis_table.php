<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jawaban_kuis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('percobaan_id')->constrained('percobaan_kuis')->cascadeOnDelete();
            $t->foreignId('soal_id')->constrained('soal');
            $t->text('jawaban')->nullable();
            $t->boolean('benar')->default(false);
            $t->unique(['percobaan_id', 'soal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban_kuis');
    }
};
