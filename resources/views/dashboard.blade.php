@extends('layouts.app')
@section('content')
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

    {{-- ✅ Ringkasan --}}
    <div class="row g-3">
        @php
            $today = now()->toDateString();
            $summary = [
                ['label'=>'Data Barang','icon'=>'box','model'=>\App\Models\Barang::class,'field'=>'tanggal','modal'=>'produkModal'],
                ['label'=>'Barang Masuk','icon'=>'arrow-down','model'=>\App\Models\BarangMasuk::class,'field'=>'tanggal','modal'=>'masukModal'],
                ['label'=>'Barang Keluar','icon'=>'arrow-up','model'=>\App\Models\BarangKeluar::class,'field'=>'tanggal_keluar','modal'=>'keluarModal'],
            ];
        @endphp

        @foreach($summary as $item)
        <div class="col-md-4">
            <div class="card card-simple p-3" data-bs-toggle="modal" data-bs-target="#{{ $item['modal'] }}" style="cursor:pointer">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1"><i class="fas fa-{{ $item['icon'] }}"></i> {{ $item['label'] }}</h6>
                        <strong>{{ $item['model']::whereDate($item['field'],$today)->count() }} Barang</strong>
                    </div>
                    <small class="text-muted">{{ now()->format('d M Y') }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @php $weekAgo = now()->subDays(7)->toDateString(); $monthAgo = now()->subDays(30)->toDateString(); @endphp
    @foreach($summary as $item)
    <div class="modal fade" id="{{ $item['modal'] }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg"><div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title">Laporan {{ $item['label'] }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @php $model=$item['model']; $field=$item['field']; @endphp
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Hari Ini: <strong>{{ $model::whereDate($field,$today)->count() }}</strong></li>
                    <li class="list-group-item">7 Hari Terakhir: <strong>{{ $model::whereBetween($field,[$weekAgo,$today])->count() }}</strong></li>
                    <li class="list-group-item">30 Hari Terakhir: <strong>{{ $model::whereBetween($field,[$monthAgo,$today])->count() }}</strong></li>
                </ul>
            </div>
        </div></div>
    </div>
    @endforeach

    <div class="mt-5">
        <div class="section-title"><i class="fas fa-bolt"></i> Akses Cepat</div>
        
        <div class="row g-3">
            @php
                $quick = [
                    ['label'=>'Data Barang','route'=>'barang.index','icon'=>'boxes','color'=>'secondary'],
                    ['label'=>'Barang Masuk','route'=>'barang_masuk.index','icon'=>'arrow-down','color'=>'secondary'],
                    ['label'=>'Barang Keluar','route'=>'barang_keluar.index','icon'=>'arrow-up','color'=>'secondary'],
                    ['label'=>'Laporan','route'=>'laporan.index','icon'=>'chart-line','color'=>'secondary'],
                ];
            @endphp

            @foreach($quick as $btn)
            <div class="col-md-3">
                <a href="{{ route($btn['route']) }}" class="btn btn-outline-{{ $btn['color'] }} btn-quick w-100">
                    <i class="fas fa-{{ $btn['icon'] }}"></i> {{ $btn['label'] }}
                </a>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            <form action="{{ route('barang.index') }}" method="GET" class="d-flex flex-column gap-2">
                <div class="d-flex gap-2">
                    <input type="text" name="search" placeholder="Cari barang..." class="form-control" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
            </form>
        </div>
    </div>
    <div class="mt-5">
        <div class="section-title"><i class="fas fa-exclamation-triangle text-warning"></i> Reminder Stok</div>
        <div class="row g-3">
            @php
                $stokMenipis = \App\Models\Barang::where('stok','<',10)->where('stok','>',0)->get();
                $stokHabis = \App\Models\Barang::where('stok',0)->get();
            @endphp

            <div class="col-md-6">
                <div class="card card-simple">
                    <div class="card-header bg-white">
                        <strong><i class="fas fa-box"></i> Stok Menipis (&lt; 10)</strong>
                    </div>
                    <div class="card-body scrollable-list">
                        @if($stokMenipis->isNotEmpty())
                            <ul class="list-group list-group-flush">
                                @foreach($stokMenipis as $barang)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $barang->nama_barang }}
                                    <span class="badge-soft badge-warning-soft">{{ $barang->stok }}</span>
                                </li>
                                @endforeach
                            </ul>
                        @else 
                            <p class="text-muted">Tidak ada barang yang stoknya menipis.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-simple">
                    <div class="card-header bg-white">
                        <strong><i class="fas fa-times-circle"></i> Stok Habis</strong>
                    </div>
                    <div class="card-body scrollable-list">
                        @if($stokHabis->isNotEmpty())
                            <ul class="list-group list-group-flush">
                                @foreach($stokHabis as $barang)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $barang->nama_barang }}
                                    <span class="badge-soft badge-danger-soft">Habis</span>
                                </li>
                                @endforeach
                            </ul>
                        @else 
                            <p class="text-muted">Tidak ada barang yang stoknya habis.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ Statistik + Kalender --}}
    <div class="mt-5">
        <div class="row g-4">
            {{-- Statistik --}}
            <div class="col-md-6">
                <div class="section-title"><i class="fas fa-chart-bar text-primary"></i> Statistik Barang Masuk & Keluar ({{ $selectedYear }})</div>
                <div class="card card-simple p-3"><canvas id="barChart" style="height:280px; width:100%"></canvas></div>
            </div>

            {{-- Kalender --}}
            <div class="col-md-6">
                <div class="section-title"><i class="fas fa-calendar-alt text-dark"></i> Kalender Barang Keluar</div>
                <div class="card card-simple p-3">
                    <form method="GET" action="{{ route('dashboard') }}" class="mb-2">
                        <label for="year" class="form-label"> Tahun:</label>
                        <select name="year" id="year" class="form-select form-select-sm w-auto d-inline-block" onchange="this.form.submit()">
                            @for($y=date('Y');$y>=2020;$y--)
                                <option value="{{ $y }}" {{ $selectedYear==$y?'selected':'' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </form>
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ Modal Detail Barang Keluar --}}
<div class="modal fade" id="eventDetailModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md"><div class="modal-content">
    <div class="modal-header bg-dark text-white">
      <h5 class="modal-title"><i class="fas fa-box-open"></i> Detail Barang Keluar</h5>
      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
    </div>
    <div class="modal-body" id="modalBody"></div>
  </div></div>
</div>

{{-- ✅ Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxBar=document.getElementById('barChart').getContext('2d');
new Chart(ctxBar,{
    type:'bar',
    data:{
        labels:@json($bulan),
        datasets:[
            {label:'Barang Masuk',data:@json($barangMasuk),backgroundColor:'rgba(0,0,0,0.6)'},
            {label:'Barang Keluar',data:@json($barangKeluar),backgroundColor:'rgba(180,180,180,0.6)'}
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
    events: @json($events),
    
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
@endsection
