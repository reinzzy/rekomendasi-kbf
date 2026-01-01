<!DOCTYPE html>
<html lang="id">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin KBF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background: #212529; color: white; position: fixed; width: 250px; }
        .main-content { margin-left: 250px; padding: 20px; }
        .nav-link { color: rgba(255,255,255,0.8); margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { color: white; background: rgba(255,255,255,0.1); border-radius: 5px; }
    </style>
</head>
<body>
    <div class="sidebar p-3 shadow">
        <h4 class="text-center py-3 border-bottom text-primary fw-bold">Panel Admin</h4>
        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin') ? 'active bg-primary' : '' }}" href="/admin">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            @if(auth()->user() && auth()->user()->hasRole('admin'))
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/penginapan*') ? 'active bg-primary' : '' }}" href="/admin/penginapan">
                    <i class="bi bi-building me-2"></i> Data Penginapan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/kriteria*') ? 'active bg-primary' : '' }}" href="/admin/kriteria">
                    <i class="bi bi-list-check me-2"></i> Kriteria
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('admin/histori*') ? 'active bg-primary' : '' }}" href="/admin/histori">
                    <i class="bi bi-clock-history me-2"></i> Histori Pengguna
                </a>
            </li>
            @endif
        </ul>
    </div>

    <div class="main-content">
        <nav class="navbar navbar-white bg-white rounded shadow-sm mb-4 p-3 d-flex justify-content-between">
            <span class="fw-bold">@yield('page_title')</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" onclick="confirmLogout(event)" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </nav>
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
