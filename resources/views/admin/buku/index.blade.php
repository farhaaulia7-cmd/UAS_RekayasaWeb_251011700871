@extends('layouts.admin')

@section('title', 'Data Buku Perpustakaan - Admin')
@section('page-title', 'Data Buku Perpustakaan')
@section('breadcrumb', 'Home / Data Buku')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Daftar Data Buku</h5>
                <small class="text-muted">Kelola seluruh data buku perpustakaan (Create, Read, Update, Delete &amp; Export PDF)</small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('buku.create') }}" class="btn btn-success btn-sm px-3">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Data
                </a>
                <a href="{{ route('buku.export-pdf', ['download' => 1]) }}" class="btn btn-danger btn-sm px-3">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelBuku" class="table table-striped table-bordered align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th style="width: 45px;">No</th>
                        <th style="width: 95px;">ID Buku</th>
                        <th style="width: 80px;">Gambar</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th style="width: 105px;">Tahun Terbit</th>
                        <th style="width: 175px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($buku as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    {{ $item->kode_buku }}
                                </span>
                            </td>
                            <td class="text-center">
                                <img src="{{ $item->gambar_url }}"
                                     onerror="this.onerror=null;this.src='{{ asset('images/default-cover.svg') }}';"
                                     alt="Sampul {{ $item->judul_buku }}"
                                     class="rounded border"
                                     style="width: 48px; height: 64px; object-fit: cover;">
                            </td>
                            <td class="fw-semibold">{{ $item->judul_buku }}</td>
                            <td>{{ $item->penulis }}</td>
                            <td>{{ $item->penerbit }}</td>
                            <td class="text-center">{{ $item->tahun_terbit }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('buku.show', $item->id_buku) }}" class="btn btn-info btn-sm text-white" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('buku.edit', $item->id_buku) }}" class="btn btn-warning btn-sm text-white" title="Edit">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('buku.destroy', $item->id_buku) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus buku \"{{ addslashes($item->judul_buku) }}\"?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabelBuku').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Tidak ada data yang cocok ditemukan",
                emptyTable: "Belum ada data buku tersedia",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            },
            columnDefs: [
                { orderable: false, targets: [2, 7] }
            ]
        });
    });
</script>
@endpush
