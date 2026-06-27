<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KelasSession
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('kelas_id')) {
            return redirect()->route('murid.gabung')->with('error', 'Silakan masukkan kode kelas terlebih dahulu.');
        }
        return $next($request);
    }
}
