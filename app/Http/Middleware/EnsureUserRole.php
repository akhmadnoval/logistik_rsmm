<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if ($user->isUnit()) {
            Auth::guard('web')->logout();

            return redirect()->guest(route('login'))
                ->withErrors(['username' => 'Sesi akun unit tidak memiliki akses admin. Silakan masuk dengan akun Admin / Petugas Gudang.']);
        }

        // Normalize roles: 'admin' and 'super_admin' have full administrative and warehouse access
        if (in_array($user->role, ['super_admin', 'admin'], true)) {
            return $next($request);
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
