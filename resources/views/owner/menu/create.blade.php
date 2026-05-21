@extends('layouts.owner')

@section('content')
    <div class="card surface-card">
        <div class="card-body p-4">
            <h2 class="fw-bold mb-4">Tambah Menu Baru</h2>
            <form action="{{ route('owner.menu.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('owner.menu._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-brand">Simpan Menu</button>
                    <a href="{{ route('owner.menu.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection
