<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    /**
     * Restrict route access strictly to Super Admin accounts (block Admin & Staff with 403).
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (! Auth::user()->isSuperAdmin()) {
            abort(403, 'Akses terbatas! Pengaturan toko hanya dapat diakses oleh Super Admin.');
        }

        return $next($request);
    }
}
