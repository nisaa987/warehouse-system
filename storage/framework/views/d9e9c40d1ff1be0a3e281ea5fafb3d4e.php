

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

    .header-section h4 {
        font-weight: 700;
        color: #343a40;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }

    .table th,
    .table td {
        padding: 10px;
        border: 1px solid #dee2e6;
        text-align: center;
        vertical-align: middle;
    }

    .table thead {
        background: #343a40;
        color: #fff;
    }

    .table img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }

    .btn-action {
        margin: 2px;
    }
</style>

<div class="container mt-4">
    <div class="table-wrapper">
        <div class="header-section">
            <h4><i class="fas fa-users"></i> Daftar User</h4>
            <a href="<?php echo e(route('user.create')); ?>" class="btn btn-success">
                <i class="fas fa-user-plus"></i> Tambah User
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <table class="table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <?php if($user->foto): ?>
                                <img src="<?php echo e(asset('storage/' . $user->foto_user)); ?>" alt="<?php echo e($user->name); ?>">
                            <?php else: ?>
                                <img src="<?php echo e(asset('images/default.jpg')); ?>" alt="Default Foto">
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($user->name); ?></td>
                        <td><?php echo e($user->email); ?></td>
                        <td>
                            <span class="badge bg-primary"><?php echo e(ucfirst($user->role)); ?></span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('user.edit', $user->id)); ?>" class="btn btn-warning btn-sm btn-action">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="<?php echo e(route('user.destroy', $user->id)); ?>" method="POST" style="display:inline-block;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus user ini?')" class="btn btn-danger btn-sm btn-action">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5">Belum ada user.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/user/index.blade.php ENDPATH**/ ?>