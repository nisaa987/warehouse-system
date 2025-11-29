<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('barang_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 50)->unique(); // kode unik untuk transaksi
            $table->string('nama_barang');
            $table->string('nama_pengaju')->nullable();
            $table->integer('jumlah_keluar');
            $table->date('tanggal_keluar');
            $table->dateTime('tanggal_input'); // lebih tepat pakai datetime
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_keluar');
    }
};
