<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function daily(Request $request): View
    {
        $selectedDate = $request->input('tanggal', now()->toDateString());

        $transactions = Transaction::with('user')
            ->whereDate('tanggal_transaksi', $selectedDate)
            ->latest('tanggal_transaksi')
            ->get();

        $expenses = Expense::whereDate('tanggal_pengeluaran', $selectedDate)
            ->latest('tanggal_pengeluaran')
            ->get();

        $omzet = $transactions->sum('total_harga');
        $pengeluaran = $expenses->sum('jumlah');

        return view('owner.reports.daily', [
            'selectedDate' => $selectedDate,
            'transactions' => $transactions,
            'expenses' => $expenses,
            'omzet' => $omzet,
            'pengeluaran' => $pengeluaran,
            'keuntungan' => $omzet - $pengeluaran,
            'jumlahTransaksi' => $transactions->count(),
        ]);
    }

    public function monthly(Request $request): View
    {
        $selectedMonth = (int) $request->input('bulan', now()->month);
        $selectedYear = (int) $request->input('tahun', now()->year);

        $transactions = Transaction::with('user')
            ->whereYear('tanggal_transaksi', $selectedYear)
            ->whereMonth('tanggal_transaksi', $selectedMonth)
            ->latest('tanggal_transaksi')
            ->get();

        $expenses = Expense::whereYear('tanggal_pengeluaran', $selectedYear)
            ->whereMonth('tanggal_pengeluaran', $selectedMonth)
            ->latest('tanggal_pengeluaran')
            ->get();

        $omzet = $transactions->sum('total_harga');
        $pengeluaran = $expenses->sum('jumlah');

        return view('owner.reports.monthly', [
            'selectedMonth' => $selectedMonth,
            'selectedYear' => $selectedYear,
            'transactions' => $transactions,
            'expenses' => $expenses,
            'omzet' => $omzet,
            'pengeluaran' => $pengeluaran,
            'keuntungan' => $omzet - $pengeluaran,
            'jumlahTransaksi' => $transactions->count(),
            'monthLabel' => Carbon::createFromDate($selectedYear, $selectedMonth, 1)->translatedFormat('F Y'),
        ]);
    }
}
