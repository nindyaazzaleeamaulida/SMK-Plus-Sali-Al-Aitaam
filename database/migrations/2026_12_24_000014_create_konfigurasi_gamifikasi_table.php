<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konfigurasi_gamifikasi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dibuat_oleh')->constrained('users');
            $t->string('nama', 150);
            $t->string('jenis_aktivitas', 15); // materi, tugas, kuis
            $t->date('tanggal_mulai');
            $t->date('tanggal_akhir');
            $t->string('status', 10)->default('draft'); // draft, aktif, nonaktif, expired
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konfigurasi_gamifikasi');
    }
};
