@extends('layouts.admin')

@section('title', 'Dashboard Admin - Pustaka Digital')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Home / Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total Data Buku</div>
                    <div class="fs-3 fw-bold text-success">{{ $jumlahBuku }}</div>
                </div>
                <div class="rounded-3 bg-success-subtle text-success p-3 fs-4">
                    <i class="bi bi-book"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Jumlah Penulis</div>
                    <div class="fs-3 fw-bold text-primary">{{ $jumlahPenulis }}</div>
                </div>
                <div class="rounded-3 bg-primary-subtle text-primary p-3 fs-4">
                    <i class="bi bi-pen"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Jumlah Penerbit</div>
                    <div class="fs-3 fw-bold text-warning">{{ $jumlahPenerbit }}</div>
                </div>
                <div class="rounded-3 bg-warning-subtle text-warning p-3 fs-4">
                    <i class="bi bi-building"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-3 h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Tahun Terbit Terbaru</div>
                    <div class="fs-3 fw-bold text-info">{{ $tahunTerbaru ?? '-' }}</div>
                </div>
                <div class="rounded-3 bg-info-subtle text-info p-3 fs-4">
                    <i class="bi bi-calendar-event"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h5 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->username }}!</h5>
            <p class="text-muted small mb-0">Kelola data buku perpustakaan, tambah koleksi baru, atau ekspor laporan ke PDF.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('buku.create') }}" class="btn btn-success btn-sm px-3">
                <i class="bi bi-plus-circle me-1"></i> Tambah Buku
            </a>
            <a href="{{ route('buku.index') }}" class="btn btn-outline-success btn-sm px-3">
                <i class="bi bi-table me-1"></i> Kelola Data Buku
            </a>
            <a href="{{ route('buku.export-pdf', ['download' => 1]) }}" class="btn btn-danger btn-sm px-3">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0">Buku Terbaru Ditambahkan</h6>
        <a href="{{ route('buku.index') }}" class="small text-success text-decoration-none fw-semibold">Lihat Semua &rarr;</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">ID Buku</th>
                    <th>Gambar</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukuTerbaru as $item)
                    <tr>
                        <td class="ps-3 fw-semibold">{{ $item->kode_buku }}</td>
                        <td>
                            <img src="{{ $item->gambar_url }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/default-cover.svg') }}';"
                                 alt="{{ $item->judul_buku }}"
                                 class="rounded border"
                                 style="width: 44px; height: 58px; object-fit: cover;">
                        </td>
                        <td class="fw-semibold">{{ $item->judul_buku }}</td>
                        <td>{{ $item->penulis }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $item->tahun_terbit }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
