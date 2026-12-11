@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $transaction->transaction_code)

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('user.transactions.index') }}" class="text-decoration-none">Riwayat Transaksi</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $transaction->transaction_code }}</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="fw-extrabold text-dark mb-1">Bukti Transaksi & Invoice</h3>
                <p class="text-muted small mb-0">Rincian resmi pembelian produk telekomunikasi SERVER ONE.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('user.transactions.pdf', $transaction->transaction_code) }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                    <i data-lucide="file-text" style="width: 14px; height: 14px;" class="me-1"></i> Unduh PDF
                </a>
                <button type="button" class="btn btn-light border btn-sm rounded-pill px-3 fw-semibold text-secondary" onclick="window.print()">
                    <i data-lucide="printer" style="width: 14px; height: 14px;" class="me-1"></i> Cetak Bukti
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-lg-8">
            <div class="card card-so p-4 p-md-5 shadow-sm">
                <!-- Invoice Header -->
                <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
                    <div class="d-flex align-items-center">
                        <x-brand-logo variant="light" size="md" />
                    </div>
                    <div class="text-end">
                        <span class="badge bg-light text-dark border font-monospace fs-6 px-3 py-2">
                            {{ $transaction->transaction_code }}
                        </span>
                        <div class="small text-muted mt-1">{{ $transaction->created_at->format('d F Y, H:i:s') }} WIB</div>
                    </div>
                </div>

                <!-- Transaction Flow Timeline -->
                <div class="mb-4 pb-3 border-bottom">
                    <h6 class="fw-bold text-dark mb-3">Status Proses Pesanan</h6>
                    <div class="row g-2 text-center">
                        <div class="col-3">
                            <div class="p-2 rounded-3 bg-primary text-white mb-1">
                                <i data-lucide="file-check" style="width: 18px; height: 18px;"></i>
                            </div>
                            <span class="text-xs fw-semibold text-dark d-block">Pesanan Dibuat</span>
                            <small class="text-muted text-xs">{{ $transaction->created_at->format('H:i') }}</small>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded-3 {{ $transaction->payment_status === 'paid' ? 'bg-primary text-white' : 'bg-light text-muted border' }} mb-1">
                                <i data-lucide="qr-code" style="width: 18px; height: 18px;"></i>
                            </div>
                            <span class="text-xs fw-semibold text-dark d-block">QRIS Dibayar</span>
                            <small class="text-muted text-xs">{{ $transaction->payment?->paid_at ? $transaction->payment->paid_at->format('H:i') : '-' }}</small>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded-3 {{ in_array($transaction->transaction_status, ['processing', 'success']) ? 'bg-primary text-white' : 'bg-light text-muted border' }} mb-1">
                                <i data-lucide="cpu" style="width: 18px; height: 18px;"></i>
                            </div>
                            <span class="text-xs fw-semibold text-dark d-block">Proses Provider</span>
                            <small class="text-muted text-xs">{{ in_array($transaction->transaction_status, ['processing', 'success']) ? 'Aktif' : '-' }}</small>
                        </div>
                        <div class="col-3">
                            <div class="p-2 rounded-3 {{ $transaction->transaction_status === 'success' ? 'bg-success text-white' : ($transaction->transaction_status === 'failed' ? 'bg-danger text-white' : 'bg-light text-muted border') }} mb-1">
                                <i data-lucide="{{ $transaction->transaction_status === 'success' ? 'check-circle' : 'flag' }}" style="width: 18px; height: 18px;"></i>
                            </div>
                            <span class="text-xs fw-semibold text-dark d-block">Selesai</span>
                            <small class="text-muted text-xs">{{ $transaction->transaction_status === 'success' ? 'Berhasil' : '-' }}</small>
                        </div>
                    </div>
                </div>

                <!-- Customer & Payment Details -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="bg-light p-3 rounded-3 h-100 border">
                            <span class="text-muted small text-uppercase fw-semibold d-block mb-1">Informasi Pelanggan</span>
                            <div class="fw-bold text-dark">{{ $transaction->user->name }}</div>
                            <div class="small text-muted">{{ $transaction->user->email }}</div>
                            <div class="small text-muted">{{ $transaction->user->phone }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-light p-3 rounded-3 h-100 border">
                            <span class="text-muted small text-uppercase fw-semibold d-block mb-1">Metode Pembayaran</span>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Metode:</span>
                                <span class="fw-bold text-dark">QRIS Standar Nasional</span>
                            </div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Status QRIS:</span>
                                <span class="fw-bold text-primary">{{ ucfirst($transaction->payment_status) }}</span>
                            </div>
                            @if($transaction->payment?->payment_reference)
                                <div class="d-flex justify-content-between small">
                                    <span class="text-muted">Ref Gateway:</span>
                                    <span class="font-monospace text-dark">{{ $transaction->payment->payment_reference }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Product Table -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered mb-0">
                        <thead class="table-light small text-uppercase fw-semibold text-muted">
                            <tr>
                                <th>Layanan / Produk</th>
                                <th>Nomor Tujuan</th>
                                <th class="text-center">Masa Aktif</th>
                                <th class="text-end">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->details as $item)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $item->product_name }}</div>
                                        <small class="text-muted">{{ $item->product?->operator?->operator_name ?? 'Telekomunikasi' }}</small>
                                    </td>
                                    <td>
                                        <span class="font-monospace fw-semibold">{{ $item->phone_number }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-secondary border">{{ $item->validity_period ?? 'Instan' }}</span>
                                    </td>
                                    <td class="text-end fw-bold text-dark">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            @if($transaction->discount_amount > 0)
                                <tr>
                                    <td colspan="3" class="text-end text-success fw-semibold">Potongan Kupon Promo ({{ $transaction->promo_code }}):</td>
                                    <td class="text-end text-success fw-bold">- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="3" class="text-end fw-bold text-dark">Total Pembayaran:</td>
                                <td class="text-end fw-extrabold text-primary fs-5">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Serial Number / SN Fulfillment Section -->
                @if($transaction->details->first()?->serial_number)
                    <div class="alert alert-success border-success border-opacity-25 rounded-3 p-3 mb-4">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="fw-bold text-success small"><i data-lucide="check-circle" style="width: 16px; height: 16px;" class="me-1"></i> SN / Referensi Pengisian Pulsa</span>
                            <span class="badge bg-success text-white">Sukses Diisi</span>
                        </div>
                        <div class="font-monospace fw-bold fs-6 text-dark bg-white p-2 rounded border mt-2">
                            {{ $transaction->details->first()->serial_number }}
                        </div>
                    </div>
                @endif

                <div class="text-center pt-3 border-top">
                    <small class="text-muted">Terima kasih telah mempercayakan kebutuhan telekomunikasi Anda kepada <strong>SERVER ONE</strong>.</small>
                </div>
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