<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Halaman utama selalu ke /login dulu jika belum login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Login & Register (hanya untuk guest / belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Semua halaman lain wajib login dulu
Route::middleware('auth')->group(function () {
    // 4 Halaman Utama: Index (Dashboard), Data Siswa, Data Obat, Data Kunjungan
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/index', function () {
        return redirect()->route('dashboard');
    })->name('index');

    Route::get('/siswas', [SiswaController::class, 'index'])->name('siswas.index');
    Route::get('/obats', [ObatController::class, 'index'])->name('obats.index');
    Route::get('/obats/{obat}/gambar', [ObatController::class, 'gambar'])->name('obats.gambar');
    Route::get('/kunjungans', [KunjunganController::class, 'index'])->name('kunjungans.index');

    // Fitur khusus Role Admin (Tambah, Edit, Hapus data & Kelola User)
    Route::middleware('role:admin')->group(function () {
        Route::get('/kunjungans/create', [KunjunganController::class, 'create'])->name('kunjungans.create');
        Route::post('/kunjungans', [KunjunganController::class, 'store'])->name('kunjungans.store');
        Route::get('/kunjungans/{kunjungan}/edit', [KunjunganController::class, 'edit'])->name('kunjungans.edit');
        Route::put('/kunjungans/{kunjungan}', [KunjunganController::class, 'update'])->name('kunjungans.update');
        Route::patch('/kunjungans/{kunjungan}', [KunjunganController::class, 'update']);
        Route::delete('/kunjungans/{kunjungan}', [KunjunganController::class, 'destroy'])->name('kunjungans.destroy');

        Route::get('/siswas/create', [SiswaController::class, 'create'])->name('siswas.create');
        Route::post('/siswas', [SiswaController::class, 'store'])->name('siswas.store');
        Route::get('/siswas/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswas.edit');
        Route::put('/siswas/{siswa}', [SiswaController::class, 'update'])->name('siswas.update');
        Route::patch('/siswas/{siswa}', [SiswaController::class, 'update']);
        Route::delete('/siswas/{siswa}', [SiswaController::class, 'destroy'])->name('siswas.destroy');

        Route::get('/obats/create', [ObatController::class, 'create'])->name('obats.create');
        Route::post('/obats', [ObatController::class, 'store'])->name('obats.store');
        Route::get('/obats/{obat}/edit', [ObatController::class, 'edit'])->name('obats.edit');
        Route::put('/obats/{obat}', [ObatController::class, 'update'])->name('obats.update');
        Route::patch('/obats/{obat}', [ObatController::class, 'update']);
        Route::delete('/obats/{obat}', [ObatController::class, 'destroy'])->name('obats.destroy');

        Route::get('/users/create', [AuthController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AuthController::class, 'storeUser'])->name('users.store');
    });
});
