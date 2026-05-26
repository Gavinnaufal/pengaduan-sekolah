<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\SiswaDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/laporan', [LandingController::class, 'laporan'])->name('laporan');
Route::get('/laporan/{id_pengaduan}', [LandingController::class, 'showLaporan'])->name('laporan.detail');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('siswa')->middleware('siswa.auth')->name('siswa.')->group(function (): void {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [SiswaDashboardController::class, 'profile'])->name('profil');
    Route::get('/laporan', [SiswaDashboardController::class, 'laporan'])->name('laporan');
    Route::get('/pengaduan/buat', [PengaduanController::class, 'create'])->name('pengaduan.buat');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.simpan');
    Route::get('/pengaduan/{id_pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.detail');
    Route::delete('/pengaduan/{id_pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduan.hapus');
});

Route::prefix('admin')->middleware('admin.auth')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengaduan', [AdminDashboardController::class, 'pengaduan'])->name('pengaduan.index');
    Route::get('/register-siswa', [AdminDashboardController::class, 'registerSiswaPage'])->name('register.siswa');
    Route::get('/feedback', [AdminDashboardController::class, 'feedback'])->name('feedback');
    Route::put('/pengaduan/{id_pengaduan}/status', [AdminDashboardController::class, 'updateStatus'])->name('pengaduan.status');
    Route::post('/pengaduan/{id_pengaduan}/tanggapan', [AdminDashboardController::class, 'storeTanggapan'])->name('pengaduan.tanggapan');
    Route::get('/pengaduan/{id_pengaduan}', [AdminDashboardController::class, 'showPengaduan'])->name('pengaduan.detail');
    Route::post('/siswa', [AdminDashboardController::class, 'storeSiswa'])->name('siswa.simpan');
    Route::get('/siswa/{nis}/edit', [AdminDashboardController::class, 'editSiswa'])->name('siswa.edit');
    Route::put('/siswa/{nis}', [AdminDashboardController::class, 'updateSiswa'])->name('siswa.update');
    Route::delete('/siswa/{nis}', [AdminDashboardController::class, 'destroySiswa'])->name('siswa.hapus');
});

Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function (): void {
    Route::get('/create-admin', [AdminDashboardController::class, 'createAdminPage'])->name('create.admin');
    Route::post('/create-admin', [AdminDashboardController::class, 'storeAdmin'])->name('create.admin.simpan');
    Route::get('/manage-admin/{id}/edit', [AdminDashboardController::class, 'editAdmin'])->name('admin.edit');
    Route::put('/manage-admin/{id}', [AdminDashboardController::class, 'updateAdmin'])->name('admin.update');
    Route::delete('/manage-admin/{id}', [AdminDashboardController::class, 'destroyAdmin'])->name('admin.hapus');
});
