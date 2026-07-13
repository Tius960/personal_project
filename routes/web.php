<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\KunjunganController;

Route::get('/', [AuthController::class,'showLogin']);
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login']);
Route::get('/logout', [AuthController::class,'logout']);

// Auth / Siswa registration
Route::get('/register', [AuthController::class,'showRegister']);
Route::post('/register', [AuthController::class,'register']);

// Admin/Kepsek area (no real auth guard in this stub)
Route::get('/admin', [AdminController::class,'index']);
Route::get('/admin/anggota', [AdminController::class,'anggotaIndex']);
Route::get('/admin/anggota/create', [AdminController::class,'anggotaCreate']);
Route::post('/admin/anggota', [AdminController::class,'anggotaStore']);
Route::get('/admin/anggota/{id_anggota}/edit', [AdminController::class,'anggotaEdit']);
Route::put('/admin/anggota/{id_anggota}', [AdminController::class,'anggotaUpdate']);
Route::delete('/admin/anggota/{id_anggota}', [AdminController::class,'anggotaDestroy']);
Route::get('/admin/anggota/cetak', [AdminController::class,'cetakKartuAnggota']);
Route::get('/admin/anggota/{id_anggota}/cetak', [AdminController::class,'cetakKartuAnggota']);

// Books
Route::resource('buku', BukuController::class);

// Peminjaman (create only from admin/kepsek and siswa)
Route::get('peminjaman', [PeminjamanController::class,'index']);
Route::get('peminjaman/create', [PeminjamanController::class,'create']);
Route::post('peminjaman', [PeminjamanController::class,'store']);

// Kunjungan (create only)
Route::get('kunjungan', [KunjunganController::class,'index']);
Route::get('kunjungan/create', [KunjunganController::class,'create']);
Route::post('kunjungan', [KunjunganController::class,'store']);

// Siswa actions
Route::get('/siswa', [SiswaController::class,'index']);
Route::get('/siswa/buku', [SiswaController::class,'bukuIndex']);
Route::get('/siswa/peminjaman/create', [SiswaController::class,'createPeminjaman']);
Route::get('/siswa/kunjungan/create', [SiswaController::class,'createKunjungan']);
Route::post('/siswa/peminjaman', [SiswaController::class,'pinjam']);
Route::post('/siswa/kunjungan', [SiswaController::class,'storeKunjungan']);
Route::get('/siswa/peminjaman', [SiswaController::class,'riwayat']);
