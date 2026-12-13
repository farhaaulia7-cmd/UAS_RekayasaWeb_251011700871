@extends('layouts.app')

@section('title', 'Koleksi Buku - Pustaka Digital')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <span class="text-uppercase small fw-bold text-success">Katalog Lengkap</span>
        <h1 class="h2 fw-bold text-brand mb-1">Koleksi Buku Perpustakaan</h1>
        <p class="text-muted mb-0">Menampilkan {{ $buku->count() }} buku tersedia di perpustakaan.</p>
    </div>

    @if ($buku->isEmpty())
        <div class="card border-0 shadow-sm p-5 text-center">
            <i class="bi bi-journal-x fs-1 text-muted mb-2"></i>
            <h5 class="fw-semibold">Data Buku Tidak Tersedia</h5>
            <p class="text-muted mb-0">Belum ada data buku yang tersimpan di perpustakaan.</p>
        </div>
    @else
        <div class="row g-4" id="daftarKoleksi">
            @foreach ($buku as $item)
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
                            <ul class="list-unstyled small text-muted mb-3">
                                <li class="mb-1"><i class="bi bi-person me-1"></i> <strong>Penulis:</strong> {{ $item->penulis }}</li>
                                <li><i class="bi bi-building me-1"></i> <strong>Penerbit:</strong> {{ $item->penerbit }}</li>
                            </ul>
                            <div class="mt-auto">
                                <a href="{{ route('koleksi.detail', $item->id_buku) }}" class="btn btn-success w-100 rounded-pill btn-sm py-2">
                                    <i class="bi bi-eye me-1"></i> View Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
