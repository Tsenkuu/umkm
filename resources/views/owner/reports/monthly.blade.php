@extends('layouts.owner')

@section('content')
    <div class="card surface-card mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2 class="fw-bold mb-1">Laporan Bulanan</h2>
                    <p class="text-muted mb-0">Rekap omzet, pengeluaran, dan keuntungan bersih per bulan.</p>
                </div>
                <form method="GET" class="d-flex flex-wrap gap-2">
                    <select name="bulan" class="form-select">
                        @for ($bulan = 1; $bulan <= 12; $bulan++)
                            <option value="{{ $bulan }}" @selected($selectedMonth === $bulan)>{{ \Carbon\Carbon::createFromDate(null, $bulan, 1)->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                    <input type="number" name="tahun" value="{{ $selectedYear }}" class="form-control" min="2020" max="2100">
                    <button class="btn btn-brand" type="submit">Tampilkan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="alert alert-warning">Periode laporan: <strong>{{ $monthLabel }}</strong></div>

    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><p class="text-muted mb-2">Omzet Bulanan</p><h4 class="fw-bold text-brand-red">Rp {{ number_format($omzet, 0, ',', '.') }}</h4></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><p class="text-muted mb-2">Pengeluaran Bulanan</p><h4 class="fw-bold text-brand-red">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</h4></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><p class="text-muted mb-2">Keuntungan Bersih</p><h4 class="fw-bold text-brand-red">Rp {{ number_format($keuntungan, 0, ',', '.') }}</h4></div></div></div>
        <div class="col-md-3"><div class="card stat-card"><div class="card-body"><p class="text-muted mb-2">Jumlah Transaksi</p><h4 class="fw-bold text-brand-red">{{ $jumlahTransaksi }}</h4></div></div></div>
    </div>

    <div class="card surface-card mb-4">
        <div class="card-body">
            <h4 class="mb-3">Transaksi Bulan Ini</h4>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode</th>
                            <th>Kasir</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->tanggal_transaksi->format('d-m-Y H:i') }}</td>
                                <td>{{ $transaction->kode_transaksi }}</td>
                                <td>{{ $transaction->user->name }}</td>
                                <td>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada transaksi di periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card surface-card">
        <div class="card-body">
            <h4 class="mb-3">Pengeluaran Bulan Ini</h4>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Pengeluaran</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td>{{ $expense->tanggal_pengeluaran->format('d-m-Y') }}</td>
                                <td>{{ $expense->nama_pengeluaran }}</td>
                                <td>{{ $expense->kategori }}</td>
                                <td>Rp {{ number_format($expense->jumlah, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pengeluaran di periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
