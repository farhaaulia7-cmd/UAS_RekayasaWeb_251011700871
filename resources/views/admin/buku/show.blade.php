@extends('layouts.admin')

@section('title', 'Detail Buku - Admin')
@section('page-title', 'Detail Data Buku')
@section('breadcrumb', 'Home / Data Buku / Detail')

@section('content')
<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Detail Buku ({{ $buku->kode_buku }})</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('buku.edit', $buku->id_buku) }}" class="btn btn-warning btn-sm text-white">
                <i class="bi bi-pencil-square me-1"></i> Edit
            </a>
            <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row g-4 align-items-start">
            <div class="col-md-4 text-center">
                <img src="{{ $buku->gambar_url }}"
                     onerror="this.onerror=null;this.src='{{ asset('images/default-cover.svg') }}';"
                     alt="Sampul {{ $buku->judul_buku }}"
                     class="img-fluid rounded border shadow-sm"
                     style="max-height: 340px;">
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th class="bg-light" style="width: 180px;">ID Buku</th>
                            <td>{{ $buku->id_buku }} ({{ $buku->kode_buku }})</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Judul Buku</th>
                            <td class="fw-bold">{{ $buku->judul_buku }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Penulis</th>
                            <td>{{ $buku->penulis }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Penerbit</th>
                            <td>{{ $buku->penerbit }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tahun Terbit</th>
                            <td>{{ $buku->tahun_terbit }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Dibuat Pada</th>
                            <td>{{ $buku->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Diperbarui Pada</th>
                            <td>{{ $buku->updated_at?->format('d M Y H:i') ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
