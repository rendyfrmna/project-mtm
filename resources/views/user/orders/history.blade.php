{{-- resources/views/user/orders/history.blade.php --}}
@extends('layouts.app')
@section('title','Riwayat Pesanan')

@section('content')
<div class="container py-4">
    <h2 class="section-title mb-4"><i class="bi bi-clock-history me-2"></i>Riwayat Pesanan</h2>

    @if($orders->count() > 0)
        @foreach($orders as $order)
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-4">
                        <div class="fw-700" style="color:#c0392b">{{ $order->order_code }}</div>
                        <div class="text-muted small">{{ $order->created_at->format('d M Y, H:i') }}</div>
                    </div>
                    <div class="col-md-3">
                        <div class="small text-muted">{{ $order->details->count() }} item</div>
                        <div class="fw-700">Rp {{ number_format($order->grand_total,0,',','.') }}</div>
                    </div>
                    <div class="col-md-3">
                        <span class="badge {{ $order->status_order_badge }} d-block text-center mb-1">
                            {{ $order->status_order_label }}
                        </span>
                        <span class="badge {{ $order->status_pembayaran_badge }} d-block text-center">
                            {{ ucwords(str_replace('_',' ',$order->status_pembayaran)) }}
                        </span>
                    </div>
                    <div class="col-md-2 text-end d-flex flex-column gap-1">
                        <a href="{{ route('user.orders.show', $order->id) }}"
                           class="btn btn-sm btn-outline-primary rounded-pill">Detail</a>
                        @if($order->status_pembayaran === 'belum_bayar')
                            <a href="{{ route('user.payment', $order->id) }}"
                               class="btn btn-sm btn-primary rounded-pill">Bayar</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach

        <div class="d-flex justify-content-center">{{ $orders->links() }}</div>

    @else
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-bag-x fs-1 text-muted d-block mb-3"></i>
                <h5 class="text-muted">Belum ada pesanan</h5>
                <p class="text-muted small">Yuk, pesan makanan favorit kamu sekarang!</p>
                <a href="{{ route('user.menu') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Lihat Menu
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
