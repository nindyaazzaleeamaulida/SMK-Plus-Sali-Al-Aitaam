<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;

/** Pengguna dengan kata sandi awal/sementara wajib menggantinya sebelum memakai fitur lain. */
class WajibGantiSandi
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->wajib_ganti_sandi && Route::has('sandi.awal') && ! $request->routeIs('sandi.awal*', 'logout')) {
            return redirect()->route('sandi.awal');
        }

        return $next($request);
    }
}
