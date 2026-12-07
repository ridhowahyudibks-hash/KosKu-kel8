<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (!$plainToken) {
            return response()->json([
                'message' => 'Unauthenticated. Token diperlukan.',
            ], 401);
        }

        $hashed = hash('sha256', $plainToken);
        $apiToken = ApiToken::with('user')->where('token', $hashed)->first();

        if (!$apiToken || !$apiToken->user) {
            return response()->json([
                'message' => 'Token tidak valid atau sudah dicabut.',
            ], 401);
        }

        $apiToken->forceFill(['last_used_at' => now()])->save();
        Auth::setUser($apiToken->user);
        $request->attributes->set('api_token', $apiToken);

        return $next($request);
    }
}
