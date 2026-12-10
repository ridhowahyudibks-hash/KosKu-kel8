<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthPenyewaController extends Controller
{
    /**
     * Tampilkan halaman login penyewa.
     */
    public function showLogin()
    {
        if (Auth::guard('penyewa')->check()) {
            return redirect()->route('penyewa.dashboard');
        }

        return view('penyewa.auth.login');
    }

    /**
     * Proses login penyewa (via email + password).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('penyewa')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $penyewa = Auth::guard('penyewa')->user();

            // Kalau ada redirect intended (misal dari halaman booking), ikuti ke sana
            $intended = $request->session()->pull('url.intended');
            return redirect($intended ?? route('penyewa.dashboard'))
                ->with('success', 'Selamat datang, ' . $penyewa->nama_penyewa . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan halaman daftar akun penyewa.
     */
    public function showRegister()
    {
        if (Auth::guard('penyewa')->check()) {
            return redirect()->route('penyewa.dashboard');
        }

        return view('penyewa.auth.register');
    }

    /**
     * Proses pendaftaran akun penyewa baru.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_penyewa' => 'required|string|max:255',
            'no_telepon'   => 'required|string|max:30',
            'email'        => 'required|email|unique:penyewa,email',
            'password'     => ['required', 'confirmed', Password::min(8)],
            'alamat'       => 'nullable|string|max:500',
            'foto_ktp'     => 'required|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], [
            'email.unique'             => 'Email ini sudah terdaftar. Silakan login atau gunakan email lain.',
            'password.confirmed'       => 'Konfirmasi password tidak cocok.',
            'password.min'             => 'Password minimal 8 karakter.',
            'foto_ktp.required'        => 'Foto KTP wajib diunggah untuk verifikasi identitas.',
            'foto_ktp.image'           => 'File KTP harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto_ktp.mimes'           => 'Format foto KTP harus JPG, JPEG, PNG, atau WEBP.',
            'foto_ktp.max'             => 'Ukuran foto KTP maksimal 3 MB.',
        ]);

        $ktpPath = $request->file('foto_ktp')->store('ktp_penyewa', 'public');

        $penyewa = Penyewa::create([
            'nama_penyewa' => $validated['nama_penyewa'],
            'no_telepon'   => $validated['no_telepon'],
            'email'        => $validated['email'],
            'password'     => $validated['password'], // auto-hashed via cast
            'alamat'       => $validated['alamat'] ?? null,
            'foto_ktp'     => $ktpPath,
            'status_sewa'  => 'Aktif',
        ]);

        // Auto login setelah daftar
        Auth::guard('penyewa')->login($penyewa);
        $request->session()->regenerate();

        return redirect()->route('penyewa.dashboard')
            ->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $penyewa->nama_penyewa . ' 🎉');
    }

    /**
     * Logout penyewa.
     */
    public function logout(Request $request)
    {
        Auth::guard('penyewa')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('penyewa.login')
            ->with('success', 'Anda telah berhasil keluar.');
    }
}
