<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Owner' }} | Crispy Fried Chicken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-lg-2 col-md-3 sidebar p-4 text-white">
                <h4 class="fw-bold mb-4">Crispy Chicken</h4>
                <div class="small text-warning mb-4">{{ auth()->user()->name }} (Owner)</div>
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}" href="{{ route('owner.dashboard') }}">Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('owner.menu.*') ? 'active' : '' }}" href="{{ route('owner.menu.index') }}">Manajemen Menu</a>
                    <a class="nav-link {{ request()->routeIs('owner.expenses.*') ? 'active' : '' }}" href="{{ route('owner.expenses.index') }}">Pengeluaran</a>
                    <a class="nav-link {{ request()->routeIs('owner.reports.daily') ? 'active' : '' }}" href="{{ route('owner.reports.daily') }}">Laporan Harian</a>
                    <a class="nav-link {{ request()->routeIs('owner.reports.monthly') ? 'active' : '' }}" href="{{ route('owner.reports.monthly') }}">Laporan Bulanan</a>
                </nav>
                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-warning w-100">Logout</button>
                </form>
            </aside>

            <main class="col-lg-10 col-md-9 p-4 p-lg-5">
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

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
