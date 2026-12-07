<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class AdminDataApiController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'stats_kamar' => [
                'total' => Kamar::count(),
                'kosong' => Kamar::where('status_kamar', 'Kosong')->count(),
                'terisi' => Kamar::where('status_kamar', 'Terisi')->count(),
                'booking' => Kamar::where('status_kamar', 'Booking')->count(),
            ],
            'total_penyewa' => Penyewa::where('status_sewa', 'Aktif')->count(),
            'summary_keuangan' => Transaksi::getSummary(),
            'pending_booking' => Booking::where('status_booking', 'Menunggu Verifikasi')->count(),
            'all_kamar' => Kamar::orderBy('nomor_kamar')->get(),
            'recent_transaksi' => Transaksi::latest('tanggal_transaksi')->latest('id')->take(8)->get(),
            'pending_bookings' => Booking::with('kamar')->where('status_booking', 'Menunggu Verifikasi')->latest()->take(8)->get(),
        ]);
    }

    // --- KAMAR ---
    public function kamarIndex(Request $request)
    {
        $query = Kamar::query();
        if ($status = $request->query('status')) {
            $query->where('status_kamar', $status);
        }

        return response()->json([
            'data' => $query->orderBy('nomor_kamar')->get(),
        ]);
    }

    public function kamarStore(Request $request)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|unique:kamar,nomor_kamar',
            'status_kamar' => 'required|string|in:Kosong,Terisi,Booking',
            'harga_kamar' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|string',
            'tipe_kamar' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|max:3072',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        $kamar = Kamar::create($validated);

        return response()->json(['message' => 'Kamar baru berhasil ditambahkan!', 'data' => $kamar], 201);
    }

    public function kamarUpdate(Request $request, Kamar $kamar)
    {
        $validated = $request->validate([
            'nomor_kamar' => 'required|string|unique:kamar,nomor_kamar,' . $kamar->id,
            'status_kamar' => 'required|string|in:Kosong,Terisi,Booking',
            'harga_kamar' => 'required|numeric|min:0',
            'fasilitas' => 'nullable|string',
            'tipe_kamar' => 'nullable|string',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|max:3072',
        ]);

        if ($request->hasFile('foto')) {
            if ($kamar->foto && Storage::disk('public')->exists($kamar->foto)) {
                Storage::disk('public')->delete($kamar->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        $kamar->update($validated);

        return response()->json(['message' => 'Data kamar berhasil diperbarui!', 'data' => $kamar->fresh()]);
    }

    public function kamarStatus(Request $request, Kamar $kamar)
    {
        $request->validate([
            'status_kamar' => 'required|string|in:Kosong,Terisi,Booking',
        ]);

        $kamar->updateStatus($request->status_kamar);

        return response()->json(['message' => "Status kamar {$kamar->nomor_kamar} berhasil diubah!", 'data' => $kamar->fresh()]);
    }

    public function kamarDestroy(Kamar $kamar)
    {
        if ($kamar->penyewaAktif()->exists()) {
            return response()->json([
                'message' => "Kamar {$kamar->nomor_kamar} tidak dapat dihapus karena masih dihuni oleh penyewa aktif.",
            ], 422);
        }

        if ($kamar->foto && Storage::disk('public')->exists($kamar->foto)) {
            Storage::disk('public')->delete($kamar->foto);
        }

        $kamar->delete();

        return response()->json(['message' => 'Kamar berhasil dihapus.']);
    }

    // --- PENYEWA ---
    public function penyewaIndex(Request $request)
    {
        $query = Penyewa::with('kamar');
        if ($status = $request->query('status')) {
            $query->where('status_sewa', $status);
        }

        return response()->json([
            'data' => $query->latest()->get(),
        ]);
    }

    public function penyewaStore(Request $request)
    {
        $validated = $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'no_telepon'   => 'required|string|max:30',
            'email'        => 'nullable|email|unique:penyewa,email',
            'password'     => ['nullable', 'string', Password::min(8)],
            'alamat'       => 'nullable|string',
            'kamar_id'     => 'nullable|exists:kamar,id',
            'tanggal_masuk'=> 'nullable|date',
            'status_sewa'  => 'required|string|in:Aktif,Keluar',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $penyewa = Penyewa::create($validated);

        if ($penyewa->kamar_id && $penyewa->status_sewa === 'Aktif') {
            Kamar::where('id', $penyewa->kamar_id)->update(['status_kamar' => 'Terisi']);
        }

        return response()->json(['message' => 'Data penyewa berhasil ditambahkan!', 'data' => $penyewa->load('kamar')], 201);
    }

    public function penyewaUpdate(Request $request, Penyewa $penyewa)
    {
        $validated = $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'no_telepon'   => 'required|string|max:30',
            'alamat'       => 'nullable|string',
            'kamar_id'     => 'nullable|exists:kamar,id',
            'tanggal_masuk'=> 'nullable|date',
            'status_sewa'  => 'required|string|in:Aktif,Keluar',
        ]);

        $oldKamarId = $penyewa->kamar_id;
        $newKamarId = $validated['kamar_id'] ?? null;

        $penyewa->update($validated);

        if ($oldKamarId != $newKamarId) {
            if ($oldKamarId && Penyewa::where('kamar_id', $oldKamarId)->where('status_sewa', 'Aktif')->doesntExist()) {
                Kamar::where('id', $oldKamarId)->update(['status_kamar' => 'Kosong']);
            }
            if ($newKamarId && $validated['status_sewa'] === 'Aktif') {
                Kamar::where('id', $newKamarId)->update(['status_kamar' => 'Terisi']);
            }
        }

        if ($validated['status_sewa'] === 'Keluar' && $newKamarId) {
            Kamar::where('id', $newKamarId)->update(['status_kamar' => 'Kosong']);
        }

        return response()->json(['message' => 'Data penyewa berhasil diperbarui!', 'data' => $penyewa->fresh('kamar')]);
    }

    public function penyewaAkun(Request $request, Penyewa $penyewa)
    {
        $validated = $request->validate([
            'email'    => 'required|email|unique:penyewa,email,' . $penyewa->id,
            'password' => ['nullable', 'string', Password::min(8)],
        ]);

        $penyewa->email = $validated['email'];
        if (!empty($validated['password'])) {
            $penyewa->password = $validated['password'];
        }
        $penyewa->save();

        return response()->json(['message' => 'Akun login penyewa berhasil diperbarui!', 'data' => $penyewa->fresh('kamar')]);
    }

    public function penyewaDestroy(Penyewa $penyewa)
    {
        $kamarId = $penyewa->kamar_id;
        $penyewa->delete();

        if ($kamarId && Penyewa::where('kamar_id', $kamarId)->where('status_sewa', 'Aktif')->doesntExist()) {
            Kamar::where('id', $kamarId)->update(['status_kamar' => 'Kosong']);
        }

        return response()->json(['message' => 'Data penyewa berhasil dihapus.']);
    }

    // --- BOOKING ---
    public function bookingIndex(Request $request)
    {
        $query = Booking::with(['kamar', 'penyewa']);
        if ($status = $request->query('status')) {
            $query->where('status_booking', $status);
        }

        return response()->json([
            'data' => $query->latest()->get(),
        ]);
    }

    public function bookingStoreManual(Request $request)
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
            $validated['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti_dp', 'public');
        }

        $validated['tanggal_booking'] = now()->toDateString();
        $validated['status_booking'] = 'Menunggu Verifikasi';

        $booking = Booking::create($validated);
        Kamar::where('id', $validated['kamar_id'])->update(['status_kamar' => 'Booking']);

        return response()->json(['message' => 'Pemesanan kamar berhasil dicatat!', 'data' => $booking->load('kamar')], 201);
    }

    public function bookingVerifikasi(Request $request, Booking $booking)
    {
        $request->validate([
            'status_booking' => 'required|string|in:Disetujui,Ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        $booking->verifikasiDP($request->status_booking, $request->catatan_admin);

        $msg = $request->status_booking === 'Disetujui'
            ? 'Booking berhasil disetujui! Status kamar diubah, data penyewa dibuat, dan transaksi dicatat.'
            : 'Booking telah ditolak dan kamar dikembalikan kosong.';

        return response()->json(['message' => $msg, 'data' => $booking->fresh(['kamar', 'penyewa'])]);
    }

    public function bookingDestroy(Booking $booking)
    {
        if ($booking->status_booking === 'Menunggu Verifikasi' && $booking->kamar && $booking->kamar->status_kamar === 'Booking') {
            $booking->kamar->update(['status_kamar' => 'Kosong']);
        }
        $booking->delete();

        return response()->json(['message' => 'Data booking kamar berhasil dihapus.']);
    }
}
