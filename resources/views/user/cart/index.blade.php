{{-- resources/views/user/cart/index.blade.php --}}
@extends('layouts.app')
@section('title','Keranjang Belanja')

@section('content')
<div class="container py-4">
<div class="row justify-content-center">
<div class="col-lg-9">

    <h2 class="section-title mb-4"><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</h2>

    @if(empty($cart))
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-cart-x fs-1 text-muted d-block mb-3"></i>
                <h5 class="text-muted">Keranjang masih kosong</h5>
                <p class="text-muted small">Yuk, pesan makanan favorit kamu!</p>
                <a href="{{ route('user.menu') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Lihat Menu
                </a>
            </div>
        </div>
    @else
    <div class="row g-3">
        {{-- Daftar Item --}}
        <div class="col-md-8">
            <div class="card">
                <div class="card-body p-0">
                    @foreach($cart as $key => $item)
                    <div class="d-flex align-items-center gap-3 p-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <img src="{{ $item['gambar_url'] }}" alt="{{ $item['nama_menu'] }}"
                             class="rounded" style="width:65px;height:55px;object-fit:cover;flex-shrink:0">

                        <div class="flex-grow-1">
                            <div class="fw-700">{{ $item['nama_menu'] }}</div>
                            <div class="text-muted small">
                                Rp {{ number_format($item['harga'],0,',','.') }} / porsi
                            </div>
                        </div>

                        {{-- Quantity control --}}
                        <form action="{{ route('user.cart.update') }}" method="POST"
                              class="d-flex align-items-center gap-1">
                            @csrf @method('PATCH')
                            <input type="hidden" name="menu_id" value="{{ $item['menu_id'] }}">
                            <button type="submit" name="jumlah" value="{{ max(1,$item['jumlah']-1) }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    style="width:28px;height:28px;padding:0;line-height:1">−</button>
                            <span class="fw-700 mx-1" style="min-width:20px;text-align:center">{{ $item['jumlah'] }}</span>
                            <button type="submit" name="jumlah" value="{{ $item['jumlah']+1 }}"
                                    class="btn btn-sm btn-outline-secondary"
                                    style="width:28px;height:28px;padding:0;line-height:1">+</button>
                        </form>

                        <div class="fw-700 text-end" style="min-width:80px;color:#c0392b">
                            Rp {{ number_format($item['subtotal'],0,',','.') }}
                        </div>

                        {{-- Hapus --}}
                        <form action="{{ route('user.cart.remove') }}" method="POST">
                            @csrf @method('DELETE')
                            <input type="hidden" name="menu_id" value="{{ $item['menu_id'] }}">
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <form action="{{ route('user.cart.clear') }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"
                                onclick="return confirm('Kosongkan semua keranjang?')">
                            <i class="bi bi-trash me-1"></i>Kosongkan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Ringkasan Pesanan --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-700 mb-3">Ringkasan Pesanan</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Subtotal ({{ count($cart) }} item)</span>
                        <span class="fw-600">Rp {{ number_format($total,0,',','.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Ongkos kirim</span>
                        <span class="fw-600">Rp 5.000</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-700">Total</span>
                        <span class="fw-700 fs-5" style="color:#c0392b">
                            Rp {{ number_format($total + 5000,0,',','.') }}
                        </span>
                    </div>
                    <a href="{{ route('user.orders.checkout') }}"
                       class="btn btn-primary w-100 rounded-pill fw-700">
                        <i class="bi bi-credit-card me-2"></i>Lanjut Checkout
                    </a>
                    <a href="{{ route('user.menu') }}"
                       class="btn btn-outline-secondary w-100 rounded-pill mt-2 small">
                        <i class="bi bi-arrow-left me-1"></i>Tambah menu lain
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
</div>
</div>
@endsection
