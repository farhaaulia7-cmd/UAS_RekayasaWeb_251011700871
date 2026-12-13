<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $daftarBuku = [
            [
                'gambar' => 'buku/sample-laravel.svg',
                'judul_buku' => 'Rekayasa Web Modern dengan Laravel 12',
                'penulis' => 'Afif Efendi',
                'penerbit' => 'UNPAM Press',
                'tahun_terbit' => 2026,
            ],
            [
                'gambar' => 'buku/sample-basis-data.svg',
                'judul_buku' => 'Perancangan Basis Data Relasional & MySQL',
                'penulis' => 'Budi Santoso',
                'penerbit' => 'Informatika Bandung',
                'tahun_terbit' => 2024,
            ],
            [
                'gambar' => 'buku/sample-algoritma.svg',
                'judul_buku' => 'Algoritma dan Struktur Data Terapan',
                'penulis' => 'Rinaldi Munir',
                'penerbit' => 'Penerbit Erlangga',
                'tahun_terbit' => 2023,
            ],
            [
                'gambar' => 'buku/sample-uiux.svg',
                'judul_buku' => 'Desain Antarmuka Responsif dengan Bootstrap 5',
                'penulis' => 'Siti Rahmawati',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2025,
            ],
            [
                'gambar' => 'buku/sample-sistem-informasi.svg',
                'judul_buku' => 'Analisis dan Perancangan Sistem Informasi',
                'penulis' => 'Jogiyanto Hartono',
                'penerbit' => 'BPFE Yogyakarta',
                'tahun_terbit' => 2022,
            ],
        ];

        foreach ($daftarBuku as $item) {
            Buku::firstOrCreate(
                ['judul_buku' => $item['judul_buku']],
                $item
            );
        }
    }
}
