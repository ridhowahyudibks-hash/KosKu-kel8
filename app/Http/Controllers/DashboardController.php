<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Pembayaran;
use App\Models\Penyewa;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $statsKamar = [
            'total' => Kamar::count(),
            'kosong' => Kamar::where('status_kamar', 'Kosong')->count(),
            'terisi' => Kamar::where('status_kamar', 'Terisi')->count(),
            'booking' => Kamar::where('status_kamar', 'Booking')->count(),
        ];

        $totalPenyewa = Penyewa::where('status_sewa', 'Aktif')->count();
        $summaryKeuangan = Transaksi::getSummary();
        $pendingBooking = Booking::where('status_booking', 'Menunggu Verifikasi')->count();

        $allKamar = Kamar::orderBy('nomor_kamar')->get();
        $recentTransaksi = Transaksi::latest('tanggal_transaksi')->latest('id')->take(5)->get();
        $pendingBookings = Booking::with('kamar')->where('status_booking', 'Menunggu Verifikasi')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'statsKamar',
            'totalPenyewa',
            'summaryKeuangan',
            'pendingBooking',
            'allKamar',
            'recentTransaksi',
            'pendingBookings'
        ));
    }
}
