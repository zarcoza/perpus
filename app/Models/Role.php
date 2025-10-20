<?php

namespace App\Enums;

enum Role: string
{
    case ADMIN = 'admin';
    case GURU = 'guru';
    case SISWA = 'siswa';

    /**
     * Get label untuk tampilan
     */
    public function label(): string
    {
        return match($this) {
            self::ADMIN => 'Administrator',
            self::GURU => 'Guru',
            self::SISWA => 'Siswa',
        };
    }

    /**
     * Get daftar semua role
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Check apakah role adalah admin
     */
    public function isAdmin(): bool
    {
        return $this === self::ADMIN;
    }

    /**
     * Check apakah role adalah guru
     */
    public function isGuru(): bool
    {
        return $this === self::GURU;
    }

    /**
     * Check apakah role adalah siswa
     */
    public function isSiswa(): bool
    {
        return $this === self::SISWA;
    }
}