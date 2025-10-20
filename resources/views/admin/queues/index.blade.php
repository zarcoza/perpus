@extends('layouts.app')

@section('title', 'Daftar Antrean Buku')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">⏳ Daftar Antrean Buku</h3>

    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Peminjam</th>
                <th>Buku</th>
                <th>Tanggal Antre</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($queues as $queue)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $queue->user->name }}</td>
                <td>{{ $queue->book->title }}</td>
                <td>{{ $queue->created_at->format('d M Y') }}</td>
                <td>
                    @if ($queue->is_done)
                        <span class="badge bg-success">Selesai</span>
                    @else
                        <span class="badge bg-warning text-dark">Menunggu</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted">Belum ada antrean 📚</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $queues->links() }}
</div>
@endsection
