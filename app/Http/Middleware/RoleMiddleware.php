<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /*
    |--------------------------------------------------------------------------
    | ROLE MIDDLEWARE
    |--------------------------------------------------------------------------
    |
    | Middleware ini memproteksi route berdasarkan role user.
    |
    | Cara pemakaian di route:
    |   ->middleware('role:admin')
    |   ->middleware('role:admin,guru')
    |
    */

    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Jika belum login → redirect ke login
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Jika role tidak sesuai → tampilkan 403
        if (! in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}