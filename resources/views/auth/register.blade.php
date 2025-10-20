@extends('layouts.app')

@section('title', 'Daftar Akun Baru')

@section('content')
<style>
    .register-wrapper {
        min-height: 100vh;
        background: linear-gradient(135deg, #d2b48c 0%, #8b5a2b 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .register-card {
        background: rgba(255, 255, 255, 0.97);
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        padding: 2.5rem 2rem;
        width: 100%;
        max-width: 460px;
        animation: fadeInUp 0.8s ease;
    }

    .register-card h3 {
        background: linear-gradient(135deg, #8b5a2b, #d2b48c);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 700;
        text-align: center;
        margin-bottom: 1.8rem;
    }

    .btn-gradient {
        background: linear-gradient(135deg, #a97449, #6f4e37);
        border: none;
        color: #fff;
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(111, 78, 55, 0.4);
        opacity: 0.95;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #c9b29b;
        transition: all 0.2s ease-in-out;
    }

    .form-control:focus {
        border-color: #8b5a2b;
        box-shadow: 0 0 0 0.15rem rgba(139, 90, 43, 0.2);
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(30px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .text-muted a {
        color: #6f4e37;
        text-decoration: none;
        font-weight: 500;
    }

    .text-muted a:hover {
        text-decoration: underline;
    }
</style>

<div class="register-wrapper">
    <div class="register-card">
        <h3>🤎 Daftar Akun Baru</h3>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">NIS / NIP</label>
                <input type="text" name="nis_nip" class="form-control @error('nis_nip') is-invalid @enderror"
                       value="{{ old('nis_nip') }}">
                @error('nis_nip')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                       value="{{ old('phone') }}">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="3">{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-gradient w-100 py-2 mt-2">Daftar Sekarang</button>

            <div class="text-center mt-3 text-muted">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </form>
    </div>
</div>
@endsection
