<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Models\Penerbit;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->role === 'admin' ? 'admin.dashboard' : 'anggota.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->middleware('role:admin')->name('admin.dashboard');
    Route::get('/dashboard/anggota', [DashboardController::class, 'anggota'])->middleware('role:anggota')->name('anggota.dashboard');
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/kategori', [KategoriController::class, 'index'])->middleware('role:admin')->name('kategori.index');
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/pengembalian', [PeminjamanController::class, 'returns'])->name('peminjaman.pengembalian');
    Route::get('/denda', [PeminjamanController::class, 'fines'])->name('peminjaman.denda');

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('buku', BukuController::class)->except(['index', 'show']);
        Route::resource('kategori', KategoriController::class)->except(['index', 'show']);
        Route::get('/anggota', [PeminjamanController::class, 'members'])->name('anggota.index');
        Route::get('/penerbit', fn () => view('penerbit.index', ['penerbit' => Penerbit::withCount('buku')->orderBy('nama')->paginate(15)]))->name('penerbit.index');
    });

    Route::get('/buku/{buku}', [BukuController::class, 'show'])->name('buku.show');
    Route::get('/kategori/{kategori}', [KategoriController::class, 'show'])->middleware('role:admin')->name('kategori.show');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->middleware('role:anggota')->name('peminjaman.store');
    Route::post('/pengembalian/{detail}', [PeminjamanController::class, 'returnBook'])->name('peminjaman.return');
});
