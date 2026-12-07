<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\Penyewa\AuthPenyewaController;
use App\Http\Controllers\Penyewa\DashboardPenyewaController;
use App\Http\Controllers\Penyewa\ForgotPasswordPenyewaController;
use App\Http\Controllers\Penyewa\SocialiteController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Public Routes (Tamu & Calon Penyewa)
Route::get('/', [PublicController::class, 'index'])->name('public.home');
Route::post('/booking', [PublicController::class, 'booking'])->name('public.booking');
Route::get('/cek-booking', [PublicController::class, 'cekBooking'])->name('public.cek_booking');

// Auth Routes (FR01)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Protected Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Kamar (FR02)
    Route::get('/kamar', [KamarController::class, 'index'])->name('kamar.index');
    Route::post('/kamar', [KamarController::class, 'store'])->name('kamar.store');
    Route::put('/kamar/{kamar}', [KamarController::class, 'update'])->name('kamar.update');
    Route::patch('/kamar/{kamar}/status', [KamarController::class, 'updateStatus'])->name('kamar.status');
    Route::delete('/kamar/{kamar}', [KamarController::class, 'destroy'])->name('kamar.destroy');

    // Penyewa (FR03)
    Route::get('/penyewa', [PenyewaController::class, 'index'])->name('penyewa.index');
    Route::post('/penyewa', [PenyewaController::class, 'store'])->name('penyewa.store');
    Route::put('/penyewa/{penyewa}', [PenyewaController::class, 'update'])->name('penyewa.update');
    Route::patch('/penyewa/{penyewa}/akun', [PenyewaController::class, 'updateAkun'])->name('penyewa.akun');
    Route::delete('/penyewa/{penyewa}', [PenyewaController::class, 'destroy'])->name('penyewa.destroy');

    // Booking & DP (FR05)
    Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
    Route::post('/booking/manual', [BookingController::class, 'storeManual'])->name('booking.storeManual');
    Route::patch('/booking/{booking}/verifikasi', [BookingController::class, 'verifikasi'])->name('booking.verifikasi');
    Route::delete('/booking/{booking}', [BookingController::class, 'destroy'])->name('booking.destroy');

    // Pembayaran & Kwitansi (FR04)
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran', [PembayaranController::class, 'store'])->name('pembayaran.store');
    Route::put('/pembayaran/{pembayaran}', [PembayaranController::class, 'update'])->name('pembayaran.update');
    Route::get('/pembayaran/{pembayaran}/kwitansi', [PembayaranController::class, 'kwitansi'])->name('pembayaran.kwitansi');
    Route::delete('/pembayaran/{pembayaran}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');

    // Transaksi Keuangan (FR07)
    Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::put('/transaksi/{transaksi}', [TransaksiController::class, 'update'])->name('transaksi.update');
    Route::delete('/transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

    // WhatsApp Gateway & Notifikasi (FR06)
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::post('/notifikasi/kirim', [NotifikasiController::class, 'kirim'])->name('notifikasi.kirim');

    // Pengaturan Sistem
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil');
    Route::post('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
});

// ============================================================
// Penyewa Auth Routes
// ============================================================
Route::prefix('penyewa')->name('penyewa.')->group(function () {
    // Login, Register & Logout
    Route::get('/login', [AuthPenyewaController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthPenyewaController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
    Route::get('/register', [AuthPenyewaController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthPenyewaController::class, 'register'])->name('register.post');
    Route::post('/logout', [AuthPenyewaController::class, 'logout'])->name('logout');

    // Lupa Sandi / Reset Password Penyewa
    Route::get('/forgot-password', [ForgotPasswordPenyewaController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordPenyewaController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [ForgotPasswordPenyewaController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordPenyewaController::class, 'reset'])->name('password.reset.post')->middleware('throttle:5,1');

    // Google OAuth
    Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    // Apple Sign-In
    Route::get('/auth/apple', [SocialiteController::class, 'redirectToApple'])->name('auth.apple');
    Route::post('/auth/apple/callback', [SocialiteController::class, 'handleAppleCallback'])->name('auth.apple.callback');
    Route::get('/auth/apple/callback', [SocialiteController::class, 'handleAppleCallback'])->name('auth.apple.callback.get');

    // Protected — hanya untuk penyewa yang sudah login
    Route::middleware('auth.penyewa')->group(function () {
        Route::get('/dashboard', [DashboardPenyewaController::class, 'index'])->name('dashboard');
        Route::get('/pembayaran/{pembayaran}/kwitansi', [DashboardPenyewaController::class, 'kwitansi'])->name('pembayaran.kwitansi');
        Route::post('/pembayaran/konfirmasi', [DashboardPenyewaController::class, 'konfirmasiPembayaran'])->name('pembayaran.konfirmasi');
        Route::post('/profil', [DashboardPenyewaController::class, 'updateProfil'])->name('profil.update');
        Route::post('/password', [DashboardPenyewaController::class, 'updatePassword'])->name('password.update');
    });
});
