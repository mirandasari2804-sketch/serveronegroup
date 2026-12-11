@extends('layouts.app')

@section('title', 'Pembayaran QRIS - ' . $transaction->transaction_code)

@section('content')
<div class="container py-4">
    <!-- Top Breadcrumb -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('user.transactions.index') }}" class="text-decoration-none">Riwayat Transaksi</a></li>
                <li class="breadcrumb-item active" aria-current="page">Pembayaran QRIS</li>
            </ol>
        </nav>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <!-- Transaction Status & Summary Card -->
            <div class="card card-so p-4 p-md-5 mb-4 text-center">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-4 border-bottom">
                    <div class="text-start">
                        <small class="text-muted d-block text-xs text-uppercase fw-semibold">Kode Tagihan Transaksi</small>
                        <span class="fw-extrabold font-monospace text-dark fs-5">{{ $transaction->transaction_code }}</span>
                    </div>
                    <div>
                        @if($payment->payment_status === 'pending')
                            <span class="badge badge-status badge-status-pending px-3 py-2 fs-6 shadow-sm" id="statusBadge">
                                <span class="spinner-grow spinner-grow-sm me-1" style="width: 10px; height: 10px;"></span> Menunggu Pembayaran
                            </span>
                        @elseif($payment->payment_status === 'paid')
                            <span class="badge badge-status badge-status-paid px-3 py-2 fs-6">
                                <i data-lucide="check-circle" style="width: 16px; height: 16px;" class="me-1"></i> Pembayaran Berhasil
                            </span>
                        @else
                            <span class="badge badge-status badge-status-failed px-3 py-2 fs-6">
                                {{ ucfirst($payment->payment_status) }}
                            </span>
                        @endif
                    </div>
                </div>

                @if($payment->payment_status === 'pending')
                    <!-- Countdown Timer -->
                    <div class="bg-light p-3 rounded-4 mb-4 border d-flex flex-column align-items-center">
                        <small class="text-muted mb-1 fw-medium">Selesaikan pembayaran QRIS dalam waktu:</small>
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <i data-lucide="timer" style="width: 28px; height: 28px;" class="text-danger"></i>
                            <span class="fw-extrabold text-danger fs-2 font-monospace" id="countdownTimer">--:--</span>
                        </div>
                        <small class="text-xs text-muted mt-1">Batas waktu: {{ $payment->expired_at->format('d M Y - H:i:s') }} WIB</small>
                    </div>

                    <!-- Fintech QRIS Presentation Box -->
                    <div class="p-4 bg-white border rounded-4 shadow-sm mb-4 mx-auto position-relative" style="max-width: 380px; border: 2px dashed #D90429 !important;">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <span class="fw-extrabold text-danger fs-4" style="letter-spacing: -1px;">QRIS</span>
                            <span class="badge bg-dark text-white rounded-pill px-2 py-1" style="font-size: 0.7rem;">PEMBAYARAN NASIONAL</span>
                        </div>

                        <!-- Dynamic QR Image with Frame -->
                        <div class="p-3 bg-white rounded-3 border shadow-inner d-inline-block">
                            <img src="{{ $payment->qr_code_url }}" alt="QRIS Code SERVER ONE" class="img-fluid rounded" style="width: 240px; height: 240px; object-fit: contain;">
                        </div>

                        <div class="mt-3">
                            <small class="text-muted d-block text-xs">NMID: ID1020039201931</small>
                            <span class="fw-bold text-dark fs-6">SERVER ONE TELEKOMUNIKASI</span>
                        </div>

                        <div class="mt-3 pt-3 border-top">
                            <small class="text-muted d-block text-xs text-uppercase fw-semibold">Total Nominal Pembayaran</small>
                            <h2 class="fw-extrabold text-primary mb-0">Rp {{ number_format($payment->amount, 0, ',', '.') }}</h2>
                        </div>
                    </div>

                    <!-- Order Detail Snapshot -->
                    <div class="p-3 bg-light rounded-3 mb-4 text-start small border">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Referensi Gateway:</span>
                            <span class="font-monospace fw-bold text-dark">{{ $payment->payment_reference }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Produk Layanan:</span>
                            <span class="fw-semibold text-dark">{{ $transaction->details->first()?->product_name }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Nomor Tujuan:</span>
                            <span class="fw-bold text-dark font-monospace">{{ $transaction->details->first()?->phone_number }}</span>
                        </div>
                    </div>

                    <!-- QRIS Payment Simulation Mode -->
                    <div class="card border-warning bg-warning bg-opacity-10 p-3 rounded-4 mb-4 text-start">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-bold text-dark small d-flex align-items-center gap-1">
                                <i data-lucide="shield-alert" style="width: 16px; height: 16px;" class="text-warning"></i> Simulasi Pembayaran QRIS
                            </span>
                            <span class="badge bg-warning text-dark fw-bold">Mode Simulasi</span>
                        </div>
                        <p class="small text-muted mb-3">
                            Transaksi ini berada dalam mode simulasi dan tidak menghasilkan pembayaran sungguhan. Anda dapat menguji alur verifikasi otomatis webhook payment gateway secara instan melalui tombol di bawah.
                        </p>
                        <form action="{{ route('user.payment.simulate', $transaction->transaction_code) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-warning text-dark fw-bold btn-sm w-100 rounded-pill py-2 shadow-sm d-flex align-items-center justify-content-center gap-2">
                                <i data-lucide="zap" style="width: 16px; height: 16px;"></i> Jalankan Simulasi Pembayaran QRIS Berhasil
                            </button>
                        </form>
                    </div>

                    <!-- Accordion Instructions -->
                    <div class="text-start">
                        <h6 class="fw-bold text-dark mb-3 d-flex align-items-center gap-2">
                            <i data-lucide="help-circle" style="width: 18px; height: 18px;" class="text-primary"></i> Panduan Pembayaran QRIS:
                        </h6>
                        <div class="accordion accordion-flush rounded-3 border overflow-hidden" id="accordionPayment">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed py-3 fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne">
                                        <i data-lucide="wallet" style="width: 18px; height: 18px;" class="text-primary me-2"></i> Dompet Digital (GoPay, OVO, DANA, ShopeePay, LinkAja)
                                    </button>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionPayment">
                                    <div class="accordion-body small text-muted">
                                        <ol class="ps-3 mb-0">
                                            <li>Buka aplikasi e-wallet pilihan Anda di ponsel.</li>
                                            <li>Pilih tombol <strong>Scan / Bayar</strong>.</li>
                                            <li>Arahkan kamera ke kode QRIS di atas atau unggah tangkapan layar kode QR.</li>
                                            <li>Periksa nama merchant: <strong>SERVER ONE TELEKOMUNIKASI</strong> dan nominal Rp {{ number_format($payment->amount, 0, ',', '.') }}.</li>
                                            <li>Masukkan PIN keamanan e-wallet Anda. Transaksi selesai dan status pesanan otomatis diperbarui.</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed py-3 fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo">
                                        <i data-lucide="building" style="width: 18px; height: 18px;" class="text-primary me-2"></i> Mobile Banking (BCA, Mandiri Livin, BRImo, BNI Mobile)
                                    </button>
                                </h2>
                                <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionPayment">
                                    <div class="accordion-body small text-muted">
                                        <ol class="ps-3 mb-0">
                                            <li>Buka aplikasi mobile banking Anda dan lakukan login.</li>
                                            <li>Pilih menu <strong>QRIS</strong> atau ikon scan QR.</li>
                                            <li>Pindai kode QRIS SERVER ONE yang tertera di layar.</li>
                                            <li>Pastikan total nominal sesuai dengan tagihan.</li>
                                            <li>Konfirmasi pembayaran dengan memasukkan MPIN Anda.</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($payment->payment_status === 'paid')
                    <!-- Success Presentation -->
                    <div class="py-4">
                        <div class="mx-auto rounded-circle bg-success text-white d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 80px; height: 80px;">
                            <i data-lucide="check" style="width: 44px; height: 44px;"></i>
                        </div>
                        <h4 class="fw-bold text-success mb-1">Pembayaran Telah Diterima!</h4>
                        <p class="text-muted small mb-4">
                            Transaksi Anda telah diverifikasi otomatis oleh sistem SERVER ONE.<br>
                            Status Aktivasi Layanan: <strong class="text-primary">{{ ucfirst($transaction->transaction_status) }}</strong>
                        </p>

                        <div class="d-flex flex-wrap gap-2 justify-content-center">
                            <a href="{{ route('user.transactions.show', $transaction->transaction_code) }}" class="btn btn-so-primary rounded-pill px-4">
                                <i data-lucide="file-text" style="width: 16px; height: 16px;" class="me-1"></i> Lihat Invoice & Bukti
                            </a>
                            <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                @else
                    <!-- Expired or Failed -->
                    <div class="py-4">
                        <div class="mx-auto rounded-circle bg-danger text-white d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 80px; height: 80px;">
                            <i data-lucide="x" style="width: 44px; height: 44px;"></i>
                        </div>
                        <h4 class="fw-bold text-danger mb-1">Tagihan Pembayaran Telah Kedaluwarsa</h4>
                        <p class="text-muted small mb-4">Waktu pembayaran QRIS telah melewati batas maksimal 15 menit. Silakan lakukan pemesanan ulang.</p>
                        <a href="{{ route('user.pulsa') }}" class="btn btn-so-primary rounded-pill px-4">
                            Pesan Ulang Produk
                        </a>
                    </div>
                @endif

            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    @if($payment->payment_status === 'pending')
    // Countdown Timer logic
    const expiredAt = new Date("{{ $payment->expired_at->toIso8601String() }}").getTime();

    const timerInterval = setInterval(function() {
        const now = new Date().getTime();
        const distance = expiredAt - now;

        if (distance < 0) {
            clearInterval(timerInterval);
            document.getElementById('countdownTimer').textContent = "00:00";
            window.location.reload();
            return;
        }

        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        const minStr = minutes < 10 ? "0" + minutes : minutes;
        const secStr = seconds < 10 ? "0" + seconds : seconds;

        document.getElementById('countdownTimer').textContent = `${minStr}:${secStr}`;
    }, 1000);

    // Auto Polling Status every 3.5 seconds
    const pollInterval = setInterval(function() {
        fetch("{{ route('user.payment.status', $transaction->transaction_code) }}")
            .then(res => res.json())
            .then(data => {
                if (data.payment_status === 'paid' || data.payment_status === 'expired') {
                    clearInterval(pollInterval);
                    window.location.reload();
                }
            })
            .catch(() => {});
    }, 3500);
    @endif

    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
@endsection