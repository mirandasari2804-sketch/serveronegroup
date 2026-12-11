@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb & Header -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Riwayat Transaksi</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="fw-extrabold text-dark mb-1">Riwayat Transaksi & Tagihan</h3>
                <p class="text-muted small mb-0">Pantau seluruh catatan transaksi pulsa, paket internet, dan status verifikasi pembayaran QRIS Anda.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('user.pulsa') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                    <i data-lucide="smartphone" style="width: 14px; height: 14px;" class="me-1"></i> Beli Pulsa
                </a>
                <a href="{{ route('user.internet') }}" class="btn btn-so-primary btn-sm rounded-pill px-3 fw-semibold">
                    <i data-lucide="wifi" style="width: 14px; height: 14px;" class="me-1"></i> Beli Kuota
                </a>
            </div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="card card-so p-3 mb-4 shadow-sm">
        <form action="{{ route('user.transactions.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i data-lucide="search" style="width: 16px; height: 16px;"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari kode transaksi, produk, nomor tujuan..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status Transaksi</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Sudah Dibayar (Proses)</option>
                    <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Transaksi Sukses</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1 rounded-pill fw-semibold">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('user.transactions.index') }}" class="btn btn-light border rounded-pill px-3 text-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Transaction List Card -->
    <div class="card card-so overflow-hidden shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted small text-uppercase fw-semibold">
                    <tr>
                        <th class="ps-4">No. Transaksi</th>
                        <th>Waktu</th>
                        <th>Nomor Tujuan</th>
                        <th>Layanan & Produk</th>
                        <th>Total Bayar</th>
                        <th>Status QRIS</th>
                        <th>Status Layanan</th>
                        <th class="text-end pe-4">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                        @php 
                            $detail = $trx->details->first(); 
                            $phone = $detail?->phone_number ?? '-';
                            $maskedPhone = (strlen($phone) >= 8) 
                                ? substr($phone, 0, 4) . '****' . substr($phone, -4) 
                                : $phone;
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold font-monospace text-dark">{{ $trx->transaction_code }}</span>
                            </td>
                            <td>
                                <div class="small text-dark fw-medium">{{ $trx->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-muted">{{ $trx->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td>
                                <span class="font-monospace fw-semibold text-secondary">{{ $maskedPhone }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $detail?->product_name ?? '-' }}</div>
                                <small class="text-muted">{{ $detail?->product?->operator?->operator_name ?? 'Telekomunikasi' }}</small>
                            </td>
                            <td>
                                <div class="fw-bold text-primary">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</div>
                                @if($trx->discount_amount > 0)
                                    <small class="text-success text-xs d-block">Hemat Rp {{ number_format($trx->discount_amount, 0, ',', '.') }}</small>
                                @endif
                            </td>
                            <td>
                                @if($trx->payment_status === 'pending')
                                    <span class="badge badge-status badge-status-pending">Menunggu QRIS</span>
                                @elseif($trx->payment_status === 'paid')
                                    <span class="badge badge-status badge-status-paid">Dibayar</span>
                                @elseif($trx->payment_status === 'expired')
                                    <span class="badge badge-status badge-status-expired">Kedaluwarsa</span>
                                @else
                                    <span class="badge badge-status badge-status-failed">{{ ucfirst($trx->payment_status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($trx->transaction_status === 'success')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 rounded-pill">
                                        <i data-lucide="check" style="width: 12px; height: 12px;" class="me-1"></i> Aktif
                                    </span>
                                @elseif($trx->transaction_status === 'processing')
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1 rounded-pill">
                                        <i data-lucide="loader" style="width: 12px; height: 12px;" class="me-1"></i> Diproses
                                    </span>
                                @elseif($trx->transaction_status === 'pending')
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2 py-1 rounded-pill">
                                        Menunggu
                                    </span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1 rounded-pill">
                                        Gagal
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($trx->payment_status === 'pending')
                                    <a href="{{ route('user.payment.show', $trx->transaction_code) }}" class="btn btn-warning text-dark btn-sm rounded-pill px-3 fw-bold shadow-sm">
                                        Bayar QRIS
                                    </a>
                                @else
                                    <a href="{{ route('user.transactions.show', $trx->transaction_code) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                        Lihat
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i data-lucide="inbox" style="width: 44px; height: 44px;" class="d-block mx-auto mb-2 text-muted"></i>
                                Belum ada catatan transaksi yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="px-3 py-2 border-top">
                {{ $transactions->links() }}
            </div>
        @endif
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