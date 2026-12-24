<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perolehan_lencana', function (Blueprint $t) {
            $t->id();
            $t->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('lencana_id')->constrained('lencana');
            $t->foreignId('kriteria_lencana_id')->constrained('kriteria_lencana');
            $t->string('referensi_tipe', 30)->nullable();
            $t->unsignedBigInteger('referensi_id')->nullable();
            $t->timestamp('diperoleh_pada');
            $t->unique(['siswa_id', 'kriteria_lencana_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perolehan_lencana');
    }
};
