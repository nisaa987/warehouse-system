

<?php $__env->startSection('content'); ?>
<div class="container mt-4" style="max-width: 600px;">
    <h3>Edit User</h3>

    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('user.update', $user->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required value="<?php echo e(old('name', $user->name)); ?>">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required value="<?php echo e(old('email', $user->email)); ?>">
        </div>

        <div class="mb-3">
            <label>Password Baru (opsional)</label>
            <input type="password" name="password" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="">-- Pilih Role --</option>
                <option value="admin" <?php echo e((old('role', $user->role) == 'admin') ? 'selected' : ''); ?>>Admin</option>
                <option value="petugas" <?php echo e((old('role', $user->role) == 'petugas') ? 'selected' : ''); ?>>Petugas</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Foto Profil</label><br>
            <?php if($user->foto): ?>
                <img src="<?php echo e(asset('storage/foto_user/'.$user->foto)); ?>" alt="Foto Profil" width="70" height="70" style="border-radius:50%; object-fit:cover; margin-bottom:10px;">
            <?php else: ?>
                <img src="<?php echo e(asset('images/default-profile.png')); ?>" alt="Foto Default" width="70" height="70" style="border-radius:50%; object-fit:cover; margin-bottom:10px;">
            <?php endif; ?>
            <input type="file" name="foto" class="form-control mt-2" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?php echo e(route('user.index')); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/user/edit.blade.php ENDPATH**/ ?>