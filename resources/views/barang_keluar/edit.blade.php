@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5>Edit Transaksi Barang Keluar ({{ $kode ?? '-' }})</h5>
        </div>
        <div class="card-body">

            @if(!isset($trx) || $trx->isEmpty())
                <div class="alert alert-warning">
                    Data transaksi tidak ditemukan.
                </div>
                <a href="{{ route('barang_keluar.index') }}" class="btn btn-secondary">Kembali</a>
            @else
<form action="{{ route('barang_keluar.update', ['kode_transaksi' => $kode]) }}" method="POST">
    @csrf
    @method('PUT')


                    @foreach($trx as $i => $row)
                        <div class="row mb-3 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label">Nama Barang</label>
                                <select name="nama_barang[]" class="form-control" required>
                                    @foreach($barangs as $b)
                                        <option value="{{ $b->nama_barang }}"
                                            {{ $b->nama_barang == $row->nama_barang ? 'selected' : '' }}>
                                            {{ $b->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Jumlah Keluar</label>
                                <input type="number" name="jumlah_keluar[]" class="form-control"
                                       value="{{ $row->jumlah_keluar }}" required min="1">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Keterangan</label>
                                <input type="text" name="keterangan[]" class="form-control"
                                       value="{{ $row->keterangan }}">
                            </div>
                        </div>
                    @endforeach

                    <div class="mb-3">
                        <label class="form-label">Tanggal Keluar</label>
                        <input type="date" name="tanggal_keluar" class="form-control"
                               value="{{ \Carbon\Carbon::parse($trx->first()->tanggal_keluar)->format('Y-m-d') }}" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('barang_keluar.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            @endif

        </div>
    </div>
</div>
@endsection
