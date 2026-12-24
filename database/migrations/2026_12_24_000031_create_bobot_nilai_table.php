<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bobot_nilai', function (Blueprint $t) {
            $t->id();
            $t->foreignId('penugasan_guru_id')->unique()->constrained('penugasan_guru')->cascadeOnDelete();
            $t->decimal('bobot_tugas', 5, 2)->default(60);
            $t->decimal('bobot_kuis', 5, 2)->default(40);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bobot_nilai');
    }
};
