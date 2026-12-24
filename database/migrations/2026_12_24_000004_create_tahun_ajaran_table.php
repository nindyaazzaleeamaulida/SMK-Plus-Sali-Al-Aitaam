<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahun_ajaran', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 20)->unique(); // contoh 2026/2027
            $t->date('tanggal_mulai');
            $t->date('tanggal_selesai');
            $t->boolean('status_aktif')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahun_ajaran');
    }
};
