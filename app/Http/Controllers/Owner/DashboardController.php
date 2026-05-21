<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Menu;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $now = Carbon::now();

        $omzetHariIni = Transaction::whereDate('tanggal_transaksi', $today)->sum('total_harga');
        $pengeluaranHariIni = Expense::whereDate('tanggal_pengeluaran', $today)->sum('jumlah');
        $jumlahTransaksiHariIni = Transaction::whereDate('tanggal_transaksi', $today)->count();

        $omzetBulanIni = Transaction::whereYear('tanggal_transaksi', $now->year)
            ->whereMonth('tanggal_transaksi', $now->month)
            ->sum('total_harga');

        $pengeluaranBulanIni = Expense::whereYear('tanggal_pengeluaran', $now->year)
            ->whereMonth('tanggal_pengeluaran', $now->month)
            ->sum('jumlah');

        return view('owner.dashboard', [
            'omzetHariIni' => $omzetHariIni,
            'pengeluaranHariIni' => $pengeluaranHariIni,
            'keuntunganHariIni' => $omzetHariIni - $pengeluaranHariIni,
            'omzetBulanIni' => $omzetBulanIni,
            'pengeluaranBulanIni' => $pengeluaranBulanIni,
            'keuntunganBulanIni' => $omzetBulanIni - $pengeluaranBulanIni,
            'jumlahTransaksiHariIni' => $jumlahTransaksiHariIni,
            'menuAktif' => Menu::where('status', 'aktif')->count(),
        ]);
    }
}
