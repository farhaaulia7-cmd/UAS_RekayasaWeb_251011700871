<nav class="navbar navbar-dark">
    <div class="container">
        <a href="{{ route('admin.dashboard') }}" class="navbar-brand fw-bold">Admin Pustaka Digital</a>
        <div class="nav-menu">
            <a href="{{ route('admin.dashboard') }}">Dasbor</a>
            <a href="{{ route('buku.index') }}">Data Buku</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Keluar</button>
            </form>
        </div>
    </div>
</nav>