@extends('layouts.app')

@section('title', 'Tambah Member')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">➕ Tambah Member Baru</h3>

    <form action="{{ route('members.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" id="role" class="form-select" required>
                <option value="">-- Pilih Role --</option>
                <option value="guru">Guru</option>
                <option value="siswa">Siswa</option>
            </select>
        </div>

        <div class="mb-3" id="nisn-field" style="display:none;">
            <label class="form-label">NISN (Siswa)</label>
            <input type="text" name="nisn" class="form-control" value="{{ old('nisn') }}">
        </div>

        <div class="mb-3" id="nip-field" style="display:none;">
            <label class="form-label">NIP (Guru)</label>
            <input type="text" name="nip" class="form-control" value="{{ old('nip') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control">{{ old('address') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

<script>
document.getElementById('role').addEventListener('change', function () {
    document.getElementById('nisn-field').style.display = this.value === 'siswa' ? 'block' : 'none';
    document.getElementById('nip-field').style.display = this.value === 'guru' ? 'block' : 'none';
});
</script>
@endsection
