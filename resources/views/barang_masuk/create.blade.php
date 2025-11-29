@extends('layouts.app')

@section('content')
<div class="container" style="max-width:800px; margin-top:40px;">
    <h2>Tambah Barang Masuk <i class="fas fa-arrow-down"></i></h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
    @endif

    @if(isset($barangMasukSebelumnya) && $barangMasukSebelumnya->count() > 0)
        <div class="alert alert-info mt-3">
            <strong>Barang yang sudah masuk pada transaksi ini ({{ $kode_transaksi }}):</strong>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Tanggal Masuk</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barangMasukSebelumnya as $index => $bm)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $bm->barang->nama_barang ?? '-' }}</td>
                        <td>{{ $bm->jumlah ?? '-' }}</td>
                        <td>{{ $bm->tanggal ? \Carbon\Carbon::parse($bm->tanggal)->format('d-m-Y') : '-' }}</td>
                        <td>{{ $bm->keterangan ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <form action="{{ route('barang_masuk.store') }}" method="POST">
        @csrf

        @if(isset($kode_transaksi))
            <input type="hidden" name="kode_transaksi" value="{{ $kode_transaksi }}">
        @endif

        <div class="mb-3">
            <label for="nama_pengaju" class="form-label">Nama Pengaju</label>
            <input type="text" name="nama_pengaju" class="form-control" placeholder="Masukkan nama pengaju (opsional)" value="{{ old('nama_pengaju', $barangMasukSebelumnya->first()->nama_pengaju ?? '') }}">
        </div>

        <h5>Barang yang Masuk</h5>
        <div id="barang-container">
            <div class="row mb-3 barang-item">
                <div class="col-md-6">
                    <input list="barangList" name="nama_barang[]" class="form-control nama-barang" placeholder="Nama Barang" required>
                    <small class="text-muted stok-info">Stok sebelumnya: -</small>
                    <datalist id="barangList">
                        @foreach($barangs as $b)
                            <option value="{{ $b->nama_barang }}" data-stok="{{ $b->stok }}"></option>
                        @endforeach
                    </datalist>
                </div>
                <div class="col-md-5">
                    <input type="number" name="jumlah[]" class="form-control jumlah-barang" placeholder="Jumlah Masuk" min="1" required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-barang">X</button>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-success btn-sm mb-3" id="add-barang">Tambah Barang</button>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_input" class="form-label">Tanggal Input</label>
            <input type="date" name="tanggal_input" class="form-control" value="{{ old('tanggal_input', date('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
            <textarea name="keterangan" class="form-control">{{ old('keterangan') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('barang_masuk.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('barang-container');

    document.getElementById('add-barang').addEventListener('click', function() {
        const newItem = document.createElement('div');
        newItem.classList.add('row', 'mb-3', 'barang-item');
        newItem.innerHTML = `
            <div class="col-md-6">
                <input list="barangList" name="nama_barang[]" class="form-control nama-barang" placeholder="Nama Barang" required>
                <small class="text-muted stok-info">Stok sebelumnya: -</small>
            </div>
            <div class="col-md-5">
                <input type="number" name="jumlah[]" class="form-control jumlah-barang" placeholder="Jumlah Masuk" min="1" required>
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger btn-sm remove-barang">X</button>
            </div>
        `;
        container.appendChild(newItem);
    });

    container.addEventListener('click', function(e) {
        if(e.target && e.target.classList.contains('remove-barang')) {
            const rows = container.querySelectorAll('.barang-item');
            if(rows.length > 1){
                e.target.closest('.barang-item').remove();
            }
        }
    });

    container.addEventListener('input', function(e) {
        if(e.target && e.target.classList.contains('nama-barang')){
            const input = e.target;
            const value = input.value;
            const option = [...input.list.options].find(o => o.value === value);
            const stokInfo = input.parentElement.querySelector('.stok-info');
            stokInfo.textContent = option ? 'Stok sebelumnya: ' + option.dataset.stok : 'Stok sebelumnya: -';
        }
    });
});
</script>
@endsection
