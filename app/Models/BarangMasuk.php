<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';

    protected $fillable = [
        'kode_transaksi',
        'barang_id',
        'nama_pengaju',
        'jumlah',
        'tanggal',
        'tanggal_input',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'datetime',
        'tanggal_input' => 'datetime',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
