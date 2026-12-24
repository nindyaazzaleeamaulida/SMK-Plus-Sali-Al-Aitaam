<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_poin', function (Blueprint $t) {
            $t->id();
            $t->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('konfigurasi_id')->constrained('konfigurasi_gamifikasi');
            $t->foreignId('semester_id')->constrained('semester');
            $t->string('jenis_aktivitas', 15);
            $t->string('referensi_tipe', 30); // materi, pengumpulan_tugas, percobaan_kuis
            $t->unsignedBigInteger('referensi_id');
            $t->integer('poin');
            $t->timestamp('diperoleh_pada');
            $t->unique(['siswa_id', 'referensi_tipe', 'referensi_id'], 'poin_sekali');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_poin');
    }
};
