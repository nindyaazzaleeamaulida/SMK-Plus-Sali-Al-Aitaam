<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('peran', 10)->index(); // admin, guru, siswa
            $t->string('identitas_login', 30)->unique(); // NISN siswa, NIP/kode guru, username admin
            $t->string('nama', 150);
            $t->string('kata_sandi');
            $t->string('status_akun', 10)->default('aktif'); // aktif, nonaktif
            $t->boolean('wajib_ganti_sandi')->default(true);
            $t->string('email_pemulihan', 150)->nullable()->unique();
            $t->timestamp('email_terverifikasi_pada')->nullable();
            $t->string('foto_profil')->nullable();
            $t->rememberToken();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
