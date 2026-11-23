<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WajibGantiPassword
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $pelanggan = $request->user();

        if ($pelanggan && $pelanggan->harus_ganti_password) {
            return response()->json([
                'message' => 'Silakan ganti password terlebih dahulu.',
                'harus_ganti_password' => true,
            ], 403);
        }

        return $next($request);
    }
}
