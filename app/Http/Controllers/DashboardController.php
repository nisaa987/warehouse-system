<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();
        $selectedYear = $request->input('year', now()->year);

        // Ringkasan
        $totalBarang = Barang::count();
        $barangMasukHariIni = BarangMasuk::whereDate('tanggal', $today)->count();
        $barangKeluarHariIni = BarangKeluar::whereDate('tanggal_keluar', $today)->count();
        $stokHabis = Barang::where('stok', 0)->count();
        $reminderStok = Barang::where('stok', '<=', 5)->get();

        // Label bulan
        $bulan = collect(range(1, 12))->map(fn($m) => Carbon::create()->month($m)->format('M'));

        $barangMasuk = collect(range(1, 12))->map(fn($m) =>
            BarangMasuk::whereMonth('tanggal', $m)->whereYear('tanggal', $selectedYear)->count()
        );

        $barangKeluar = collect(range(1, 12))->map(fn($m) =>
            BarangKeluar::whereMonth('tanggal_keluar', $m)->whereYear('tanggal_keluar', $selectedYear)->count()
        );

        $events = [];
        foreach (BarangKeluar::whereYear('tanggal_keluar', $selectedYear)->get() as $keluar) {
            $events[] = [
                'title' => '',
                'start' => $keluar->tanggal_keluar,
                'color' => '#FF6384',
                'extendedProps' => [
                    'nama_barang' => $keluar->nama_barang,
                    'jumlah' => $keluar->jumlah_keluar,
                    'keterangan' => $keluar->keterangan,
                ]
            ];
        }

        return view('dashboard', compact(
            'totalBarang',
            'barangMasukHariIni',
            'barangKeluarHariIni',
            'stokHabis',
            'reminderStok',
            'bulan',
            'barangMasuk',
            'barangKeluar',
            'events',
            'selectedYear'
        ));
    }
}
