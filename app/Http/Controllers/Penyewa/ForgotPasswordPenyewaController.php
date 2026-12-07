<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ForgotPasswordPenyewaController extends Controller
{
    /**
     * Tampilkan form permintaan link reset kata sandi penyewa.
     */
    public function showLinkRequestForm()
    {
        if (Auth::guard('penyewa')->check()) {
            return redirect()->route('penyewa.dashboard');
        }

        return view('penyewa.auth.forgot-password');
    }

    /**
     * Kirim tautan reset kata sandi ke email (dan WA jika aktif) penyewa.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format alamat email tidak valid.',
        ]);

        $status = Password::broker('penyewa')->sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('success', 'Tautan reset kata sandi telah dikirim ke email Anda. Silakan periksa kotak masuk atau folder spam.');
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'email' => 'Terlalu banyak permintaan reset sandi. Silakan tunggu 1 menit sebelum mencoba kembali.',
            ])->onlyInput('email');
        }

        return back()->withErrors([
            'email' => 'Alamat email tersebut tidak terdaftar sebagai akun penyewa.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan form buat kata sandi baru berdasarkan token reset.
     */
    public function showResetForm(Request $request, string $token)
    {
        if (Auth::guard('penyewa')->check()) {
            return redirect()->route('penyewa.dashboard');
        }

        return view('penyewa.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    /**
     * Proses penyimpanan kata sandi baru penyewa.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'token'    => 'required|string',
            'email'    => 'required|email',
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'email.required'     => 'Alamat email wajib diisi.',
            'email.email'        => 'Format alamat email tidak valid.',
            'password.required'  => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min'       => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $status = Password::broker('penyewa')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($penyewa, string $password) {
                $penyewa->forceFill([
                    'password' => $password, // auto-hashed via cast
                ])->setRememberToken(Str::random(60));

                $penyewa->save();

                event(new PasswordReset($penyewa));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('penyewa.login')
                ->with('success', 'Kata sandi Anda berhasil diperbarui! Silakan masuk menggunakan kata sandi baru.');
        }

        return back()->withErrors([
            'email' => 'Tautan reset kata sandi tidak valid atau sudah kedaluwarsa. Silakan ajukan permintaan baru.',
        ])->withInput($request->only('email'));
    }
}
