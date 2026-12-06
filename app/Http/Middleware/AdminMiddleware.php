<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Jika belum login (Guest)
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        // 2. Jika akun login adalah pelanggan (bukan admin, staff, atau superadmin)
        if (! Auth::user()->isAdmin()) {
            return redirect()->route('home')->with('error', 'Akses ditolak! Halaman ini hanya dapat diakses oleh admin atau pengelola toko.');
        }

        return $next($request);
    }
}
