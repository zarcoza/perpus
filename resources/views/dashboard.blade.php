@extends('layouts.app')

@section('title', 'Dasbor')
@section('page-title', 'Dasbor')

@section('content')
<div class="container mx-auto px-6 py-8">

    <h1 class="text-4xl font-bold text-[#5b3d2e] mb-8 flex items-center gap-2">
        <i class="fas fa-tachometer-alt text-[#5b3d2e]"></i> Dasbor
    </h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        {{-- ADMIN --}}
        @if(auth()->user()->role === 'admin')
            @php
                $cards = [
                    ['icon' => 'fa-book', 'title' => 'Total Buku', 'value' => $stats['total_books'] ?? 0, 'color' => 'from-[#d6bfa8] to-[#e8d6c1]'],
                    ['icon' => 'fa-tags', 'title' => 'Total Kategori', 'value' => $stats['total_categories'] ?? 0, 'color' => 'from-[#c7ad95] to-[#dcc2aa]'],
                    ['icon' => 'fa-users', 'title' => 'Total Anggota', 'value' => $stats['total_members'] ?? 0, 'color' => 'from-[#e0cbb6] to-[#f0dfca]'],
                    ['icon' => 'fa-exchange-alt', 'title' => 'Total Peminjaman', 'value' => $stats['total_borrowings'] ?? 0, 'color' => 'from-[#b8997d] to-[#d0b59a]'],
                ];
            @endphp

            @foreach($cards as $card)
                <div class="bg-gradient-to-br {{ $card['color'] }} rounded-2xl shadow-md p-6 hover:shadow-xl hover:scale-105 transition-transform duration-300">
                    <h5 class="text-lg font-semibold text-[#5b3d2e] mb-2 flex items-center">
                        <i class="fas {{ $card['icon'] }} mr-2"></i> {{ $card['title'] }}
                    </h5>
                    <p class="text-4xl font-bold text-[#5b3d2e]">{{ $card['value'] }}</p>
                </div>
            @endforeach
        @endif

        {{-- GURU --}}
        @if(auth()->user()->role === 'guru')
            <div class="col-span-1 md:col-span-2 bg-gradient-to-br from-[#d6bfa8] to-[#eadbc9] rounded-2xl shadow-md p-6 hover:shadow-xl hover:scale-105 transition">
                <h5 class="text-lg font-semibold text-[#5b3d2e] mb-2 flex items-center">
                    <i class="fas fa-book mr-2"></i> Total Buku Tersedia
                </h5>
                <p class="text-5xl font-bold text-[#5b3d2e]">{{ $stats['total_books'] ?? 0 }}</p>
            </div>

            <div class="col-span-1 md:col-span-2 bg-gradient-to-br from-[#c7ad95] to-[#e3cbb1] rounded-2xl shadow-md p-6 hover:shadow-xl hover:scale-105 transition">
                <h5 class="text-lg font-semibold text-[#5b3d2e] mb-2 flex items-center">
                    <i class="fas fa-history mr-2"></i> Total Peminjaman Siswa
                </h5>
                <p class="text-5xl font-bold text-[#5b3d2e]">{{ $stats['borrowings_by_students'] ?? 0 }}</p>
            </div>
        @endif

        {{-- SISWA --}}
        @if(auth()->user()->role === 'siswa')
            <div class="col-span-1 md:col-span-2 lg:col-span-4 bg-gradient-to-br from-[#e8d6c1] to-[#c7ad95] rounded-2xl shadow-md p-6 hover:shadow-xl hover:scale-105 transition">
                <h5 class="text-lg font-semibold text-[#5b3d2e] mb-3 flex items-center">
                    <i class="fas fa-user mr-2"></i> Peminjaman Saya
                </h5>
                <p class="text-5xl font-bold text-[#5b3d2e]">{{ $stats['my_borrowings'] ?? 0 }}</p>
                <a href="{{ route('my-borrowings') }}"
                   class="inline-block mt-5 bg-[#5b3d2e] text-white px-5 py-2 rounded-xl hover:bg-[#4c3226] transition">
                   <i class="fas fa-eye mr-1"></i> Lihat Detail
                </a>
            </div>
        @endif

    </div>

    {{-- Optional: Tambah statistik kecil di bawah --}}
    @if(auth()->user()->role === 'admin')
        <div class="mt-10 bg-white rounded-2xl p-6 shadow-sm">
            <h3 class="text-xl font-semibold text-[#5b3d2e] mb-3 flex items-center">
                <i class="fas fa-chart-bar mr-2"></i> Aktivitas Terbaru
            </h3>
            <p class="text-[#5b3d2e]/70">📘 Data statistik peminjaman, antrean, dan anggota terus diperbarui setiap hari.</p>
        </div>
    @endif

</div>
@endsection
