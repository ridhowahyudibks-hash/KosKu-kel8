<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class PenyewaController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = Penyewa::with('kamar');

        if ($status) {
            $query->where('status_sewa', $status);
        }

        $listPenyewa = $query->latest()->get();
        $kamarKosong = Kamar::where('status_kamar', 'Kosong')->orderBy('nomor_kamar')->get();
        $allKamar = Kamar::orderBy('nomor_kamar')->get();

        return view('admin.penyewa.index', compact('listPenyewa', 'kamarKosong', 'allKamar', 'status'));
    }

    public function store(Request $request)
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

        // Jangan simpan password jika kosong
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $penyewa = Penyewa::create($validated);

        if ($penyewa->kamar_id && $penyewa->status_sewa === 'Aktif') {
            Kamar::where('id', $penyewa->kamar_id)->update(['status_kamar' => 'Terisi']);
        }

        return redirect()->route('admin.penyewa.index')->with('success', 'Data penyewa berhasil ditambahkan!');
    }

    public function update(Request $request, Penyewa $penyewa)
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

        // Jika kamar berubah
        if ($oldKamarId != $newKamarId) {
            if ($oldKamarId) {
                // Periksa apakah masih ada penyewa lain di kamar lama
                if (Penyewa::where('kamar_id', $oldKamarId)->where('status_sewa', 'Aktif')->doesntExist()) {
                    Kamar::where('id', $oldKamarId)->update(['status_kamar' => 'Kosong']);
                }
            }
            if ($newKamarId && $validated['status_sewa'] === 'Aktif') {
                Kamar::where('id', $newKamarId)->update(['status_kamar' => 'Terisi']);
            }
        }

        if ($validated['status_sewa'] === 'Keluar' && $newKamarId) {
            Kamar::where('id', $newKamarId)->update(['status_kamar' => 'Kosong']);
        }

        return redirect()->route('admin.penyewa.index')->with('success', 'Data penyewa berhasil diperbarui!');
    }

    /**
     * Update email & password akun login penyewa (dari tombol kunci di panel admin).
     */
    public function updateAkun(Request $request, Penyewa $penyewa)
    {
        $validated = $request->validate([
            'email'    => 'required|email|unique:penyewa,email,' . $penyewa->id,
            'password' => ['nullable', 'string', Password::min(8)],
        ]);

        $penyewa->email = $validated['email'];
        if (!empty($validated['password'])) {
            $penyewa->password = $validated['password']; // hashed via cast
        }
        $penyewa->save();

        return redirect()->route('admin.penyewa.index')
            ->with('success', 'Akun login untuk ' . $penyewa->nama_penyewa . ' berhasil diperbarui!');
    }

    public function destroy(Penyewa $penyewa)
    {
        $kamarId = $penyewa->kamar_id;
        $penyewa->delete();

        if ($kamarId && Penyewa::where('kamar_id', $kamarId)->where('status_sewa', 'Aktif')->doesntExist()) {
            Kamar::where('id', $kamarId)->update(['status_kamar' => 'Kosong']);
        }

        return redirect()->route('admin.penyewa.index')->with('success', 'Data penyewa berhasil dihapus.');
    }
}
