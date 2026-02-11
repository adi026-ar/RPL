<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Dokter\DokterController;
use App\Http\Controllers\Pasien\PasienController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Auth Routes
Route::get('/login/{role?}', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Register (Pasien only)
Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Dokter Management
    Route::get('/dokter', [AdminController::class, 'dokterIndex'])->name('dokter.index');
    Route::get('/dokter/create', [AdminController::class, 'dokterCreate'])->name('dokter.create');
    Route::post('/dokter', [AdminController::class, 'dokterStore'])->name('dokter.store');
    Route::get('/dokter/{dokter}/edit', [AdminController::class, 'dokterEdit'])->name('dokter.edit');
    Route::put('/dokter/{dokter}', [AdminController::class, 'dokterUpdate'])->name('dokter.update');
    Route::delete('/dokter/{dokter}', [AdminController::class, 'dokterDestroy'])->name('dokter.destroy');
    
    // Pasien Management
    Route::get('/pasien', [AdminController::class, 'pasienIndex'])->name('pasien.index');
    Route::get('/pasien/{pasien}', [AdminController::class, 'pasienShow'])->name('pasien.show');
    Route::delete('/pasien/{pasien}', [AdminController::class, 'pasienDestroy'])->name('pasien.destroy');
    
    // Obat Management
    Route::get('/obat', [AdminController::class, 'obatIndex'])->name('obat.index');
    Route::get('/obat/create', [AdminController::class, 'obatCreate'])->name('obat.create');
    Route::post('/obat', [AdminController::class, 'obatStore'])->name('obat.store');
    Route::get('/obat/{obat}/edit', [AdminController::class, 'obatEdit'])->name('obat.edit');
    Route::put('/obat/{obat}', [AdminController::class, 'obatUpdate'])->name('obat.update');
    Route::delete('/obat/{obat}', [AdminController::class, 'obatDestroy'])->name('obat.destroy');
    
    // Laporan
    Route::get('/laporan/pendaftaran', [AdminController::class, 'laporanPendaftaran'])->name('laporan.pendaftaran');
});

// Dokter Routes
Route::prefix('dokter')->name('dokter.')->middleware(['auth', 'role:dokter'])->group(function () {
    Route::get('/dashboard', [DokterController::class, 'dashboard'])->name('dashboard');
    Route::get('/antrian', [DokterController::class, 'antrian'])->name('antrian');
    Route::post('/panggil/{pendaftaran}', [DokterController::class, 'panggilPasien'])->name('panggil');
    Route::get('/periksa/{pendaftaran}', [DokterController::class, 'periksa'])->name('periksa');
    Route::post('/periksa/{pendaftaran}', [DokterController::class, 'simpanRekamMedis'])->name('simpan-rekam-medis');
    Route::get('/riwayat', [DokterController::class, 'riwayatPasien'])->name('riwayat');
});

// Pasien Routes
Route::prefix('pasien')->name('pasien.')->middleware(['auth', 'role:pasien'])->group(function () {
    Route::get('/dashboard', [PasienController::class, 'dashboard'])->name('dashboard');
    Route::get('/daftar', [PasienController::class, 'daftar'])->name('daftar');
    Route::post('/daftar', [PasienController::class, 'storeDaftar'])->name('daftar.store');
    Route::post('/batal/{pendaftaran}', [PasienController::class, 'batalDaftar'])->name('batal');
    Route::get('/riwayat', [PasienController::class, 'riwayat'])->name('riwayat');
    Route::get('/rekam-medis', [PasienController::class, 'rekamMedis'])->name('rekam-medis');
    Route::get('/profil', [PasienController::class, 'profil'])->name('profil');
    Route::put('/profil', [PasienController::class, 'updateProfil'])->name('profil.update');
});
