<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        return view('cashier.transaction', [
            'menus' => Menu::where('status', 'aktif')->orderBy('kategori')->orderBy('nama_menu')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cash_paid' => ['required', 'integer', 'min:0'],
            'cart' => ['required', 'array', 'min:1'],
            'cart.*.menu_id' => ['required', 'integer', 'exists:menus,id'],
            'cart.*.jumlah' => ['required', 'integer', 'min:1'],
        ], [
            'cart.required' => 'Pesanan tidak boleh kosong.',
        ]);

        $menuIds = collect($validated['cart'])->pluck('menu_id')->all();
        $menus = Menu::whereIn('id', $menuIds)->where('status', 'aktif')->get()->keyBy('id');

        $items = [];
        $totalHarga = 0;

        foreach ($validated['cart'] as $cartItem) {
            $menu = $menus->get($cartItem['menu_id']);

            if (! $menu) {
                throw ValidationException::withMessages([
                    'cart' => 'Ada menu yang tidak aktif atau tidak ditemukan.',
                ]);
            }

            $subtotal = $menu->harga * $cartItem['jumlah'];
            $totalHarga += $subtotal;

            $items[] = [
                'menu_id' => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'harga' => $menu->harga,
                'jumlah' => $cartItem['jumlah'],
                'subtotal' => $subtotal,
            ];
        }

        if ($validated['cash_paid'] < $totalHarga) {
            throw ValidationException::withMessages([
                'cash_paid' => 'Uang pembeli kurang dari total belanja.',
            ]);
        }

        $transaction = DB::transaction(function () use ($items, $totalHarga, $validated) {
            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'kode_transaksi' => 'TRX-'.now()->format('Ymd-His').'-'.random_int(100, 999),
                'tanggal_transaksi' => now(),
                'total_harga' => $totalHarga,
                'uang_pembeli' => $validated['cash_paid'],
                'kembalian' => $validated['cash_paid'] - $totalHarga,
            ]);

            foreach ($items as $item) {
                $transaction->items()->create($item);
            }

            return $transaction;
        });

        return redirect()
            ->route('cashier.receipt', $transaction->id)
            ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function receipt(int $id): View
    {
        $transaction = Transaction::with(['items', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('cashier.receipt', compact('transaction'));
    }

    public function history(): View
    {
        $transactions = Transaction::with('items')
            ->where('user_id', Auth::id())
            ->whereDate('tanggal_transaksi', now()->toDateString())
            ->latest('tanggal_transaksi')
            ->get();

        return view('cashier.history', [
            'transactions' => $transactions,
            'todaySales' => $transactions->sum('total_harga'),
        ]);
    }
}
