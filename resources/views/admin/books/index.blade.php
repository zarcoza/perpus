@extends('layouts.app')

@section('title', 'Kelola Buku')
@section('page-title', '📚 Daftar Buku')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#5b3d2e]">📚 Daftar Buku</h1>
        <a href="{{ route('books.create') }}" class="bg-[#5b3d2e] text-white px-4 py-2 rounded-xl hover:bg-[#4a2e22] transition">
            ➕ Tambah Buku
        </a>
    </div>

    <div class="bg-[#f8f1ea] p-6 rounded-2xl shadow-md">
        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($books->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($books as $book)
                    <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
                        <img src="{{ $book->image ? asset('storage/'.$book->image) : asset('images/default-book.png') }}"
                             class="w-full h-48 object-cover" alt="{{ $book->title }}">
                        <div class="p-4">
                            <h3 class="text-xl font-semibold text-[#5b3d2e] mb-1">{{ $book->title }}</h3>
                            <p class="text-sm text-gray-600 mb-1">📖 {{ $book->author }}</p>
                            <p class="text-sm text-gray-600 mb-3">Kategori: {{ $book->category->name ?? '-' }}</p>

                            <div class="flex justify-between items-center">
                                <a href="{{ route('books.show', $book) }}" class="text-[#5b3d2e] hover:underline">
                                    Detail
                                </a>
                                <a href="{{ route('books.edit', $book) }}" class="text-yellow-600 hover:underline">
                                    Edit
                                </a>
                            </div>

                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                        class="text-red-600 text-sm hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $books->links() }}
            </div>
        @else
            <p class="text-center text-gray-600">Belum ada buku yang ditambahkan.</p>
        @endif
    </div>
</div>
@endsection
