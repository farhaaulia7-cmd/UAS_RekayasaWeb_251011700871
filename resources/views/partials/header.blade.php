<nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm">
    <div class="container">
        <a href="{{ route('beranda') }}" class="navbar-brand fw-bold">
            Pustaka Digital
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="publicNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                <li class="nav-item">
                    <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'active fw-semibold' : '' }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('koleksi') }}" class="nav-link {{ request()->routeIs('koleksi*') ? 'active fw-semibold' : '' }}">Koleksi Buku</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('tentang') }}" class="nav-link {{ request()->routeIs('tentang') ? 'active fw-semibold' : '' }}">Tentang Kami</a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm fw-semibold text-success px-3 rounded-pill">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-semibold px-3 rounded-pill">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                        </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>
