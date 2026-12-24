<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('jurusan_id')->constrained('jurusan');
            $t->string('tingkat', 5); // X, XI, XII
            $t->string('nama', 30)->unique(); // contoh XI TJKT 1
            $t->string('status', 10)->default('aktif');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
