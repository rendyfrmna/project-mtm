{{-- resources/views/user/payment/show.blade.php --}}
@extends('layouts.app')
@section('title','Pembayaran')

@section('content')
<div class="container py-4">
<div class="row justify-content-center">
<div class="col-lg-7">

    <div class="card">
        <div class="card-body p-4 text-center">

            {{-- Header --}}
            <div class="mb-4">
                <div style="font-size:3rem">💳</div>
                <h4 class="fw-700 mt-2">Selesaikan Pembayaran</h4>
                <p class="text-muted small">Kode Pesanan: <strong style="color:#c0392b">{{ $order->order_code }}</strong></p>
            </div>

            {{-- Ringkasan --}}
            <div class="p-3 rounded-3 mb-4 text-start" style="background:#fdf6f0">
                @foreach($order->details as $detail)
                <div class="d-flex justify-content-between small mb-1">
                    <span>{{ $detail->menu->nama_menu }} ×{{ $detail->jumlah }}</span>
                    <span>Rp {{ number_format($detail->subtotal,0,',','.') }}</span>
                </div>
                @endforeach
                <hr class="my-2">
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Ongkir</span>
                    <span>Rp {{ number_format($order->ongkir,0,',','.') }}</span>
                </div>
                <div class="d-flex justify-content-between fw-700 mt-1">
                    <span>Total Bayar</span>
                    <span style="color:#c0392b">Rp {{ number_format($order->grand_total,0,',','.') }}</span>
                </div>
            </div>

            {{-- Status pembayaran --}}
            @if($order->status_pembayaran === 'lunas')
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    Pembayaran sudah lunas! Pesanan sedang diproses.
                </div>
            @else
                {{-- Tombol bayar via Midtrans Snap --}}
                <button id="pay-button" class="btn btn-primary btn-lg w-100 rounded-pill fw-700 mb-3">
                    <i class="bi bi-credit-card-2-front me-2"></i>
                    Bayar Rp {{ number_format($order->grand_total,0,',','.') }}
                </button>
                <p class="text-muted small">
                    <i class="bi bi-shield-lock me-1"></i>
                    Pembayaran diproses oleh <strong>Midtrans</strong> (Sandbox Mode).
                    Mendukung GoPay, OVO, DANA, Kartu Kredit, VA Bank.
                </p>
            @endif

            <a href="{{ route('user.orders.history') }}" class="btn btn-outline-secondary rounded-pill">
                <i class="bi bi-clock-history me-1"></i>Lihat Riwayat Pesanan
            </a>
        </div>
    </div>

</div>
</div>
</div>
@endsection

@if($order->status_pembayaran !== 'lunas')
@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
document.getElementById('pay-button').onclick = function() {
    snap.pay('{{ $order->snap_token }}', {
        onSuccess: function(result) {
            // Langsung redirect ke finish → controller akan cek status ke Midtrans
            window.location.href = '{{ route("user.payment.finish", $order->id) }}';
        },
        onPending: function(result) {
            window.location.href = '{{ route("user.payment.finish", $order->id) }}';
        },
        onError: function(result) {
            Swal.fire('Pembayaran Gagal', 'Terjadi kesalahan saat memproses pembayaran.', 'error');
        },
        onClose: function() {
            Swal.fire({
                title: 'Pembayaran Belum Selesai',
                text: 'Kamu menutup jendela pembayaran. Ingin melanjutkan?',
                icon: 'warning',
                confirmButtonText: 'Bayar Sekarang',
                confirmButtonColor: '#c0392b',
                showCancelButton: true,
                cancelButtonText: 'Nanti saja',
            });
        }
    });
};
</script>
@endpush
@endif