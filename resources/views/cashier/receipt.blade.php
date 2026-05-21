@extends('layouts.cashier')

@section('content')
    <div class="no-print d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Struk Transaksi</h2>
            <p class="text-muted mb-0">Cetak struk untuk pelanggan atau simpan sebagai bukti transaksi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('cashier.transaction') }}" class="btn btn-accent">Transaksi Baru</a>
            <button onclick="window.print()" class="btn btn-brand">Cetak Struk</button>
        </div>
    </div>

    <div class="receipt-paper p-4">
        <div class="text-center border-bottom pb-3 mb-3">
            <h4 class="fw-bold mb-1">Crispy Fried Chicken</h4>
            <div class="small text-muted">Struk Pembayaran</div>
        </div>

        <div class="small mb-3">
            <div>Kode: {{ $transaction->kode_transaksi }}</div>
            <div>Tanggal: {{ $transaction->tanggal_transaksi->format('d-m-Y H:i:s') }}</div>
            <div>Kasir: {{ $transaction->user->name }}</div>
        </div>

        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaction->items as $item)
                    <tr>
                        <td>
                            <div>{{ $item->nama_menu }}</div>
                            <div class="small text-muted">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                        </td>
                        <td class="text-center">{{ $item->jumlah }}</td>
                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="border-top pt-3">
            <div class="d-flex justify-content-between mb-1">
                <span>Total Pembayaran</span>
                <strong>Rp {{ number_format($transaction->total_harga, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span>Uang Pembeli</span>
                <strong>Rp {{ number_format($transaction->uang_pembeli, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between">
                <span>Kembalian</span>
                <strong>Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>
@endsection
