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
        // Pastikan tidak membuat ulang tabel kalau sudah ada
        if (!Schema::hasTable('borrowings')) {
            Schema::create('borrowings', function (Blueprint $table) {
                $table->id();

                $table->foreignId('user_id')
                      ->constrained('users')
                      ->onDelete('cascade'); // Hapus data peminjaman kalau user dihapus

                $table->foreignId('book_id')
                      ->constrained('books')
                      ->onDelete('cascade'); // Hapus data peminjaman kalau buku dihapus

                $table->dateTime('borrowed_at'); // Waktu pinjam
                $table->dateTime('due_date');    // Tanggal jatuh tempo
                $table->dateTime('returned_at')->nullable(); // Waktu pengembalian
                $table->enum('status', ['borrowed', 'returned', 'overdue'])
                      ->default('borrowed')
                      ->index(); // Supaya pencarian cepat
                $table->text('notes')->nullable(); // Catatan tambahan
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
