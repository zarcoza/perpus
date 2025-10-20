@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">📘 Detail Buku</h3>

    <div class="card p-4 shadow-sm">
        <h4>{{ $book->title }}</h4>
        <p><strong>Penulis:</strong> {{ $book->author }}</p>
        <p><strong>Kategori:</strong> {{ $book->category->name }}</p>
        <p><strong>Deskripsi:</strong> {{ $book->description ?? 'Tidak ada deskripsi.' }}</p>
        <hr>
        <p><strong>Jumlah Stok:</strong> {{ $book->stock }}</p>
        <p><strong>Sisa Stok:</strong> {{ $book->remaining_stock }}</p>
        <p><strong>Jumlah Antrean:</strong> {{ $book->queues()->count() }}</p>
    </div>

    <a href="{{ route('admin.books.index') }}" class="btn btn-secondary mt-3">⬅ Kembali</a>
</div>
@endsection
