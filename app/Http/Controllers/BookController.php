<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    /**
     * 📚 Tampilkan daftar buku
     */
    public function index()
    {
        $books = Book::with('category')->latest()->paginate(12);
        return view('admin.books.index', compact('books'));
    }

    /**
     * ➕ Form tambah buku
     */
    public function create()
    {
        $this->authorize('create', Book::class);

        $categories = Category::orderBy('name')->get();
        return view('admin.books.create', compact('categories'));
    }

    /**
     * 💾 Simpan buku baru
     */
    public function store(Request $request)
    {
        $this->authorize('create', Book::class);

        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'author'            => 'required|string|max:255',
            'isbn'              => 'required|string|unique:books,isbn',
            'category_id'       => 'required|exists:categories,id',
            'description'       => 'nullable|string',
            'stock'             => 'required|integer|min:0',
            'publisher'         => 'nullable|string|max:255',
            'publication_year'  => 'nullable|integer|min:1800|max:' . date('Y'),
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['available_stock'] = $validated['stock'];

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        Book::create($validated);

        return redirect()->route('books.index')->with('success', '📗 Buku baru berhasil ditambahkan!');
    }

    /**
     * 🔍 Detail buku
     */
    public function show(Book $book)
    {
        $book->load('category');
        return view('admin.books.detail', compact('book'));
    }

    /**
     * ✏️ Form edit buku
     */
    public function edit(Book $book)
    {
        $this->authorize('update', $book);

        $categories = Category::orderBy('name')->get();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    /**
     * 🔄 Update buku
     */
    public function update(Request $request, Book $book)
    {
        $this->authorize('update', $book);

        $validated = $request->validate([
            'title'             => 'required|string|max:255',
            'author'            => 'required|string|max:255',
            'isbn'              => 'required|string|unique:books,isbn,' . $book->id,
            'category_id'       => 'required|exists:categories,id',
            'description'       => 'nullable|string',
            'stock'             => 'required|integer|min:0',
            'publisher'         => 'nullable|string|max:255',
            'publication_year'  => 'nullable|integer|min:1800|max:' . date('Y'),
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $stockDiff = $validated['stock'] - $book->stock;
        $validated['available_stock'] = max(0, $book->available_stock + $stockDiff);

        if ($request->hasFile('image')) {
            if ($book->image && Storage::disk('public')->exists($book->image)) {
                Storage::disk('public')->delete($book->image);
            }
            $validated['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', '📘 Data buku berhasil diperbarui!');
    }

    /**
     * 🗑️ Hapus buku
     */
    public function destroy(Book $book)
    {
        $this->authorize('delete', $book);

        if ($book->image && Storage::disk('public')->exists($book->image)) {
            Storage::disk('public')->delete($book->image);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', '📕 Buku berhasil dihapus!');
    }
}
