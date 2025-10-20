<?php
// app/Policies/UserPolicy.php
namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Jika user adalah admin, izinkan semua action kecuali yang dibatasi manual.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin() && $ability !== 'delete') {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isAdmin() || $user->id === $model->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $model): bool
    {
        return $user->isAdmin() || $user->id === $model->id;
    }

    public function delete(User $user, User $model): bool
    {
        // Admin boleh hapus user lain, tapi tidak boleh hapus dirinya sendiri
        return $user->isAdmin() && $user->id !== $model->id;
    }
}
