<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // bigint auto increment
            $table->string('name');
            $table->string('username')->unique()->nullable();
            $table->string('email')->unique();
            $table->string('nip')->unique()->nullable();   // Nomor Induk Pegawai
            $table->string('nisn')->unique()->nullable();  // Nomor Induk Siswa Nasional
            $table->string('phone')->nullable();           // Nomor telepon
            $table->text('address')->nullable();           // Alamat pengguna
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('profile_photo')->nullable();
            $table->enum('role', ['admin', 'guru', 'siswa', 'user'])->default('user');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Hapus migrasi (rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
