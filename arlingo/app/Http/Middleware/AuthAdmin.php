<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('guru_id') || session('role') !== 'admin') {
            return redirect()->route('guru.login')->with('error', 'Silakan login sebagai admin terlebih dahulu.');
        }
        return $next($request);
    }
}
