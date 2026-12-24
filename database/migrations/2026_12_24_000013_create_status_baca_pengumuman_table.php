<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_baca_pengumuman', function (Blueprint $t) {
            $t->id();
            $t->foreignId('pengumuman_id')->constrained('pengumuman')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->timestamp('dibaca_pada');
            $t->unique(['pengumuman_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_baca_pengumuman');
    }
};
