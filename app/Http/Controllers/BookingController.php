<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kamar;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = Booking::with(['kamar', 'penyewa']);

        if ($status) {
            $query->where('status_booking', $status);
        }

        $listBooking = $query->latest()->get();
        $kamarKosong = Kamar::where('status_kamar', 'Kosong')->orderBy('nomor_kamar')->get();

        return view('admin.booking.index', compact('listBooking', 'kamarKosong', 'status'));
    }

    public function storeManual(Request $request)
    {
        $validated = $request->validate([
            'kamar_id' => 'required|exists:kamar,id',
            'nama_pemesan' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:30',
            'tanggal_rencana_masuk' => 'nullable|date',
            'jumlah_dp' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
            'bukti_bayar' => 'nullable|image|max:3072',
        ]);

        if ($request->hasFile('bukti_bayar')) {
            $path = $request->file('bukti_bayar')->store('bukti_dp', 'public');
            $validated['bukti_bayar'] = $path;
        }

        $validated['tanggal_booking'] = now()->toDateString();
        $validated['status_booking'] = 'Menunggu Verifikasi';

        $booking = Booking::create($validated);
        Kamar::where('id', $validated['kamar_id'])->update(['status_kamar' => 'Booking']);

        return redirect()->route('admin.booking.index')->with('success', 'Pemesanan kamar berhasil dicatat!');
    }

    public function verifikasi(Request $request, Booking $booking)
    {
        $request->validate([
            'status_booking' => 'required|string|in:Disetujui,Ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        $booking->verifikasiDP($request->status_booking, $request->catatan_admin);

        $msg = $request->status_booking === 'Disetujui'
            ? 'Booking berhasil disetujui! Status kamar diubah, data penyewa dibuat, transaksi dicatat, dan notifikasi WhatsApp telah dikirim.'
            : 'Booking telah ditolak dan kamar dikembalikan kosong.';

        return redirect()->route('admin.booking.index')->with('success', $msg);
    }

    public function destroy(Booking $booking)
    {
        if ($booking->status_booking === 'Menunggu Verifikasi') {
            if ($booking->kamar && $booking->kamar->status_kamar === 'Booking') {
                $booking->kamar->update(['status_kamar' => 'Kosong']);
            }
        }
        $booking->delete();

        return redirect()->route('admin.booking.index')->with('success', 'Data booking kamar berhasil dihapus.');
    }
}
