<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::table('users', function (Blueprint $table) {
        if (!Schema::hasColumn('users', 'role')) {
            $table->string('role')->default('siswa');
        }

        if (!Schema::hasColumn('users', 'nip')) {
            $table->string('nip')->nullable();
        }

        if (!Schema::hasColumn('users', 'nisn')) {
            $table->string('nisn')->nullable();
        }
    });
    }


    public function down(): void
    {
    Schema::table('users', function (Blueprint $table) {
        if (Schema::hasColumn('users', 'role')) {
            $table->dropColumn('role');
        }
        if (Schema::hasColumn('users', 'nip')) {
            $table->dropColumn('nip');
        }
        if (Schema::hasColumn('users', 'nisn')) {
            $table->dropColumn('nisn');
        }
    });
    }

};
