{{-- resources/views/user/orders/show.blade.php --}}
@extends('layouts.app')
@section('title','Detail Pesanan')

@section('content')
<div class="container py-4">
<div class="row justify-content-center">
<div class="col-lg-8">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0"><i class="bi bi-bag-check me-2"></i>Detail Pesanan</h2>
        <a href="{{ route('user.orders.history') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
            <i class="bi bi-arrow-left me-1"></i>Riwayat
        </a>
    </div>

    {{-- Status Card --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <div class="text-muted small">Kode Pesanan</div>
                    <div class="fw-700 fs-5" style="color:#c0392b">{{ $order->order_code }}</div>
                    <div class="text-muted small mt-1">{{ $order->created_at->format('d M Y, H:i') }}</div>
                </div>
                <div class="col-sm-6 text-sm-end mt-2 mt-sm-0">
                    <div class="mb-1">
                        <span class="badge {{ $order->status_order_badge }} fs-6 px-3 py-2">
                            {{ $order->status_order_label }}
                        </span>
                    </div>
                    <span class="badge {{ $order->status_pembayaran_badge }}">
                        Bayar: {{ ucwords(str_replace('_',' ',$order->status_pembayaran)) }}
                    </span>
                </div>
            </div>

            {{-- Progress tracker --}}
            @php
                $steps  = ['pending','diproses','dikirim','selesai'];
                $idx    = array_search($order->status_order, $steps);
                $idx    = $idx === false ? 0 : $idx;
            @endphp
            @if($order->status_order !== 'dibatalkan')
            <div class="mt-3 pt-3 border-top">
                <div class="d-flex justify-content-between position-relative">
                    <div style="position:absolute;top:16px;left:10%;right:10%;height:3px;
                                background:#dee2e6;z-index:0">
                        <div style="width:{{ $idx/3*100 }}%;height:100%;background:#c0392b;transition:.4s"></div>
                    </div>
                    @foreach(['Menunggu'=>'hourglass-split','Diproses'=>'fire','Dikirim'=>'truck','Selesai'=>'check-circle'] as $label=>$icon)
                    @php $i = array_search($label, array_keys(['Menunggu'=>'','Diproses'=>'','Dikirim'=>'','Selesai'=>''])); @endphp
                    <div class="text-center" style="z-index:1;width:25%">
                        <div class="mx-auto d-flex align-items-center justify-content-center rounded-circle
                                    {{ $loop->index <= $idx ? 'text-white' : 'text-muted bg-light border' }}"
                             style="width:32px;height:32px;
                                    {{ $loop->index <= $idx ? 'background:#c0392b' : '' }}">
                            <i class="bi bi-{{ $icon }}" style="font-size:.8rem"></i>
                        </div>
                        <div class="small mt-1 {{ $loop->index <= $idx ? 'fw-700' : 'text-muted' }}"
                             style="font-size:.72rem">{{ $label }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Item Pesanan --}}
    <div class="card mb-3">
        <div class="card-body">
            <h6 class="fw-700 mb-3"><i class="bi bi-list-ul me-2"></i>Item Dipesan</h6>
            @foreach($order->details as $detail)
            <div class="d-flex align-items-center gap-3 mb-3 {{ !$loop->last ? 'pb-3 border-bottom' : '' }}">
                <img src="{{ $detail->menu->gambar_url }}" alt="{{ $detail->menu->nama_menu }}"
                     class="rounded" style="width:55px;height:48px;object-fit:cover;flex-shrink:0">
                <div class="flex-grow-1">
                    <div class="fw-600">{{ $detail->menu->nama_menu }}</div>
                    <div class="text-muted small">{{ $detail->jumlah }}x · Rp {{ number_format($detail->harga_satuan,0,',','.') }}</div>
                </div>
                <div class="fw-700" style="color:#c0392b">Rp {{ number_format($detail->subtotal,0,',','.') }}</div>
            </div>
            @endforeach

            <div class="border-top pt-3 mt-1">
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>Subtotal</span><span>Rp {{ number_format($order->total_harga,0,',','.') }}</span>
                </div>
                <div class="d-flex justify-content-between small text-muted mb-2">
                    <span>Ongkos kirim</span><span>Rp {{ number_format($order->ongkir,0,',','.') }}</span>
                </div>
                <div class="d-flex justify-content-between fw-700 fs-5">
                    <span>Total</span>
                    <span style="color:#c0392b">Rp {{ number_format($order->grand_total,0,',','.') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Info Pengiriman --}}
    <div class="card mb-3">
        <div class="card-body">
            <h6 class="fw-700 mb-3"><i class="bi bi-geo-alt me-2"></i>Info Pengiriman</h6>
            <div class="small text-muted mb-1">Alamat Pengiriman</div>
            <div class="fw-600">{{ $order->alamat_pengiriman }}</div>
            @if($order->catatan)
            <div class="small text-muted mt-2 mb-1">Catatan</div>
            <div class="text-muted small fst-italic">{{ $order->catatan }}</div>
            @endif
            @if($order->payment_type)
            <div class="small text-muted mt-2 mb-1">Metode Pembayaran</div>
            <div class="fw-600">{{ ucwords(str_replace('_',' ',$order->payment_type)) }}</div>
            @endif
        </div>
    </div>

    {{-- Aksi --}}
    @if($order->status_pembayaran === 'belum_bayar')
    <div class="card border-warning">
        <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <div class="fw-700">Pesanan belum dibayar</div>
                <div class="text-muted small">Segera selesaikan pembayaran agar pesanan diproses.</div>
            </div>
            <a href="{{ route('user.payment', $order->id) }}"
               class="btn btn-primary rounded-pill ms-3">
                <i class="bi bi-credit-card me-1"></i>Bayar Sekarang
            </a>
        </div>
    </div>
    @endif

</div>
</div>
</div>
@endsection
