<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // Menampilkan koleksi buku untuk pengunjung
    public function koleksi()
    {
        $buku = Buku::all();

        return view('page.koleksi', compact('buku'));
    }

    // Menampilkan data buku pada halaman admin
    public function index()
    {
        $buku = Buku::all();

        return view('admin.buku.index', compact('buku'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        return view('admin.buku.create');
    }

    // Menyimpan data buku
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1901|max:' . date('Y'),
        ]);

        $gambar = $request->file('gambar')->store('buku', 'public');

        Buku::create([
            'gambar' => $gambar,
            'judul_buku' => $request->judul_buku,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun_terbit' => $request->tahun_terbit,
        ]);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    // Menampilkan detail buku
    public function show($id)
    {
        $buku = Buku::findOrFail($id);

        return view('page.detail', compact('buku'));
    }

    // Menampilkan form edit buku
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('admin.buku.edit', compact('buku'));
    }

    // Memperbarui data buku
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1901|max:' . date('Y'),
        ]);

        $data = $request->only([
            'judul_buku',
            'penulis',
            'penerbit',
            'tahun_terbit',
        ]);

        if ($request->hasFile('gambar')) {

            $data['gambar'] = $request->file('gambar')
                ->store('buku', 'public');

            Storage::disk('public')->delete($buku->gambar);
        }

        $buku->update($data);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // Menghapus data buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        Storage::disk('public')->delete($buku->gambar);

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}