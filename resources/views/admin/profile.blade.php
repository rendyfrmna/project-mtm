{{-- resources/views/admin/profile.blade.php --}}
@extends('layouts.admin')
@section('title','Profil Admin')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card">
<div class="card-body p-4">
    <h5 class="fw-700 mb-4"><i class="bi bi-person-gear me-2"></i>Profil Admin</h5>

    <div class="text-center mb-4">
        <div class="mx-auto d-flex align-items-center justify-content-center rounded-circle mb-3"
             style="width:80px;height:80px;background:#c0392b;font-size:2rem;color:#fff;font-weight:700">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="fw-700 fs-5">{{ auth()->user()->name }}</div>
        <div class="text-muted small">{{ auth()->user()->email }}</div>
        <span class="badge bg-danger mt-1">Administrator</span>
    </div>

    <hr>

    <form action="{{ route('admin.profile.update') }}" method="POST">
        @csrf @method('PUT')

        @if(session('success'))
            <div class="alert alert-success small py-2">{{ session('success') }}</div>
        @endif

        <div class="mb-3">
            <label class="form-label fw-600 small">Nama</label>
            <input type="text" name="name" value="{{ auth()->user()->name }}"
                   class="form-control @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-600 small">Email</label>
            <input type="email" name="email" value="{{ auth()->user()->email }}"
                   class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-600 small">Password Baru <span class="text-muted">(kosongkan jika tidak diubah)</span></label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" minlength="6">
        </div>

        <div class="mb-4">
            <label class="form-label fw-600 small">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
        </div>

        <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
        </button>
    </form>
</div>
</div>
</div>
</div>
@endsection
