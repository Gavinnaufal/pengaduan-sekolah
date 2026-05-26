<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SiswaAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('role') !== 'siswa') {
            return redirect()->route('login')->withErrors(['login' => 'Silakan login sebagai siswa terlebih dahulu.']);
        }

        return $next($request);
    }
}
