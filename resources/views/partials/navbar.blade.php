<nav class="navbar fixed-top navbar-dark py-3 custom-navbar shadow-sm"
     style="backdrop-filter: blur(10px); background: rgba(0,0,0,0.45); border-bottom: 1px solid rgba(255,255,255,0.1);">
    <div class="container d-flex align-items-center justify-content-between">

        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
            Rekomendasi Penginapan Solo
        </a>

        <div class="d-flex align-items-center gap-4">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-4 rounded-pill">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('dashboard') }}"
                   class="nav-link text-white fw-medium transition-link">
                    Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-sm px-3 rounded-pill shadow-sm">
                        Logout
                    </button>
                </form>
            @endauth
        </div>

    </div>
</nav>
