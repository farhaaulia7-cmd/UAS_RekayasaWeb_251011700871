@extends('layouts.admin')

@section('title', 'Edit Data Buku - Admin')
@section('page-title', 'Edit Data Buku')
@section('breadcrumb', 'Home / Data Buku / Edit')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Form Edit Buku ({{ $buku->kode_buku }})</h5>
                <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong><i class="bi bi-exclamation-circle me-1"></i> Terjadi kesalahan validasi:</strong>
                        <ul class="mb-0 mt-1 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">ID Buku</label>
                        <input type="text" class="form-control bg-light" value="{{ $buku->id_buku }} ({{ $buku->kode_buku }})" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="judul_buku" class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text"
                               name="judul_buku"
                               id="judul_buku"
                               value="{{ old('judul_buku', $buku->judul_buku) }}"
                               class="form-control @error('judul_buku') is-invalid @enderror"
                               required>
                        @error('judul_buku')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="penulis" class="form-label fw-semibold">Penulis <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="penulis"
                                   id="penulis"
                                   value="{{ old('penulis', $buku->penulis) }}"
                                   class="form-control @error('penulis') is-invalid @enderror"
                                   required>
                            @error('penulis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="penerbit" class="form-label fw-semibold">Penerbit <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="penerbit"
                                   id="penerbit"
                                   value="{{ old('penerbit', $buku->penerbit) }}"
                                   class="form-control @error('penerbit') is-invalid @enderror"
                                   required>
                            @error('penerbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="tahun_terbit" class="form-label fw-semibold">Tahun Terbit <span class="text-danger">*</span></label>
                            <input type="number"
                                   name="tahun_terbit"
                                   id="tahun_terbit"
                                   value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                                   min="1901"
                                   max="{{ date('Y') }}"
                                   class="form-control @error('tahun_terbit') is-invalid @enderror"
                                   required>
                            @error('tahun_terbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8">
                            <label for="gambar" class="form-label fw-semibold">Ganti Gambar Sampul (Opsional)</label>
                            <input type="file"
                                   name="gambar"
                                   id="gambar"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="form-control @error('gambar') is-invalid @enderror">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah gambar sampul.</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold small text-muted d-block">Sampul Saat Ini / Preview</label>
                        <img id="previewGambar"
                             src="{{ $buku->gambar_url }}"
                             onerror="this.onerror=null;this.src='{{ asset('images/default-cover.svg') }}';"
                             alt="Sampul {{ $buku->judul_buku }}"
                             class="rounded border shadow-sm"
                             style="max-height: 180px;">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('buku.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-lg me-1"></i> Perbarui Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('gambar')?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        const preview = document.getElementById('previewGambar');
        if (!file || !preview) return;

        const reader = new FileReader();
        reader.onload = function (ev) {
            preview.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
