@extends('layouts.app')

@section('content')
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
    }

    .form-container {
        max-width: 600px;
        background: #ffffff;
        padding: 30px 40px;
        margin: 40px auto;
        border-radius: 10px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #333;
    }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: #2c3e50;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .text-danger {
        color: red;
        font-size: 13px;
        margin-top: -10px;
        margin-bottom: 10px;
        display: block;
    }

    .btn-wrapper {
        display: flex;
        justify-content: space-between;
        margin-top: 25px;
    }

    .btn-simpan, .btn-kembali {
        padding: 10px 25px;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
        text-decoration: none;
        transition: 0.3s ease;
        color: #fff;
    }

    .btn-simpan {
        background-color: #28a745;
    }

    .btn-simpan:hover {
        background-color: #218838;
    }

    .btn-kembali {
        background-color: #dc3545;
    }

    .btn-kembali:hover {
        background-color: #c82333;
    }
</style>

<div class="form-container">
    <h2>✏️ Edit Barang</h2>

<form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" required>

    <label>Stok</label>
    <input type="number" name="stok" required>

    <label>Satuan</label>
    <input type="text" name="satuan" placeholder="contoh: pcs, box, botol">

    <label>Foto Barang</label>
    <input type="file" name="foto" accept="image/*">

    <button type="submit">Simpan</button>
</form>
    
    <div class="btn-wrapper">
            <a href="{{ route('barang.index') }}" class="btn-kembali">⬅️ Batal</a>
            <button type="submit" class="btn-simpan">✅ Update</button>
        </div>
    </form>
</div> 

</div>

<script>
    function validasiStok(input) {
        const error = document.getElementById('stok-error');
        const value = parseInt(input.value);

        if (isNaN(value) || value <= 0) {
            error.style.display = 'block';
            input.setCustomValidity("Stok tidak boleh nol atau negatif");
        } else {
            error.style.display = 'none';
            input.setCustomValidity("");
        }
    }
</script>
@endsection
