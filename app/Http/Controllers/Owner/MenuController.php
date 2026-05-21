<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        return view('owner.menu.index', [
            'menus' => Menu::latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('owner.menu.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['gambar'] = $this->uploadImage($request);

        Menu::create($validated);

        return redirect()->route('owner.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        return view('owner.menu.edit', [
            'menu' => Menu::findOrFail($id),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'nama_menu' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $this->deleteImage($menu->gambar);
            $validated['gambar'] = $this->uploadImage($request);
        }

        $menu->update($validated);

        return redirect()->route('owner.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $menu = Menu::findOrFail($id);
        $this->deleteImage($menu->gambar);
        $menu->delete();

        return redirect()->route('owner.menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    protected function uploadImage(Request $request): ?string
    {
        if (! $request->hasFile('gambar')) {
            return null;
        }

        $directory = public_path('uploads/menus');
        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $file = $request->file('gambar');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move($directory, $filename);

        return 'uploads/menus/'.$filename;
    }

    protected function deleteImage(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
