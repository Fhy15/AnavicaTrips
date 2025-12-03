<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Session\Session;

class CekLogin
{
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login
        if (!Auth::check()) {
        return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu');
        }

        // Lanjutkan request
        return $next($request);
    }

    protected $except = [
    '/midtrans/callback',
];

}
