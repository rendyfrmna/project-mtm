{{-- resources/views/user/menu/index.blade.php --}}
@extends('layouts.app')
@section('title','Menu — Masakan Tante Misna')

@section('content')

{{-- Hero Banner --}}
<div class="page-header">
    <div class="container text-center">

        <div class="mb-3">
            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo Masakan Tante Misna"
                 style="
                    width:110px;
                    height:110px;
                    object-fit:contain;
                    background:white;
                    border-radius:50%;
                    padding:10px;
                    box-shadow:0 4px 15px rgba(0,0,0,.15);
                 ">
        </div>

        <h1 style="font-family:'Playfair Display',serif; font-size:2rem;">
            Masakan Tante Misna
        </h1>

        <p class="mb-0 opacity-75">
            Masakan rumahan, cita rasa istimewa
        </p>

    </div>
</div>

<div class="container pb-5">

    {{-- Filter Kategori + Search --}}
    <div class="row g-2 mb-4 align-items-center">
        <div class="col-md-6">
            <div class="btn-group flex-wrap gap-1">
                @foreach(['semua'=>'🍽️ Semua','makanan'=>'🍛 Makanan','minuman'=>'🥤 Minuman','snack'=>'🍡 Snack'] as $val=>$label)
                    <a href="{{ route('user.menu', array_merge(request()->except('kategori','page'), ['kategori'=>$val])) }}"
                       class="btn btn-sm {{ $kategori==$val ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="col-md-6">
            <form action="{{ route('user.menu') }}" method="GET" class="d-flex gap-2">
                @if(request('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm rounded-pill"
                       placeholder="🔍 Cari menu...">
                <button class="btn btn-sm btn-outline-primary rounded-pill">Cari</button>
            </form>
        </div>
    </div>

    {{-- Grid Menu --}}
    @if($menus->count() > 0)
    <div class="row g-3">
        @foreach($menus as $menu)
        <div class="col-6 col-md-4">
            <div class="card card-menu h-100">
                {{-- Gambar --}}
                <div class="position-relative">
                    <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}">
                    <span class="position-absolute top-0 end-0 m-2 badge
                        {{ $menu->kategori=='makanan'?'bg-warning text-dark':($menu->kategori=='minuman'?'bg-info text-dark':'bg-success') }}">
                        {{ ucfirst($menu->kategori) }}
                    </span>
                </div>

                <div class="card-body d-flex flex-column">
                    <h6 class="card-title fw-700 mb-1">{{ $menu->nama_menu }}</h6>
                    <p class="text-muted small flex-grow-1" style="font-size:.83rem;
                       overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;">
                        {{ $menu->deskripsi }}
                    </p>
                    <div class="d-flex align-items-center justify-content-between mt-2">
                        <span class="fw-700" style="color:#c0392b;font-size:1rem">
                            {{ $menu->harga_format }}
                        </span>
                        <div class="d-flex gap-1">
                            <a href="{{ route('user.menu.show', $menu->id) }}"
                               class="btn btn-sm btn-outline-secondary rounded-pill">Detail</a>
                            <button onclick="addToCart({{ $menu->id }})"
                                    class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $menus->links('pagination::bootstrap-5') }}
    </div>
    @else
    <div class="text-center py-5 text-muted">
        <i class="bi bi-search fs-1 d-block mb-3"></i>
        <h5>Menu tidak ditemukan</h5>
        <p>Coba kata kunci atau kategori lain.</p>
        <a href="{{ route('user.menu') }}" class="btn btn-outline-primary rounded-pill">
            Lihat semua menu
        </a>
    </div>
    @endif

</div>

{{-- Modal Quick Add --}}
<form id="addCartForm" action="{{ route('user.cart.add') }}" method="POST" class="d-none">
    @csrf
    <input type="hidden" name="menu_id" id="cartMenuId">
    <input type="hidden" name="jumlah" value="1">
</form>

@endsection

@push('scripts')
<script>
function addToCart(menuId) {
    document.getElementById('cartMenuId').value = menuId;
    document.getElementById('addCartForm').submit();
}
</script>
@endpush
