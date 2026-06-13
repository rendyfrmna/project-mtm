{{-- resources/views/admin/menu/edit.blade.php --}}
@extends('layouts.admin')
@section('title','Edit Menu')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
<div class="card-body p-4">

    <a href="{{ route('admin.menu.index') }}" class="btn btn-sm btn-light mb-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <h5 class="fw-700 mb-4"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Menu</h5>

    <form action="{{ route('admin.menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-600">Nama Menu <span class="text-danger">*</span></label>
            <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}"
                   class="form-control @error('nama_menu') is-invalid @enderror" required>
            @error('nama_menu')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-600">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                      class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-600">Harga (Rp) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga" value="{{ old('harga', $menu->harga) }}"
                           class="form-control" min="0" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-600">Kategori <span class="text-danger">*</span></label>
                <select name="kategori" class="form-select" required>
                    <option value="makanan" {{ old('kategori',$menu->kategori)=='makanan'?'selected':'' }}>🍛 Makanan</option>
                    <option value="minuman" {{ old('kategori',$menu->kategori)=='minuman'?'selected':'' }}>🥤 Minuman</option>
                    <option value="snack"   {{ old('kategori',$menu->kategori)=='snack'?'selected':'' }}>🍡 Snack</option>
                </select>
            </div>
        </div>

        {{-- Gambar saat ini + upload baru --}}
        <div class="mb-3">
            <label class="form-label fw-600">Foto Menu</label>
            <div class="mb-2">
                <img id="previewImg" src="{{ $menu->gambar_url }}" alt="foto menu"
                     class="rounded" style="height:120px;object-fit:cover">
                <div class="text-muted small mt-1">Gambar saat ini</div>
            </div>
            <input type="file" name="gambar" class="form-control" accept="image/*"
                   onchange="previewGambar(event)">
            <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
        </div>

        <div class="mb-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_available"
                       id="isAvailable" value="1"
                       {{ old('is_available', $menu->is_available) ? 'checked' : '' }}>
                <label class="form-check-label fw-600" for="isAvailable">Menu tersedia</label>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-1"></i>Perbarui
            </button>
            <a href="{{ route('admin.menu.index') }}" class="btn btn-light px-4">Batal</a>
        </div>
    </form>
</div>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
function previewGambar(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = ev => document.getElementById('previewImg').src = ev.target.result;
    reader.readAsDataURL(file);
}
</script>
@endpush
