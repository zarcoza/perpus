@extends('layouts.app')

@section('title', 'Edit Member')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">✏️ Edit Member</h3>

    <form action="{{ route('members.update', $member->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name', $member->name) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="{{ old('email', $member->email) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" id="role" class="form-select" required>
                <option value="guru" {{ $member->role === 'guru' ? 'selected' : '' }}>Guru</option>
                <option value="siswa" {{ $member->role === 'siswa' ? 'selected' : '' }}>Siswa</option>
            </select>
        </div>

        <div class="mb-3" id="nisn-field" style="{{ $member->role === 'siswa' ? '' : 'display:none;' }}">
            <label class="form-label">NISN (Siswa)</label>
            <input type="text" name="nisn" class="form-control" value="{{ old('nisn', $member->nisn) }}">
        </div>

        <div class="mb-3" id="nip-field" style="{{ $member->role === 'guru' ? '' : 'display:none;' }}">
            <label class="form-label">NIP (Guru)</label>
            <input type="text" name="nip" class="form-control" value="{{ old('nip', $member->nip) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $member->phone) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control">{{ old('address', $member->address) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Password Baru (Opsional)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan Perubahan</button>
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
