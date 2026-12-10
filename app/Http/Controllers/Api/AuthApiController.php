<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthApiController extends Controller
{
    public function health()
    {
        return response()->json([
            'status' => 'ok',
            'app' => Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin'),
            'server_time' => now()->toIso8601String(),
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'device_name' => 'nullable|string|max:100',
        ]);

        $loginField = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($loginField, $credentials['username'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'message' => 'Username atau password yang Anda masukkan salah.',
            ], 422);
        }

        $plainToken = Str::random(60);
        ApiToken::create([
            'user_id' => $user->id,
            'name' => $credentials['device_name'] ?? 'Kos Griya Putri Desktop',
            'token' => hash('sha256', $plainToken),
            'last_used_at' => now(),
        ]);

        return response()->json([
            'token' => $plainToken,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'kos_name' => Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin'),
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
            ],
            'kos_name' => Pengaturan::getVal('nama_kos', 'Kos Griya Putri Berkat Yakin'),
        ]);
    }

    public function logout(Request $request)
    {
        $apiToken = $request->attributes->get('api_token');
        if ($apiToken) {
            $apiToken->delete();
        }

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }
}
