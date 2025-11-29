

<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        background-color: #f8f9fa;
    }

    .table-wrapper {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .header-section h4 {
        margin: 0;
        font-weight: bold;
        color: #343a40;
    }

    .btn-tambah {
        background-color: #198754;
        color: white;
        padding: 8px 15px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: bold;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .btn-tambah:hover {
        background-color: #157347;
        color: white;
    }

    .search-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        margin-bottom: 20px;
        padding: 10px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .search-bar input[type="text"],
    .search-bar input[type="date"] {
        padding: 6px 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    .search-bar input[type="text"] {
        flex: 1;
    }

    .search-bar .btn {
        padding: 6px 12px;
        border-radius: 6px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table thead {
        background-color: #343a40;
        color: white;
    }

    table th, table td {
        padding: 10px;
        text-align: center;
        vertical-align: middle;
    }

    table tr:hover {
        background-color: #f1f1f1;
        cursor: pointer;
    }

    .modal-overlay {
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.6);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .modal-box {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        position: relative;
    }

    .close-btn {
        position: absolute;
        top: 10px; right: 14px;
        font-size: 26px;
        color: #555;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-kembali {
        margin-top: 8px;
        display: inline-block;
        padding: 6px 12px;
        background-color: #dee2e6;
        border-radius: 5px;
        font-size: 14px;
        color: #333;
        text-decoration: none;
    }

    .btn-kembali:hover {
        background-color: #ced4da;
    }

    .btn-simpan {
        background-color: #198754;
        color: #fff;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-simpan:hover {
        background-color: #157347;
    }

    .btn-danger {
        background-color: #dc3545;
        color: #fff;
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
    }

    .btn-danger:hover {
        background-color: #b02a37;
    }

    /* Pagination - soft gray style */
.pagination {
    display: flex;
    gap: 6px;
    list-style: none;
    padding: 0;
}

.pagination .page-item {
    border-radius: 6px;
    overflow: hidden;
}

.pagination .page-link {
    display: block;
    padding: 6px 12px;
    color: #495057; /* teks abu gelap */
    background-color: #f8f9fa; /* abu sangat soft / mirip background */
    border: 1px solid #dee2e6;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.2s;
}

.pagination .page-link:hover {
    background-color: #e9ecef; /* sedikit lebih gelap saat hover */
    color: #212529;
}

.pagination .page-item.active .page-link {
    background-color: #ced4da; /* abu medium */
    color: #212529;
    border-color: #adb5bd;
}

.pagination .page-item.disabled .page-link {
    color: #adb5bd;
    cursor: not-allowed;
    background-color: #f8f9fa;
    border-color: #dee2e6;
}

</style>

<div class="container mt-4">
    <div class="table-wrapper">
        <div class="header-section">
            <h4><i class="fas fa-dolly"></i> Data Barang Keluar</h4>
            <a href="<?php echo e(route('barang_keluar.create')); ?>" class="btn-tambah">
                <i class="fas fa-plus-circle"></i> Tambah Barang Keluar
            </a>
        </div>

        <div class="search-bar">
            <form action="<?php echo e(route('barang_keluar.index')); ?>" method="GET" class="w-100 d-flex flex-wrap gap-2 align-items-center">
                <input type="date" name="start_date" value="<?php echo e(request('start_date')); ?>">
                <input type="date" name="end_date" value="<?php echo e(request('end_date')); ?>">
                <input type="text" name="search" placeholder="Cari barang..." value="<?php echo e(request('search')); ?>">
                <button type="submit" class="btn btn-success"><i class="fas fa-filter"></i> Filter</button>
                <?php if(request('search') || request('start_date') || request('end_date')): ?>
                    <a href="<?php echo e(route('barang_keluar.index')); ?>" class="btn btn-danger"><i class="fas fa-sync-alt"></i> Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Transaksi</th>
                    <th>Nama Barang</th>
                    <th>Nama Pengaju</th>
                    <th>Jumlah Keluar</th>
                    <th>Tanggal Keluar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $barangKeluar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr onclick="showDetail(<?php echo e(json_encode($item)); ?>)">
                        <td><?php echo e($loop->iteration + ($barangKeluar->currentPage()-1) * $barangKeluar->perPage()); ?></td>
                        <td><?php echo e($item->kode_transaksi); ?></td>
                        <td><?php echo e($item->nama_barang); ?></td>
                        <td><?php echo e($item->nama_pengaju); ?></td>
                        <td><?php echo e($item->jumlah_keluar); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($item->tanggal_keluar)->format('d/m/Y')); ?></td>
                        <td onclick="event.stopPropagation();">
                            <a href="<?php echo e(route('barang_keluar.strukMultiple', $item->kode_transaksi)); ?>" class="btn btn-warning btn-sm">
                                <i class="fa-solid fa-print"></i>
                            </a>
                            <a href="<?php echo e(route('barang_keluar.downloadStrukMultiple', $item->kode_transaksi)); ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-download"></i>
                            </a>
                            <form action="<?php echo e(route('barang_keluar.destroyTransaksi', $item->kode_transaksi)); ?>" method="POST" style="display:inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus transaksi ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data barang keluar.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

<div class="mt-4 d-flex justify-content-center">
    <nav aria-label="Page navigation">
        <ul class="pagination">
            
            <?php if($barangKeluar->onFirstPage()): ?>
                <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
            <?php else: ?>
                <li class="page-item"><a class="page-link" href="<?php echo e($barangKeluar->previousPageUrl()); ?>">&laquo;</a></li>
            <?php endif; ?>

            
            <?php $__currentLoopData = $barangKeluar->getUrlRange(1, $barangKeluar->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $barangKeluar->currentPage()): ?>
                    <li class="page-item active"><span class="page-link"><?php echo e($page); ?></span></li>
                <?php else: ?>
                    <li class="page-item"><a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a></li>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <?php if($barangKeluar->hasMorePages()): ?>
                <li class="page-item"><a class="page-link" href="<?php echo e($barangKeluar->nextPageUrl()); ?>">&raquo;</a></li>
            <?php else: ?>
                <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

    </div>
</div>


<div id="detailModal" class="modal-overlay">
    <div class="modal-box">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <div class="modal-info">
            <h3 id="viewNamaBarang">-</h3>
            <p><strong>Kode Transaksi:</strong> <span id="viewKode"></span></p>
            <p><strong>Nama Pengaju:</strong> <span id="viewPengaju"></span></p>
            <p><strong>Jumlah Keluar:</strong> <span id="viewJumlah"></span></p>
            <p><strong>Tanggal Keluar:</strong> <span id="viewTanggal"></span></p>
            <p><strong>Keterangan:</strong> <span id="viewKeterangan"></span></p>
            <button class="btn-kembali" onclick="closeModal()">Tutup</button>
        </div>
    </div>
</div>

<script>
function showDetail(item) {
    const modal = document.getElementById('detailModal');
    document.getElementById('viewNamaBarang').innerText = item.nama_barang ?? '-';
    document.getElementById('viewKode').innerText = item.kode_transaksi ?? '-';
    document.getElementById('viewPengaju').innerText = item.nama_pengaju ?? '-';
    document.getElementById('viewJumlah').innerText = item.jumlah_keluar ?? '-';
    document.getElementById('viewTanggal').innerText = new Date(item.tanggal_keluar).toLocaleDateString('id-ID');
    document.getElementById('viewKeterangan').innerText = item.keterangan ?? '-';
    modal.style.display = 'flex';
}

function closeModal() {
    document.getElementById('detailModal').style.display = 'none';
}

window.onclick = function(e) {
    const modal = document.getElementById('detailModal');
    if (e.target === modal) closeModal();
};
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/barang_keluar/index.blade.php ENDPATH**/ ?>