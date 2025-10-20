@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku Baru')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="bg-[#f8f1ea] rounded-2xl shadow-md p-6">
        <h1 class="text-3xl font-bold text-[#5b3d2e] mb-6">📗 Tambah Buku Baru</h1>

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.books.partials.form', ['book' => null])

            <div class="flex justify-end mt-6">
                <button type="submit" class="bg-[#5b3d2e] text-white px-5 py-2 rounded-xl hover:bg-[#4c3226] transition">
                    Simpan Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
