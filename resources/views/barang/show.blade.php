@extends('layouts.app')

@section('content')
<style>
    .detail-container {
        max-width: 700px;
        margin: 40px auto;
        background: #fff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        font-family: 'Segoe UI', sans-serif;
        display: flex;
        align-items: flex-start;
        gap: 20px;
    }

    .foto-barang {
        flex: 0 0 160px;
    }

    .foto-barang img {
        width: 160px;
        height: 160px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    .info-barang {
        flex: 1;
    }

    .info-barang h2 {
        font-size: 22px;
        margin-bottom: 12px;
        color: #333;
    }

    .info-barang p {
        font-size: 16px;
        margin: 6px 0;
        color: #555;
    }

    .btn-back {
        display: inline-block;
        margin-top: 25px;
        padding: 6px 14px;
        background: #e9ecef;
        color: #333;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        transition: background 0.2s;
    }

    .btn-back:hover {
        background: #d6d8db;
    }
</style>

<div class="detail-container">
    <div class="foto-barang">
        @if($barang->foto)
            <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}">
        @else
            <img src="https://via.placeholder.com/160" alt="No Foto">
        @endif
    </div>

    <div class="info-barang">
        <h2>{{ $barang->nama_barang }}</h2>
        <p><strong>Stok:</strong> {{ $barang->stok }}</p>
        <p><strong>Harga:</strong> Rp{{ number_format($barang->harga, 0, ',', '.') }}</p>

        @if($barang->satuan_barang)
            <p><strong>Satuan:</strong> {{ $barang->satuan_barang }}</p>
        @endif

        @if($barang->kategori)
            <p><strong>Kategori:</strong> {{ $barang->kategori }}</p>
        @endif

        @if($barang->deskripsi)
            <p><strong>Deskripsi:</strong> {{ $barang->deskripsi }}</p>
        @endif

        <a href="{{ route('barang.index') }}" class="btn-back">&larr; Kembali</a>
    </div>
</div>
@endsection
