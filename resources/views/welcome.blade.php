<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    @vite('resources/css/app.css') {{-- kalau pakai Laravel Breeze/Tailwind --}}
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f9fafb;
            margin: 0;
            padding: 0;
        }
        header {
            background: #4f46e5;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            text-align: center;
        }
        a.btn {
            display: inline-block;
            margin: 10px;
            padding: 12px 24px;
            background: #4f46e5;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.2s;
        }
        a.btn:hover {
            background: #4338ca;
        }
    </style>
</head>
<body>
    <header>
        <h1>📚 Selamat Datang di Perpustakaan Digital</h1>
        <p>Sistem manajemen perpustakaan dengan multi-role (Admin, Guru, Siswa)</p>
    </header>

    <div class="container">
        <h2>Akses Cepat</h2>
        <a href="{{ route('login') }}" class="btn">🔑 Login</a>
        <a href="{{ route('register') }}" class="btn">📝 Register</a>
    </div>

    <footer style="text-align:center; padding:20px; color:#555;">
        &copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.
    </footer>
</body>
</html>