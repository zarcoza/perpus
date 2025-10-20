<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Library System')</title>

    {{-- Tailwind + Flowbite --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@themesberg/flowbite@1.2.0/dist/flowbite.bundle.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8ede3, #d0a372, #8c5b3e);
            min-height: 100vh;
        }
        .sidebar {
            background: linear-gradient(180deg, #7a5230, #5a3b21, #3c2415);
        }
        .sidebar a.active {
            background: linear-gradient(90deg, #d7a56b, #a47148);
        }
        .sidebar a:hover {
            background-color: rgba(255,255,255,0.1);
        }
        .topbar {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(12px);
        }
        .card {
            background: rgba(255,255,255,0.96);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
    </style>
</head>

<body class="text-[#2b1b0e]">

{{-- ===== AUTH LAYOUT ===== --}}
@if (request()->is('login') || request()->is('register'))
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#f3dec1] via-[#d7b68a] to-[#8b5e3c] p-6">
    <div class="bg-white rounded-2xl shadow-lg w-full max-w-md p-8 text-center">
        @yield('content')
    </div>
</div>

{{-- ===== DASHBOARD LAYOUT ===== --}}
@else
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    @auth
    <aside class="sidebar w-64 hidden md:flex flex-col text-white p-5">
        <div class="flex items-center mb-10">
            <i class="fa-solid fa-book-open-reader text-3xl mr-3"></i>
            <h1 class="font-bold text-xl">Library System</h1>
        </div>

        <nav class="flex-1 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                🏠 Dashboard
            </a>

            {{-- Menu untuk semua pengguna --}}
            <a href="{{ route('books.index') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('books.*') ? 'active' : '' }}">
                📚 Kelola Buku
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('members.index') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('members.*') ? 'active' : '' }}">
                    👥 Kelola Member
                </a>
                <a href="{{ route('categories.index') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    🏷 Kategori
                </a>
                <a href="{{ route('fines.index') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('fines.*') ? 'active' : '' }}">
                    💸 Denda
                </a>
                <a href="{{ route('queues.index') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('queues.*') ? 'active' : '' }}">
                    🕒 Antrean
                </a>
                <a href="{{ route('users.index') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    🧩 Kelola User
                </a>
            @else
                {{-- Untuk member biasa --}}
                <a href="{{ route('my-borrowings') }}" class="block px-4 py-3 rounded-lg {{ request()->routeIs('my-borrowings') ? 'active' : '' }}">
                    ⏳ Peminjaman Saya
                </a>
            @endif
        </nav>
    </aside>
    @endauth

    {{-- Main content --}}
    <div class="flex-1 flex flex-col p-6">
        @auth
        {{-- Topbar --}}
        <header class="topbar flex justify-between items-center mb-6 p-4 rounded-xl shadow-sm">
            <h2 class="text-lg font-semibold">@yield('page-title', 'Dashboard')</h2>
            <div class="relative">
                <button id="dropdownUserAvatarButton" data-dropdown-toggle="dropdownAvatar"
                        class="flex items-center text-sm font-medium text-gray-700 hover:text-gray-900">
                    <i class="fa-solid fa-user mr-2"></i> {{ auth()->user()->name }}
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div id="dropdownAvatar" class="z-10 hidden bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                    <ul class="py-2 text-sm text-gray-700">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">
                                    <i class="fa-solid fa-right-from-bracket mr-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        @endauth

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-100" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-100" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Main page content --}}
        <main class="card rounded-2xl p-6">
            @yield('content')
        </main>
    </div>
</div>
@endif

{{-- Scripts --}}
@yield('scripts')
</body>
</html>