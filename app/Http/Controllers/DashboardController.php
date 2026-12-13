<?php

namespace App\Http\Controllers;

use App\Models\Buku;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBuku = Buku::count();

        return view('admin.dashboard', compact('jumlahBuku'));
    }
}