<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Admin Pilih Solo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>

    <aside class="admin-sidebar" id="sidebarAdmin">
        <div class="p-4 text-center border-bottom mb-2">
            <a href="/" class="text-decoration-none">
                <span class="fw-bold fs-5 text-dark">PILIH <span class="text-primary">SOLO</span></span>
            </a>
        </div>

        <nav class="nav-admin-custom mt-3">
            <div class="px-4 small text-muted text-uppercase fw-bold mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Menu Utama</div>

            <a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="/admin">
                <i class="bi bi-grid-1x2-fill me-3"></i> Dashboard
            </a>

            @if(auth()->user() && auth()->user()->hasRole('admin'))
                <div class="px-4 small text-muted text-uppercase fw-bold mt-4 mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Data Master</div>

                <a class="nav-link {{ request()->is('admin/penginapan*') ? 'active' : '' }}" href="/admin/penginapan">
                    <i class="bi bi-building-fill me-3"></i> Data Penginapan
                </a>

                <a class="nav-link {{ request()->is('admin/kriteria*') ? 'active' : '' }}" href="/admin/kriteria">
                    <i class="bi bi-ui-checks-grid me-3"></i> Kriteria KBF
                </a>

                <a class="nav-link {{ request()->is('admin/histori*') ? 'active' : '' }}" href="/admin/histori">
                    <i class="bi bi-clock-history me-3"></i> Histori Pengguna
                </a>
            @endif

            <div class="px-4 small text-muted text-uppercase fw-bold mt-4 mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Aksi</div>
            <a class="nav-link" href="/" target="_blank">
                <i class="bi bi-house-door-fill me-3"></i> Lihat Website
            </a>
        </nav>
    </aside>

    <main class="admin-main-content">
        <nav class="navbar topbar shadow-sm mb-4 px-3 py-2 bg-white rounded-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button class="btn btn-light d-lg-none me-3" id="mobileToggleAdmin">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <h6 class="mb-0 fw-bold">@yield('page_title', 'Panel Admin')</h6>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block border-end pe-3 me-1">
                    <p class="mb-0 small fw-bold">{{ auth()->user()->name }}</p>
                    <small class="text-muted" style="font-size: 10px;">Administrator</small>
                </div>

                <form action="{{ route('logout') }}" method="POST" id="logoutForm" class="m-0">
                    @csrf
                    <button type="button" onclick="confirmLogout(event)" class="btn btn-outline-danger btn-sm rounded-3 px-3 fw-bold">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </nav>

        <div class="container-fluid p-0 animate-fade-in">
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
