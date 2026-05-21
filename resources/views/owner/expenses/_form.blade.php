<div class="row g-4">
    <div class="col-md-6">
        <label class="form-label">Tanggal Pengeluaran</label>
        <input type="date" name="tanggal_pengeluaran" value="{{ old('tanggal_pengeluaran', isset($expense) ? $expense->tanggal_pengeluaran->format('Y-m-d') : '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Kategori Pengeluaran</label>
        <input type="text" name="kategori" value="{{ old('kategori', $expense->kategori ?? '') }}" class="form-control" placeholder="Contoh: Bahan Baku" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nama Pengeluaran</label>
        <input type="text" name="nama_pengeluaran" value="{{ old('nama_pengeluaran', $expense->nama_pengeluaran ?? '') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Jumlah Pengeluaran</label>
        <input type="number" min="0" name="jumlah" value="{{ old('jumlah', $expense->jumlah ?? '') }}" class="form-control" required>
    </div>
    <div class="col-12">
        <label class="form-label">Catatan (Opsional)</label>
        <textarea name="catatan" class="form-control" rows="4">{{ old('catatan', $expense->catatan ?? '') }}</textarea>
    </div>
</div>
