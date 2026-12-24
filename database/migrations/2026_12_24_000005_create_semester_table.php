<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semester', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tahun_ajaran_id')->constrained('tahun_ajaran')->cascadeOnDelete();
            $t->unsignedTinyInteger('nomor'); // 1 = ganjil, 2 = genap
            $t->date('tanggal_mulai');
            $t->date('tanggal_selesai');
            $t->boolean('status_aktif')->default(false);
            $t->timestamps();
            $t->unique(['tahun_ajaran_id', 'nomor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semester');
    }
};
