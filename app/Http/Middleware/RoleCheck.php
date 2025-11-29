<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleCheck
{
    public function handle($request, Closure $next, $role)
    {
        // Jika belum login
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = Auth::user()->role;

        // Admin bisa akses semua
        if ($userRole === 'admin') {
            return $next($request);
        }

        // Jika role tidak sesuai (misal petugas coba buka halaman admin)
        if ($userRole !== $role) {
            return redirect('/dashboard')->with('error', 'Petugas tidak memiliki Akses untuk membuka halaman ini!');
        }

        return $next($request);
    }
}
