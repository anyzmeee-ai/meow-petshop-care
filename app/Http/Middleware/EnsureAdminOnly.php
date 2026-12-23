<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminOnly
{
    /**
     * Restrict route access to Admin and Super Admin accounts only (block Staff with 403).
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (! Auth::user()->isAdmin() || Auth::user()->isStaff()) {
            abort(403, 'Akses terbatas! Fitur ini hanya dapat diakses oleh Admin atau Super Admin.');
        }

        return $next($request);
    }
}
