<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicController extends Controller
{
    public function index()
    {
        $allKamar = Kamar::orderBy('nomor_kamar')->get();
        $settings = Pengaturan::pluck('nilai', 'kunci')->toArray();

        return view('public.index', compact('allKamar', 'settings'));
    }

    public function booking(Request $request)
    {
        // Pastikan penyewa sudah login sebelum memesan
        if (!Auth::guard('penyewa')->check()) {
            return redirect()->route('penyewa.login')
                ->with('error', 'Silakan masuk atau daftar akun penyewa terlebih dahulu sebelum memesan kamar.');
        }

        $penyewa = Auth::guard('penyewa')->user();

        $validated = $request->validate([
            'kamar_id' => 'required|exists:kamar,id',
            'nama_pemesan' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:30',
            'tanggal_rencana_masuk' => 'required|date',
            'jumlah_dp' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
            'bukti_bayar' => 'nullable|image|max:3072',
        ]);

        if ($request->hasFile('bukti_bayar')) {
            $path = $request->file('bukti_bayar')->store('bukti_dp', 'public');
            $validated['bukti_bayar'] = $path;
        }

        $validated['penyewa_id'] = $penyewa->id;
        $validated['tanggal_booking'] = now()->toDateString();
        $validated['status_booking'] = 'Menunggu Verifikasi';

        $booking = Booking::create($validated);
        Kamar::where('id', $validated['kamar_id'])->update(['status_kamar' => 'Booking']);

        return back()->with('booking_success', [
            'id' => $booking->id,
            'nama' => $booking->nama_pemesan,
            'kamar' => $booking->kamar->nomor_kamar,
            'dp' => $booking->jumlah_dp,
        ]);
    }

    public function cekBooking(Request $request)
    {
        $cari = trim($request->query('cari', ''));
        $hasil = collect();

        if (!empty($cari)) {
            $hasil = Booking::with('kamar')
                ->where('no_telepon', 'like', "%$cari%")
                ->orWhere('id', (int)$cari)
                ->orWhere('nama_pemesan', 'like', "%$cari%")
                ->latest()
                ->get();
        }

        return view('public.cek_booking', compact('cari', 'hasil'));
    }
}
