{{-- resources/views/user/orders/checkout.blade.php --}}
@extends('layouts.app')
@section('title','Checkout')

@section('content')
<div class="container py-4">
<div class="row justify-content-center">
<div class="col-lg-9">

    <h2 class="section-title mb-4"><i class="bi bi-bag-check me-2"></i>Konfirmasi Pesanan</h2>

    <form action="{{ route('user.orders.store') }}" method="POST">
    @csrf
    <div class="row g-3">

        {{-- Form Pengiriman --}}
        <div class="col-md-7">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="fw-700 mb-3"><i class="bi bi-geo-alt me-2"></i>Detail Pengiriman</h6>

                    <div class="mb-3">
                        <label class="form-label fw-600 small">Nama Penerima</label>
                        <input type="text" class="form-control" value="{{ $user->name }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600 small">No. HP</label>
                        <input type="text" class="form-control" value="{{ $user->phone ?? '-' }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600 small">Alamat Pengiriman <span class="text-danger">*</span></label>
                        <textarea name="alamat_pengiriman" rows="3"
                                  class="form-control @error('alamat_pengiriman') is-invalid @enderror"
                                  placeholder="Masukkan alamat lengkap pengiriman..." required>{{ old('alamat_pengiriman', $user->address) }}</textarea>
                        @error('alamat_pengiriman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-600 small">Catatan (Opsional)</label>
                        <textarea name="catatan" rows="2" class="form-control"
                                  placeholder="Contoh: Jangan terlalu pedas, tanpa sambal, dll.">{{ old('catatan') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ringkasan Pesanan --}}
        <div class="col-md-5">
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="fw-700 mb-3"><i class="bi bi-list-check me-2"></i>Ringkasan</h6>

                    @foreach($cart as $item)
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="small">
                            <span class="fw-600">{{ $item['nama_menu'] }}</span>
                            <span class="text-muted"> ×{{ $item['jumlah'] }}</span>
                        </div>
                        <span class="small fw-600">Rp {{ number_format($item['subtotal'],0,',','.') }}</span>
                    </div>
                    @endforeach

                    <hr>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small text-muted">Subtotal</span>
                        <span class="small">Rp {{ number_format($total,0,',','.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Ongkos kirim</span>
                        <span class="small">Rp {{ number_format($ongkir,0,',','.') }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span class="fw-700">Grand Total</span>
                        <span class="fw-700 fs-5" style="color:#c0392b">
                            Rp {{ number_format($grandTotal,0,',','.') }}
                        </span>
                    </div>

                    <div class="mt-3 p-2 rounded-3 small text-muted" style="background:#fdf6f0">
                        <i class="bi bi-shield-check me-1 text-success"></i>
                        Pembayaran aman melalui <strong>Midtrans</strong>. Mendukung GoPay, OVO, DANA, Transfer Bank, dll.
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 rounded-pill fw-700 py-2">
                <i class="bi bi-credit-card me-2"></i>Pesan & Bayar Sekarang
            </button>
            <a href="{{ route('user.cart') }}" class="btn btn-outline-secondary w-100 rounded-pill mt-2 small">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Keranjang
            </a>
        </div>

    </div>
    </form>

</div>
</div>
</div>
@endsection
