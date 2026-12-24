<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lencana', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 100);
            $t->text('deskripsi')->nullable();
            $t->string('ikon', 50);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lencana');
    }
};
