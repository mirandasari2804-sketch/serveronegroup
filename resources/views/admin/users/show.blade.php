@extends('layouts.admin')

@section('title', 'Detail User - ' . $user->name)
@section('page_title', 'Detail Pengguna')
@section('page_description', 'Rincian data profil dan seluruh histori pesanan pengguna.')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar User
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-4">
        <div class="card card-admin p-4 text-center">
            <div class="mx-auto rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold mb-3" style="width: 72px; height: 72px; font-size: 1.8rem;">
                {{ substr($user->name, 0, 1) }}
            </div>
            <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
            <p class="text-muted small mb-2">{{ $user->email }}</p>
            <div class="mb-3">
                <span class="badge {{ $user->role === 'admin' ? 'bg-danger-subtle text-danger' : 'bg-primary-subtle text-primary' }} border">
                    {{ ucfirst($user->role) }}
                </span>
                <span class="badge {{ $user->status === 'active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }} border">
                    {{ ucfirst($user->status) }}
                </span>
            </div>

            <div class="p-3 bg-light rounded-3 text-start small border">
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Nomor HP:</span>
                    <span class="fw-bold text-dark">{{ $user->phone }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">ID Akun:</span>
                    <span class="font-monospace text-dark">#{{ $user->id }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span class="text-muted">Tanggal Daftar:</span>
                    <span class="text-dark">{{ $user->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Total Belanja:</span>
                    <span class="fw-bold text-success">
                        Rp {{ number_format($user->transactions()->where('payment_status', 'paid')->sum('total_price'), 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-pencil me-1"></i> Edit Data Pengguna
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-admin p-4">
            <h5 class="fw-bold text-dark mb-3">Histori Transaksi Pengguna</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Total</th>
                            <th>Status Bayar</th>
                            <th>Aktivasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->transactions as $trx)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.transactions.show', $trx->id) }}" class="fw-bold font-monospace text-decoration-none">
                                        {{ $trx->transaction_code }}
                                    </a>
                                </td>
                                <td><small class="text-muted">{{ $trx->created_at->format('d/m/Y H:i') }}</small></td>
                                <td><small class="fw-semibold text-dark">{{ $trx->details->first()?->product_name ?? '-' }}</small></td>
                                <td><span class="fw-bold">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span></td>
                                <td>
                                    <span class="badge badge-status badge-status-{{ $trx->payment_status }}">
                                        {{ ucfirst($trx->payment_status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-status badge-status-{{ $trx->transaction_status }}">
                                        {{ ucfirst($trx->transaction_status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted small">Belum ada transaksi dari pengguna ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
