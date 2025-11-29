<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Barcode - {{ $barang->nama_barang ?? 'Barang' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 50px;
        }
        .barcode-box {
            border: 2px solid #333;
            display: inline-block;
            padding: 20px;
            border-radius: 10px;
        }
        h2 {
            margin-bottom: 15px;
        }
        .barcode-box svg {
            width: 200px; 
            height: 80px;
        }
        .code-text {
            margin-top: 10px;
            font-size: 14px;
            font-weight: bold;
        }
        @media print {
            button { display: none; }
        }
    </style>
</head>
<body>
    
    <h2>{{ $barang->nama_barang }}</h2>
    
    <div class="barcode-box">
        {!! $barcode !!}
        
    </div>
    
    <div>
        <button onclick="window.print()">Cetak Barcode</button>
    </div>
    
</body>
</html>