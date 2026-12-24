<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_reset_kata_sandi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('admin_id')->constrained('users');
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->timestamp('direset_pada');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_reset_kata_sandi');
    }
};
