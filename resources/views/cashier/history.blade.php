@extends('layouts.cashier')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Riwayat Transaksi Hari Ini</h2>
            <p class="text-muted mb-0">Total penjualan hari ini: <strong>Rp {{ number_format($todaySales, 0, ',', '.') }}</strong></p>
        </div>
        <a href="{{ route('cashier.transaction') }}" class="btn btn-brand">Tambah Transaksi</a>
    </div>

    <div class="card surface-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Waktu</th>
                            <th>Total</th>
                            <th>Uang Pembeli</th>
                            <th>Kembalian</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->kode_transaksi }}</td>
                                <td>{{ $transaction->tanggal_transaksi->format('d-m-Y H:i') }}</td>
                                <td>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($transaction->uang_pembeli, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('cashier.receipt', $transaction->id) }}" class="btn btn-sm btn-accent">Lihat Struk</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
