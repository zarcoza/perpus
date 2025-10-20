@extends('layouts.app')

@section('title', 'Daftar Denda')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">📚 Daftar Denda Keterlambatan</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($fines->isEmpty())
        <p class="text-muted">Tidak ada denda saat ini 💸</p>
    @else
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Peminjam</th>
                    <th>Buku</th>
                    <th>Tanggal Kembali</th>
                    <th>Jumlah Denda</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($fines as $fine)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $fine->borrowing->user->name }}</td>
                    <td>{{ $fine->borrowing->book->title }}</td>
                    <td>{{ $fine->borrowing->return_date->format('d M Y') }}</td>
                    <td>Rp {{ number_format($fine->amount, 0, ',', '.') }}</td>
                    <td>
                        @if ($fine->is_paid)
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-danger">Belum Lunas</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $fines->links() }}
    @endif
</div>
@endsection
