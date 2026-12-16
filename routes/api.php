<?php

use App\Http\Controllers\Api\AuthTokenController;
use App\Http\Controllers\Api\BukuApiController;
use App\Http\Controllers\Api\PeminjamanApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/token', [AuthTokenController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/buku', [BukuApiController::class, 'index']);
    Route::get('/buku/{buku}', [BukuApiController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::delete('/auth/token', [AuthTokenController::class, 'destroy']);
        Route::get('/peminjaman', [PeminjamanApiController::class, 'index']);
        Route::post('/peminjaman', [PeminjamanApiController::class, 'store'])->middleware('role:anggota');
        Route::middleware('role:admin')->group(function (): void {
            Route::post('/buku', [BukuApiController::class, 'store']);
            Route::match(['put', 'patch'], '/buku/{buku}', [BukuApiController::class, 'update']);
            Route::delete('/buku/{buku}', [BukuApiController::class, 'destroy']);
        });
    });
});
