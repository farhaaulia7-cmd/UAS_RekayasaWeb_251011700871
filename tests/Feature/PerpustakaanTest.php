<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    private function tinyPngUpload(string $filename = 'sampul.png'): UploadedFile
    {
        $pngBinary = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII='
        );

        return UploadedFile::fake()->createWithContent($filename, $pngBinary);
    }

    public function test_public_pages_accessible_without_login(): void
    {
        $buku = Buku::create([
            'gambar' => 'buku/sample-laravel.svg',
            'judul_buku' => 'Belajar Laravel 12',
            'penulis' => 'Afif Efendi',
            'penerbit' => 'UNPAM Press',
            'tahun_terbit' => 2026,
        ]);

        $this->get('/')->assertStatus(200)->assertSee('Belajar Laravel 12');
        $this->get('/koleksi')->assertStatus(200)->assertSee('Belajar Laravel 12');
        $this->get('/koleksi/' . $buku->id_buku)->assertStatus(200)->assertSee('UNPAM Press');
        $this->get('/tentang')->assertStatus(200)->assertSee('Informasi Perpustakaan');
    }

    public function test_admin_routes_require_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/buku')->assertRedirect('/admin/login');
        $this->get('/admin/buku/create')->assertRedirect('/admin/login');
        $this->get('/admin/buku/export-pdf')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_with_username_and_password(): void
    {
        $user = User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'salah',
        ])->assertSessionHas('error');

        $this->assertGuest();

        $this->post('/admin/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
    }

    public function test_buku_crud_and_validation_and_pdf_export(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        $this->actingAs($admin);

        // Validation fails when required fields are empty
        $this->post('/admin/buku', [])
            ->assertSessionHasErrors(['gambar', 'judul_buku', 'penulis', 'penerbit', 'tahun_terbit']);

        // Create book
        $createResponse = $this->post('/admin/buku', [
            'gambar' => $this->tinyPngUpload('cover1.png'),
            'judul_buku' => 'Pemrograman Web Lanjut',
            'penulis' => 'Budi Raharjo',
            'penerbit' => 'Informatika',
            'tahun_terbit' => 2025,
        ]);

        $createResponse->assertRedirect('/admin/buku');
        $createResponse->assertSessionHas('success');

        $buku = Buku::firstOrFail();
        $this->assertSame('Pemrograman Web Lanjut', $buku->judul_buku);
        Storage::disk('public')->assertExists($buku->gambar);
        $this->get('/media/buku/' . $buku->id_buku)
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/png');

        // Read admin index & detail
        $this->get('/admin/buku')->assertStatus(200)->assertSee('Pemrograman Web Lanjut');
        $this->get('/admin/buku/' . $buku->id_buku)->assertStatus(200)->assertSee('Budi Raharjo');

        // Update book
        $updateResponse = $this->put('/admin/buku/' . $buku->id_buku, [
            'judul_buku' => 'Pemrograman Web Lanjut Edisi 2',
            'penulis' => 'Budi Raharjo',
            'penerbit' => 'Informatika',
            'tahun_terbit' => 2026,
        ]);

        $updateResponse->assertRedirect('/admin/buku');
        $this->assertDatabaseHas('buku', [
            'id_buku' => $buku->id_buku,
            'judul_buku' => 'Pemrograman Web Lanjut Edisi 2',
            'tahun_terbit' => 2026,
        ]);

        // Export PDF
        $pdfResponse = $this->get('/admin/buku/export-pdf');
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $pdfResponse->getContent());

        // Delete book
        $deleteResponse = $this->delete('/admin/buku/' . $buku->id_buku);
        $deleteResponse->assertRedirect('/admin/buku');
        $this->assertDatabaseMissing('buku', ['id_buku' => $buku->id_buku]);
    }
}
