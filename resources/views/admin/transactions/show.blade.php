@extends('layouts.admin')

@section('title', 'Detail Transaksi ' . $transaction->transaction_code)
@section('page_title', 'Rincian Transaksi & Audit Log')
@section('page_description', 'Pantau status pembayaran QRIS, audit payment gateway, dan respon distributor telekomunikasi.')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Transaksi
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('user.transactions.pdf', $transaction->transaction_code) }}" class="btn btn-danger btn-sm" target="_blank">
            <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF Invoice
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Transaction & Customer Summary -->
    <div class="col-lg-6">
        <div class="card card-admin p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">Informasi Transaksi</h5>

            <div class="row g-3 small">
                <div class="col-6">
                    <span class="text-muted d-block">Nomor Transaksi:</span>
                    <span class="fw-bold font-monospace text-dark fs-6">{{ $transaction->transaction_code }}</span>
                </div>
                <div class="col-6">
                    <span class="text-muted d-block">Waktu Transaksi:</span>
                    <span class="fw-semibold text-dark">{{ $transaction->created_at->format('d M Y, H:i:s') }} WIB</span>
                </div>

                <div class="col-6">
                    <span class="text-muted d-block">Status Pembayaran:</span>
                    <span class="badge badge-status badge-status-{{ $transaction->payment_status }} fs-6">
                        {{ strtoupper($transaction->payment_status) }}
                    </span>
                </div>
                <div class="col-6">
                    <span class="text-muted d-block">Status Pemrosesan Produk:</span>
                    <span class="badge badge-status badge-status-{{ $transaction->transaction_status }} fs-6">
                        {{ strtoupper($transaction->transaction_status) }}
                    </span>
                </div>

                <div class="col-6">
                    <span class="text-muted d-block">Total Nominal Tagihan:</span>
                    <span class="fw-bold text-primary fs-5">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="col-6">
                    <span class="text-muted d-block">Diskon / Promo:</span>
                    <span class="fw-semibold text-success">
                        {{ $transaction->discount_amount > 0 ? 'Rp ' . number_format($transaction->discount_amount, 0, ',', '.') . ' (' . $transaction->promo_code . ')' : 'Tidak ada' }}
                    </span>
                </div>

                <div class="col-12">
                    <span class="text-muted d-block">Catatan Sistem:</span>
                    <div class="p-2 bg-light rounded text-dark">{{ $transaction->notes ?? '-' }}</div>
                </div>
            </div>
        </div>

        <!-- Customer Data -->
        <div class="card card-admin p-4">
            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">Data Pelanggan</h5>
            <div class="row g-2 small">
                <div class="col-6">
                    <span class="text-muted d-block">Nama Lengkap:</span>
                    <span class="fw-bold text-dark">{{ $transaction->user?->name ?? 'Guest' }}</span>
                </div>
                <div class="col-6">
                    <span class="text-muted d-block">Email:</span>
                    <span class="text-dark">{{ $transaction->user?->email ?? '-' }}</span>
                </div>
                <div class="col-6">
                    <span class="text-muted d-block">Nomor HP Akun:</span>
                    <span class="text-dark">{{ $transaction->user?->phone ?? '-' }}</span>
                </div>
                <div class="col-6">
                    <span class="text-muted d-block">ID User:</span>
                    <span class="font-monospace text-dark">#{{ $transaction->user_id }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment & Provider Fulfillment Details -->
    <div class="col-lg-6">
        <!-- Gateway Details -->
        <div class="card card-admin p-4 mb-4">
            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">Data Payment Gateway (QRIS)</h5>

            @if($transaction->payment)
                <div class="row g-3 small">
                    <div class="col-6">
                        <span class="text-muted d-block">Metode:</span>
                        <span class="badge bg-light text-dark border">{{ $transaction->payment->payment_method }}</span>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Nominal Gateway:</span>
                        <span class="fw-bold text-dark">Rp {{ number_format($transaction->payment->amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="col-12">
                        <span class="text-muted d-block">Payment Reference:</span>
                        <span class="font-monospace fw-bold text-primary">{{ $transaction->payment->payment_reference }}</span>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Batas Waktu:</span>
                        <span class="text-dark">{{ $transaction->payment->expired_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="col-6">
                        <span class="text-muted d-block">Waktu Dibayar:</span>
                        <span class="text-dark">{{ $transaction->payment->paid_at ? $transaction->payment->paid_at->format('d/m/Y H:i:s') : 'Belum dibayar' }}</span>
                    </div>
                    @if($transaction->payment->qr_code_payload)
                        <div class="col-12">
                            <span class="text-muted d-block">QRIS String Payload:</span>
                            <textarea class="form-control font-monospace text-xs" rows="2" readonly>{{ $transaction->payment->qr_code_payload }}</textarea>
                        </div>
                    @endif
                </div>
            @else
                <p class="text-muted small mb-0">Belum ada record pembayaran yang dibuat untuk transaksi ini.</p>
            @endif
        </div>

        <!-- Provider Fulfillment Details -->
        <div class="card card-admin p-4">
            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">Log & Respons Provider Telekomunikasi</h5>

            <div class="row g-3 small">
                <div class="col-12">
                    <span class="text-muted d-block">Provider Reference:</span>
                    <span class="font-monospace fw-bold text-dark">{{ $transaction->provider_reference ?? 'Belum diteruskan ke provider' }}</span>
                </div>
                <div class="col-12">
                    <span class="text-muted d-block">Raw Response Provider:</span>
                    @if($transaction->provider_response)
                        <pre class="bg-dark text-success p-3 rounded-3 font-monospace text-xs mb-0" style="max-height: 180px; overflow-y: auto;">{{ json_encode(json_decode($transaction->provider_response), JSON_PRETTY_PRINT) }}</pre>
                    @else
                        <div class="p-2 bg-light rounded text-muted">Belum ada respons provider (menunggu pembayaran valid).</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Product Item Details -->
    <div class="col-12">
        <div class="card card-admin p-4">
            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">Rincian Produk Pesanan</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light small text-muted text-uppercase">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Nomor Tujuan</th>
                            <th>Operator</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaction->details as $d)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $d->product_name }}</div>
                                    <small class="text-muted">{{ $d->product?->category?->category_name ?? '-' }} &bull; {{ $d->product?->validity_period ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="fw-bold font-monospace text-primary">{{ $d->phone_number }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border">{{ $d->product?->operator?->operator_name ?? '-' }}</span>
                                </td>
                                <td class="text-center">{{ $d->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($d->price, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
