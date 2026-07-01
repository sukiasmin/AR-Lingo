<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthGuru
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('guru_id') || session('role') !== 'guru') {
            return redirect()->route('guru.login')->with('error', 'Silakan login terlebih dahulu.');
        }
        return $next($request);
    }
}
