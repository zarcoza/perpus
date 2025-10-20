<?php
// app/Policies/BookPolicy.php
namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    /**
     * Jika user admin, izinkan semua action kecuali yang dibatasi manual.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return true; // semua user boleh lihat daftar buku
    }

    public function view(User $user, Book $book): bool
    {
        return true; // semua user boleh lihat detail buku
    }

    public function create(User $user): bool
    {
        return $user->isGuru(); // admin sudah di-handle oleh before()
    }

    public function update(User $user, Book $book): bool
    {
        return $user->isGuru(); // admin sudah di-handle oleh before()
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->isAdmin(); // hanya admin yang boleh hapus
    }
}
