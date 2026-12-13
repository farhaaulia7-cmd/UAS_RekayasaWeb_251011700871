<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBuku = Buku::count();
        $jumlahPenulis = Buku::distinct('penulis')->count('penulis');
        $jumlahPenerbit = Buku::distinct('penerbit')->count('penerbit');
        $tahunTerbaru = Buku::max('tahun_terbit');
        $bukuTerbaru = Buku::orderByDesc('id_buku')->take(5)->get();

        return view('admin.dashboard', compact(
            'jumlahBuku',
            'jumlahPenulis',
            'jumlahPenerbit',
            'tahunTerbaru',
            'bukuTerbaru'
        ));
    }
}
