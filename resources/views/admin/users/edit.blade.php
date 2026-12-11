@extends('layouts.admin')

@section('title', 'Edit User - ' . $user->name)
@section('page_title', 'Edit Pengguna')
@section('page_description', 'Perbarui informasi identitas, role wewenang, dan akses login pengguna.')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-admin p-4">
            <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                <h5 class="fw-bold text-dark mb-0">Form Edit Pengguna</h5>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">Batal</a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger rounded-3 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nomor Handphone</label>
                        <input type="tel" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Peran Akses (Role)</label>
                        <select name="role" class="form-select" required>
                            <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User Pelanggan</option>
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Status Akun</label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Nonaktif / Suspended</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4 pt-3 border-top">
                    <label class="form-label small fw-semibold text-secondary">Ganti Password (Kosongkan jika tidak ingin mengubah)</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password baru (minimal 8 karakter)">
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light border">Kembali</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
