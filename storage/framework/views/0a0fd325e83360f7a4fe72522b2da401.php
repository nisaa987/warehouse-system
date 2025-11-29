<?php
    use Illuminate\Support\Str;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Barang Keluar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 20px;
            color: #000;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 2px 0;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th {
            background: #f2f2f2;
        }
        .actions {
            position: fixed;
            bottom: 20px;
            left: 20px;
            display: flex;
            gap: 10px;
        }
        .actions button {
            padding: 8px 15px;
            border: 1px solid #000;
            border-radius: 5px;
            background-color: #fff;
            color: #000;
            cursor: pointer;
            font-weight: bold;
        }
        .actions button:hover {
            background-color: #f0f0f0;
        }
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div id="strukArea">
        <div class="header">
            <h2>PT.ForIT Asta Solusindo - SIDNet</h2>
            <p>Jl. Kerkof No.35A, Cibeber, Kec. Cimahi Sel., Kota Cimahi, Jawa Barat 40532</p>
            <p>Telp: 123456789</p>
        </div>

        <h3 style="text-align:center;">Struk Barang Keluar</h3>

        <p><strong>Kode Transaksi:</strong> <?php echo e($kode); ?></p>
        <p><strong>Nama Pengaju:</strong> <?php echo e($barangKeluars->first()->nama_pengaju ?? '-'); ?></p>
        <p><strong>Tanggal Cetak:</strong> <?php echo e(now()->format('d-m-Y')); ?></p>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Keluar</th>
                    <th>Sisa Stok</th>
                    <th>Tanggal Keluar</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $barangKeluars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $bk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $barang = \App\Models\Barang::where('nama_barang', $bk->nama_barang)->first();
                    $sisaStok = $barang ? $barang->stok : '-';
                ?>
                <tr>
                    <td><?php echo e($index + 1); ?></td>
                    <td><?php echo e($bk->nama_barang); ?></td>
                    <td><?php echo e($bk->jumlah_keluar); ?></td>
                    <td><?php echo e($sisaStok); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($bk->tanggal_keluar)->format('d-m-Y')); ?></td>
                    <td><?php echo e($bk->keterangan ?? '-'); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="6" style="text-align:center;">Tidak ada data</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="actions no-print">
        <button onclick="printWithAutoFileName()">🖨 Cetak Manual</button>
        <button onclick="window.location.href='<?php echo e(route('barang_keluar.create', ['kode_transaksi' => $kode])); ?>'">➕ Tambah Barang Lagi</button>
        <button onclick="window.location.href='<?php echo e(route('barang_keluar.index')); ?>'">⬅️ Kembali ke Daftar</button>
    </div>

    <script>
        function printWithAutoFileName() {
            const namaPengaju = "<?php echo e($barangKeluars->first()->nama_pengaju ?? 'Tanpa Nama'); ?>";
            const kodeTransaksi = "<?php echo e($kode); ?>";

            // buat nama file otomatis
            const safeNama = namaPengaju.replace(/[\/\\:<>\"|?*]/g, '').trim();
            const fileName = `barang keluar - ${safeNama} - ${kodeTransaksi}`;

            // ubah title halaman → jadi nama file otomatis di print dialog
            document.title = fileName;

            // buka dialog print (user bisa pilih printer / save as PDF)
            window.print();

            // setelah print selesai, kembalikan title semula
            setTimeout(() => {
                document.title = "Struk Barang Keluar";
            }, 2000);
        }
    </script>
</body>
</html>
<?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/barang_keluar/struk-multiple.blade.php ENDPATH**/ ?>