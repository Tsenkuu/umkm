@extends('layouts.auth')

@section('content')
    <section class="login-panel d-flex align-items-center">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">
                    <div class="card login-card">
                        <div class="card-body p-4 p-lg-5">
                            <div class="text-center mb-4">
                                <span class="badge text-bg-warning mb-3">Sistem Kasir & Keuangan UMKM</span>
                                <h2 class="fw-bold text-brand-red mb-2">Crispy Fried Chicken</h2>
                                <p class="text-muted mb-0">Login sebagai owner atau kasir untuk mulai bekerja.</p>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('login.submit') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control form-control-lg" required>
                                </div>
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                                    <label class="form-check-label" for="remember">Ingat saya</label>
                                </div>
                                <button type="submit" class="btn btn-brand btn-lg w-100">Masuk</button>
                            </form>

                            <div class="mt-4 p-3 rounded-4 bg-light">
                                <div class="fw-semibold mb-2">Akun demo:</div>
                                <div class="small">Owner: owner@crispychicken.com / password</div>
                                <div class="small">Kasir: kasir@crispychicken.com / password</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
