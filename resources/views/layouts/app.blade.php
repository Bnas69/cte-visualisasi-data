<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-mark">CTE</div>
                <div>
                    <div class="fw-bold">CTE Sales</div>
                    <div class="small text-white-50">Visualisasi Data</div>
                </div>
            </div>

            <nav class="sidebar-menu">
                <a href="{{ route('dashboard.index') }}" class="sidebar-link @if(request()->routeIs('dashboard.index')) active @endif">Dashboard</a>
                <a href="{{ route('sales.index') }}" class="sidebar-link @if(request()->routeIs('sales.index')) active @endif">Data Penjualan</a>
                <a href="{{ route('about.index') }}" class="sidebar-link @if(request()->routeIs('about.index')) active @endif">Tentang Project</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="sidebar-link sidebar-button">Logout</button>
                </form>
            </nav>
        </aside>

        <div class="main-area">
            <nav class="navbar navbar-expand-lg bg-white border-bottom topbar">
                <div class="container-fluid px-4">
                    <div>
                        <div class="fw-semibold">@yield('page_title', 'Dashboard')</div>
                        <div class="small text-muted">Grafik dan Visualisasi Data</div>
                    </div>
                    <div class="ms-auto text-end">
                        <div class="small text-muted">Login sebagai</div>
                        <div class="fw-semibold">{{ auth()->user()->name ?? 'User' }}</div>
                    </div>
                </div>
            </nav>

            <main class="content-area">
                @yield('content')
            </main>

            <footer class="footer-note">
                Kelompok: Mohammad Ardiansyah Rizki Dermawan dan Andi Pratama Kurniawan
            </footer>
        </div>
    </div>
</body>
</html>
