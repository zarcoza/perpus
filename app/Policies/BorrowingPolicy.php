<?php
// app/Policies/BorrowingPolicy.php
namespace App\Policies;

use App\Models\Borrowing;
use App\Models\User;

class BorrowingPolicy
{
    /**
     * Jika user admin, izinkan semua action.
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
        return true; // semua user bisa akses daftar (akan difilter di query)
    }

    public function view(User $user, Borrowing $borrowing): bool
    {
        // guru boleh lihat semua, siswa hanya miliknya sendiri
        return $user->isGuru() || $borrowing->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        // siswa & guru boleh buat peminjaman
        return $user->isGuru() || $user->isSiswa();
    }

    public function update(User $user, Borrowing $borrowing): bool
    {
        // hanya guru yang boleh update (misalnya ubah status)
        return $user->isGuru();
    }

    public function delete(User $user, Borrowing $borrowing): bool
    {
        // hanya admin yang bisa hapus, sudah di-handle di before()
        return false;
    }
}
