<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Jika user sudah login dan rolenya sesuai, izinkan lewat
        if (auth()->check() && auth()->user()->role == $role) {
            return $next($request);
        }

        // Jika bukan admin, tendang ke halaman dashboard dengan pesan error
        return redirect('/home')->with('error', 'Anda tidak punya akses ke halaman tersebut.');
    }
}
