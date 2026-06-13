{{-- resources/views/admin/menu/index.blade.php --}}
@extends('layouts.admin')
@section('title','Data Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">Total: <strong>{{ $menus->total() }}</strong> menu</p>
    <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Tambah Menu
    </a>
</div>

{{-- Filter & Search --}}
<div class="card mb-3">
    <div class="card-body py-2">
        <form action="{{ route('admin.menu.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="form-control form-control-sm" placeholder="🔍 Cari nama menu...">
            </div>
            <div class="col-md-4">
                <select name="kategori" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    <option value="makanan" {{ request('kategori')=='makanan'?'selected':'' }}>Makanan</option>
                    <option value="minuman" {{ request('kategori')=='minuman'?'selected':'' }}>Minuman</option>
                    <option value="snack"   {{ request('kategori')=='snack'?'selected':'' }}>Snack</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">Filter</button>
                <a href="{{ route('admin.menu.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Menu --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="50">#</th>
                    <th width="80">Gambar</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $i => $menu)
                <tr>
                    <td class="text-muted small">{{ $menus->firstItem() + $i }}</td>
                    <td>
                        <img src="{{ $menu->gambar_url }}" alt="{{ $menu->nama_menu }}"
                             class="rounded" style="width:50px;height:40px;object-fit:cover">
                    </td>
                    <td>
                        <div class="fw-600">{{ $menu->nama_menu }}</div>
                        <div class="text-muted small" style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                            {{ $menu->deskripsi }}
                        </div>
                    </td>
                    <td>
                        <span class="badge
                            {{ $menu->kategori=='makanan'?'badge-warning':($menu->kategori=='minuman'?'badge-info':'badge-success') }}">
                            {{ ucfirst($menu->kategori) }}
                        </span>
                    </td>
                    <td class="fw-600">{{ $menu->harga_format }}</td>
                    <td>
                        <form action="{{ route('admin.menu.toggle', $menu->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $menu->is_available?'btn-success':'btn-secondary' }}"
                                    style="font-size:.75rem;padding:.2rem .6rem">
                                {{ $menu->is_available ? '✓ Tersedia' : '✗ Nonaktif' }}
                            </button>
                        </form>
                    </td>
                    <td>
                        <a href="{{ route('admin.menu.edit', $menu->id) }}"
                           class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button onclick="hapusMenu({{ $menu->id }},'{{ $menu->nama_menu }}')"
                                class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                        <form id="del-{{ $menu->id }}" action="{{ route('admin.menu.destroy',$menu->id) }}"
                              method="POST" class="d-none">
                            @csrf @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                        Belum ada menu. <a href="{{ route('admin.menu.create') }}">Tambah sekarang</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
<div class="mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap">

        <div class="text-muted small">
            Showing {{ $menus->firstItem() ?? 0 }}
            to {{ $menus->lastItem() ?? 0 }}
            of {{ $menus->total() }} results
        </div>

        <div>
            {{ $menus->links() }}
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
function hapusMenu(id, nama) {
    Swal.fire({
        title: 'Hapus Menu?',
        text: `"${nama}" akan dihapus permanen.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#c0392b',
        cancelButtonText: 'Batal',
        confirmButtonText: 'Ya, hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('del-' + id).submit();
        }
    });
}
</script>
@endpush