<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Pustaka Digital')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background-color: #f4f7f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .admin-wrapper {
            display: flex;
            flex: 1;
        }
        .sidebar {
            width: 250px;
            background-color: #14532d;
            color: #ffffff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.82);
            padding: 10px 16px;
            border-radius: 8px;
            margin: 3px 12px;
            font-size: 0.93rem;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.16);
            color: #ffffff;
            font-weight: 600;
        }
        .main-panel {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 24px;
        }
        .btn-success {
            background-color: #166534;
            border-color: #166534;
        }
        .btn-success:hover {
            background-color: #14532d;
            border-color: #14532d;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar Desktop -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-white bg-opacity-25" style="width: 36px; height: 36px;">
                        <i class="bi bi-book-half"></i>
                    </span>
                    <div>
                        <div class="fw-bold lh-sm">Pustaka Digital</div>
                        <small class="opacity-75" style="font-size: 0.72rem;">SI UNPAM &bull; Admin</small>
                    </div>
                </a>
            </div>

            <div class="py-3 flex-grow-1">
                <div class="px-4 pb-1 text-uppercase opacity-50" style="font-size: 0.7rem; letter-spacing: 0.08em;">Menu Utama</div>
                <nav class="nav flex-column">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a href="{{ route('buku.index') }}" class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-text"></i> Data Buku
                    </a>
                    <a href="{{ route('beranda') }}" class="nav-link" target="_blank">
                        <i class="bi bi-globe"></i> Lihat Website
                    </a>
                </nav>
            </div>

            <div class="p-3 border-top border-white border-opacity-10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-2">
                        <i class="bi bi-box-arrow-left me-1"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Offcanvas Sidebar Mobile -->
        <div class="offcanvas offcanvas-start text-white" tabindex="-1" id="mobileSidebar" style="background-color: #14532d; width: 260px;">
            <div class="offcanvas-header border-bottom border-white border-opacity-10">
                <h5 class="offcanvas-title fw-bold"><i class="bi bi-book-half me-2"></i>Pustaka Digital</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column p-3">
                <nav class="nav flex-column gap-1 flex-grow-1">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white rounded-2 {{ request()->routeIs('admin.dashboard') ? 'bg-white bg-opacity-25 fw-semibold' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="{{ route('buku.index') }}" class="nav-link text-white rounded-2 {{ request()->routeIs('buku.*') ? 'bg-white bg-opacity-25 fw-semibold' : '' }}">
                        <i class="bi bi-journal-text me-2"></i> Data Buku
                    </a>
                    <a href="{{ route('beranda') }}" class="nav-link text-white rounded-2" target="_blank">
                        <i class="bi bi-globe me-2"></i> Lihat Website
                    </a>
                </nav>
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-left me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="main-panel">
            <!-- Topbar -->
            <header class="topbar d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h5 fw-bold mb-0 text-dark">@yield('page-title', 'Dashboard')</h1>
                        <small class="text-muted">@yield('breadcrumb', 'Admin / Panel')</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                        <i class="bi bi-person-circle me-1"></i> {{ Auth::user()->username ?? 'Admin' }}
                    </span>
                </div>
            </header>

            <!-- Konten Utama -->
            <main class="p-3 p-md-4 flex-grow-1">
                @yield('content')
            </main>

            <footer class="bg-white border-top px-4 py-3 small text-muted d-flex flex-column flex-sm-row justify-content-between gap-1">
                <span>&copy; {{ date('Y') }} Prodi Sistem Informasi &bull; Pustaka Digital</span>
                <span>Universitas Pamulang (NIM: 251011700871)</span>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')
</body>
</html>
