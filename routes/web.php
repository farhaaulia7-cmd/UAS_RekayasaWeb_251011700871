<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('page.beranda');})->name('beranda');


Route::get('/koleksi', [BukuController::class, 'koleksi'])->name('koleksi');
Route::get('/koleksi/{id}', [BukuController::class, 'show'])->name('koleksi.detail');
Route::get('/tentang', function () {
    return view('page.tentang');})->name('tentang');


Route::get('/admin/login', [LoginController::class, 'index'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.proses');
Route::prefix('admin')->middleware('auth')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('buku', BukuController::class)->except(['show']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

});