@extends('layouts.owner')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Menu</h2>
            <p class="text-muted mb-0">Kelola menu makanan dan minuman yang tampil pada dashboard kasir.</p>
        </div>
        <a href="{{ route('owner.menu.create') }}" class="btn btn-brand">Tambah Menu</a>
    </div>

    <div class="card surface-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menus as $menu)
                            <tr>
                                <td>
                                    @if ($menu->gambar)
                                        <img src="{{ asset($menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="rounded-3" style="width: 72px; height: 72px; object-fit: cover;">
                                    @else
                                        <div class="rounded-3 text-white d-flex align-items-center justify-content-center bg-brand-red" style="width: 72px; height: 72px;">
                                            {{ strtoupper(substr($menu->kategori, 0, 2)) }}
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $menu->nama_menu }}</td>
                                <td>{{ $menu->kategori }}</td>
                                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $menu->status === 'aktif' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($menu->status) }}</span>
                                </td>
                                <td class="d-flex gap-2">
                                    <a href="{{ route('owner.menu.edit', $menu->id) }}" class="btn btn-sm btn-accent">Edit</a>
                                    <form action="{{ route('owner.menu.delete', $menu->id) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data menu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
