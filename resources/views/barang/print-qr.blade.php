<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print QR - {{ $barang->nama_barang }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 50px;
        }
        .qr-box {
            border: 2px solid #333;
            display: inline-block;
            padding: 20px;
            border-radius: 10px;
        }
        h2 {
            margin-bottom: 15px;
        }
        .qr-box svg {
            width: 200px;
            height: 200px;
        }
        @media print {
            button { display: none; }
        }
    </style>
</head>
<body>
    <h2>{{ $barang->nama_barang }}</h2>
    <div class="qr-box">
        {!! $barang->qr_code !!}
    </div>
    <div>
        <button onclick="window.print()">Print</button>
    </div>
</body>
</html>
