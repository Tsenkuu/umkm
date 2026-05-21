<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(): View
    {
        return view('owner.expenses.index', [
            'expenses' => Expense::latest('tanggal_pengeluaran')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('owner.expenses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_pengeluaran' => ['required', 'date'],
            'nama_pengeluaran' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ]);

        Expense::create($validated);

        return redirect()->route('owner.expenses.index')->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        return view('owner.expenses.edit', [
            'expense' => Expense::findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $expense = Expense::findOrFail($id);

        $validated = $request->validate([
            'tanggal_pengeluaran' => ['required', 'date'],
            'nama_pengeluaran' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string'],
        ]);

        $expense->update($validated);

        return redirect()->route('owner.expenses.index')->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Expense::findOrFail($id)->delete();

        return redirect()->route('owner.expenses.index')->with('success', 'Pengeluaran berhasil dihapus.');
    }
}
