<?php

namespace App\Http\Middleware;

use App\Models\Unit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateQrToken
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->route('token');
        $unit = Unit::where('qr_token', $token)->where('is_active', true)->first();

        if (! $unit) {
            abort(404, 'Unit tidak ditemukan atau tidak aktif.');
        }

        $request->merge(['unit' => $unit]);

        return $next($request);
    }
}
