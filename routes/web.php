<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\BukuController;


use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\BukuTamuController;
use App\Http\Controllers\PublicController;

Route::get('/', [AuthController::class, 'index']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', [AuthController::class, 'dashboard']);

Route::get('/admin', [AdminController::class, 'index']);
Route::get('/admin/create', [AdminController::class, 'create']);
Route::post('/admin/store', [AdminController::class, 'store']);
Route::get('/admin/edit/{id}', [AdminController::class, 'edit']);
Route::post('/admin/update/{id}', [AdminController::class, 'update']);
Route::get('/admin/delete/{id}', [AdminController::class, 'delete']);

route::get('/rak', [RakController::class, 'index']);
route::get('/rak/create', [RakController::class, 'create']);
route::post('/rak/store', [RakController::class, 'store']);
route::get('/rak/edit/{id}', [RakController::class, 'edit']);
route::post('/rak/update/{id}', [RakController::class, 'update']);
route::get('/rak/delete/{id}', [RakController::class, 'delete']);

route::get('/buku', [BukuController::class, 'index']);
route::get('/buku/create', [BukuController::class, 'create']);
route::post('/buku/store', [BukuController::class, 'store']);
route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
route::post('/buku/update/{id}', [BukuController::class, 'update']);
route::get('/buku/delete/{id}', [BukuController::class, 'delete']);

route::get('/kategori', [KategoriController::class, 'index']);
route::get('/kategori/create', [KategoriController::class, 'create']);
route::post('/kategori/store', [KategoriController::class, 'store']);
route::get('/kategori/edit/{id}', [KategoriController::class, 'edit']);
route::post('/kategori/update/{id}', [KategoriController::class, 'update']);
route::get('/kategori/delete/{id}', [KategoriController::class, 'delete']);

route::get('/siswa', [SiswaController::class, 'index']);
route::get('/siswa/create', [SiswaController::class, 'create']);
route::post('/siswa/store', [SiswaController::class, 'store']);
route::get('/siswa/edit/{id}', [SiswaController::class, 'edit']);
route::post('/siswa/update/{id}', [SiswaController::class, 'update']);
route::get('/siswa/delete/{id}', [SiswaController::class, 'delete']);

Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::get('/transaksi/create', [TransaksiController::class, 'create']);
Route::get('/transaksi/get-buku', [TransaksiController::class, 'getBuku']);
Route::get('/transaksi/get-quota', [TransaksiController::class, 'getSiswaQuota']);
Route::post('/transaksi/store', [TransaksiController::class, 'store']);
Route::get('/transaksi/show/{id}', [TransaksiController::class, 'show']);
Route::post('/transaksi/return/{id_detail}', [TransaksiController::class, 'returnBook']);

Route::get('/report', [ReportController::class, 'index']);
Route::get('/report/print', [ReportController::class, 'print']);

Route::get('/profile', [ProfileController::class, 'index']);
Route::post('/profile/update', [ProfileController::class, 'update']);

Route::get('/denda', [DendaController::class, 'index']);
Route::get('/denda/bayar/{id}', [DendaController::class, 'bayar']);

// Buku Tamu (Public)
Route::get('/buku-tamu', [BukuTamuController::class, 'publicIndex']);
Route::post('/buku-tamu/store', [BukuTamuController::class, 'store']);

// Buku Tamu (Admin)
Route::get('/admin/buku-tamu', [BukuTamuController::class, 'index']);
Route::get('/admin/buku-tamu/delete/{id}', [BukuTamuController::class, 'delete']);

// Catalog (Public)
Route::get('/catalog', [PublicController::class, 'catalog']);
?>