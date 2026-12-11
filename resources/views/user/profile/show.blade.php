@extends('layouts.app')

@section('title', 'Profil Pengguna')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pengaturan Akun</li>
            </ol>
        </nav>
        <h3 class="fw-extrabold text-dark mb-1">Pengaturan Profil & Keamanan</h3>
        <p class="text-muted small">Kelola identitas akun, nomor handphone terhubung, dan pembaharuan kata sandi Anda.</p>
    </div>

    <div class="row g-4">
        <!-- Profile Summary Column -->
        <div class="col-lg-4">
            <div class="card card-so p-4 text-center mb-4 shadow-sm">
                <div class="mx-auto rounded-circle text-white d-flex align-items-center justify-content-center fw-bold mb-3 shadow" style="width: 84px; height: 84px; font-size: 2.2rem; background: linear-gradient(135deg, #D90429, #8D001B);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <div class="d-inline-flex align-items-center gap-1 badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 rounded-pill mb-3">
                    <i data-lucide="shield-check" style="width: 14px; height: 14px;"></i> Pelanggan Terverifikasi
                </div>

                <div class="p-3 bg-light rounded-3 text-start small border">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Nomor HP:</span>
                        <span class="fw-semibold text-dark">{{ $user->phone }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Bergabung:</span>
                        <span class="fw-semibold text-dark">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Total Transaksi:</span>
                        <span class="fw-bold text-primary">{{ $user->transactions()->count() }} Pesanan</span>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-top">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100 rounded-pill py-2 fw-semibold">
                            <i data-lucide="log-out" style="width: 15px; height: 15px;" class="me-1"></i> Keluar dari Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Form Update Column -->
        <div class="col-lg-8">
            <!-- Edit Personal Data -->
            <div class="card card-so p-4 mb-4 shadow-sm">
                <h5 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                    <i data-lucide="user" style="width: 20px; height: 20px;" class="text-primary"></i> Perbarui Data Diri
                </h5>

                <form action="{{ route('user.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email (Akun Utama)</label>
                        <input type="email" class="form-control bg-light" id="email" value="{{ $user->email }}" readonly disabled>
                        <div class="form-text small">Email digunakan sebagai identitas akun dan penerimaan notifikasi transaksi.</div>
                    </div>

                    <div class="mb-4">
                        <label for="phone" class="form-label small fw-semibold text-secondary">Nomor Handphone (08...)</label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-so-primary rounded-pill px-4">
                        <i data-lucide="save" style="width: 15px; height: 15px;" class="me-1"></i> Simpan Data Profil
                    </button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="card card-so p-4 shadow-sm">
                <h5 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                    <i data-lucide="lock" style="width: 20px; height: 20px;" class="text-primary"></i> Ganti Kata Sandi
                </h5>

                <form action="{{ route('user.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label small fw-semibold text-secondary">Kata Sandi Saat Ini</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required>
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="new_password" class="form-label small fw-semibold text-secondary">Kata Sandi Baru</label>
                            <input type="password" class="form-control @error('new_password') is-invalid @enderror" id="new_password" name="new_password" required minlength="8">
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="new_password_confirmation" class="form-label small fw-semibold text-secondary">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required minlength="8">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                        <i data-lucide="key" style="width: 15px; height: 15px;" class="me-1"></i> Perbarui Kata Sandi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
@endsection