<nav class="navbar fixed-top navbar-expand-lg navbar-dark py-3 custom-navbar main-nav-glass" id="mainNav">
    <div class="container">
        <a class="navbar-brand fw-extrabold ls-1" href="{{ url('/') }}">
            PILIH <span class="hero-italic text-primary">SOLO</span>
        </a>

        <div class="d-flex align-items-center gap-2 gap-md-4">

            <a href="{{ route('rekomendasi.index') }}" class="nav-link-premium {{ Request::is('rekomendasi') ? 'active' : '' }} fw-bold">
                <i class="bi bi-search me-1"></i> Cari Penginapan
            </a>

            <a href="{{ route('penginapan.publik') }}" class="nav-link-premium {{ Request::routeIs('penginapan.publik') ? 'active' : '' }} fw-bold">
                <i class="bi bi-building me-1"></i> Data Penginapan
            </a>

            @auth
                <div class="d-none d-md-flex align-items-center">
                    <a href="{{ route('dashboard') }}" class="nav-link-premium {{ Request::is('dashboard') ? 'active' : '' }}">Dashboard</a>
                </div>

                <div class="vr bg-white opacity-25 d-none d-md-block mx-2" style="height: 20px;"></div>

                <form id="logoutForm" method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="button" onclick="confirmLogout(event)" class="btn btn-logout-premium shadow-sm">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>
