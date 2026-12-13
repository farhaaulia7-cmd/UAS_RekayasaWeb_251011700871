@extends('layouts.app')

@section('title', $buku->judul_buku . ' - Detail Buku')

@section('content')
<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('beranda') }}" class="text-success text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('koleksi') }}" class="text-success text-decoration-none">Koleksi Buku</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $buku->kode_buku }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-4 bg-light d-flex align-items-center justify-content-center p-4">
                <img src="{{ $buku->gambar_url }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/default-cover.svg') }}';"
                     alt="Sampul {{ $buku->judul_buku }}"
                     class="img-fluid rounded-3 shadow-sm"
                     style="max-height: 380px; object-fit: contain;">
            </div>
            <div class="col-md-8">
                <div class="card-body p-4 p-lg-5">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 mb-3">
                        ID Buku: {{ $buku->kode_buku }} (#{{ $buku->id_buku }})
                    </span>
                    <h1 class="h2 fw-bold text-brand mb-4">{{ $buku->judul_buku }}</h1>

                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-4">
                            <tbody>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-semibold ps-0" style="width: 180px;">ID Buku</th>
                                    <td class="fw-semibold">{{ $buku->id_buku }} ({{ $buku->kode_buku }})</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-semibold ps-0">Judul Buku</th>
                                    <td>{{ $buku->judul_buku }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-semibold ps-0">Penulis</th>
                                    <td>{{ $buku->penulis }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-semibold ps-0">Penerbit</th>
                                    <td>{{ $buku->penerbit }}</td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-semibold ps-0">Tahun Terbit</th>
                                    <td>{{ $buku->tahun_terbit }}</td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-semibold ps-0">Terakhir Diperbarui</th>
                                    <td class="text-muted">{{ $buku->updated_at?->format('d M Y, H:i') ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('koleksi') }}" class="btn btn-outline-success rounded-pill px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Koleksi
                        </a>
                        <a href="{{ route('beranda') }}" class="btn btn-light border rounded-pill px-4">
                            Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
