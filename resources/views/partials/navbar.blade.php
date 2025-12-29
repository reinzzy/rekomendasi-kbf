<nav class="navbar fixed-top navbar-dark py-3"
     style="backdrop-filter: blur(10px); background: rgba(0,0,0,0.45);">
    <div class="container d-flex align-items-center justify-content-between">

        <a class="navbar-brand fw-bold" href="#">
            Rekomendasi Penginapan Solo
        </a>

        <div class="d-flex align-items-center gap-3">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('dashboard') }}"
                   class="nav-link text-white p-0">
                    Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-sm">
                        Logout
                    </button>
                </form>
            @endauth
        </div>

    </div>
</nav>
