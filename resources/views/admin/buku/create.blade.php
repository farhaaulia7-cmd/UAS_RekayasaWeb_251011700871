@extends('layouts.admin')

@section('title', 'Tambah Data Buku - Admin')
@section('page-title', 'Tambah Data Buku')
@section('breadcrumb', 'Home / Data Buku / Tambah')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Form Tambah Buku</h5>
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

                <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="judul_buku" class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text"
                               name="judul_buku"
                               id="judul_buku"
                               value="{{ old('judul_buku') }}"
                               class="form-control @error('judul_buku') is-invalid @enderror"
                               placeholder="Contoh: Rekayasa Web Modern dengan Laravel 12"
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
                                   value="{{ old('penulis') }}"
                                   class="form-control @error('penulis') is-invalid @enderror"
                                   placeholder="Nama penulis"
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
                                   value="{{ old('penerbit') }}"
                                   class="form-control @error('penerbit') is-invalid @enderror"
                                   placeholder="Nama penerbit"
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
                                   value="{{ old('tahun_terbit', date('Y')) }}"
                                   min="1901"
                                   max="{{ date('Y') }}"
                                   class="form-control @error('tahun_terbit') is-invalid @enderror"
                                   required>
                            @error('tahun_terbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8">
                            <label for="gambar" class="form-label fw-semibold">Gambar Sampul <span class="text-danger">*</span></label>
                            <input type="file"
                                   name="gambar"
                                   id="gambar"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="form-control @error('gambar') is-invalid @enderror"
                                   required>
                            <div class="form-text">Format: JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div id="previewWrapper" class="mb-4 d-none">
                        <label class="form-label fw-semibold small text-muted d-block">Preview Sampul</label>
                        <img id="previewGambar" src="#" alt="Preview Sampul" class="rounded border shadow-sm" style="max-height: 180px;">
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('buku.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-save me-1"></i> Simpan Data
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
        const wrapper = document.getElementById('previewWrapper');
        const preview = document.getElementById('previewGambar');
        if (!file || !wrapper || !preview) return;

        const reader = new FileReader();
        reader.onload = function (ev) {
            preview.src = ev.target.result;
            wrapper.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
