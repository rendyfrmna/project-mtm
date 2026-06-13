{{-- resources/views/admin/orders/show.blade.php --}}
@extends('layouts.admin')
@section('title','Detail Pesanan')

@section('content')
<div class="row g-3">

    {{-- Info Pesanan + Update Status --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-700 mb-3"><i class="bi bi-info-circle me-2"></i>Info Pesanan</h6>
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Kode</td>
                        <td class="fw-700" style="color:#c0392b">{{ $order->order_code }}</td></tr>
                    <tr><td class="text-muted">Tanggal</td>
                        <td>{{ $order->created_at->format('d M Y H:i') }}</td></tr>
                    <tr><td class="text-muted">Subtotal</td>
                        <td>Rp {{ number_format($order->total_harga,0,',','.') }}</td></tr>
                    <tr><td class="text-muted">Ongkir</td>
                        <td>Rp {{ number_format($order->ongkir,0,',','.') }}</td></tr>
                    <tr><td class="text-muted">Total</td>
                        <td class="fw-700 fs-5">Rp {{ number_format($order->grand_total,0,',','.') }}</td></tr>
                    <tr><td class="text-muted">Metode Bayar</td>
                        <td>{{ $order->payment_type ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Status Bayar</td>
                        <td><span class="badge {{ $order->status_pembayaran_badge }}">
                            {{ ucwords(str_replace('_',' ',$order->status_pembayaran)) }}
                        </span></td></tr>
                </table>
            </div>
        </div>

        {{-- Update Status Order --}}
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-700 mb-3"><i class="bi bi-arrow-repeat me-2"></i>Update Status</h6>
                <p class="small text-muted mb-2">Status saat ini:
                    <span class="badge {{ $order->status_order_badge }}">{{ $order->status_order_label }}</span>
                </p>
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status_order" class="form-select form-select-sm mb-2">
                        @foreach(['pending'=>'Menunggu','diproses'=>'Diproses','dikirim'=>'Dikirim','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $val=>$label)
                            <option value="{{ $val }}" {{ $order->status_order==$val?'selected':'' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-check-lg me-1"></i>Update Status
                    </button>
                </form>
            </div>
        </div>

        {{-- Info Pelanggan --}}
        <div class="card">
            <div class="card-body">
                <h6 class="fw-700 mb-3"><i class="bi bi-person me-2"></i>Pelanggan</h6>
                <div class="fw-600">{{ $order->user->name }}</div>
                <div class="text-muted small">{{ $order->user->email }}</div>
                <div class="text-muted small">{{ $order->user->phone }}</div>
                <hr class="my-2">
                <div class="small"><strong>Alamat Pengiriman:</strong></div>
                <div class="small text-muted mt-1">{{ $order->alamat_pengiriman }}</div>
                @if($order->catatan)
                    <hr class="my-2">
                    <div class="small"><strong>Catatan:</strong></div>
                    <div class="small text-muted mt-1">{{ $order->catatan }}</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Detail Item Pesanan --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h6 class="fw-700 mb-3"><i class="bi bi-list-ul me-2"></i>Item Dipesan</h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Menu</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->details as $detail)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $detail->menu->gambar_url }}"
                                             class="rounded" style="width:40px;height:35px;object-fit:cover"
                                             alt="{{ $detail->menu->nama_menu }}">
                                        <div>
                                            <div class="fw-600 small">{{ $detail->menu->nama_menu }}</div>
                                            <span class="badge badge-secondary" style="font-size:.7rem">
                                                {{ ucfirst($detail->menu->kategori) }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">{{ $detail->jumlah }}x</td>
                                <td class="text-end">Rp {{ number_format($detail->harga_satuan,0,',','.') }}</td>
                                <td class="text-end fw-600">Rp {{ number_format($detail->subtotal,0,',','.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="3" class="text-end fw-600">Subtotal</td>
                                <td class="text-end fw-600">Rp {{ number_format($order->total_harga,0,',','.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end text-muted">Ongkir</td>
                                <td class="text-end text-muted">Rp {{ number_format($order->ongkir,0,',','.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end fw-700">Grand Total</td>
                                <td class="text-end fw-700 fs-5" style="color:#c0392b">
                                    Rp {{ number_format($order->grand_total,0,',','.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-light">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pesanan
    </a>
</div>
@endsection
