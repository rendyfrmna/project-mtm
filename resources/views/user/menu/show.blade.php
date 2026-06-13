{{-- resources/views/user/menu/show.blade.php --}}
@extends('layouts.app')
@section('title', $menu->nama_menu)

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('user.menu') }}">Menu</a></li>
            <li class="breadcrumb-item active">{{ $menu->nama_menu }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Gambar --}}
        <div class="col-md-5">
            <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}"
                 class="img-fluid rounded-3 w-100" style="max-height:350px;object-fit:cover">
        </div>

        {{-- Detail --}}
        <div class="col-md-7">
            <span class="badge mb-2
                {{ $menu->kategori=='makanan'?'bg-warning text-dark':($menu->kategori=='minuman'?'bg-info text-dark':'bg-success') }}">
                {{ ucfirst($menu->kategori) }}
            </span>
            <h2 class="fw-700 mb-2" style="font-family:'Playfair Display',serif">{{ $menu->nama_menu }}</h2>
            <div class="fs-3 fw-700 mb-3" style="color:#c0392b">{{ $menu->harga_format }}</div>
            <p class="text-muted">{{ $menu->deskripsi }}</p>

            <div class="p-3 rounded-3 mb-4" style="background:#fdf6f0">
                <i class="bi bi-clock me-2 text-muted"></i>
                <span class="small text-muted">Estimasi siap: <strong>15–30 menit</strong></span>
            </div>

            {{-- Form tambah ke keranjang --}}
            <form action="{{ route('user.cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <label class="fw-600 small">Jumlah:</label>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" onclick="changeQty(-1)"
                                class="btn btn-outline-secondary" style="width:36px;height:36px;padding:0">−</button>
                        <input type="number" name="jumlah" id="qtyInput"
                               value="1" min="1" max="20"
                               class="form-control text-center" style="width:60px">
                        <button type="button" onclick="changeQty(1)"
                                class="btn btn-outline-secondary" style="width:36px;height:36px;padding:0">+</button>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-700">
                        <i class="bi bi-cart-plus me-2"></i>Tambah ke Keranjang
                    </button>
                    <a href="{{ route('user.menu') }}" class="btn btn-outline-secondary rounded-pill">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Menu Serupa --}}
    @if($menuLain->count() > 0)
    <hr class="my-4">
    <h5 class="fw-700 mb-3">Menu Lainnya</h5>
    <div class="row g-3">
        @foreach($menuLain as $lain)
        <div class="col-6 col-md-3">
            <div class="card card-menu h-100">
                <img src="{{ $lain->gambar_url }}" alt="{{ $lain->nama_menu }}"
                     style="height:130px;object-fit:cover;border-radius:14px 14px 0 0">
                <div class="card-body p-2">
                    <div class="fw-600 small">{{ $lain->nama_menu }}</div>
                    <div class="fw-700 small mt-1" style="color:#c0392b">{{ $lain->harga_format }}</div>
                    <a href="{{ route('user.menu.show', $lain->id) }}"
                       class="btn btn-sm btn-outline-primary rounded-pill mt-2 w-100">Lihat</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function changeQty(delta) {
    const input = document.getElementById('qtyInput');
    const newVal = Math.min(20, Math.max(1, parseInt(input.value) + delta));
    input.value = newVal;
}
</script>
@endpush
