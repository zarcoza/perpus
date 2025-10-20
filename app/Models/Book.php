<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Borrowing;
use App\Models\Queue;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category_id',
        'description',
        'stock',
        'available_stock',
        'publisher',
        'publication_year',
        'image',
    ];

    protected $casts = [
        'publication_year' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** Buku milik satu kategori */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /** Buku bisa dipinjam berkali-kali */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /** Buku bisa memiliki antrean */
    public function queues()
    {
        return $this->hasMany(Queue::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors & Helpers
    |--------------------------------------------------------------------------
    */

    /** Mengecek apakah stok buku masih tersedia */
    public function isAvailable(): bool
    {
        return $this->available_stock > 0;
    }

    /** Hitung jumlah antrean untuk buku ini */
    public function queueCount(): int
    {
        return $this->queues()->where('status', 'menunggu')->count();
    }

    /** Dapatkan URL cover image (fallback jika tidak ada gambar) */
    public function getImageUrlAttribute(): string
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::url($this->image);
        }
        return asset('images/default-book.png'); // bisa kamu ganti dengan gambar default kamu
    }

    /** Update jumlah stok tersedia */
    public function updateAvailableStock(): void
    {
        $borrowedCount = $this->borrowings()->where('status', 'dipinjam')->count();
        $this->available_stock = max($this->stock - $borrowedCount, 0);
        $this->save();
    }
}
