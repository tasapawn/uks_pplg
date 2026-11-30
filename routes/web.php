<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Halaman utama selalu ke /login dulu jika belum login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('kunjungans.index')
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
    Route::resource('kunjungans', KunjunganController::class);
    Route::resource('siswas', SiswaController::class)->except(['create', 'store']);

    Route::get('/obats', [ObatController::class, 'index'])->name('obats.index');
    Route::get('/obats/create', [ObatController::class, 'create'])->name('obats.create');
    Route::post('/obats', [ObatController::class, 'store'])->name('obats.store');
    Route::get('/obats/{obat}', [ObatController::class, 'show'])->name('obats.show');
    Route::get('/obats/{obat}/edit', [ObatController::class, 'edit'])->name('obats.edit');
    Route::put('/obats/{obat}', [ObatController::class, 'update'])->name('obats.update');
    Route::patch('/obats/{obat}', [ObatController::class, 'update']);
    Route::delete('/obats/{obat}', [ObatController::class, 'destroy'])->name('obats.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', function () {
            return redirect()->route('kunjungans.index');
        })->name('dashboard');

        Route::get('/users/create', [AuthController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AuthController::class, 'storeUser'])->name('users.store');
    });
});