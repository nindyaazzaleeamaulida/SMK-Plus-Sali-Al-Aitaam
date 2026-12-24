<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaian_tugas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pengumpulan_id')->unique()->constrained('pengumpulan_tugas')->cascadeOnDelete();
            $t->foreignId('dinilai_oleh')->constrained('users');
            $t->decimal('nilai', 5, 2);
            $t->text('umpan_balik')->nullable();
            $t->dateTime('dinilai_pada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_tugas');
    }
};
