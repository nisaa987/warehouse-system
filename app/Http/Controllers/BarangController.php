<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Generator;
use Milon\Barcode\DNS1D;
use Milon\Barcode\DNS2D;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/dashboard')->with('error', 'Akses ditolak.');
        }

        $search     = $request->search;
        $startDate  = $request->start_date;
        $endDate    = $request->end_date;

        $query = Barang::query();

        if ($search) {
            $query->where('nama_barang', 'like', '%' . $search . '%');
        }

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [$startDate . " 00:00:00", $endDate . " 23:59:59"]);
        } elseif ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $barangs = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $qr = app(Generator::class);
        $barcode1D = new DNS1D();

        foreach ($barangs as $item) {
            $item->qr_code = $qr->size(100)->format('svg')->generate(
    route('barang_keluar.create', $item->id)
);


            $item->barcode = $barcode1D->getBarcodeSVG(
                (string) $item->id,
                'C128',
                2, 60,
                'black',
                true
            );
        }

        return view('barang.index', compact('barangs', 'search', 'startDate', 'endDate'));
    }

    public function show($id)
    {
        $barang = Barang::findOrFail($id);

        $qr = app(Generator::class);
        $barcode1D = new DNS1D();

        $barang->qr_code = $qr->size(150)->format('svg')->generate(
    route('barang_keluar.create', $barang->id)
);


        $barang->barcode = $barcode1D->getBarcodeSVG(
            (string) $barang->id,
            'C128',
            3, 100,
            'black',
            true
        );

        return view('barang.show', compact('barang'));
    }

    public function printQr($id)
    {
        $barang = Barang::findOrFail($id);

        $qr = app(Generator::class);
        $barcode1D = new DNS1D();

        $barang->qr_code = $qr->size(150)->format('svg')->generate(
    route('barang_keluar.create', $barang->id)
);

        $barang->barcode = $barcode1D->getBarcodeSVG(
            (string) $barang->id,
            'C128',
            3, 100,
            'black',
            true
        );

        return view('barang.print-qr', compact('barang'));
    }

public function printBarcode($id)
{
    // dd($id); 
    
    $barang = Barang::findOrFail($id);
    
    $barcode1D = new DNS1D();
    
    $barcodeHTML = $barcode1D->getBarcodeSVG(
        (string) $barang->id,
        'C128',
        2,
        60,
        'black',
        true
    );
    
    return view('barang.print-barcode', [
        'barang' => $barang,
        'barcode' => $barcodeHTML
    ]);
}

    public function create()
    {
        return view('barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'nullable|string|max:50',
            'foto_barang' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $barang = new Barang();
        $barang->nama_barang = $request->nama_barang;
        $barang->stok = $request->stok;
        $barang->satuan_barang = $request->satuan; 
        $barang->tanggal = now();

        if ($request->hasFile('foto_barang')) {
            $file = $request->file('foto_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_barang'), $filename);
            $barang->foto_barang = $filename; 
        }

        $barang->save();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'nullable|string|max:50',
            'foto_barang' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $barang = Barang::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto_barang')) {
            $file = $request->file('foto_barang');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('foto_barang'), $filename);

            $data['foto_barang'] = $filename;
        }

        $barang->update($data);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
    }
}
