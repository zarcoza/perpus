<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | {{ config('app.name', 'Perpustakaan') }}</title>

    <style>
        /* ===== Reset dasar ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #d7b59d, #b68c6f, #8c5f4a);
            color: #5b4636;
        }

        /* ===== Container ===== */
        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            color: #4b3a2f;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .login-container h2 {
            font-size: 1.9rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #4b2e18;
        }

        .login-container p {
            font-size: 0.9rem;
            color: #6e5849;
            margin-bottom: 1.8rem;
        }

        /* ===== Input ===== */
        .form-group {
            margin-bottom: 1rem;
            text-align: left;
        }

        label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
            color: #4b3a2f;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #b68c6f;
            border-radius: 8px;
            outline: none;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.6);
            color: #4b3a2f;
            transition: 0.3s;
        }

        input::placeholder {
            color: #9c7c65;
        }

        input:focus {
            border-color: #8c5f4a;
            background: rgba(255, 255, 255, 0.8);
        }

        /* ===== Checkbox ===== */
        .remember {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
            margin: 10px 0 20px;
        }

        /* ===== Tombol ===== */
        .btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #b68c6f, #8c5f4a);
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn:hover {
            background: linear-gradient(90deg, #a2775f, #744b3b);
        }

        /* ===== Error message ===== */
        .error {
            color: #b33a3a;
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        /* ===== Link tambahan ===== */
        .extra {
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        .extra a {
            color: #8c5f4a;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .extra a:hover {
            color: #a97253;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Masuk ke Akun</h2>
        <p>Selamat datang kembali di sistem perpustakaan</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email kamu">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required placeholder="Masukkan password">
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="remember">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="btn">Login</button>

            <div class="extra">
                <p>Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a></p>
            </div>
        </form>
    </div>
</body>
</html>
