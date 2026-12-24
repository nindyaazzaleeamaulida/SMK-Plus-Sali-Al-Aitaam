<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyelesaian_materi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('materi_id')->constrained('materi')->cascadeOnDelete();
            $t->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $t->timestamp('diselesaikan_pada');
            $t->unique(['materi_id', 'siswa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyelesaian_materi');
    }
};
