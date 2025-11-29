<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class BlockBarangAccess
{
    public function handle($request, Closure $next)
    {
        if (Auth::user()->role === 'petugas') {
            return redirect()->back()->with('error', 'Petugas tidak diperbolehkan membuka halaman Barang.');
        }

        return $next($request);
    }
}
