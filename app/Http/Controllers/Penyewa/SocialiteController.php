<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Penyewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    /**
     * Redirect ke halaman OAuth Google.
     */
    public function redirectToGoogle()
    {
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('penyewa.login')
                ->with('error', 'Google Sign-In belum dikonfigurasi di file .env. Silakan baca OAUTH_SETUP_GUIDE.md untuk petunjuk aktivasi.');
        }

        try {
            return Socialite::driver('google')
                ->scopes(['email', 'profile'])
                ->redirect();
        } catch (\Exception $e) {
            return redirect()->route('penyewa.login')
                ->with('error', 'Gagal menghubungkan ke layanan Google: ' . $e->getMessage());
        }
    }

    /**
     * Handle callback dari Google OAuth.
     */
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('penyewa.login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi atau gunakan email & password.');
        }

        $email = $googleUser->getEmail();
        
        if (!$email) {
            return redirect()->route('penyewa.login')
                ->with('error', 'Akun Google tidak memiliki email yang dapat diverifikasi.');
        }

        // Cari akun berdasarkan google_id atau email
        $penyewa = Penyewa::where('google_id', $googleUser->getId())->first();
        
        if (!$penyewa) {
            $penyewa = Penyewa::where('email', $email)->first();
        }

        if ($penyewa) {
            // Akun sudah ada — hubungkan google_id jika belum terhubung
            $updateData = [];
            if (!$penyewa->google_id) {
                $updateData['google_id'] = $googleUser->getId();
                $updateData['provider']  = 'google';
            }
            if (!$penyewa->avatar && $googleUser->getAvatar()) {
                $updateData['avatar'] = $googleUser->getAvatar();
            }
            if (!empty($updateData)) {
                $penyewa->update($updateData);
            }
        } else {
            // Buat akun baru dari Google
            $penyewa = Penyewa::create([
                'nama_penyewa'   => $googleUser->getName() ?? 'Pengguna Google',
                'email'          => $email,
                'google_id'      => $googleUser->getId(),
                'provider'       => 'google',
                'avatar'         => $googleUser->getAvatar(),
                'provider_token' => $googleUser->token,
                'password'       => null, // OAuth user — tidak butuh password lokal
                'status_sewa'    => 'Aktif',
                'no_telepon'     => '',
            ]);
        }

        // Login penyewa via guard
        Auth::guard('penyewa')->login($penyewa, true);
        $request->session()->regenerate();

        return redirect()->route('penyewa.dashboard')
            ->with('success', 'Selamat datang, ' . $penyewa->nama_penyewa . '! Berhasil masuk dengan Google.');
    }

    /**
     * Redirect ke halaman OAuth Apple.
     */
    public function redirectToApple()
    {
        if (empty(config('services.apple.client_id'))) {
            return redirect()->route('penyewa.login')
                ->with('error', 'Sign in with Apple belum dikonfigurasi di file .env. Silakan baca OAUTH_SETUP_GUIDE.md untuk petunjuk aktivasi.');
        }

        try {
            return Socialite::driver('apple')
                ->scopes(['name', 'email'])
                ->redirect();
        } catch (\Exception $e) {
            return redirect()->route('penyewa.login')
                ->with('error', 'Gagal menghubungkan ke layanan Apple: ' . $e->getMessage());
        }
    }

    /**
     * Handle callback dari Apple Sign-In.
     * 
     * CATATAN: Apple hanya mengirimkan nama & email pada autentikasi PERTAMA.
     * Pada login berikutnya, nama tidak akan dikirimkan lagi.
     * Email yang dikirim bisa berupa private relay: xxx@privaterelay.appleid.com
     */
    public function handleAppleCallback(Request $request)
    {
        try {
            $appleUser = Socialite::driver('apple')->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('penyewa.login')
                ->with('error', 'Login dengan Apple ID gagal atau dibatalkan. Silakan coba lagi.');
        }

        $appleId = $appleUser->getId();
        $email   = $appleUser->getEmail();

        // Cari akun berdasarkan apple_id
        $penyewa = Penyewa::where('apple_id', $appleId)->first();

        // Jika belum ada apple_id, cari via email jika tersedia
        if (!$penyewa && !empty($email)) {
            $penyewa = Penyewa::where('email', $email)->first();
        }

        if ($penyewa) {
            // Update apple_id jika belum terisi
            if (!$penyewa->apple_id) {
                $penyewa->update([
                    'apple_id' => $appleId,
                    'provider' => 'apple',
                ]);
            }
        } else {
            // Akun baru dari Apple
            // Apple user name bisa berupa object jika dikirim pertama kali
            $name = 'Pengguna Apple';
            if (isset($appleUser->user['name'])) {
                $firstName = $appleUser->user['name']['firstName'] ?? '';
                $lastName  = $appleUser->user['name']['lastName'] ?? '';
                $name = trim($firstName . ' ' . $lastName) ?: 'Pengguna Apple';
            } elseif ($appleUser->getName()) {
                $name = $appleUser->getName();
            }

            $penyewa = Penyewa::create([
                'nama_penyewa'   => $name,
                'email'          => $email ?? ($appleId . '@privaterelay.appleid.com'),
                'apple_id'       => $appleId,
                'provider'       => 'apple',
                'provider_token' => $appleUser->token ?? null,
                'password'       => null,
                'status_sewa'    => 'Aktif',
                'no_telepon'     => '',
            ]);
        }

        // Login penyewa via guard
        Auth::guard('penyewa')->login($penyewa, true);
        $request->session()->regenerate();

        return redirect()->route('penyewa.dashboard')
            ->with('success', 'Selamat datang, ' . $penyewa->nama_penyewa . '! Berhasil masuk dengan Apple ID.');
    }
}
