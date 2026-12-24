<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('penugasan_guru_id')->constrained('penugasan_guru');
            $t->string('judul', 200);
            $t->text('isi_teks')->nullable();
            $t->string('jenis_lampiran', 10)->default('tidak_ada'); // tidak_ada, pdf, tautan, video
            $t->string('berkas_pdf')->nullable();
            $t->string('url_tautan', 500)->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};
