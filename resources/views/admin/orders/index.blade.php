{{-- resources/views/admin/orders/index.blade.php --}}
@extends('layouts.admin')
@section('title','Data Pesanan')

@section('content')

{{-- Filter --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm" placeholder="🔍 Kode / Nama pelanggan">
            </div>
            <div class="col-md-2">
                <select name="status_order" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['pending'=>'Pending','diproses'=>'Diproses','dikirim'=>'Dikirim','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $val=>$label)
                        <option value="{{ $val }}" {{ request('status_order')==$val?'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status_pembayaran" class="form-select form-select-sm">
                    <option value="">Semua Bayar</option>
                    @foreach(['belum_bayar'=>'Belum Bayar','pending'=>'Pending','lunas'=>'Lunas','gagal'=>'Gagal'] as $val=>$label)
                        <option value="{{ $val }}" {{ request('status_pembayaran')==$val?'selected':'' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                       class="form-control form-control-sm">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">Filter</button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Pesanan --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status Order</th>
                    <th>Status Bayar</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="fw-700 small" style="color:#c0392b">{{ $order->order_code }}</td>
                    <td>
                        <div class="fw-600 small">{{ $order->user->name }}</div>
                        <div class="text-muted" style="font-size:.78rem">{{ $order->user->phone }}</div>
                    </td>
                    <td class="fw-600">Rp {{ number_format($order->grand_total,0,',','.') }}</td>
                    <td>
                        <span class="badge {{ $order->status_order_badge }}">
                            {{ $order->status_order_label }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $order->status_pembayaran_badge }}">
                            {{ ucwords(str_replace('_',' ',$order->status_pembayaran)) }}
                        </span>
                    </td>
                    <td class="text-muted small">{{ $order->created_at->format('d M Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Tidak ada pesanan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-end">{{ $orders->links() }}</div>
@endsection
