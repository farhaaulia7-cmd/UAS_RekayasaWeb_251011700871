<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;

Route::get('/', [BukuController::class, 'beranda'])->name('beranda');
Route::get('/koleksi', [BukuController::class, 'koleksi'])->name('koleksi');
Route::get('/koleksi/{id}', [BukuController::class, 'show'])->name('koleksi.detail');
Route::get('/media/buku/{id}', [BukuController::class, 'gambar'])->name('buku.gambar');
Route::get('/tentang', function () {
    return view('page.tentang');
})->name('tentang');

Route::get('/admin/login', [LoginController::class, 'index'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/buku/export-pdf', [BukuController::class, 'exportPdf'])->name('buku.export-pdf');
    Route::resource('buku', BukuController::class);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

Route::get('/storage/{path}', function (string $path) {
    $base = realpath(storage_path('app/public'));
    $target = $base ? realpath($base . DIRECTORY_SEPARATOR . ltrim($path, '/\\')) : false;

    abort_unless(
        $base && $target && str_starts_with($target, $base . DIRECTORY_SEPARATOR) && is_file($target),
        404
    );

    return response()->file($target);
})->where('path', '.*');