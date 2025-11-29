<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasuk;
use App\Models\Barang;
use PDF;

class BarangMasukController extends Controller
{
    public function index()
    {
        $query = BarangMasuk::with('barang')->orderBy('tanggal', 'desc');

        // Filter berdasarkan search
        if ($search = request('search')) {
            $query->whereHas('barang', function($q) use ($search) {
                $q->where('nama_barang', 'like', "%$search%");
            });
        }

        // Filter berdasarkan tanggal
        $start = request('start_date');
        $end = request('end_date');
        if ($start) {
            $query->whereDate('tanggal', '>=', $start);
        }
        if ($end) {
            $query->whereDate('tanggal', '<=', $end);
        }

        // Ambil total jumlah barang sesuai filter tanggal
        $totalJumlah = $query->sum('jumlah');

        // Ambil data dengan pagination
        $barangMasuk = $query->paginate(10)->withQueryString();

        return view('barang_masuk.index', compact('barangMasuk', 'totalJumlah', 'start', 'end'));
    }

    public function create(Request $request)
    {
        $barangs = Barang::all();
        $kode_transaksi = $request->query('kode_transaksi') ?? null;

        $barangMasukSebelumnya = collect();
        if ($kode_transaksi) {
            $barangMasukSebelumnya = BarangMasuk::where('kode_transaksi', $kode_transaksi)
                ->with('barang')
                ->get();
        }

        return view('barang_masuk.create', compact('barangs', 'barangMasukSebelumnya', 'kode_transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|array',
            'nama_barang.*' => 'required|string',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'tanggal_input' => 'nullable|date',
        ]);

        $kode_transaksi = $request->kode_transaksi ?? 'TRX-' . now()->format('YmdHis');

        foreach ($request->nama_barang as $index => $namaBarang) {
            $barang = Barang::where('nama_barang', $namaBarang)->first();

            if ($barang) {
                $jumlahMasuk = (int) $request->jumlah[$index];

                BarangMasuk::create([
                    'kode_transaksi' => $kode_transaksi,
                    'barang_id' => $barang->id,
                    'nama_pengaju' => $request->nama_pengaju ?? '-',
                    'jumlah' => $jumlahMasuk,
                    'tanggal' => $request->tanggal ?? now()->format('Y-m-d'),
                    'tanggal_input' => $request->tanggal_input ?? now()->format('Y-m-d'),
                    'keterangan' => $request->keterangan ?? '-',
                ]);

                // Update stok barang
                $barang->stok += $jumlahMasuk;
                $barang->save();
            }
        }

        return redirect()->route('barang_masuk.index')
            ->with('success', 'Barang masuk berhasil disimpan!');
    }

    public function edit($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $barang = Barang::all();
        return view('barang_masuk.edit', compact('barangMasuk', 'barang'));
    }

    public function update(Request $request, $id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);

        $request->validate([
            'nama_pengaju' => 'nullable|string',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'tanggal_input' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        // Update stok barang
        $barang = Barang::find($barangMasuk->barang_id);
        if ($barang) {
            $barang->stok = $barang->stok - $barangMasuk->jumlah + (int)$request->jumlah;
            $barang->save();
        }

        $barangMasuk->update([
            'nama_pengaju' => $request->nama_pengaju ?? '-',
            'jumlah' => (int)$request->jumlah,
            'tanggal' => $request->tanggal,
            'tanggal_input' => $request->tanggal_input ?? now()->format('Y-m-d'),
            'keterangan' => $request->keterangan ?? '-',
        ]);

        return redirect()->route('barang_masuk.index')->with('success', 'Data barang masuk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id);
        $barang = Barang::find($barangMasuk->barang_id);
        if ($barang) {
            $barang->stok -= $barangMasuk->jumlah;
            $barang->save();
        }

        $barangMasuk->delete();

        return redirect()->route('barang_masuk.index')->with('success', 'Data berhasil dihapus.');
    }

    public function destroyTransaksi($kode_transaksi)
    {
        $barangMasuk = BarangMasuk::where('kode_transaksi', $kode_transaksi)->get();

        if ($barangMasuk->isEmpty()) {
            return redirect()->route('barang_masuk.index')->with('error', 'Transaksi tidak ditemukan.');
        }

        foreach ($barangMasuk as $item) {
            $barang = Barang::find($item->barang_id);
            if ($barang) {
                $barang->stok -= $item->jumlah;
                $barang->save();
            }
        }

        BarangMasuk::where('kode_transaksi', $kode_transaksi)->delete();

        return redirect()->route('barang_masuk.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function strukMultiple($kode_transaksi)
    {
        $barangMasuks = BarangMasuk::where('kode_transaksi', $kode_transaksi)->with('barang')->get();
        return view('barang_masuk.struk-multiple', compact('barangMasuks', 'kode_transaksi'));
    }

public function downloadStrukMultiple($kode_transaksi)
{
    $barangMasuks = BarangMasuk::where('kode_transaksi', $kode_transaksi)
        ->with('barang')
        ->get();

    if ($barangMasuks->isEmpty()) {
        return back()->with('error', 'Data transaksi tidak ditemukan.');
    }

    // Ambil nama pengaju dari data pertama
    $namaPengaju = $barangMasuks->first()->nama_pengaju ?? 'Tanpa Nama';

    // Format nama file
    $fileName = "barang masuk - {$namaPengaju} - {$kode_transaksi}.pdf";

    // Generate PDF
    $pdf = PDF::loadView('barang_masuk.struk-multiple', compact('barangMasuks', 'kode_transaksi'))
        ->setPaper('A4', 'portrait');

    // Download dengan nama file sesuai format
    return $pdf->download($fileName);
}

}
