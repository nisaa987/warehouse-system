@extends('layouts.app')

@section('content')
<div class="container" style="max-width:600px; margin-top:40px;">
    <h2>Tambah Barang Baru <i class="fas fa-box"></i></h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

<form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal Masuk</label>
        <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
    </div>

    <div class="mb-3">
        <label for="nama_barang" class="form-label">Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}" required>
    </div>

    <div class="mb-3">
        <label for="foto_barang" class="form-label">Foto Barang (1:1)</label>
        <input type="file" id="foto_barang" name="foto_barang" class="form-control" accept="image/*" onchange="previewFoto(this)">
    </div>

    <div class="mb-3" id="preview-area" style="display:none;">
        <img id="preview-image" src="#" alt="Preview" style="width:80px; height:80px; object-fit:cover; border-radius:6px; margin-bottom:10px;">
    </div>

    <div class="mb-3">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" class="form-control" min="1" value="{{ old('stok') }}" required>
    </div>

    <div class="mb-3">
        <label for="satuan" class="form-label">Satuan Barang</label>
        <input type="text" id="satuan" name="satuan" class="form-control" value="{{ old('satuan') }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
</form>

</div>

<script>
function previewFoto(input) {
    const preview = document.getElementById('preview-image');
    const container = document.getElementById('preview-area');
    if(input.files && input.files[0]){
        const reader = new FileReader();
        reader.onload = function(e){
            preview.src = e.target.result;
            container.style.display = 'block';
        }
        reader.readAsDataURL(input.files[0]);
    } else {
        container.style.display = 'none';
    }
}
</script>
@endsection
