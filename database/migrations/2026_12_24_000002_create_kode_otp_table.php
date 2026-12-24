<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kode_otp', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('email_tujuan', 150);
            $t->string('kode_hash');
            $t->string('tujuan', 20); // verifikasi_email, reset_sandi
            $t->timestamp('kedaluwarsa_pada');
            $t->unsignedTinyInteger('jumlah_percobaan')->default(0);
            $t->timestamp('dipakai_pada')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kode_otp');
    }
};
