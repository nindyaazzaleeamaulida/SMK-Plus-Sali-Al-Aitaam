<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kuis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('penugasan_guru_id')->constrained('penugasan_guru');
            $t->string('judul', 200);
            $t->unsignedSmallInteger('durasi'); // menit
            $t->dateTime('mulai_pada');
            $t->dateTime('berakhir_pada');
            $t->string('status', 15)->default('draft'); // draft, terbit
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuis');
    }
};
