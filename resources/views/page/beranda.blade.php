@extends('layouts.app')

@section('title', 'Beranda - Pustaka Digital')

@section('content')
<section class="hero-section pt-5 pb-4">
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold mb-3">Temukan Referensi &amp; Koleksi Buku Terbaik</h1>
                <p class="lead opacity-90 mb-0">
                    Akses katalog buku perpustakaan secara cepat, informatif, dan terstruktur. Cari judul, penulis, penerbit, dan tahun terbit dengan mudah.
                </p>
            </div>
        </div>
    </div>
    <div class="hero-wave">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="width:100%;height:42px;">
            <path d="M0 30C240 65 480 0 720 25C960 50 1200 10 1440 35V60H0V30Z" fill="#f8faf9"/>
        </svg>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <span class="text-uppercase small fw-bold text-success">Katalog Publik</span>
            <h2 class="fw-bold text-brand mb-0">Koleksi Buku Terbaru</h2>
        </div>
        <a href="{{ route('koleksi') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
            Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    @if ($bukuTerbaru->isEmpty())
        <div class="card border-0 shadow-sm p-5 text-center">
            <i class="bi bi-inbox fs-1 text-muted mb-2"></i>
            <h5 class="fw-semibold">Belum Ada Data Buku</h5>
            <p class="text-muted mb-3">Silakan login sebagai admin untuk menambahkan koleksi buku perpustakaan.</p>
            <div>
                <a href="{{ route('login') }}" class="btn btn-success rounded-pill px-4">Login Admin</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($bukuTerbaru as $item)
                <div class="col-sm-6 col-lg-4">
                    <div class="card book-card h-100">
                        <div class="book-cover-wrapper">
                            <img src="{{ $item->gambar_url }}"
                                 onerror="this.onerror=null;this.src='{{ asset('images/default-cover.svg') }}';"
                                 alt="Sampul {{ $item->judul_buku }}"
                                 class="gambar-buku">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-success-subtle text-success border border-success-subtle">{{ $item->kode_buku }}</span>
                                <span class="badge bg-light text-dark border">{{ $item->tahun_terbit }}</span>
                            </div>
                            <h5 class="card-title fw-bold mb-2">{{ $item->judul_buku }}</h5>
                            <p class="card-text text-muted small mb-1">
                                <i class="bi bi-person me-1"></i> {{ $item->penulis }}
                            </p>
                            <p class="card-text text-muted small mb-3">
                                <i class="bi bi-building me-1"></i> {{ $item->penerbit }}
                            </p>
                            <div class="mt-auto">
                                <a href="{{ route('koleksi.detail', $item->id_buku) }}" class="btn btn-success w-100 rounded-pill btn-sm py-2">
                                    <i class="bi bi-eye me-1"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
