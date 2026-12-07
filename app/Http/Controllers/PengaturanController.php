<?php

namespace App\Http\Controllers;

use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    public function index()
    {
        $settings = Pengaturan::pluck('nilai', 'kunci')->toArray();
        return view('admin.pengaturan.index', compact('settings'));
    }

    public function updateProfil(Request $request)
    {
        $fields = ['nama_kos', 'alamat_kos', 'no_wa_admin', 'nama_pemilik', 'wa_token', 'no_rekening'];
        foreach ($fields as $f) {
            Pengaturan::setVal($f, $request->input($f, ''));
        }

        return back()->with('success', 'Pengaturan profil kos dan token WA Gateway berhasil disimpan!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Password lama salah.']);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return back()->with('success', 'Password akun berhasil diubah!');
    }
}
