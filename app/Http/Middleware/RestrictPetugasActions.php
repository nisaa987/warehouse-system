<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RestrictPetugasActions
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->role === 'petugas') {

            // ❌ Petugas tidak boleh akses halaman Barang
            if ($request->is('barang') || $request->is('barang/*')) {
                return redirect()->back()->with('error', 'Petugas tidak memiliki Akses membuka halaman Data Barang.');
            }

            // ❌ Petugas tidak boleh tambah, edit, hapus barang masuk/keluar
            if (
                // Barang Masuk
                $request->is('barang_masuk/create') ||
                $request->is('barang_masuk/*/edit') ||
                ($request->is('barang_masuk') && $request->method() === 'POST') ||
                ($request->is('barang_masuk/*') && in_array($request->method(), ['PUT', 'PATCH', 'DELETE'])) ||

                // Barang Keluar
                $request->is('barang_keluar/create') ||
                $request->is('barang_keluar/*/edit') ||
                ($request->is('barang_keluar') && $request->method() === 'POST') ||
                ($request->is('barang_keluar/*') && in_array($request->method(), ['PUT', 'PATCH', 'DELETE']))
            ) {
                return redirect()->back()->with('error', 'Petugas tidak diizinkan menambah, mengedit, atau menghapus data.');
            }
        }

        return $next($request);
    }
}
