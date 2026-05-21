<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cashier\DashboardController as CashierDashboardController;
use App\Http\Controllers\Cashier\TransactionController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\ExpenseController;
use App\Http\Controllers\Owner\MenuController;
use App\Http\Controllers\Owner\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'owner'
            ? redirect()->route('owner.dashboard')
            : redirect()->route('cashier.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('kasir')->middleware(['auth', 'role:kasir'])->name('cashier.')->group(function () {
    Route::get('/dashboard', [CashierDashboardController::class, 'index'])->name('dashboard');
    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaction');
    Route::post('/transaksi/simpan', [TransactionController::class, 'store'])->name('transaction.store');
    Route::get('/struk/{id}', [TransactionController::class, 'receipt'])->name('receipt');
    Route::get('/riwayat', [TransactionController::class, 'history'])->name('history');
});

Route::prefix('owner')->middleware(['auth', 'role:owner'])->name('owner.')->group(function () {
    Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::get('/menu/create', [MenuController::class, 'create'])->name('menu.create');
    Route::post('/menu/store', [MenuController::class, 'store'])->name('menu.store');
    Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
    Route::post('/menu/{id}/update', [MenuController::class, 'update'])->name('menu.update');
    Route::post('/menu/{id}/delete', [MenuController::class, 'destroy'])->name('menu.delete');

    Route::get('/pengeluaran', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/pengeluaran/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/pengeluaran/store', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/pengeluaran/{id}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::post('/pengeluaran/{id}/update', [ExpenseController::class, 'update'])->name('expenses.update');
    Route::post('/pengeluaran/{id}/delete', [ExpenseController::class, 'destroy'])->name('expenses.delete');

    Route::get('/laporan/harian', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('/laporan/bulanan', [ReportController::class, 'monthly'])->name('reports.monthly');
});
