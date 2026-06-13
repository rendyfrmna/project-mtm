{{-- resources/views/admin/menu/create.blade.php --}}
@extends('layouts.admin')
@section('title','Tambah Menu')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-7">
<div class="card">
<div class="card-body p-4">

    <a href="{{ route('admin.menu.index') }}" class="btn btn-sm btn-light mb-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <h5 class="fw-700 mb-4"><i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Menu Baru</h5>

    <form action="{{ route('admin.menu.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Nama Menu --}}
        <div class="mb-3">
            <label class="form-label fw-600">Nama Menu <span class="text-danger">*</span></label>
            <input type="text" name="nama_menu" value="{{ old('nama_menu') }}"
                   class="form-control @error('nama_menu') is-invalid @enderror"
                   placeholder="Contoh: Nasi Rendang Sapi" required>
            @error('nama_menu')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        {{-- Deskripsi --}}
        <div class="mb-3">
            <label class="form-label fw-600">Deskripsi</label>
            <textarea name="deskripsi" rows="3"
                      class="form-control @error('deskripsi') is-invalid @enderror"
                      placeholder="Ceritakan keistimewaan menu ini...">{{ old('deskripsi') }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            {{-- Harga --}}
            <div class="col-md-6">
                <label class="form-label fw-600">Harga (Rp) <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga" value="{{ old('harga') }}"
                           class="form-control @error('harga') is-invalid @enderror"
                           placeholder="25000" min="0" required>
                </div>
                @error('harga')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            {{-- Kategori --}}
            <div class="col-md-6">
                <label class="form-label fw-600">Kategori <span class="text-danger">*</span></label>
                <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                    <option value="">-- Pilih kategori --</option>
                    <option value="makanan" {{ old('kategori')=='makanan'?'selected':'' }}>🍛 Makanan</option>
                    <option value="minuman" {{ old('kategori')=='minuman'?'selected':'' }}>🥤 Minuman</option>
                    <option value="snack"   {{ old('kategori')=='snack'?'selected':'' }}>🍡 Snack</option>
                </select>
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        {{-- Upload Gambar --}}
        <div class="mb-3">
            <label class="form-label fw-600">Foto Menu</label>
            <input type="file" name="gambar" id="gambarInput"
                   class="form-control @error('gambar') is-invalid @enderror"
                   accept="image/jpeg,image/png,image/webp"
                   onchange="previewGambar(event)">
            <div class="form-text">Format: JPG, PNG, WebP. Maks: 2MB.</div>
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div id="previewWrapper" class="mt-2 d-none">
                <img id="previewImg" src="" alt="preview"
                     class="rounded" style="max-height:150px;object-fit:cover">
            </div>
        </div>

        {{-- Status --}}
        <div class="mb-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_available"
                       id="isAvailable" value="1"
                       {{ old('is_available', true) ? 'checked' : '' }}>
                <label class="form-check-label fw-600" for="isAvailable">
                    Menu tersedia (ditampilkan ke pelanggan)
                </label>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-check-lg me-1"></i>Simpan Menu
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
    reader.onload = ev => {
        document.getElementById('previewImg').src = ev.target.result;
        document.getElementById('previewWrapper').classList.remove('d-none');
    };
    reader.readAsDataURL(file);
}
</script>
@endpush
