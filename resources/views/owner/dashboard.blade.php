@extends('layouts.owner')

@section('content')
    <div class="card hero-card p-4 mb-4">
        <h1 class="fw-bold mb-2">Dashboard Owner</h1>
        <p class="text-muted mb-0">Pantau omzet, pengeluaran, dan keuntungan bersih usaha Crispy Fried Chicken dalam satu tampilan ringkas.</p>
    </div>

    <div class="row g-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Omzet Hari Ini</p>
                    <h4 class="fw-bold text-brand-red">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Pengeluaran Hari Ini</p>
                    <h4 class="fw-bold text-brand-red">Rp {{ number_format($pengeluaranHariIni, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Keuntungan Bersih Hari Ini</p>
                    <h4 class="fw-bold text-brand-red">Rp {{ number_format($keuntunganHariIni, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Jumlah Transaksi Hari Ini</p>
                    <h4 class="fw-bold text-brand-red">{{ $jumlahTransaksiHariIni }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Omzet Bulan Ini</p>
                    <h4 class="fw-bold text-brand-red">Rp {{ number_format($omzetBulanIni, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Pengeluaran Bulan Ini</p>
                    <h4 class="fw-bold text-brand-red">Rp {{ number_format($pengeluaranBulanIni, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Keuntungan Bulan Ini</p>
                    <h4 class="fw-bold text-brand-red">Rp {{ number_format($keuntunganBulanIni, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Menu Aktif</p>
                    <h4 class="fw-bold text-brand-red">{{ $menuAktif }}</h4>
                </div>
            </div>
        </div>
    </div>
@endsection
