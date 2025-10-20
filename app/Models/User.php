<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Borrowing;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Definisi role (biar gak typo string)
    public const ROLE_ADMIN = 'admin';
    public const ROLE_GURU  = 'guru';
    public const ROLE_SISWA = 'siswa';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'nip',        // untuk guru
        'nisn',       // untuk siswa
        'phone',
        'address',
    ];

    /**
     * The attributes that should be hidden for arrays/JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * Relationship: User has many Borrowings.
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Role helpers.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isGuru(): bool
    {
        return $this->role === self::ROLE_GURU;
    }

    public function isSiswa(): bool
    {
        return $this->role === self::ROLE_SISWA;
    }

    /**
     * Scope query by role.
     */
    public function scopeAdmin($query)
    {
        return $query->where('role', self::ROLE_ADMIN);
    }

    public function scopeGuru($query)
    {
        return $query->where('role', self::ROLE_GURU);
    }

    public function scopeSiswa($query)
    {
        return $query->where('role', self::ROLE_SISWA);
    }

    /**
     * Boot method to set default role if not provided.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            if (empty($user->role)) {
                $user->role = self::ROLE_SISWA;
            }
        });
    }
}
