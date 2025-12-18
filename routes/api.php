<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

// Public routes
Route::post('/login', [ApiController::class, 'login']);
Route::get('/outlets', [ApiController::class, 'getOutlets']);
Route::get('/pakets', [ApiController::class, 'getPakets']);

// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    
    // ============================================
    // AUTHENTICATION
    // ============================================
    Route::post('/logout', [ApiController::class, 'logout']);
    Route::get('/me', [ApiController::class, 'me']);

    // ============================================
    // OUTLET MANAGEMENT (Admin only)
    // ============================================
    Route::middleware(['role:super_admin'])->group(function () {
        Route::post('/outlets', [ApiController::class, 'createOutlet']);
        Route::put('/outlets/{id}', [ApiController::class, 'updateOutlet']);
        Route::delete('/outlets/{id}', [ApiController::class, 'deleteOutlet']);
    });

    // ============================================
    // PAKET MANAGEMENT (Admin only)
    // ============================================
    Route::middleware(['role:super_admin'])->group(function () {
        Route::post('/pakets', [ApiController::class, 'createPaket']);
        Route::put('/pakets/{id}', [ApiController::class, 'updatePaket']);
        Route::delete('/pakets/{id}', [ApiController::class, 'deletePaket']);
    });

    // ============================================
    // USER MANAGEMENT (Admin only)
    // ============================================
    Route::middleware(['role:super_admin'])->group(function () {
        Route::get('/users', [ApiController::class, 'getUsers']);
        Route::post('/users', [ApiController::class, 'createUser']);
        Route::put('/users/{id}', [ApiController::class, 'updateUser']);
        Route::delete('/users/{id}', [ApiController::class, 'deleteUser']);
    });

    
    // ============================================
    // MEMBER MANAGEMENT (Admin & Kasir)
    // ============================================
    Route::middleware(['role:super_admin|kasir'])->group(function () {
        Route::get('/members', [ApiController::class, 'getMembers']);
        Route::get('/members/{id}', [ApiController::class, 'getMember']);
        Route::post('/members', [ApiController::class, 'createMember']);
        Route::put('/members/{id}', [ApiController::class, 'updateMember']);
        Route::delete('/members/{id}', [ApiController::class, 'deleteMember']);
    });
    // ============================================
    // PELANGGAN MANAGEMENT (Admin & Kasir)
    // ============================================
    Route::middleware(['role:super_admin|kasir'])->group(function () {
        Route::get('/pelanggan', [ApiController::class, 'getPelanggan']);
        Route::post('/pelanggan', [ApiController::class, 'createPelanggan']);
        Route::put('/pelanggan/{id}', [ApiController::class, 'updatePelanggan']);
        Route::delete('/pelanggan/{id}', [ApiController::class, 'deletePelanggan']);
    });

    // ============================================
    // TRANSAKSI MANAGEMENT (Admin & Kasir)
    // ============================================
    Route::middleware(['role:super_admin|kasir'])->group(function () {
        Route::get('/transaksi', [ApiController::class, 'getTransaksi']);
        Route::get('/transaksi/{id}', [ApiController::class, 'getTransaksiById']);
        Route::post('/transaksi', [ApiController::class, 'createTransaksi']);
        Route::put('/transaksi/{id}', [ApiController::class, 'updateTransaksi']);
    });

    // Delete transaksi (Admin only)
    Route::middleware(['role:super_admin'])->delete('/transaksi/{id}', [ApiController::class, 'deleteTransaksi']);

    // ============================================
    // LAPORAN (Admin, Kasir, Owner)
    // ============================================
    Route::middleware(['role:super_admin|kasir|owner'])->group(function () {
        Route::get('/laporan/dashboard', [ApiController::class, 'laporanDashboard']);
        Route::get('/laporan/transaksi', [ApiController::class, 'laporanTransaksi']);
        Route::get('/laporan/keuangan', [ApiController::class, 'laporanKeuangan']);
        Route::get('/laporan/paket-terlaris', [ApiController::class, 'laporanPaketTerlaris']);
    });
});
