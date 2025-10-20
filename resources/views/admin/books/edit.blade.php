@extends('layouts.app')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="bg-[#f8f1ea] rounded-2xl shadow-md p-6">
        <h1 class="text-3xl font-bold text-[#5b3d2e] mb-6">📘 Edit Buku</h1>

        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.books.partials.form', ['book' => $book])

            <div class="flex justify-end mt-6">
                <button type="submit" class="bg-[#5b3d2e] text-white px-5 py-2 rounded-xl hover:bg-[#4c3226] transition">
                    Perbarui Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
