@extends('layouts.app')

@section('title', 'Tentang Kami - Pustaka Digital')

@section('content')
<div class="container py-5">
    <div class="row g-4 align-items-center">
        <div class="col-lg-6">
            <span class="text-uppercase small fw-bold text-success">Profil Aplikasi</span>
            <h1 class="h2 fw-bold text-brand mb-3">Tentang Pustaka Digital</h1>
            <p class="text-muted">
                <strong>Pustaka Digital</strong> adalah aplikasi web pengelolaan Data Buku Perpustakaan berbasis framework <strong>Laravel 12</strong> dan <strong>Bootstrap 5</strong> yang dikembangkan untuk memenuhi Ujian Akhir Semester (UAS) mata kuliah Rekayasa Web.
            </p>
            <p class="text-muted mb-0">
                Aplikasi ini memisahkan halaman publik (Frontend) yang dapat diakses pengunjung tanpa login untuk melihat katalog buku, serta halaman pengelolaan data (Backend) yang dilindungi autentikasi berbasis <code>username</code> dan <code>password</code> dengan fitur CRUD lengkap, DataTables, validasi input, dan Export Laporan PDF.
            </p>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-brand mb-3"><i class="bi bi-mortarboard me-2"></i>Informasi Akademik</h5>
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0" style="width: 42%;">Mata Kuliah</th>
                            <td>Rekayasa Web</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0">Program Studi</th>
                            <td>Sistem Informasi S-1</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0">Universitas</th>
                            <td>Universitas Pamulang</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0">NIM</th>
                            <td class="fw-semibold">251011700871</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0">Kategori Entri (Digit 1)</th>
                            <td>Data Buku Perpustakaan</td>
                        </tr>
                        <tr>
                            <th class="text-muted ps-0">Kolom Wajib</th>
                            <td>ID Buku, Gambar, Judul Buku, Penulis, Penerbit, Tahun Terbit</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
