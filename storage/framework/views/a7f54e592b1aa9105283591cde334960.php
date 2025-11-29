

<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" />

<style>
    .table-wrapper {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .header-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }
    .header-section h4 { font-weight: 700; color: #343a40; }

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
    .search-bar input[type="text"] { flex: 1; }
    .search-bar .btn { padding: 6px 12px; border-radius: 6px; }
    .btn-success { background-color: #198754; color:#fff; }
    .btn-danger { background-color: #dc3545; color:#fff; }

    .table { width:100%; border-collapse: collapse; border-radius: 8px; overflow: hidden; background: #fff; }
    .table th, .table td { padding: 10px; border:1px solid #dee2e6; text-align:center; }
    .table thead { background:#343a40; color:#fff; }

    .action-btn { padding:6px 12px; border-radius:6px; cursor:pointer; border:none; margin-right:5px; }
    .btn-delete { background:#dc3545; color:#fff; }
    .btn-delete:hover { background:#b02a37; }

    .pagination { display:flex; list-style:none; gap:5px; justify-content:flex-end; margin-top:15px; }
    .pagination li { border:1px solid #ccc; border-radius:5px; padding:6px 12px; cursor:pointer; }
    .pagination li.active { background:#198754; color:#fff; border-color:#198754; }
    .pagination li.disabled { color:#aaa; cursor:not-allowed; }
</style>

<div class="container mt-4">
    <div class="table-wrapper">
        <div class="header-section">
            <h4><i class="fas fa-dolly-flatbed"></i> Laporan Barang Masuk</h4>
        </div>

        <div class="search-bar">
            <form action="<?php echo e(route('laporan.masuk')); ?>" method="GET" style="display:flex; flex-wrap:wrap; gap:8px; width:100%; align-items:center;">
                <input type="date" name="tanggal_awal" value="<?php echo e(request('tanggal_awal')); ?>">
                <input type="date" name="tanggal_akhir" value="<?php echo e(request('tanggal_akhir')); ?>">
                <input type="text" name="search" placeholder="Cari nama barang..." value="<?php echo e(request('search')); ?>">
                <button type="submit" class="btn btn-success"><i class="fas fa-filter"></i> Filter</button>
                <?php if(request('search') || request('tanggal_awal') || request('tanggal_akhir')): ?>
                    <a href="<?php echo e(route('laporan.masuk')); ?>" class="btn btn-danger"><i class="fas fa-sync-alt"></i> Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Masuk</th>
                    <th>Tanggal Masuk</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $barangMasuk; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $bm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e(($barangMasuk->currentPage()-1) * $barangMasuk->perPage() + $index + 1); ?></td>
                        <td><?php echo e($bm->barang->nama_barang ?? $bm->nama_barang); ?></td>
                        <td><?php echo e($bm->jumlah); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($bm->tanggal)->format('d M Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($bm->tanggal_input)->format('d M Y')); ?></td>
                        <td>
                            <form action="<?php echo e(route('barang_masuk.destroy', $bm->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="action-btn btn-delete"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data barang masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-end mt-3">
            <ul class="pagination">
                <?php if($barangMasuk->onFirstPage()): ?>
                    <li class="disabled">&laquo;</li>
                <?php else: ?>
                    <li onclick="window.location='<?php echo e($barangMasuk->previousPageUrl()); ?>'">&laquo;</li>
                <?php endif; ?>

                <?php $__currentLoopData = $barangMasuk->getUrlRange(1, $barangMasuk->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="<?php echo e($page == $barangMasuk->currentPage() ? 'active' : ''); ?>" onclick="window.location='<?php echo e($url); ?>'"><?php echo e($page); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php if($barangMasuk->hasMorePages()): ?>
                    <li onclick="window.location='<?php echo e($barangMasuk->nextPageUrl()); ?>'">&raquo;</li>
                <?php else: ?>
                    <li class="disabled">&raquo;</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/laporan/masuk.blade.php ENDPATH**/ ?>