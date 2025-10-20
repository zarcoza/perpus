<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id(); // Primary key
                $table->string('name'); // Nama kategori
                $table->string('slug')->unique(); // Slug unik
                $table->text('description')->nullable(); // Deskripsi (opsional)
                $table->string('color')->nullable(); // Warna kategori
                $table->string('icon')->nullable(); // Ikon kategori
                $table->boolean('is_active')->default(true); // Status aktif/nonaktif
                $table->timestamps(); // created_at & updated_at
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
