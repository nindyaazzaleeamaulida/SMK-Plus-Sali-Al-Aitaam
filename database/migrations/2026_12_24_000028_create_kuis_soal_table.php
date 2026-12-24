<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kuis_soal', function (Blueprint $t) {
            $t->id();
            $t->foreignId('kuis_id')->constrained('kuis')->cascadeOnDelete();
            $t->foreignId('soal_id')->constrained('soal');
            $t->unsignedSmallInteger('urutan');
            $t->unique(['kuis_id', 'soal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuis_soal');
    }
};
