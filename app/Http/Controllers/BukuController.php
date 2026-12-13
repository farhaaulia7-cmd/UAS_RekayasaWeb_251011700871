<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Services\BukuPdfExporter;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BukuController extends Controller
{
    // Menampilkan halaman beranda publik
    public function beranda()
    {
        $bukuTerbaru = Buku::orderByDesc('id_buku')->take(6)->get();
        $totalBuku = Buku::count();
        $totalPenulis = Buku::distinct('penulis')->count('penulis');
        $totalPenerbit = Buku::distinct('penerbit')->count('penerbit');

        return view('page.beranda', compact('bukuTerbaru', 'totalBuku', 'totalPenulis', 'totalPenerbit'));
    }

    // Menampilkan koleksi buku untuk pengunjung
    public function koleksi(Request $request)
    {
        $query = Buku::orderByDesc('id_buku');

        if ($request->filled('q')) {
            $keyword = trim((string) $request->query('q'));
            $query->where(function ($sub) use ($keyword) {
                $sub->where('judul_buku', 'like', "%{$keyword}%")
                    ->orWhere('penulis', 'like', "%{$keyword}%")
                    ->orWhere('penerbit', 'like', "%{$keyword}%")
                    ->orWhere('tahun_terbit', 'like', "%{$keyword}%");
            });
        }

        $buku = $query->paginate(3)->withQueryString();

        return view('page.koleksi', compact('buku'));
    }

    // Menampilkan data buku pada halaman admin
    public function index()
    {
        $buku = Buku::orderByDesc('id_buku')->get();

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
        $validated = $request->validate($this->rules(true), $this->messages());

        $stored = $this->storeUploadedImage($request->file('gambar'));
        $validated['gambar'] = $stored['path'];
        $validated['gambar_data'] = $stored['data'];

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    // Menampilkan detail buku (publik maupun admin)
    public function show(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        if ($request->routeIs('buku.show')) {
            return view('admin.buku.show', compact('buku'));
        }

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

        $validated = $request->validate($this->rules(false), $this->messages());

        $data = [
            'judul_buku' => $validated['judul_buku'],
            'penulis' => $validated['penulis'],
            'penerbit' => $validated['penerbit'],
            'tahun_terbit' => $validated['tahun_terbit'],
        ];

        if ($request->hasFile('gambar')) {
            $oldPath = $buku->gambar;
            $stored = $this->storeUploadedImage($request->file('gambar'));
            $data['gambar'] = $stored['path'];
            $data['gambar_data'] = $stored['data'];

            $this->deleteStoredImage($oldPath);
        }

        $buku->update($data);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // Menghapus data buku
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        $this->deleteStoredImage($buku->gambar);

        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }

    // Menampilkan gambar sampul buku dari storage atau database
    public function gambar($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->gambar_data && preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/', $buku->gambar_data, $matches)) {
            $binary = base64_decode($matches[2], true);
            if ($binary !== false) {
                return response($binary, 200, [
                    'Content-Type' => $matches[1],
                    'Content-Length' => strlen($binary),
                    'Cache-Control' => 'public, max-age=86400',
                ]);
            }
        }

        if ($buku->gambar) {
            $base = realpath(storage_path('app/public'));
            $target = $base ? realpath($base . DIRECTORY_SEPARATOR . ltrim($buku->gambar, '/\\')) : false;
            if ($base && $target && str_starts_with($target, $base . DIRECTORY_SEPARATOR) && is_file($target)) {
                return response()->file($target);
            }
        }

        return response()->file(public_path('images/default-cover.svg'));
    }

    // Export laporan data buku ke PDF
    public function exportPdf(Request $request, BukuPdfExporter $exporter)
    {
        $buku = Buku::orderBy('id_buku')->get();
        $printedBy = Auth::user()->username ?? 'Admin';
        $filename = 'laporan-data-buku-' . date('Ymd-His') . '.pdf';

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.buku.pdf', compact('buku', 'printedBy'))
                ->setPaper('a4', 'landscape');

            return $request->boolean('download')
                ? $pdf->download($filename)
                : $pdf->stream($filename);
        }

        $pdfBinary = $exporter->generate($buku, $printedBy);
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $filename . '"',
            'Content-Length' => strlen($pdfBinary),
        ]);
    }

    /**
     * Aturan validasi input buku.
     *
     * @return array<string, string>
     */
    private function rules(bool $isCreate): array
    {
        return [
            'gambar' => ($isCreate ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
            'judul_buku' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1901|max:' . date('Y'),
        ];
    }

    /**
     * Pesan validasi berbahasa Indonesia.
     *
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'gambar.required' => 'Gambar sampul buku wajib diunggah.',
            'gambar.image' => 'File sampul harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'judul_buku.required' => 'Judul buku wajib diisi.',
            'judul_buku.max' => 'Judul buku maksimal 255 karakter.',
            'penulis.required' => 'Nama penulis wajib diisi.',
            'penulis.max' => 'Nama penulis maksimal 255 karakter.',
            'penerbit.required' => 'Nama penerbit wajib diisi.',
            'penerbit.max' => 'Nama penerbit maksimal 255 karakter.',
            'tahun_terbit.required' => 'Tahun terbit wajib diisi.',
            'tahun_terbit.integer' => 'Tahun terbit harus berupa angka.',
            'tahun_terbit.min' => 'Tahun terbit minimal tahun 1901.',
            'tahun_terbit.max' => 'Tahun terbit tidak boleh melebihi tahun ' . date('Y') . '.',
        ];
    }

    /**
     * Simpan gambar ke disk public (jika writable) dan encode base64 untuk fallback database.
     *
     * @return array{path: string, data: string|null}
     */
    private function storeUploadedImage(UploadedFile $file): array
    {
        $path = 'buku/' . $file->hashName();
        $binary = file_get_contents($file->getRealPath());
        $mime = $file->getMimeType() ?: 'image/jpeg';

        try {
            if ($binary !== false) {
                Storage::disk('public')->put($path, $binary);
            }
        } catch (Throwable) {
            // Pada environment serverless/WASI yang read-only, gambar tetap aman tersimpan di kolom gambar_data.
        }

        return [
            'path' => $path,
            'data' => $binary !== false ? 'data:' . $mime . ';base64,' . base64_encode($binary) : null,
        ];
    }

    private function deleteStoredImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        } catch (Throwable) {
            // Abaikan error filesystem pada environment read-only.
        }
    }
}
