<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $t) {
            $t->id();
            $t->foreignId('dibuat_oleh')->constrained('users');
            $t->string('judul', 200);
            $t->text('isi');
            $t->string('status', 15)->default('draft'); // draft, dipublikasikan
            $t->timestamp('dipublikasikan_pada')->nullable();
            $t->timestamp('diperbarui_pada')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
