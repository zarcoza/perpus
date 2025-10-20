<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Book;

/**
 * App\Models\Borrowing
 *
 * @property int $id
 * @property int $user_id
 * @property int $book_id
 * @property \Illuminate\Support\Carbon $borrowed_at
 * @property \Illuminate\Support\Carbon $due_date
 * @property \Illuminate\Support\Carbon|null $returned_at
 * @property string $status
 * @property string|null $notes
 */
class Borrowing extends Model
{
    use HasFactory;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'user_id',
        'book_id',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
        'notes',
    ];

    /**
     * Cast attributes to date types.
     */
    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_date' => 'datetime',
        'returned_at' => 'datetime',
    ];

    /**
     * Relationship: Borrowing belongs to User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship: Borrowing belongs to Book.
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Check if the borrowing is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status === 'borrowed' && Carbon::now()->gt($this->due_date);
    }

    /**
     * Model boot method to handle stock updates and defaults.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function (Borrowing $borrowing) {
            $borrowing->borrowed_at ??= now();
            $borrowing->due_date ??= now()->addDays(7);
        });

        static::created(function (Borrowing $borrowing) {
            $borrowing->book?->decrement('available_stock');
        });

        static::updated(function (Borrowing $borrowing) {
            if ($borrowing->wasChanged('status') && $borrowing->status === 'returned') {
                $borrowing->book?->increment('available_stock');
            }
        });
    }
}
