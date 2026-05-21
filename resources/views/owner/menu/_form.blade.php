<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label">Nama Menu</label>
        <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori', $menu->kategori ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Harga</label>
        <input type="number" min="0" name="harga" value="{{ old('harga', $menu->harga ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" required>
            <option value="aktif" @selected(old('status', $menu->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $menu->status ?? '') === 'nonaktif')>Nonaktif</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Gambar Menu (Opsional)</label>
        <input type="file" name="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
        @if (!empty($menu?->gambar))
            <img src="{{ asset($menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="img-fluid rounded-4 mt-3" style="max-height: 220px;">
        @endif
    </div>
</div>
