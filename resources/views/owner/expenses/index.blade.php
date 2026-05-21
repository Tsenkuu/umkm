@extends('layouts.owner')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Pengeluaran</h2>
            <p class="text-muted mb-0">Catat semua biaya operasional harian agar laporan laba bersih tetap akurat.</p>
        </div>
        <a href="{{ route('owner.expenses.create') }}" class="btn btn-brand">Tambah Pengeluaran</a>
    </div>

    <div class="card surface-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Pengeluaran</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td>{{ $expense->tanggal_pengeluaran->format('d-m-Y') }}</td>
                                <td>{{ $expense->nama_pengeluaran }}</td>
                                <td>{{ $expense->kategori }}</td>
                                <td>Rp {{ number_format($expense->jumlah, 0, ',', '.') }}</td>
                                <td>{{ $expense->catatan ?: '-' }}</td>
                                <td class="d-flex gap-2">
                                    <a href="{{ route('owner.expenses.edit', $expense->id) }}" class="btn btn-sm btn-accent">Edit</a>
                                    <form action="{{ route('owner.expenses.delete', $expense->id) }}" method="POST" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data pengeluaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
