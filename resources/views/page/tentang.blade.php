@extends('layouts.app')

@section('title', 'Tentang Kami - Pustaka Digital')

@section('content')
<div class="container py-5">
    <div class="row g-4 align-items-center">
        <div class="col-lg-6">
            <span class="text-uppercase small fw-bold text-success">Mengenal Perpustakaan</span>
            <h1 class="h2 fw-bold text-brand mb-3">Tentang Perpustakaan</h1>
            <p class="text-muted">
                <strong>Perpustakaan</strong> adalah lembaga atau ruang yang mengelola koleksi karya tulis, karya cetak, dan karya rekam secara sistematis sebagai sumber informasi, ilmu pengetahuan, serta sarana pembelajaran bagi masyarakat.
            </p>
            <p class="text-muted mb-0">
                Lebih dari sekadar tempat menyimpan buku, perpustakaan berperan penting dalam menumbuhkan budaya literasi, mendukung kegiatan pendidikan dan penelitian, serta memudahkan siapa saja untuk menemukan referensi terpercaya secara tertata dan mudah diakses.
            </p>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold text-brand mb-3"><i class="bi bi-info-circle me-2"></i>Informasi Perpustakaan</h5>
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0" style="width: 42%;">Nama Perpustakaan</th>
                            <td class="fw-semibold">Pustaka Digital</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0">Jam Operasional</th>
                            <td>Senin &ndash; Sabtu, 08.00 &ndash; 17.00 WIB</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0">Layanan Utama</th>
                            <td>Pencarian Katalog, Baca di Tempat, &amp; Peminjaman Buku</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0">Jenis Koleksi</th>
                            <td>Buku Referensi, Teknologi Informasi, Sains, &amp; Literatur Umum</td>
                        </tr>
                        <tr class="border-bottom">
                            <th class="text-muted ps-0">Akses Katalog</th>
                            <td>Terbuka secara online untuk pengunjung &amp; anggota</td>
                        </tr>
                        <tr>
                            <th class="text-muted ps-0">Email Layanan</th>
                            <td>pustaka@digital-library.id</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
