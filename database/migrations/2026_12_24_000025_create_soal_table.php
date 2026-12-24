<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soal', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dibuat_oleh')->constrained('users');
            $t->foreignId('mata_pelajaran_id')->constrained('mata_pelajaran');
            $t->string('tipe_soal', 15); // pilihan_ganda, benar_salah, isian_singkat
            $t->text('pertanyaan');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soal');
    }
};
