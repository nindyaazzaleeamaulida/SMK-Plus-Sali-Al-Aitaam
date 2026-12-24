<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('penugasan_guru_id')->constrained('penugasan_guru');
            $t->string('judul', 200);
            $t->text('deskripsi');
            $t->text('ketentuan')->nullable();
            $t->dateTime('tenggat');
            $t->string('jenis_jawaban', 10); // teks, berkas, keduanya
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
