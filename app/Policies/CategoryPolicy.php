<?php
// app/Policies/CategoryPolicy.php
namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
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
        return true; // semua user bisa lihat daftar kategori
    }

    public function view(User $user, Category $category): bool
    {
        return true; // semua user bisa lihat detail kategori
    }

    public function create(User $user): bool
    {
        return $user->isGuru(); // admin sudah di-handle di before()
    }

    public function update(User $user, Category $category): bool
    {
        return $user->isGuru(); // admin sudah di-handle di before()
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->isAdmin(); // hanya admin yang boleh hapus
    }
}
