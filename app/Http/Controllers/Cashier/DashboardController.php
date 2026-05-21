<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayTransactions = Transaction::with('items')
            ->where('user_id', Auth::id())
            ->whereDate('tanggal_transaksi', now()->toDateString())
            ->latest('tanggal_transaksi')
            ->get();

        return view('cashier.dashboard', [
            'activeMenus' => Menu::where('status', 'aktif')->count(),
            'todaySales' => $todayTransactions->sum('total_harga'),
            'todayTransactionsCount' => $todayTransactions->count(),
            'recentTransactions' => $todayTransactions->take(5),
        ]);
    }
}
