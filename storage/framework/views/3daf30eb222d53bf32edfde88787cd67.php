
<?php $__env->startSection('content'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    .card-simple {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        transition: box-shadow 0.2s ease;
        background-color: #faf9f7;
    }
    .card-simple:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .badge-soft { padding: 4px 10px; border-radius: 12px; font-size: 0.85rem; }
    .badge-warning-soft { background-color: #fdf3e6; color: #7c5e2b; }
    .badge-danger-soft { background-color: #f6e2e2; color: #7a3b3b; }
    .btn-quick {
        width: 100%; margin-bottom: 12px;
        background-color: #dcd7c9; color: #333; border: none; border-radius: 8px;
    }
    .btn-quick:hover { background-color: #cfc6b8; }
    .modal-lg { max-width: 900px; }
    .section-title { font-weight: 600; font-size: 1.2rem; margin-bottom: 1rem; color: #4a4a4a; }

#calendar {
    max-width: 100%;
    font-size: 11px;       /* lebih besar */
    transform: scale(0.95); /* sedikit diperbesar */
    transform-origin: top center;
    margin: 0 auto;
}

.fc .fc-daygrid-day-frame {
    min-height: 28px !important; 
    padding: 2px !important;
}

.fc .fc-daygrid-day-number {
    font-size: 11px;
    color: #000 !important;
    font-weight: 500;
}

    /* Hilangkan warna hari ini default */
    .fc-day-today {
        background: none !important;
    }

    /* Titik kecil di tengah untuk event */
    .dot-marker {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        margin: 0 auto;
        background: #000; 
    }

    .fc .fc-event, 
    .fc .fc-event-dot {
        background: none !important;
        border: none !important;
    }

        .scrollable-list {
        max-height: 180px; 
        overflow-y: auto;
        padding-right: 5px;
    }

    .scrollable-list::-webkit-scrollbar {
        width: 6px;
    }

    .scrollable-list::-webkit-scrollbar-thumb {
        background: rgba(0,0,0,0.2);
        border-radius: 4px;
    }

    .scrollable-list::-webkit-scrollbar-thumb:hover {
        background: rgba(0,0,0,0.3);
    }
</style>

<div class="container mt-4">

    
    <div class="row g-3">
        <?php
            $today = now()->toDateString();
            $summary = [
                ['label'=>'Data Barang','icon'=>'box','model'=>\App\Models\Barang::class,'field'=>'tanggal','modal'=>'produkModal'],
                ['label'=>'Barang Masuk','icon'=>'arrow-down','model'=>\App\Models\BarangMasuk::class,'field'=>'tanggal','modal'=>'masukModal'],
                ['label'=>'Barang Keluar','icon'=>'arrow-up','model'=>\App\Models\BarangKeluar::class,'field'=>'tanggal_keluar','modal'=>'keluarModal'],
            ];
        ?>

        <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-4">
            <div class="card card-simple p-3" data-bs-toggle="modal" data-bs-target="#<?php echo e($item['modal']); ?>" style="cursor:pointer">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1"><i class="fas fa-<?php echo e($item['icon']); ?>"></i> <?php echo e($item['label']); ?></h6>
                        <strong><?php echo e($item['model']::whereDate($item['field'],$today)->count()); ?> Barang</strong>
                    </div>
                    <small class="text-muted"><?php echo e(now()->format('d M Y')); ?></small>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php $weekAgo = now()->subDays(7)->toDateString(); $monthAgo = now()->subDays(30)->toDateString(); ?>
    <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="<?php echo e($item['modal']); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg"><div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title">Laporan <?php echo e($item['label']); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php $model=$item['model']; $field=$item['field']; ?>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Hari Ini: <strong><?php echo e($model::whereDate($field,$today)->count()); ?></strong></li>
                    <li class="list-group-item">7 Hari Terakhir: <strong><?php echo e($model::whereBetween($field,[$weekAgo,$today])->count()); ?></strong></li>
                    <li class="list-group-item">30 Hari Terakhir: <strong><?php echo e($model::whereBetween($field,[$monthAgo,$today])->count()); ?></strong></li>
                </ul>
            </div>
        </div></div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="mt-5">
        <div class="section-title"><i class="fas fa-bolt"></i> Akses Cepat</div>
        
        <div class="row g-3">
            <?php
                $quick = [
                    ['label'=>'Data Barang','route'=>'barang.index','icon'=>'boxes','color'=>'secondary'],
                    ['label'=>'Barang Masuk','route'=>'barang_masuk.index','icon'=>'arrow-down','color'=>'secondary'],
                    ['label'=>'Barang Keluar','route'=>'barang_keluar.index','icon'=>'arrow-up','color'=>'secondary'],
                    ['label'=>'Laporan','route'=>'laporan.index','icon'=>'chart-line','color'=>'secondary'],
                ];
            ?>

            <?php $__currentLoopData = $quick; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $btn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-3">
                <a href="<?php echo e(route($btn['route'])); ?>" class="btn btn-outline-<?php echo e($btn['color']); ?> btn-quick w-100">
                    <i class="fas fa-<?php echo e($btn['icon']); ?>"></i> <?php echo e($btn['label']); ?>

                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-4">
            <form action="<?php echo e(route('barang.index')); ?>" method="GET" class="d-flex flex-column gap-2">
                <div class="d-flex gap-2">
                    <input type="text" name="search" placeholder="Cari barang..." class="form-control" value="<?php echo e(request('search')); ?>">
                    <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </form>
        </div>
    </div>
    <div class="mt-5">
        <div class="section-title"><i class="fas fa-exclamation-triangle text-warning"></i> Reminder Stok</div>
        <div class="row g-3">
            <?php
                $stokMenipis = \App\Models\Barang::where('stok','<',10)->where('stok','>',0)->get();
                $stokHabis = \App\Models\Barang::where('stok',0)->get();
            ?>

            <div class="col-md-6">
                <div class="card card-simple">
                    <div class="card-header bg-white">
                        <strong><i class="fas fa-box"></i> Stok Menipis (&lt; 10)</strong>
                    </div>
                    <div class="card-body scrollable-list">
                        <?php if($stokMenipis->isNotEmpty()): ?>
                            <ul class="list-group list-group-flush">
                                <?php $__currentLoopData = $stokMenipis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?php echo e($barang->nama_barang); ?>

                                    <span class="badge-soft badge-warning-soft"><?php echo e($barang->stok); ?></span>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php else: ?> 
                            <p class="text-muted">Tidak ada barang yang stoknya menipis.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-simple">
                    <div class="card-header bg-white">
                        <strong><i class="fas fa-times-circle"></i> Stok Habis</strong>
                    </div>
                    <div class="card-body scrollable-list">
                        <?php if($stokHabis->isNotEmpty()): ?>
                            <ul class="list-group list-group-flush">
                                <?php $__currentLoopData = $stokHabis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $barang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?php echo e($barang->nama_barang); ?>

                                    <span class="badge-soft badge-danger-soft">Habis</span>
                                </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php else: ?> 
                            <p class="text-muted">Tidak ada barang yang stoknya habis.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="mt-5">
        <div class="row g-4">
            
            <div class="col-md-6">
                <div class="section-title"><i class="fas fa-chart-bar text-primary"></i> Statistik Barang Masuk & Keluar (<?php echo e($selectedYear); ?>)</div>
                <div class="card card-simple p-3"><canvas id="barChart" style="height:280px; width:100%"></canvas></div>
            </div>

            
            <div class="col-md-6">
                <div class="section-title"><i class="fas fa-calendar-alt text-dark"></i> Kalender Barang Keluar</div>
                <div class="card card-simple p-3">
                    <form method="GET" action="<?php echo e(route('dashboard')); ?>" class="mb-2">
                        <label for="year" class="form-label"> Tahun:</label>
                        <select name="year" id="year" class="form-select form-select-sm w-auto d-inline-block" onchange="this.form.submit()">
                            <?php for($y=date('Y');$y>=2020;$y--): ?>
                                <option value="<?php echo e($y); ?>" <?php echo e($selectedYear==$y?'selected':''); ?>><?php echo e($y); ?></option>
                            <?php endfor; ?>
                        </select>
                    </form>
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="eventDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md"><div class="modal-content">
    <div class="modal-header bg-dark text-white">
      <h5 class="modal-title"><i class="fas fa-box-open"></i> Detail Barang Keluar</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body" id="modalBody"></div>
  </div></div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxBar=document.getElementById('barChart').getContext('2d');
new Chart(ctxBar,{
    type:'bar',
    data:{
        labels:<?php echo json_encode($bulan, 15, 512) ?>,
        datasets:[
            {label:'Barang Masuk',data:<?php echo json_encode($barangMasuk, 15, 512) ?>,backgroundColor:'rgba(0,0,0,0.6)'},
            {label:'Barang Keluar',data:<?php echo json_encode($barangKeluar, 15, 512) ?>,backgroundColor:'rgba(180,180,180,0.6)'}
        ]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        scales:{y:{beginAtZero:true}}
    }
});
</script>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
    initialView: 'dayGridMonth',
    locale: 'id',
    height: 'auto',
    events: <?php echo json_encode($events, 15, 512) ?>,
    
    eventContent: function() {
      return { html: '<div class="dot-marker"></div>' };
    },

dateClick: function(info){
    let eventsOnDate = calendar.getEvents().filter(e => e.startStr === info.dateStr);
    let content = '';
    if (eventsOnDate.length > 0) {
        eventsOnDate.forEach(ev => {
            let p = ev.extendedProps;
            let keterangan = p.keterangan ? p.keterangan : '-';
            content += `
                <div class="mb-2">
                    <strong>${p.nama_barang}</strong><br>
                    Jumlah: ${p.jumlah}<br>
                    Keterangan: ${keterangan}
                </div><hr>
            `;
        });
    } else {
        content = '<p class="text-muted">Tidak ada barang keluar di tanggal ini.</p>';
    }
    document.getElementById('modalBody').innerHTML = content;
    new bootstrap.Modal(document.getElementById('eventDetailModal')).show();
}
  });
  calendar.render();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\gudang-app2\resources\views/dashboard.blade.php ENDPATH**/ ?>