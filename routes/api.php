<?php

use App\Http\Controllers\Api\AdminDataApiController;
use App\Http\Controllers\Api\AdminFinanceApiController;
use App\Http\Controllers\Api\AuthApiController;
use Illuminate\Support\Facades\Route;

Route::get('/health', [AuthApiController::class, 'health']);

Route::prefix('admin')->group(function () {
    Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth.api')->group(function () {
        Route::get('/me', [AuthApiController::class, 'me']);
        Route::post('/logout', [AuthApiController::class, 'logout']);
        Route::get('/dashboard', [AdminDataApiController::class, 'dashboard']);

        // Kamar
        Route::get('/kamar', [AdminDataApiController::class, 'kamarIndex']);
        Route::post('/kamar', [AdminDataApiController::class, 'kamarStore']);
        Route::put('/kamar/{kamar}', [AdminDataApiController::class, 'kamarUpdate']);
        Route::post('/kamar/{kamar}', [AdminDataApiController::class, 'kamarUpdate']); // multipart support
        Route::patch('/kamar/{kamar}/status', [AdminDataApiController::class, 'kamarStatus']);
        Route::delete('/kamar/{kamar}', [AdminDataApiController::class, 'kamarDestroy']);

        // Penyewa
        Route::get('/penyewa', [AdminDataApiController::class, 'penyewaIndex']);
        Route::post('/penyewa', [AdminDataApiController::class, 'penyewaStore']);
        Route::put('/penyewa/{penyewa}', [AdminDataApiController::class, 'penyewaUpdate']);
        Route::patch('/penyewa/{penyewa}/akun', [AdminDataApiController::class, 'penyewaAkun']);
        Route::delete('/penyewa/{penyewa}', [AdminDataApiController::class, 'penyewaDestroy']);

        // Booking
        Route::get('/booking', [AdminDataApiController::class, 'bookingIndex']);
        Route::post('/booking/manual', [AdminDataApiController::class, 'bookingStoreManual']);
        Route::patch('/booking/{booking}/verifikasi', [AdminDataApiController::class, 'bookingVerifikasi']);
        Route::delete('/booking/{booking}', [AdminDataApiController::class, 'bookingDestroy']);

        // Pembayaran
        Route::get('/pembayaran', [AdminFinanceApiController::class, 'pembayaranIndex']);
        Route::post('/pembayaran', [AdminFinanceApiController::class, 'pembayaranStore']);
        Route::put('/pembayaran/{pembayaran}', [AdminFinanceApiController::class, 'pembayaranUpdate']);
        Route::post('/pembayaran/{pembayaran}', [AdminFinanceApiController::class, 'pembayaranUpdate']); // multipart support
        Route::get('/pembayaran/{pembayaran}/kwitansi', [AdminFinanceApiController::class, 'pembayaranKwitansi']);
        Route::delete('/pembayaran/{pembayaran}', [AdminFinanceApiController::class, 'pembayaranDestroy']);

        // Transaksi
        Route::get('/transaksi', [AdminFinanceApiController::class, 'transaksiIndex']);
        Route::post('/transaksi', [AdminFinanceApiController::class, 'transaksiStore']);
        Route::put('/transaksi/{transaksi}', [AdminFinanceApiController::class, 'transaksiUpdate']);
        Route::delete('/transaksi/{transaksi}', [AdminFinanceApiController::class, 'transaksiDestroy']);

        // Notifikasi
        Route::get('/notifikasi', [AdminFinanceApiController::class, 'notifikasiIndex']);
        Route::get('/notifikasi/status', [AdminFinanceApiController::class, 'notifikasiStatus']);
        Route::post('/notifikasi/kirim', [AdminFinanceApiController::class, 'notifikasiKirim']);

        // Pengaturan
        Route::get('/pengaturan', [AdminFinanceApiController::class, 'pengaturanIndex']);
        Route::post('/pengaturan/profil', [AdminFinanceApiController::class, 'pengaturanProfil']);
        Route::post('/pengaturan/password', [AdminFinanceApiController::class, 'pengaturanPassword']);
    });
});
