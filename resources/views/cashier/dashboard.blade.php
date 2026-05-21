@extends('layouts.cashier')

@section('content')
    <div class="card hero-card p-4 mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge text-bg-warning mb-3">Dashboard Kasir</span>
                <h1 class="fw-bold">Operasional kasir yang cepat untuk jam sibuk.</h1>
                <p class="text-muted mb-0">Pantau penjualan hari ini, jumlah transaksi, dan lanjutkan transaksi baru dengan satu klik.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('cashier.transaction') }}" class="btn btn-brand btn-lg">Mulai Transaksi</a>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Menu Aktif</p>
                    <h3 class="fw-bold text-brand-red">{{ $activeMenus }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Penjualan Hari Ini</p>
                    <h3 class="fw-bold text-brand-red">Rp {{ number_format($todaySales, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Jumlah Transaksi Hari Ini</p>
                    <h3 class="fw-bold text-brand-red">{{ $todayTransactionsCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card surface-card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Transaksi Terakhir Hari Ini</h4>
                <a href="{{ route('cashier.history') }}" class="btn btn-accent">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Jam</th>
                            <th>Total</th>
                            <th>Item</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTransactions as $transaction)
                            <tr>
                                <td>{{ $transaction->kode_transaksi }}</td>
                                <td>{{ $transaction->tanggal_transaksi->format('H:i') }}</td>
                                <td>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                                <td>{{ $transaction->items->sum('jumlah') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
