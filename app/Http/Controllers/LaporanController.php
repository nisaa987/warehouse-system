<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;

class LaporanController extends Controller
{
    // Halaman utama laporan gabungan
public function index(Request $request)
{
    if (Auth::user()->role !== 'admin') {
        return redirect('/dashboard')->with('error', 'Akses ditolak.');
    }

    $tanggalAwal = $request->input('tanggal_awal');
    $tanggalAkhir = $request->input('tanggal_akhir');

    // Barang Masuk — urutkan terbaru
    $barangMasuk = BarangMasuk::when($tanggalAwal && $tanggalAkhir, function ($query) use ($tanggalAwal, $tanggalAkhir) {
            return $query->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
        })
        ->orderBy('tanggal', 'desc')   // ← urutkan tanggal terbaru
        ->get();

    // Barang Keluar — urutkan terbaru
    $barangKeluar = BarangKeluar::when($tanggalAwal && $tanggalAkhir, function ($query) use ($tanggalAwal, $tanggalAkhir) {
            return $query->whereBetween('tanggal_keluar', [$tanggalAwal, $tanggalAkhir]);
        })
        ->orderBy('tanggal_keluar', 'desc')   // ← urutkan tanggal terbaru
        ->get();

    return view('laporan.index', compact('barangMasuk', 'barangKeluar', 'tanggalAwal', 'tanggalAkhir'));
}
    // Laporan stok barang
    public function stok()
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak.');
        }

        $barangs = Barang::all();
        return view('laporan.stok', compact('barangs'));
    }

    // Laporan Barang Masuk
    public function laporanMasuk(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $barangMasuk = BarangMasuk::with('barang')
            ->when($tanggalAwal && $tanggalAkhir, function ($q) use ($tanggalAwal, $tanggalAkhir) {
                return $q->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                return $q->whereHas('barang', function ($q2) use ($request) {
                    $q2->where('nama_barang', 'like', '%' . $request->search . '%');
                });
            })
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('laporan.masuk', compact('barangMasuk', 'tanggalAwal', 'tanggalAkhir'));
    }

    // Laporan Barang Keluar
    public function laporanKeluar(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $barangKeluar = BarangKeluar::when($tanggalAwal && $tanggalAkhir, function ($q) use ($tanggalAwal, $tanggalAkhir) {
                return $q->whereBetween('tanggal_keluar', [$tanggalAwal, $tanggalAkhir]);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                return $q->where('nama_barang', 'like', '%' . $request->search . '%');
            })
            ->orderBy('tanggal_keluar', 'desc')
            ->paginate(10);

        return view('laporan.keluar', compact('barangKeluar', 'tanggalAwal', 'tanggalAkhir'));
    }

    // Laporan gabungan barang masuk & keluar
    public function laporanBarang(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak.');
        }

        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $barangMasuk = BarangMasuk::when($tanggalAwal && $tanggalAkhir, function ($query) use ($tanggalAwal, $tanggalAkhir) {
            return $query->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
        })->get();

        $barangKeluar = BarangKeluar::when($tanggalAwal && $tanggalAkhir, function ($query) use ($tanggalAwal, $tanggalAkhir) {
            return $query->whereBetween('tanggal_keluar', [$tanggalAwal, $tanggalAkhir]);
        })->get();

        return view('laporan.barang', compact('barangMasuk', 'barangKeluar', 'tanggalAwal', 'tanggalAkhir'));
    }

    public function laporanKeluarTanggal($tanggal)
    {
        $keluar = BarangKeluar::whereDate('tanggal_keluar', $tanggal)->get();

        return response()->json([
            'keluar' => $keluar->map(function ($item) {
                return [
                    'nama_barang' => $item->nama_barang,
                    'jumlah' => $item->jumlah,
                    'keterangan' => $item->keterangan,
                ];
            })
        ]);
    }
}
