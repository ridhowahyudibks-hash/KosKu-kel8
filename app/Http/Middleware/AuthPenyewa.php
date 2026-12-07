<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthPenyewa
{
    /**
     * Handle an incoming request.
     * Pastikan hanya penyewa yang sudah login (guard 'penyewa') yang bisa akses.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('penyewa')->check()) {
            return redirect()->route('penyewa.login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
