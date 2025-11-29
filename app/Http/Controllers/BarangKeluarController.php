<?php 

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangKeluar;
use App\Models\Barang;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangKeluar::query();

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('tanggal_keluar', [$request->start_date, $request->end_date]);
        }

        if ($request->search) {
            $query->where('nama_barang', 'like', '%' . $request->search . '%');
        }

        $barangKeluar = $query->orderByDesc('tanggal_keluar')->paginate(10);

        return view('barang_keluar.index', compact('barangKeluar'));
    }

    public function create(Request $request, $id = null)
    {
        $barangs = Barang::all();
        $barang = null;

        // jika dipanggil dari "Tambah Barang Lagi"
        $barangKeluarSebelumnya = collect();
        $kode_transaksi = null;

        if ($request->has('kode_transaksi')) {
            $kode_transaksi = $request->kode_transaksi;
            $barangKeluarSebelumnya = BarangKeluar::where('kode_transaksi', $kode_transaksi)->get();
        }

        if ($id) {
            $barang = Barang::find($id);
        }

        return view('barang_keluar.create', compact('barangs', 'barang', 'barangKeluarSebelumnya', 'kode_transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'       => 'required|array',
            'nama_barang.*'     => 'required|string',
            'nama_pengaju'      => 'required|string|max:100',
            'jumlah_keluar'     => 'required|array',
            'jumlah_keluar.*'   => 'required|integer|min:1',
            'tanggal_keluar'    => 'required|date',
            'keterangan'        => 'nullable|string',
            'kode_transaksi'    => 'nullable|string',
        ]);

        // 🔹 Jika form membawa kode_transaksi lama, gunakan itu. Kalau tidak, buat baru
        $kodeTransaksi = $request->input('kode_transaksi') ?: ('TRX-' . time());

        foreach ($request->nama_barang as $key => $nama) {
            $jumlah = $request->jumlah_keluar[$key];

            $barang = Barang::where('nama_barang', $nama)->first();
            if (!$barang) {
                return back()->with('error', "Barang $nama tidak ditemukan.");
            }

            if ($jumlah > $barang->stok) {
                return back()->with('error', "Jumlah keluar untuk $nama melebihi stok tersedia.");
            }

            // Update stok barang
            $barang->stok -= $jumlah;
            $barang->save();

            // Simpan data baru ke tabel barang_keluar
            BarangKeluar::create([
                'kode_transaksi' => $kodeTransaksi,
                'nama_barang'    => $nama,
                'nama_pengaju'   => $request->nama_pengaju,
                'jumlah_keluar'  => $jumlah,
                'tanggal_keluar' => $request->tanggal_keluar,
                'tanggal_input'  => now(),
                'keterangan'     => $request->keterangan ?? null,
            ]);
        }

        // 🔹 Setelah simpan, tampilkan strukMultiple dari transaksi tersebut
        return redirect()->route('barang_keluar.strukMultiple', $kodeTransaksi);
    }

    public function edit(Request $request, $kode_transaksi)
    {
        $trx = BarangKeluar::where('kode_transaksi', $kode_transaksi)->get();

        if ($trx->isEmpty()) {
            return redirect()->route('barang_keluar.index')
                ->with('error', 'Transaksi tidak ditemukan.');
        }

        $barangs = Barang::all();

        return view('barang_keluar.edit', [
            'trx'   => $trx,
            'barangs' => $barangs,
            'kode_transaksi'  => $kode_transaksi
        ]);
    }

    public function update(Request $request, $kode_transaksi)
    {
        $request->validate([
            'nama_barang.*'   => 'required|string',
            'jumlah_keluar.*' => 'required|integer|min:1',
            'tanggal_keluar'  => 'required|date',
        ]);

        $tanggalInput = BarangKeluar::where('kode_transaksi', $kode_transaksi)->value('tanggal_input') ?? now();

        BarangKeluar::where('kode_transaksi', $kode_transaksi)->delete();

        foreach ($request->nama_barang as $i => $nama) {
            BarangKeluar::create([
                'kode_transaksi' => $kode_transaksi,
                'nama_barang'    => $nama,
                'nama_pengaju'   => $request->nama_pengaju ?? 'Tidak diketahui',
                'jumlah_keluar'  => $request->jumlah_keluar[$i],
                'tanggal_keluar' => $request->tanggal_keluar,
                'tanggal_input'  => $tanggalInput,
                'keterangan'     => $request->keterangan[$i] ?? null,
            ]);
        }

        return redirect()->route('barang_keluar.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroyTransaksi($kode)
    {
        $barangKeluars = BarangKeluar::where('kode_transaksi', $kode)->get();

        foreach ($barangKeluars as $bk) {
            $barang = Barang::where('nama_barang', $bk->nama_barang)->first();
            if ($barang) {
                $barang->stok += $bk->jumlah_keluar;
                $barang->save();
            }
            $bk->delete();
        }

        return redirect()->route('barang_keluar.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function struk($id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        return view('barang_keluar.struk', compact('barangKeluar'));
    }

public function strukMultiple($kode)
{
    $barangKeluars = BarangKeluar::with('barang')
        ->where('kode_transaksi', $kode)
        ->get();

    return view('barang_keluar.struk-multiple', compact('barangKeluars', 'kode'));
}

public function downloadStrukMultiple($kode)
{
    $barangKeluars = BarangKeluar::with('barang')
        ->where('kode_transaksi', $kode)
        ->get();

    if ($barangKeluars->isEmpty()) {
        return back()->with('error', 'Data transaksi tidak ditemukan.');
    }

    // Ambil nama pengaju dari data pertama
    $namaPengaju = $barangKeluars->first()->nama_pengaju ?? 'Tanpa Nama';

    // Format nama file yang kamu mau
    $fileName = "barang keluar - {$namaPengaju} - {$kode}.pdf";

    // Generate PDF
    $pdf = Pdf::loadView('barang_keluar.struk-multiple', compact('barangKeluars', 'kode'))
              ->setPaper('A4', 'portrait');

    // Download dengan nama file tersebut
    return $pdf->download($fileName);
}


    public function show($id)
    {
        $barangKeluar = BarangKeluar::findOrFail($id);
        return view('barang_keluar.show', compact('barangKeluar'));
    }

    public function scanPage()
    {
        return view('barang_keluar.scan');
    }
}
