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
        // Cek dulu apakah tabel 'books' sudah ada
        if (!Schema::hasTable('books')) {
            Schema::create('books', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('author');
                $table->string('isbn')->unique();
                $table->foreignId('category_id')
                      ->constrained('categories')
                      ->onDelete('cascade'); // Hapus buku jika kategori dihapus
                $table->text('description')->nullable();
                $table->unsignedInteger('stock'); // Total stok
                $table->unsignedInteger('available_stock')->default(0); // Stok tersedia
                $table->string('publisher')->nullable();
                $table->year('publication_year')->nullable();
                $table->string('image')->nullable(); // Cover buku
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
