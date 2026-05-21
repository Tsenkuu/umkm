@extends('layouts.owner')

@section('content')
    <div class="card surface-card">
        <div class="card-body p-4">
            <h2 class="fw-bold mb-4">Edit Pengeluaran</h2>
            <form action="{{ route('owner.expenses.update', $expense->id) }}" method="POST">
                @csrf
                @include('owner.expenses._form')
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-brand">Update Pengeluaran</button>
                    <a href="{{ route('owner.expenses.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection
