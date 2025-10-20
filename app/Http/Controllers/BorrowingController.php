<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    /**
     * Tampilkan daftar peminjaman (admin/guru bisa lihat semua, siswa hanya miliknya).
     */
    public function index()
    {
        $user = Auth::user();

        $borrowings = $user->isAdmin() || $user->isGuru()
            ? Borrowing::with(['user', 'book'])->latest()->paginate(15)
            : Borrowing::with('book')
                ->where('user_id', $user->id)
                ->latest()
                ->paginate(15);

        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Form tambah peminjaman baru.
     */
    public function create()
    {
        $books = Book::where('available_stock', '>', 0)->orderBy('title')->get();
        $users = User::orderBy('name')->get();

        return view('borrowings.create', compact('books', 'users'));
    }

    /**
     * Simpan data peminjaman baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'  => ['required', 'exists:books,id'],
            'user_id'  => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date', 'after:today'],
            'notes'    => ['nullable', 'string', 'max:255'],
        ]);

        $book = Book::findOrFail($validated['book_id']);

        if (!$book->isAvailable()) {
            return back()->withErrors(['book_id' => '❌ Buku tidak tersedia untuk dipinjam.']);
        }

        $userId = $validated['user_id'] ?? Auth::id();

        // Cek apakah user sudah meminjam buku yang sama & belum dikembalikan
        $alreadyBorrowed = Borrowing::where([
                ['user_id', $userId],
                ['book_id', $book->id],
                ['status', 'borrowed'],
            ])->exists();

        if ($alreadyBorrowed) {
            return back()->withErrors(['book_id' => '⚠️ Pengguna sudah meminjam buku ini dan belum mengembalikannya.']);
        }

        Borrowing::create([
            'user_id'     => $userId,
            'book_id'     => $book->id,
            'borrowed_at' => now(),
            'due_date'    => $validated['due_date'] ?? now()->addDays(7),
            'notes'       => $validated['notes'] ?? null,
            'status'      => 'borrowed',
        ]);

        $book->decrement('available_stock');

        return redirect()->route('borrowings.index')->with('success', '✅ Buku berhasil dipinjam!');
    }

    /**
     * Detail peminjaman.
     */
    public function show(Borrowing $borrowing)
    {
        $this->authorize('view', $borrowing);
        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Proses pengembalian buku.
     */
    public function return(Borrowing $borrowing)
    {
        $this->authorize('update', $borrowing);

        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.index')->with('info', 'ℹ️ Buku sudah dikembalikan sebelumnya.');
        }

        $borrowing->update([
            'returned_at' => now(),
            'status'      => 'returned',
        ]);

        $borrowing->book->increment('available_stock');

        return redirect()->route('borrowings.index')->with('success', '📚 Buku berhasil dikembalikan!');
    }

    /**
     * Hapus data peminjaman.
     */
    public function destroy(Borrowing $borrowing)
    {
        $this->authorize('delete', $borrowing);

        if ($borrowing->status === 'borrowed') {
            $borrowing->book->increment('available_stock');
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')->with('success', '🗑️ Data peminjaman berhasil dihapus.');
    }
}
