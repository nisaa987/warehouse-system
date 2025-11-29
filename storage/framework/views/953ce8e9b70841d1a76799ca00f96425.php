

<?php $__env->startSection('content'); ?>
<div class="container" style="max-width:800px; margin-top:40px;">
    <h2>Tambah Barang Keluar <i class="fas fa-arrow-up"></i></h2>

    
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($err); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>

    
    <?php if(isset($barangKeluarSebelumnya) && $barangKeluarSebelumnya->count() > 0): ?>
        <div class="alert alert-info mt-3">
            <strong>Barang yang sudah dikeluarkan pada transaksi ini (<?php echo e($kode_transaksi); ?>):</strong>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Keluar</th>
                    <th>Tanggal Keluar</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $barangKeluarSebelumnya; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $bk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($index + 1); ?></td>
                        <td><?php echo e($bk->nama_barang); ?></td>
                        <td><?php echo e($bk->jumlah_keluar); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($bk->tanggal_keluar)->format('d-m-Y')); ?></td>
                        <td><?php echo e($bk->keterangan ?? '-'); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>

    <form action="<?php echo e(route('barang_keluar.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        
        <?php if(isset($kode_transaksi)): ?>
            <input type="hidden" name="kode_transaksi" value="<?php echo e($kode_transaksi); ?>">
        <?php endif; ?>

        <!-- ✅ Nama Pengaju -->
        <div class="mb-3">
            <label for="nama_pengaju" class="form-label">Nama Pengaju</label>
            <input type="text" 
                   name="nama_pengaju" 
                   class="form-control" 
                   placeholder="Masukkan nama pengaju" 
                   value="<?php echo e(old('nama_pengaju', $barangKeluarSebelumnya->first()->nama_pengaju ?? '')); ?>" 
                   required>
        </div>

        <h5>Barang yang Keluar</h5>
        <div id="barang-container">
            <div class="row mb-3 barang-item">
                <div class="col-md-6">
                    <input list="barangList" 
                           name="nama_barang[]" 
                           class="form-control nama-barang" 
                           placeholder="Nama Barang" 
                           required>
                    <datalist id="barangList">
                        <?php $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($b->nama_barang); ?>" data-stok="<?php echo e($b->stok); ?>"></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </datalist>
                    <small class="text-muted stok-label">Stok sebelumnya: -</small>
                </div>
                <div class="col-md-5">
                    <input type="number" 
                           name="jumlah_keluar[]" 
                           class="form-control jumlah-barang" 
                           placeholder="Jumlah" 
                           min="1" 
                           required>
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger btn-sm remove-barang">X</button>
                </div>
            </div>
        </div>

        <button type="button" class="btn btn-success btn-sm mb-3" id="add-barang">Tambah Barang</button>

        <div class="mb-3">
            <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
            <input type="date" name="tanggal_keluar" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_input" class="form-label">Tanggal Input</label>
            <input type="date" name="tanggal_input" class="form-control" value="<?php echo e(date('Y-m-d')); ?>" required>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?php echo e(route('barang_keluar.index')); ?>" class="btn btn-secondary">Kembali</a>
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
                <input list="barangList" 
                       name="nama_barang[]" 
                       class="form-control nama-barang" 
                       placeholder="Nama Barang" required>
                <datalist id="barangList">
                    <?php $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($b->nama_barang); ?>" data-stok="<?php echo e($b->stok); ?>"></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </datalist>
                <small class="text-muted stok-label">Stok sebelumnya: -</small>
            </div>
            <div class="col-md-5">
                <input type="number" 
                       name="jumlah_keluar[]" 
                       class="form-control jumlah-barang" 
                       placeholder="Jumlah" 
                       min="1" required>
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
        if (e.target.classList.contains('nama-barang')) {
            const input = e.target;
            const selected = [...document.querySelectorAll('#barangList option')]
                .find(opt => opt.value === input.value);
            const stok = selected ? selected.dataset.stok : '-';
            input.closest('.barang-item').querySelector('.stok-label').innerText = 'Stok sebelumnya: ' + stok;
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/barang_keluar/create.blade.php ENDPATH**/ ?>