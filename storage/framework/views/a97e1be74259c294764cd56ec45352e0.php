

<?php $__env->startSection('content'); ?>
<div class="container" style="max-width:600px; margin-top:40px;">
    <h2>Tambah Barang Baru <i class="fas fa-box"></i></h2>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>

<form action="<?php echo e(route('barang.store')); ?>" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>

    <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal Masuk</label>
        <input type="date" id="tanggal" name="tanggal" class="form-control" value="<?php echo e(old('tanggal', date('Y-m-d'))); ?>" required>
    </div>

    <div class="mb-3">
        <label for="nama_barang" class="form-label">Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang" class="form-control" value="<?php echo e(old('nama_barang')); ?>" required>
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
        <input type="number" id="stok" name="stok" class="form-control" min="1" value="<?php echo e(old('stok')); ?>" required>
    </div>

    <div class="mb-3">
        <label for="satuan" class="form-label">Satuan Barang</label>
        <input type="text" id="satuan" name="satuan" class="form-control" value="<?php echo e(old('satuan')); ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?php echo e(route('barang.index')); ?>" class="btn btn-secondary">Kembali</a>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/barang/create.blade.php ENDPATH**/ ?>