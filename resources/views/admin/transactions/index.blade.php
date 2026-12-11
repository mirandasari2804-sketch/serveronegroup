@extends('layouts.admin')

@section('title', 'Manajemen Transaksi')
@section('page_title', 'Manajemen & Riwayat Transaksi')
@section('page_description', 'Pantau semua transaksi pelanggan dan proses transaksi yang masih menunggu pembayaran.')

@section('content')
<!-- Header Toolbar -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-extrabold text-dark mb-1">Riwayat & Pemantauan Transaksi</h4>
        <p class="text-muted small mb-0">Semua pesanan pulsa dan paket data yang diproses sistem SERVER ONE.</p>
    </div>
</div>

<!-- Filter Card -->
<div class="card card-admin p-4 mb-4">
    <form action="{{ route('admin.transactions.index') }}" method="GET" class="row g-3 align-items-end">
        <!-- Invoice Search -->
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-secondary">Cari Invoice / No. HP / Nama</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i data-lucide="search" style="width: 15px; height: 15px;"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="TRX-... atau nama" value="{{ request('search') }}">
            </div>
        </div>

        <!-- Status Transaksi -->
        <div class="col-md-3">
            <label class="form-label small fw-semibold text-secondary">Status Transaksi</label>
            <select name="transaction_status" class="form-select">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('transaction_status') === 'pending' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="processing" {{ request('transaction_status') === 'processing' ? 'selected' : '' }}>Diproses</option>
                <option value="success" {{ request('transaction_status') === 'success' ? 'selected' : '' }}>Berhasil</option>
                <option value="failed" {{ request('transaction_status') === 'failed' ? 'selected' : '' }}>Gagal</option>
                <option value="expired" {{ request('transaction_status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
            </select>
        </div>

        <!-- Dari Tanggal -->
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-secondary">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        </div>

        <!-- Sampai Tanggal -->
        <div class="col-md-2">
            <label class="form-label small fw-semibold text-secondary">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
        </div>

        <!-- Action Buttons -->
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1 fw-semibold d-flex align-items-center justify-content-center gap-1">
                <i data-lucide="filter" style="width: 15px; height: 15px;"></i> Terapkan
            </button>
            @if(request()->anyFilled(['search', 'transaction_status', 'start_date', 'end_date']))
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-light border" title="Reset filter">
                    <i data-lucide="rotate-ccw" style="width: 15px; height: 15px;"></i>
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Transaction Table Card -->
<div class="card card-admin">
    <div class="table-responsive">
        <table class="table table-admin align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Invoice</th>
                    <th>Pelanggan</th>
                    <th>Nomor Tujuan</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $trx)
                    @php
                        $detail = $trx->details->first();
                        $product = $detail?->product;
                        $operator = $product?->operator?->operator_name ?? '-';
                        $statusText = 'Menunggu Pembayaran';
                        $badgeClass = 'badge-status-pending';

                        if ($trx->transaction_status === 'success') {
                            $statusText = 'Berhasil';
                            $badgeClass = 'badge-status-success';
                        } elseif ($trx->transaction_status === 'processing') {
                            $statusText = 'Diproses';
                            $badgeClass = 'badge-status-processing';
                        } elseif ($trx->transaction_status === 'failed') {
                            $statusText = 'Gagal';
                            $badgeClass = 'badge-status-failed';
                        } elseif ($trx->payment_status === 'expired') {
                            $statusText = 'Kedaluwarsa';
                            $badgeClass = 'badge-status-expired';
                        }

                        $trxData = [
                            'id' => $trx->id,
                            'invoice' => $trx->transaction_code,
                            'status_text' => $statusText,
                            'badge_class' => $badgeClass,
                            'total' => 'Rp ' . number_format($trx->total_price, 0, ',', '.'),
                            'customer_name' => $trx->user->name ?? 'Pelanggan',
                            'customer_email' => $trx->user->email ?? '-',
                            'customer_phone' => $trx->user->phone ?? '-',
                            'target_phone' => $detail->phone_number ?? '-',
                            'product_name' => $detail->product_name ?? '-',
                            'product_quota' => $product->quota ?? '-',
                            'validity' => $product->validity_period ?? '-',
                            'product_price' => 'Rp ' . number_format($detail->price ?? $trx->total_price, 0, ',', '.'),
                            'payment_method' => $trx->payment?->payment_method ?? 'QRIS Dinamis',
                            'payment_status' => $trx->payment_status,
                            'created_at' => $trx->created_at->format('d M Y, H:i') . ' WIB',
                            'paid_at' => $trx->payment?->paid_at ? \Carbon\Carbon::parse($trx->payment->paid_at)->format('d M Y, H:i') . ' WIB' : ($trx->payment_status === 'paid' ? $trx->updated_at->format('d M Y, H:i') . ' WIB' : null),
                        ];
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <span class="font-monospace fw-bold text-dark">{{ $trx->transaction_code }}</span>
                            <small class="text-muted d-block text-xs">{{ $trx->created_at->format('d/m/Y H:i') }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $trx->user->name ?? 'Pelanggan' }}</div>
                            <small class="text-muted">{{ $trx->user->email ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="font-monospace fw-semibold text-dark">{{ $detail->phone_number ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark text-truncate" style="max-width: 220px;">{{ $detail->product_name ?? '-' }}</div>
                            <small class="text-muted">{{ $operator }}</small>
                        </td>
                        <td>
                            <span class="fw-extrabold text-primary">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border rounded-pill px-2 py-1 text-xs d-inline-flex align-items-center gap-1">
                                <i data-lucide="qr-code" style="width: 12px; height: 12px;" class="text-primary"></i>
                                {{ $trx->payment?->payment_method ?? 'QRIS' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge-status {{ $badgeClass }}">
                                {{ $statusText }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="font-size: 0.8rem;" onclick="openTransactionDrawer({{ json_encode($trxData) }})">
                                <span>Detail</span>
                                <i data-lucide="chevron-right" style="width: 13px; height: 13px;"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i data-lucide="alert-circle" style="width: 32px; height: 32px;" class="mb-2 d-inline-block text-muted"></i>
                            <p class="mb-0 small">Tidak ada transaksi ditemukan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($transactions->hasPages())
        <div class="so-pagination-wrapper">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <span class="text-muted small">
                    Menampilkan <strong>{{ $transactions->firstItem() ?? 0 }}</strong> sampai <strong>{{ $transactions->lastItem() ?? 0 }}</strong> dari <strong>{{ $transactions->total() }}</strong> transaksi
                </span>
                <div class="so-pagination-controls">
                    {{ $transactions->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Offcanvas Right Drawer: Detail Transaksi -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="drawerTransactionDetail" style="width: 440px;">
    <div class="offcanvas-header border-bottom py-3 px-4">
        <div>
            <h5 class="offcanvas-title fw-extrabold text-dark mb-0">Rincian Transaksi</h5>
            <small class="text-muted" id="drawerInvoiceSubtitle">Invoice Detail</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-4">
        <!-- Status & Amount Card -->
        <div class="p-3 bg-light rounded-4 border mb-4 text-center">
            <span class="badge-status mb-2" id="drawerStatusBadge">Status</span>
            <div class="text-muted small">Total Tagihan</div>
            <h3 class="fw-extrabold text-primary mb-0 mt-1" id="drawerTotalPrice">Rp 0</h3>
        </div>

        <!-- Section: Informasi Pelanggan -->
        <div class="mb-4">
            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <i data-lucide="user" style="width: 16px; height: 16px;" class="text-primary"></i>
                <span>Informasi Pelanggan</span>
            </h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Nama Pelanggan</span>
                <span class="fw-bold text-dark small" id="drawerCustomerName">-</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Email</span>
                <span class="fw-semibold text-dark small" id="drawerCustomerEmail">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted small">Nomor Tujuan</span>
                <span class="fw-bold font-monospace text-primary" id="drawerTargetPhone">-</span>
            </div>
        </div>

        <!-- Section: Informasi Produk -->
        <div class="mb-4">
            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <i data-lucide="package" style="width: 16px; height: 16px;" class="text-primary"></i>
                <span>Produk yang Dibeli</span>
            </h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Nama Produk</span>
                <span class="fw-bold text-dark small text-end" style="max-width: 200px;" id="drawerProductName">-</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Nominal / Kuota</span>
                <span class="fw-semibold text-dark small" id="drawerProductQuota">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted small">Masa Berlaku</span>
                <span class="fw-semibold text-dark small" id="drawerValidity">-</span>
            </div>
        </div>

        <!-- Section: Rincian Pembayaran -->
        <div class="mb-4">
            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <i data-lucide="credit-card" style="width: 16px; height: 16px;" class="text-primary"></i>
                <span>Rincian Pembayaran</span>
            </h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Harga Produk</span>
                <span class="fw-semibold text-dark small" id="drawerProductPrice">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Biaya Layanan</span>
                <span class="fw-bold text-success small">GRATIS</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Metode Pembayaran</span>
                <span class="fw-semibold text-dark small" id="drawerPaymentMethod">QRIS Dinamis</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Waktu Dibuat</span>
                <span class="text-muted small" id="drawerCreatedAt">-</span>
            </div>
            <div class="d-flex justify-content-between" id="drawerPaidAtRow">
                <span class="text-muted small">Waktu Dibayar</span>
                <span class="text-success fw-semibold small" id="drawerPaidAt">-</span>
            </div>
        </div>
    </div>
    <div class="offcanvas-footer p-3 border-top bg-light text-center">
        <button type="button" class="btn btn-secondary rounded-pill px-4 btn-sm w-100" data-bs-dismiss="offcanvas">
            Tutup
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openTransactionDrawer(data) {
        document.getElementById('drawerInvoiceSubtitle').textContent = data.invoice;
        document.getElementById('drawerTotalPrice').textContent = data.total;
        
        const badge = document.getElementById('drawerStatusBadge');
        badge.className = 'badge-status ' + data.badge_class;
        badge.textContent = data.status_text;

        document.getElementById('drawerCustomerName').textContent = data.customer_name;
        document.getElementById('drawerCustomerEmail').textContent = data.customer_email;
        document.getElementById('drawerTargetPhone').textContent = data.target_phone;

        document.getElementById('drawerProductName').textContent = data.product_name;
        document.getElementById('drawerProductQuota').textContent = data.product_quota;
        document.getElementById('drawerValidity').textContent = data.validity;

        document.getElementById('drawerProductPrice').textContent = data.product_price;
        document.getElementById('drawerPaymentMethod').textContent = data.payment_method;
        document.getElementById('drawerCreatedAt').textContent = data.created_at;

        const paidRow = document.getElementById('drawerPaidAtRow');
        const paidAt = document.getElementById('drawerPaidAt');
        if (data.paid_at) {
            paidRow.style.display = 'flex';
            paidAt.textContent = data.paid_at;
        } else {
            paidRow.style.display = 'none';
        }

        const drawer = new bootstrap.Offcanvas(document.getElementById('drawerTransactionDetail'));
        drawer.show();
    }
</script>
@endsection
