<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluar';

    protected $fillable = [
        'kode_transaksi', 
        'nama_barang', 
        'nama_pengaju',
        'jumlah_keluar', 
        'tanggal_keluar', 
        'tanggal_input', 
        'keterangan'
    ];

    // relasi ke tabel barang berdasarkan nama_barang
    public function barang() 
    {
        return $this->hasOne(Barang::class, 'nama_barang', 'nama_barang');
    }
}
