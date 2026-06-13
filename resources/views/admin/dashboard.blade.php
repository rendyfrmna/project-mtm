{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

{{-- Kartu Statistik --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-600">Total Menu</span>
                    <span class="p-2 rounded-3" style="background:#fff3cd">
                        <i class="bi bi-grid-3x3-gap" style="color:#856404"></i>
                    </span>
                </div>
                <h3 class="fw-700 mb-0">{{ $stats['total_menu'] }}</h3>
                <small class="text-muted">item menu aktif</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-600">Total Pesanan</span>
                    <span class="p-2 rounded-3" style="background:#cfe2ff">
                        <i class="bi bi-bag-check" style="color:#084298"></i>
                    </span>
                </div>
                <h3 class="fw-700 mb-0">{{ $stats['total_pesanan'] }}</h3>
                <small class="text-muted">semua pesanan</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-600">Pendapatan Hari Ini</span>
                    <span class="p-2 rounded-3" style="background:#d1e7dd">
                        <i class="bi bi-cash-coin" style="color:#0a3622"></i>
                    </span>
                </div>
                <h3 class="fw-700 mb-0" style="font-size:1.2rem">
                    Rp {{ number_format($stats['pendapatan_hari'],0,',','.') }}
                </h3>
                <small class="text-muted">sudah lunas</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="text-muted small fw-600">Pending</span>
                    <span class="p-2 rounded-3" style="background:#f8d7da">
                        <i class="bi bi-hourglass-split" style="color:#842029"></i>
                    </span>
                </div>
                <h3 class="fw-700 mb-0">{{ $stats['pesanan_pending'] }}</h3>
                <small class="text-muted">menunggu konfirmasi</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Grafik Pendapatan 7 Hari --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-700 mb-3"><i class="bi bi-bar-chart-line me-2 text-primary"></i>Pendapatan 7 Hari Terakhir</h6>
                <canvas id="grafikPendapatan" height="200"></canvas>
            </div>
        </div>
    </div>

    {{-- Pesanan Terbaru --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-700 mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Pesanan Terbaru</h6>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($pesananTerbaru as $order)
                    <a href="{{ route('admin.orders.show', $order->id) }}"
                       class="list-group-item list-group-item-action px-0 py-2 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="fw-600 small">{{ $order->order_code }}</div>
                                <div class="text-muted" style="font-size:.8rem">{{ $order->user->name }}</div>
                            </div>
                            <div class="text-end">
                                <div class="small fw-600">Rp {{ number_format($order->grand_total,0,',','.') }}</div>
                                <span class="badge {{ $order->status_order_badge }} small">
                                    {{ $order->status_order_label }}
                                </span>
                            </div>
                        </div>
                    </a>
                    @empty
                    <p class="text-muted small text-center py-3">Belum ada pesanan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const labels = @json(collect($grafikData)->pluck('tanggal'));
const data   = @json(collect($grafikData)->pluck('pendapatan'));

new Chart(document.getElementById('grafikPendapatan'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data,
            backgroundColor: 'rgba(192,57,43,.7)',
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                ticks: {
                    callback: v => 'Rp ' + Intl.NumberFormat('id-ID').format(v)
                }
            }
        }
    }
});
</script>
@endpush
