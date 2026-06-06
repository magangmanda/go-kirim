<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Tentukan dashboard sesuai role
                $dashboard = match (Auth::user()->role) {
                    'admin'  => route('admin.dashboard'),
                    'mitra'  => route('mitra.dashboard'),
                    default  => route('customer.dashboard'),
                };

                // Redirect + flash warning
                return redirect($dashboard)
                    ->with('warning', 'Anda masih dalam sesi sebelumnya. Silakan logout terlebih dahulu jika ingin ganti akun.');
            }
        }

        return $next($request);
    }
}