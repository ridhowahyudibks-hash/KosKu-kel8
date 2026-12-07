<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = Kamar::query();

        if ($status) {
            $query->where('status_kamar', $status);
        }

        $listKamar = $query->orderBy('nomor_kamar')->get();

        $stats = [
            'total' => Kamar::count(),
            'kosong' => Kamar::where('status_kamar', 'Kosong')->count(),
            'terisi' => Kamar::where('status_kamar', 'Terisi')->count(),
            'booking' => Kamar::where('status_kamar', 'Booking')->count(),
        ];

        return view('admin.kamar.index', compact('listKamar', 'stats', 'status'));
    }

    public function store(Request $request)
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
            $path = $request->file('foto')->store('kamar', 'public');
            $validated['foto'] = $path;
        }

        Kamar::create($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar baru berhasil ditambahkan!');
    }

    public function update(Request $request, Kamar $kamar)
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
            $path = $request->file('foto')->store('kamar', 'public');
            $validated['foto'] = $path;
        }

        $kamar->update($validated);

        return redirect()->route('admin.kamar.index')->with('success', 'Data kamar berhasil diperbarui!');
    }

    public function updateStatus(Request $request, Kamar $kamar)
    {
        $request->validate([
            'status_kamar' => 'required|string|in:Kosong,Terisi,Booking',
        ]);

        $kamar->updateStatus($request->status_kamar);

        return back()->with('success', "Status kamar {$kamar->nomor_kamar} berhasil diubah!");
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->penyewaAktif()->exists()) {
            return back()->with('error', "Kamar {$kamar->nomor_kamar} tidak dapat dihapus karena masih dihuni oleh penyewa aktif.");
        }

        if ($kamar->foto && Storage::disk('public')->exists($kamar->foto)) {
            Storage::disk('public')->delete($kamar->foto);
        }

        $kamar->delete();

        return redirect()->route('admin.kamar.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
