@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="container py-4">

    <!-- B. HERO SECTION -->
    <div class="hero-so-banner rounded-4 shadow-lg mb-5 overflow-hidden text-white position-relative" id="heroBanner">
        <!-- Dynamic Interactive Mouse Glow -->
        <div class="hero-mouse-glow" id="heroMouseGlow"></div>

        <!-- Ambient Floating Glow Orbs -->
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-2"></div>
        <div class="hero-orb hero-orb-3"></div>

        <!-- Floating Micro Particles -->
        <div class="hero-particles" aria-hidden="true">
            <span class="hero-particle p-1"></span>
            <span class="hero-particle p-2"></span>
            <span class="hero-particle p-3"></span>
            <span class="hero-particle p-4"></span>
            <span class="hero-particle p-5"></span>
            <span class="hero-particle p-6"></span>
        </div>

        <!-- Abstract Subtle Wave SVG Decoration -->
        <svg class="hero-wave-svg" viewBox="0 0 1440 320" preserveAspectRatio="none" aria-hidden="true">
            <path fill="rgba(255, 255, 255, 0.05)" d="M0,192L48,181.3C96,171,192,149,288,160C384,171,480,213,576,224C672,235,768,213,864,186.7C960,160,1056,128,1152,133.3C1248,139,1344,181,1392,202.7L1440,224L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            <path fill="rgba(255, 194, 209, 0.06)" d="M0,256L60,240C120,224,240,192,360,197.3C480,203,600,245,720,245.3C840,245,960,203,1080,186.7C1200,171,1320,181,1380,186.7L1440,192L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
        </svg>

        <div class="card-body p-4 p-md-5 position-relative z-2">
            <div class="row align-items-center gy-4">
                <div class="col-lg-8">
                    <!-- Live Status Badge -->
                    <div class="hero-animate-in hero-delay-1 d-inline-flex align-items-center gap-2 hero-status-pill px-3 py-1 rounded-pill mb-3">
                        <span class="hero-live-dot"></span>
                        <span class="small fw-semibold text-white">Layanan Aktif 24 Jam Nonstop</span>
                    </div>

                    <!-- Main Title -->
                    <h1 class="hero-animate-in hero-delay-2 fw-extrabold display-6 mb-3 hero-title">
                        Semua Kebutuhan Digitalmu, <br class="d-none d-md-inline">
                        <span class="hero-title-highlight">Dalam Satu Tempat</span>
                    </h1>
                    
                    <!-- Subtitle -->
                    <p class="hero-animate-in hero-delay-3 text-white text-opacity-85 fs-6 mb-4 col-xl-10 lead" style="line-height: 1.65;">
                        Selamat datang, <strong class="text-white border-bottom border-white border-opacity-50 pb-1">{{ $user->name }}</strong>. Isi ulang pulsa dan paket internet seluruh provider terkemuka di Indonesia dengan transaksi instan &amp; verifikasi pembayaran QRIS otomatis.
                    </p>

                    <!-- Interactive Action Buttons -->
                    <div class="hero-animate-in hero-delay-4 d-flex flex-wrap align-items-center gap-3">
                        <a href="{{ route('user.pulsa') }}" class="btn hero-btn-primary rounded-pill px-4 py-3 fw-bold d-inline-flex align-items-center gap-2">
                            <span>Mulai Sekarang</span>
                            <i data-lucide="arrow-right" class="hero-btn-arrow" style="width: 18px; height: 18px;"></i>
                        </a>
                        <a href="{{ route('user.transactions.index') }}" class="btn hero-btn-secondary rounded-pill px-4 py-3 fw-semibold d-inline-flex align-items-center gap-2">
                            <i data-lucide="clock" style="width: 18px; height: 18px;"></i>
                            <span>Pantau Pesanan</span>
                        </a>
                    </div>
                </div>

                <!-- Floating Glassmorphism Card: Aktivasi Instan -->
                <div class="col-lg-4 d-flex justify-content-center justify-content-lg-end">
                    <div class="hero-glass-card-wrapper hero-animate-in hero-delay-3" id="heroGlassTilt">
                        <div class="hero-glass-card p-4 rounded-4 text-center">
                            <!-- Pulsing Icon Ring -->
                            <div class="hero-zap-wrapper mx-auto mb-3">
                                <span class="hero-zap-ring"></span>
                                <span class="hero-zap-ring hero-zap-ring-2"></span>
                                <div class="hero-zap-icon shadow">
                                    <i data-lucide="zap" style="width: 32px; height: 32px;"></i>
                                </div>
                            </div>

                            <h5 class="fw-extrabold text-white mb-1" style="letter-spacing: -0.3px;">Aktivasi Instan</h5>
                            <small class="d-block mb-3 px-2" style="color: #FFE0E6; line-height: 1.5;">
                                Paket langsung aktif ke nomor tujuan setelah pembayaran QRIS terkonfirmasi.
                            </small>

                            <div class="d-flex flex-column gap-2 align-items-center">
                                <div class="hero-glass-badge py-1 px-3 rounded-pill d-inline-flex align-items-center gap-1">
                                    <i data-lucide="shield-check" style="width: 14px; height: 14px; color: #86EFAC;"></i>
                                    <span class="small fw-semibold text-white">Terenkripsi &amp; Terpercaya</span>
                                </div>
                                <span class="text-white text-opacity-75" style="font-size: 0.72rem; letter-spacing: 0.4px;">
                                    <i data-lucide="qr-code" style="width: 12px; height: 12px;" class="me-1"></i>Verifikasi QRIS Otomatis
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- C. QUICK ACTION SECTION -->
    <div class="mb-5" id="layanan">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-0">Menu Cepat</h5>
                <small class="text-muted">Akses instan layanan telekomunikasi SERVER ONE</small>
            </div>
        </div>

        <div class="row g-3">
            <!-- Beli Pulsa -->
            <div class="col-6 col-md-3">
                <a href="{{ route('user.pulsa') }}" class="card card-so card-so-interactive h-100 p-4 text-decoration-none text-center">
                    <div class="mx-auto rounded-3 d-flex align-items-center justify-content-center mb-3 shadow-sm" 
                         style="width: 58px; height: 58px; background: #FFF0F2; color: #D90429;">
                        <i data-lucide="smartphone" style="width: 28px; height: 28px;"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Beli Pulsa</h6>
                    <small class="text-muted">Isi ulang reguler semua operator</small>
                </a>
            </div>

            <!-- Paket Internet -->
            <div class="col-6 col-md-3">
                <a href="{{ route('user.internet') }}" class="card card-so card-so-interactive h-100 p-4 text-decoration-none text-center">
                    <div class="mx-auto rounded-3 d-flex align-items-center justify-content-center mb-3 shadow-sm" 
                         style="width: 58px; height: 58px; background: #FFF0F2; color: #EF233C;">
                        <i data-lucide="wifi" style="width: 28px; height: 28px;"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Paket Internet</h6>
                    <small class="text-muted">Kuota harian, mingguan & bulanan</small>
                </a>
            </div>

            <!-- Riwayat Transaksi -->
            <div class="col-6 col-md-3">
                <a href="{{ route('user.transactions.index') }}" class="card card-so card-so-interactive h-100 p-4 text-decoration-none text-center">
                    <div class="mx-auto rounded-3 d-flex align-items-center justify-content-center mb-3 shadow-sm" 
                         style="width: 58px; height: 58px; background: #FEF3C7; color: #D97706;">
                        <i data-lucide="receipt" style="width: 28px; height: 28px;"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Riwayat Transaksi</h6>
                    <small class="text-muted">Pantau status & unduh invoice</small>
                </a>
            </div>

            <!-- Promo -->
            <div class="col-6 col-md-3">
                <a href="#promoSection" class="card card-so card-so-interactive h-100 p-4 text-decoration-none text-center">
                    <div class="mx-auto rounded-3 d-flex align-items-center justify-content-center mb-3 shadow-sm" 
                         style="width: 58px; height: 58px; background: #FFF0F2; color: #8D001B;">
                        <i data-lucide="tag" style="width: 28px; height: 28px;"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Promo & Kupon</h6>
                    <small class="text-muted">Diskon spesial pengguna baru</small>
                </a>
            </div>
        </div>
    </div>

    <!-- D. PROVIDER SECTION (8 Providers) -->
    <div class="mb-5">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-0">Pilih Operator Telekomunikasi</h5>
                <small class="text-muted">Tersedia 8 provider jaringan seluler terbesar di Indonesia</small>
            </div>
        </div>

        <div class="row row-cols-2 row-cols-sm-4 row-cols-lg-8 g-3">
            @php
                $providerBadges = [
                    'Telkomsel' => ['cls' => 'provider-telkomsel', 'short' => 'TSEL', 'color' => '#ED0226'],
                    'IM3 Indosat' => ['cls' => 'provider-im3', 'short' => 'IM3', 'color' => '#FFCC00'],
                    'XL' => ['cls' => 'provider-xl', 'short' => 'XL', 'color' => '#002DBB'],
                    'AXIS' => ['cls' => 'provider-axis', 'short' => 'AXIS', 'color' => '#7B1FA2'],
                    'Tri' => ['cls' => 'provider-tri', 'short' => '3', 'color' => '#1A1A1A'],
                    'Smartfren' => ['cls' => 'provider-smartfren', 'short' => 'SMART', 'color' => '#E91E63'],
                    'by.U' => ['cls' => 'provider-byu', 'short' => 'by.U', 'color' => '#00E676'],
                    'Live.On' => ['cls' => 'provider-liveon', 'short' => 'LIVE', 'color' => '#3D5AFE'],
                ];
            @endphp

            @foreach($operators as $op)
                @php
                    $badgeInfo = $providerBadges[$op->operator_name] ?? ['cls' => 'bg-primary', 'short' => substr($op->operator_name, 0, 3), 'color' => '#D90429'];
                @endphp
                <div class="col">
                    <a href="{{ route('user.internet', ['operator_id' => $op->id]) }}" 
                       class="card card-so card-so-interactive h-100 p-3 text-decoration-none text-center d-flex flex-column align-items-center justify-content-center">
                        <div class="provider-logo-badge {{ $badgeInfo['cls'] }} mb-2">
                            {{ $badgeInfo['short'] }}
                        </div>
                        <span class="fw-bold text-dark small text-truncate w-100">{{ $op->operator_name }}</span>
                        <span class="text-xs text-muted" style="font-size: 0.7rem;">{{ $op->products()->count() }} Produk</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <!-- F. PROMO CAROUSEL SECTION -->
    @if($promos->count() > 0)
        <div class="mb-5" id="promoSection">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-0">Promo & Penawaran Eksklusif</h5>
                    <small class="text-muted">Gunakan kode kupon untuk mendapatkan potongan harga</small>
                </div>
            </div>

            <!-- Dynamic Bootstrap Carousel -->
            <div id="promoCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500">
                <div class="carousel-indicators mb-0" style="bottom: -28px;">
                    @foreach($promos as $index => $promo)
                        <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }} bg-primary" aria-label="Slide {{ $index + 1 }}"></button>
                    @endforeach
                </div>

                <div class="carousel-inner rounded-4 shadow-sm overflow-hidden">
                    @foreach($promos as $index => $promo)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <div class="p-4 p-md-5 text-white position-relative" 
                                 style="background: linear-gradient(135deg, {{ $index % 2 == 0 ? '#8D001B 0%, #D90429 100%' : '#6A040F 0%, #EF233C 100%' }}); min-height: 200px;">
                                <div class="row align-items-center">
                                    <div class="col-md-8">
                                        <div class="badge bg-warning text-dark fw-bold mb-2 px-3 py-1 rounded-pill">
                                            <i data-lucide="sparkles" style="width: 14px; height: 14px;" class="me-1"></i>
                                            {{ $promo->discount_type === 'percentage' ? 'DISKON ' . intval($promo->discount_value) . '%' : 'HEMAT RP ' . number_format($promo->discount_value, 0, ',', '.') }}
                                        </div>
                                        <h3 class="fw-extrabold mb-1">{{ $promo->promo_name }}</h3>
                                        <p class="text-white text-opacity-80 mb-3 col-lg-10">{{ $promo->description }}</p>
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <span class="small text-white text-opacity-75">Salin Kode:</span>
                                            <span class="badge bg-white text-primary font-monospace fw-extrabold fs-6 px-3 py-2 border shadow-sm">
                                                {{ $promo->promo_code }}
                                            </span>
                                            <small class="text-white text-opacity-75 ms-2">Berlaku s/d {{ $promo->end_date->format('d M Y') }}</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-none d-md-flex justify-content-end">
                                        <a href="{{ route('user.internet') }}" class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary shadow">
                                            Gunakan Promo
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev" style="width: 5%;">
                    <span class="carousel-control-prev-icon p-2 bg-dark bg-opacity-50 rounded-circle" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next" style="width: 5%;">
                    <span class="carousel-control-next-icon p-2 bg-dark bg-opacity-50 rounded-circle" aria-hidden="true"></span>
                </button>
            </div>
        </div>
    @endif

    <!-- E. PRODUCT SECTION (With Filter Tabs) -->
    <div class="mb-5 pt-3">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-0">Paket & Layanan Populer</h5>
                <small class="text-muted">Pilihan paket terlaris dan paling hemat untuk aktivitas digital Anda</small>
            </div>
            <!-- Interactive Category Filter Tabs -->
            <ul class="nav nav-pills gap-1" id="productFilterTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active rounded-pill px-3 py-1 small fw-semibold" id="tab-all" data-bs-toggle="pill" data-bs-target="#content-all" type="button">Semua</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="tab-pulsa" data-bs-toggle="pill" data-bs-target="#content-pulsa" type="button">Pulsa</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill px-3 py-1 small fw-semibold" id="tab-data" data-bs-toggle="pill" data-bs-target="#content-data" type="button">Paket Data</button>
                </li>
            </ul>
        </div>

        <div class="tab-content" id="productTabContent">
            <!-- All Products Grid -->
            <div class="tab-pane fade show active" id="content-all" role="tabpanel">
                <div class="row g-3">
                    @foreach($popularProducts as $prod)
                        <div class="col-sm-6 col-lg-3">
                            <div class="card card-so h-100 p-3 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-light text-secondary border fw-semibold">
                                            {{ $prod->operator->operator_name }}
                                        </span>
                                        @if($prod->validity_period)
                                            <small class="text-muted"><i data-lucide="clock" style="width: 12px; height: 12px;" class="me-1"></i>{{ $prod->validity_period }}</small>
                                        @endif
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $prod->product_name }}">{{ $prod->product_name }}</h6>
                                    <p class="text-muted small mb-2 text-truncate" style="font-size: 0.8rem;">{{ $prod->description }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2">
                                    <div>
                                        <small class="text-muted d-block" style="font-size: 0.7rem;">Harga</small>
                                        <span class="fw-extrabold text-primary fs-6">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                    </div>
                                    <a href="{{ $prod->category_id == 1 ? route('user.pulsa', ['operator_id' => $prod->operator_id]) : route('user.internet', ['operator_id' => $prod->operator_id]) }}" class="btn btn-sm btn-so-primary py-1 px-3">
                                        Beli
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Pulsa Only Grid -->
            <div class="tab-pane fade" id="content-pulsa" role="tabpanel">
                <div class="row g-3">
                    @foreach($pulsaProducts as $prod)
                        <div class="col-sm-6 col-lg-3">
                            <div class="card card-so h-100 p-3 d-flex flex-column justify-content-between">
                                <div>
                                    <span class="badge bg-light text-secondary border fw-semibold mb-2">
                                        {{ $prod->operator->operator_name }}
                                    </span>
                                    <h6 class="fw-bold text-dark mb-1">{{ $prod->product_name }}</h6>
                                    <small class="text-muted d-block mb-2">{{ $prod->validity_period }}</small>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2">
                                    <span class="fw-extrabold text-primary fs-6">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                    <a href="{{ route('user.pulsa', ['operator_id' => $prod->operator_id]) }}" class="btn btn-sm btn-so-primary py-1 px-3">
                                        Beli
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Data Only Grid -->
            <div class="tab-pane fade" id="content-data" role="tabpanel">
                <div class="row g-3">
                    @foreach($dataProducts as $prod)
                        <div class="col-sm-6 col-lg-3">
                            <div class="card card-so h-100 p-3 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="badge bg-primary text-white fw-bold px-2 py-1 rounded-pill" style="font-size: 0.75rem;">
                                            {{ $prod->quota }}
                                        </span>
                                        <small class="text-muted">{{ $prod->validity_period }}</small>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $prod->product_name }}">{{ $prod->product_name }}</h6>
                                    <p class="text-muted small mb-2 text-truncate" style="font-size: 0.8rem;">{{ $prod->description }}</p>
                                </div>
                                <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-2">
                                    <span class="fw-extrabold text-primary fs-6">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                    <a href="{{ route('user.internet', ['operator_id' => $prod->operator_id]) }}" class="btn btn-sm btn-so-primary py-1 px-3">
                                        Beli
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- G. RECENT TRANSACTIONS SECTION -->
    <div class="mb-4">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="fw-bold text-dark mb-0">Transaksi Terakhir</h5>
                <small class="text-muted">Pantau status transaksi terkini Anda</small>
            </div>
            <a href="{{ route('user.transactions.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                Lihat Semua
            </a>
        </div>

        <div class="card card-so p-3">
            @if($recentTransactions->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($recentTransactions as $trx)
                        @php 
                            $detail = $trx->details->first();
                            $rawPhone = $detail?->phone_number ?? '';
                            // Mask destination phone: e.g. 0812****5432
                            if (strlen($rawPhone) >= 8) {
                                $maskedPhone = substr($rawPhone, 0, 4) . '****' . substr($rawPhone, -4);
                            } else {
                                $maskedPhone = $rawPhone;
                            }
                        @endphp
                        <div class="list-group-item px-2 py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-3 bg-light p-2 d-flex align-items-center justify-content-center text-primary" style="width: 44px; height: 44px;">
                                    <i data-lucide="receipt" style="width: 22px; height: 22px;"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">{{ $detail?->product_name ?? 'Layanan Telekomunikasi' }}</h6>
                                    <div class="small text-muted">
                                        <span>No. Tujuan: <strong class="text-secondary font-monospace">{{ $maskedPhone }}</strong></span>
                                        &bull;
                                        <span>{{ $trx->created_at->format('d M Y, H:i') }} WIB</span>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-3 ms-auto">
                                <div class="text-end">
                                    <div class="fw-extrabold text-dark">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</div>
                                    @if($trx->payment_status === 'pending')
                                        <span class="badge badge-status badge-status-pending">Menunggu QRIS</span>
                                    @elseif($trx->transaction_status === 'success')
                                        <span class="badge badge-status badge-status-success">Sukses</span>
                                    @elseif($trx->payment_status === 'paid')
                                        <span class="badge badge-status badge-status-paid">Dibayar</span>
                                    @else
                                        <span class="badge badge-status badge-status-failed">{{ ucfirst($trx->payment_status) }}</span>
                                    @endif
                                </div>

                                <a href="{{ route('user.transactions.show', $trx->transaction_code) }}" class="btn btn-sm btn-light border text-primary rounded-circle p-2" title="Lihat Detail">
                                    <i data-lucide="chevron-right" style="width: 18px; height: 18px;"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5 text-muted">
                    <i data-lucide="inbox" style="width: 36px; height: 36px;" class="mb-2 d-inline-block"></i>
                    <p class="small mb-1">Belum ada riwayat transaksi.</p>
                    <a href="{{ route('user.pulsa') }}" class="btn btn-sm btn-so-primary mt-2">Beli Pulsa Pertama Anda</a>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@section('styles')
<style>
    /* ==========================================================================
       SERVER ONE — HERO SECTION MODERN INTERACTIVE STYLES
       ========================================================================== */
    .hero-so-banner {
        background: linear-gradient(125deg, #6A040F 0%, #8D001B 30%, #D90429 65%, #EF233C 100%);
        background-size: 200% 200%;
        animation: heroGradientShift 12s ease infinite;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow: 0 20px 45px -15px rgba(217, 4, 41, 0.42), 0 8px 20px -8px rgba(141, 0, 27, 0.3) !important;
        isolation: isolate;
    }

    @keyframes heroGradientShift {
        0%   { background-position: 0% 50%; }
        50%  { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* Interactive Mouse Spotlight Glow */
    .hero-mouse-glow {
        position: absolute;
        width: 420px;
        height: 420px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 194, 209, 0.24) 0%, rgba(239, 35, 60, 0.12) 45%, rgba(217, 4, 41, 0) 70%);
        pointer-events: none;
        transform: translate(-50%, -50%);
        transition: opacity 0.35s ease;
        opacity: 0;
        z-index: 0;
        filter: blur(20px);
    }

    .hero-so-banner:hover .hero-mouse-glow {
        opacity: 1;
    }

    /* Ambient Glow Orbs */
    .hero-orb {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        z-index: 0;
    }

    .hero-orb-1 {
        width: 380px;
        height: 380px;
        top: -120px;
        right: -80px;
        background: radial-gradient(circle, rgba(255, 143, 163, 0.28) 0%, rgba(255, 255, 255, 0) 70%);
        filter: blur(45px);
        animation: heroOrbPulse 7s ease-in-out infinite alternate;
    }

    .hero-orb-2 {
        width: 280px;
        height: 280px;
        bottom: -90px;
        left: 25%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.16) 0%, rgba(255, 143, 163, 0) 70%);
        filter: blur(40px);
        animation: heroOrbPulse 9s ease-in-out infinite alternate-reverse;
    }

    .hero-orb-3 {
        width: 180px;
        height: 180px;
        top: 20%;
        left: -60px;
        background: radial-gradient(circle, rgba(255, 194, 209, 0.2) 0%, rgba(217, 4, 41, 0) 70%);
        filter: blur(35px);
    }

    @keyframes heroOrbPulse {
        0%   { transform: scale(1) translate(0, 0); opacity: 0.75; }
        100% { transform: scale(1.18) translate(-12px, 12px); opacity: 1; }
    }

    /* Floating Micro Particles */
    .hero-particles {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
        z-index: 1;
    }

    .hero-particle {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 240, 242, 0.45);
        box-shadow: 0 0 8px rgba(255, 194, 209, 0.6);
        animation: heroParticleFloat linear infinite;
    }

    .hero-particle.p-1 { width: 6px;  height: 6px;  left: 10%; top: 75%; animation-duration: 9s;  animation-delay: 0s; }
    .hero-particle.p-2 { width: 9px;  height: 9px;  left: 26%; top: 85%; animation-duration: 13s; animation-delay: 1.5s; background: rgba(255, 143, 163, 0.5); }
    .hero-particle.p-3 { width: 5px;  height: 5px;  left: 48%; top: 70%; animation-duration: 10s; animation-delay: 3s; }
    .hero-particle.p-4 { width: 8px;  height: 8px;  left: 65%; top: 82%; animation-duration: 11s; animation-delay: 0.8s; background: rgba(255, 255, 255, 0.55); }
    .hero-particle.p-5 { width: 6px;  height: 6px;  left: 82%; top: 78%; animation-duration: 12s; animation-delay: 2.2s; }
    .hero-particle.p-6 { width: 10px; height: 10px; left: 92%; top: 60%; animation-duration: 14s; animation-delay: 4s; background: rgba(255, 194, 209, 0.35); }

    @keyframes heroParticleFloat {
        0%   { transform: translateY(0) scale(1); opacity: 0; }
        20%  { opacity: 0.8; }
        80%  { opacity: 0.6; }
        100% { transform: translateY(-220px) scale(0.4); opacity: 0; }
    }

    /* Abstract Wave SVG */
    .hero-wave-svg {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 120px;
        pointer-events: none;
        z-index: 1;
    }

    /* Entrance Animations */
    .hero-animate-in {
        opacity: 0;
        transform: translateY(18px);
        animation: heroFadeSlideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .hero-delay-1 { animation-delay: 0.05s; }
    .hero-delay-2 { animation-delay: 0.15s; }
    .hero-delay-3 { animation-delay: 0.25s; }
    .hero-delay-4 { animation-delay: 0.35s; }

    @keyframes heroFadeSlideUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Status Pill & Live Dot */
    .hero-status-pill {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 194, 209, 0.35);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .hero-live-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background-color: #4ADE80;
        box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.75);
        animation: heroLivePulse 2s infinite;
    }

    @keyframes heroLivePulse {
        0%   { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.75); }
        70%  { box-shadow: 0 0 0 8px rgba(74, 222, 128, 0); }
        100% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0); }
    }

    /* Hero Title Highlight */
    .hero-title {
        letter-spacing: -0.025em;
        text-shadow: 0 2px 16px rgba(106, 4, 15, 0.35);
    }

    .hero-title-highlight {
        background: linear-gradient(90deg, #FFFFFF 0%, #FFE0E6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Interactive CTA Buttons */
    .hero-btn-primary {
        position: relative;
        overflow: hidden;
        background: #FFFFFF;
        color: #D90429 !important;
        border: none;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25);
        transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .hero-btn-primary:hover {
        background: #FFF0F2;
        color: #B80323 !important;
        transform: translateY(-3px);
        box-shadow: 0 14px 30px -5px rgba(0, 0, 0, 0.35), 0 0 18px rgba(255, 194, 209, 0.45);
    }

    .hero-btn-primary:active {
        transform: translateY(0) scale(0.96);
    }

    .hero-btn-primary .hero-btn-arrow {
        transition: transform 0.25s ease;
    }

    .hero-btn-primary:hover .hero-btn-arrow {
        transform: translateX(4px);
    }

    .hero-btn-secondary {
        position: relative;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.08);
        color: #FFFFFF !important;
        border: 1.5px solid rgba(255, 255, 255, 0.45);
        backdrop-filter: blur(8px);
        transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .hero-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: #FFFFFF;
        transform: translateY(-3px);
        box-shadow: 0 10px 22px -5px rgba(0, 0, 0, 0.22);
    }

    .hero-btn-secondary:active {
        transform: translateY(0) scale(0.96);
    }

    /* Click Ripple Effect */
    .hero-ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(217, 4, 41, 0.25);
        transform: scale(0);
        animation: heroBtnRipple 0.55s linear;
        pointer-events: none;
    }

    .hero-btn-secondary .hero-ripple {
        background: rgba(255, 255, 255, 0.35);
    }

    @keyframes heroBtnRipple {
        to {
            transform: scale(3.5);
            opacity: 0;
        }
    }

    /* Floating Glassmorphism Card ("Aktivasi Instan") */
    .hero-glass-card-wrapper {
        perspective: 1000px;
        width: 100%;
        max-width: 295px;
        animation: heroCardFloat 5.5s ease-in-out infinite;
    }

    @keyframes heroCardFloat {
        0%, 100% { transform: translateY(0px); }
        50%      { transform: translateY(-10px); }
    }

    .hero-glass-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.18) 0%, rgba(255, 240, 242, 0.08) 100%);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid rgba(255, 255, 255, 0.32);
        border-top-color: rgba(255, 255, 255, 0.55);
        border-left-color: rgba(255, 255, 255, 0.45);
        box-shadow: 0 20px 40px -10px rgba(74, 2, 16, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.35);
        transition: transform 0.2s ease-out, box-shadow 0.3s ease, border-color 0.3s ease;
        transform-style: preserve-3d;
    }

    .hero-glass-card:hover {
        box-shadow: 0 25px 50px -10px rgba(74, 2, 16, 0.55), 0 0 25px rgba(255, 194, 209, 0.25);
        border-color: rgba(255, 255, 255, 0.5);
    }

    /* Animated Lightning Icon with Pulsing Rings */
    .hero-zap-wrapper {
        position: relative;
        width: 72px;
        height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hero-zap-icon {
        position: relative;
        z-index: 2;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FFFFFF 0%, #FFF0F2 100%);
        color: #D90429;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.3s ease;
    }

    .hero-glass-card:hover .hero-zap-icon {
        transform: scale(1.08) rotate(-6deg);
    }

    .hero-zap-ring {
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 2px solid rgba(255, 240, 242, 0.55);
        animation: heroZapPulse 2.6s cubic-bezier(0.24, 0, 0.38, 1) infinite;
    }

    .hero-zap-ring-2 {
        animation-delay: 1.3s;
    }

    @keyframes heroZapPulse {
        0%   { transform: scale(0.85); opacity: 0.85; }
        100% { transform: scale(1.45); opacity: 0; }
    }

    .hero-glass-badge {
        background: rgba(22, 163, 74, 0.28);
        border: 1px solid rgba(134, 239, 172, 0.45);
        backdrop-filter: blur(6px);
    }

    /* Responsive Adjustments */
    @media (max-width: 991.98px) {
        .hero-glass-card-wrapper {
            max-width: 100%;
            animation: none;
        }
        .hero-glass-card {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
    }

    @media (max-width: 575.98px) {
        .hero-title {
            font-size: 1.65rem;
        }
        .hero-btn-primary,
        .hero-btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const heroBanner = document.getElementById('heroBanner');
    const heroMouseGlow = document.getElementById('heroMouseGlow');
    const tiltWrapper = document.getElementById('heroGlassTilt');
    const glassCard = tiltWrapper ? tiltWrapper.querySelector('.hero-glass-card') : null;

    // 1. Interactive Mouse Spotlight Glow on Hero Banner
    if (heroBanner && heroMouseGlow) {
        heroBanner.addEventListener('mousemove', function(e) {
            const rect = heroBanner.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            heroMouseGlow.style.left = x + 'px';
            heroMouseGlow.style.top = y + 'px';
        });
    }

    // 2. Interactive 3D Tilt on Glassmorphism Card (Desktop)
    if (tiltWrapper && glassCard && window.innerWidth >= 992) {
        tiltWrapper.addEventListener('mousemove', function(e) {
            const rect = tiltWrapper.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = ((y - centerY) / centerY) * -8;
            const rotateY = ((x - centerX) / centerX) * 8;
            glassCard.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
        });

        tiltWrapper.addEventListener('mouseleave', function() {
            glassCard.style.transform = 'rotateX(0deg) rotateY(0deg) scale(1)';
        });
    }

    // 3. Click Ripple Animation on Hero CTA Buttons
    document.querySelectorAll('.hero-btn-primary, .hero-btn-secondary').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const rect = btn.getBoundingClientRect();
            const ripple = document.createElement('span');
            const size = Math.max(rect.width, rect.height);
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            ripple.classList.add('hero-ripple');
            btn.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    });
});
</script>
@endsection
