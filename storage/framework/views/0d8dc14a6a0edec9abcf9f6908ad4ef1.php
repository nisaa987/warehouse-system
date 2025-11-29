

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

    .btn-tambah i {
        margin-right: 5px;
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
        padding: 8px;
        text-align: center;
        vertical-align: middle;
    }

    .img-thumb {
        width: 45px;
        height: 45px;
        object-fit: cover;
        border-radius: 4px;
    }

    td.qr-code svg {
        width: 80px;
        height: 80px;
        display: inline-block;
    }

    /* Modal */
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
        display: flex;
        gap: 20px;
        position: relative;
    }

    .modal-box img {
        width: 160px;
        height: 160px;
        object-fit: cover;
        border-radius: 10px;
    }

    .modal-info {
        flex: 1;
    }

    .modal-info input[type="text"],
    .modal-info input[type="number"],
    .modal-info input[type="file"],
    .modal-info input[type="date"] {
        width: 100%;
        padding: 6px;
        font-size: 14px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-bottom: 10px;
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
</style>

<div class="container mt-4">
    <div class="table-wrapper">
        <div class="header-section">
            <h4><i class="fas fa-boxes-stacked"></i> Daftar Barang</h4>
            <div style="display:flex; gap:10px;">
                <a href="<?php echo e(route('barang.create')); ?>" class="btn-tambah">
                    <i class="fas fa-plus-circle"></i> Tambah Barang
                </a>
                <a href="<?php echo e(route('barangkeluar.scanPage')); ?>" class="btn-tambah">
                    <i class="fas fa-qrcode"></i> Scan Barang
                </a>
            </div>
        </div>

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Tanggal Input</th>
                    <th>QR Code</th>
                    <th>Barcode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $barangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr onclick="showDetail(<?php echo e(json_encode($barang)); ?>)" style="cursor:pointer;">
                        <td>
                            <?php if($barang->foto_barang): ?>
                                <img src="<?php echo e(asset('storage/foto_barang/' . $barang->foto_barang)); ?>" 
                                    alt="<?php echo e($barang->nama_barang); ?>" 
                                    style="width:80px; height:80px; object-fit:cover; border-radius:8px;">
                            <?php else: ?>
                                <img src="<?php echo e(asset('images/default.png')); ?>" 
                                    alt="Default Foto" 
                                    style="width:80px; height:80px; object-fit:cover; border-radius:8px;">
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($barang->nama_barang); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($barang->created_at)->format('d M Y')); ?></td>
                        <td class="qr-code"><?php echo $barang->qr_code; ?></td>
                        <td class="qr-code"><?php echo $barang->barcode; ?></td>
                        <td onclick="event.stopPropagation();">
                            <div style="display:flex; gap:5px; flex-wrap:wrap; justify-content:center;">
                                <form action="<?php echo e(route('barang_keluar.create')); ?>" method="GET">
                                    <input type="hidden" name="nama_barang" value="<?php echo e($barang->nama_barang); ?>">
                                    <input type="hidden" name="stok" value="<?php echo e($barang->stok); ?>">
                                    <button type="submit" class="btn btn-success btn-sm" title="Keluarkan">
                                        <i class="fas fa-arrow-up"></i>
                                    </button>
                                </form>

                                <a href="<?php echo e(route('barang.print.qr', $barang->id)); ?>" target="_blank" 
                                class="btn btn-primary btn-sm" title="Print QR Code">
                                    <i class="fas fa-qrcode"></i>
                                </a>

                                <a href="<?php echo e(route('barang.printBarcode', $barang->id)); ?>" target="_blank" 
                                class="btn btn-dark btn-sm" title="Print Barcode">
                                    <i class="fas fa-barcode"></i>
                                </a>

                                <form action="<?php echo e(route('barang.destroy', $barang->id)); ?>" method="POST" 
                                    onsubmit="return confirm('Yakin ingin hapus?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada barang ditemukan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-3">
            <?php echo e($barangs->links()); ?>

        </div>
    </div>
</div>

<div id="detailModal" class="modal-overlay">
    <div class="modal-box">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <img id="modalFoto" src="" alt="Foto Barang">
        <div class="modal-info">
            <div id="viewMode">
                <h3 id="viewNama">-</h3>
                <p><strong>Tanggal Input:</strong> <span id="viewTanggal">-</span></p>
                <p><strong>Stok:</strong> <span id="viewStok">-</span></p>
                <p><strong>Satuan:</strong> <span id="viewSatuan">-</span></p>

                <button class="btn-tambah" onclick="switchToEdit()">Edit</button>
                <button class="btn-kembali" onclick="hapusBarang()">Hapus</button>
                <button class="btn-kembali" onclick="closeModal()">Kembali</button>
            </div>

            <form id="editForm" style="display:none;" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="id" id="modalId">

                <label>Tanggal:</label>
                <input type="date" name="tanggal" id="editTanggal" required>

                <label>Nama Barang:</label>
                <input type="text" name="nama_barang" id="editNama" required>

                <label>Stok:</label>
                <input type="number" name="stok" id="editStok" required>

                <label>Satuan:</label>
                <input type="text" name="satuan_barang" id="editSatuan">

                <label>Foto (kosongkan jika tidak diganti):</label>
                <input type="file" name="foto">

                <button type="submit" class="btn-tambah">Simpan</button>
                <button type="button" class="btn-kembali" onclick="cancelEdit()">Batal</button>
            </form>
        </div>
    </div>
</div>

<script>
function showDetail(barang) {
    const modal = document.getElementById('detailModal');
    document.getElementById('viewNama').innerText = barang.nama_barang;
    document.getElementById('viewTanggal').innerText = new Date(barang.created_at).toLocaleDateString('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric'
    });
    document.getElementById('viewStok').innerText = barang.stok;
    document.getElementById('viewSatuan').innerText = barang.satuan_barang ?? '-';

    document.getElementById('editTanggal').value = barang.tanggal ? barang.tanggal.split("T")[0] : '';
    document.getElementById('editNama').value = barang.nama_barang;
    document.getElementById('editStok').value = barang.stok;
    document.getElementById('editSatuan').value = barang.satuan_barang ?? '';
    document.getElementById('modalFoto').src = '/storage/foto_barang/' + barang.foto_barang;
    document.getElementById('modalId').value = barang.id;

    const form = document.getElementById('editForm');
    form.action = `/barang/${barang.id}`;

    document.getElementById('viewMode').style.display = 'block';
    form.style.display = 'none';

    modal.style.display = 'flex';
}

function closeModal() {
    document.getElementById('detailModal').style.display = 'none';
}

function switchToEdit() {
    document.getElementById('viewMode').style.display = 'none';
    document.getElementById('editForm').style.display = 'block';
}

function cancelEdit() {
    document.getElementById('editForm').style.display = 'none';
    document.getElementById('viewMode').style.display = 'block';
}

function hapusBarang() {
    if (confirm('Yakin ingin menghapus barang ini?')) {
        const id = document.getElementById('modalId').value;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/barang/${id}`;

        const token = document.createElement('input');
        token.type = 'hidden';
        token.name = '_token';
        token.value = '<?php echo e(csrf_token()); ?>';
        form.appendChild(token);

        const method = document.createElement('input');
        method.type = 'hidden';
        method.name = '_method';
        method.value = 'DELETE';
        form.appendChild(method);

        document.body.appendChild(form);
        form.submit();
    }
}

document.addEventListener("keydown", function(e) {
    if (e.key === "Escape") {
        closeModal();
    }
});


window.onclick = function(e) {
    const modal = document.getElementById('detailModal');
    if (e.target === modal) {
        closeModal();
    }
};
</script>

<?php $__env->stopSection(); ?> 
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/barang/index.blade.php ENDPATH**/ ?>