<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Layanan Telekomunikasi Digital') - SERVER ONE</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/server-one-icon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (Fallback) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --so-primary: #D90429;
            --so-primary-hover: #B80323;
            --so-navy: #8D001B;
            --so-secondary: #EF233C;
            --so-dark-red: #8D001B;
            --so-surface: #FFF0F2;
            --so-bg: #F8F9FC;
            --so-text: #202124;
            --so-muted: #64748B;
            --so-border: #E2E8F0;
            --so-success: #16A34A;
            --so-warning: #F59E0B;
            --so-danger: #DC2626;
            --so-radius: 16px;
            --so-radius-sm: 10px;
            --so-shadow: 0 4px 20px -2px rgba(141, 0, 27, 0.05);
            --so-shadow-hover: 0 12px 30px -4px rgba(217, 4, 41, 0.15);
        }

        /* Bootstrap Primary Theme Overrides for SERVER ONE */
        .btn-primary {
            background-color: var(--so-primary) !important;
            border-color: var(--so-primary) !important;
            color: #ffffff !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: var(--so-primary-hover) !important;
            border-color: var(--so-primary-hover) !important;
            color: #ffffff !important;
        }
        .btn-outline-primary {
            color: var(--so-primary) !important;
            border-color: var(--so-primary) !important;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
            background-color: var(--so-primary) !important;
            border-color: var(--so-primary) !important;
            color: #ffffff !important;
        }
        .text-primary {
            color: var(--so-primary) !important;
        }
        .bg-primary {
            background-color: var(--so-primary) !important;
        }
        .bg-primary-subtle {
            background-color: var(--so-surface) !important;
            color: var(--so-primary) !important;
        }
        .border-primary {
            border-color: var(--so-primary) !important;
        }
        .form-check-input:checked {
            background-color: var(--so-primary) !important;
            border-color: var(--so-primary) !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--so-bg);
            color: var(--so-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-bottom: 74px; /* for mobile bottom bar */
            -webkit-font-smoothing: antialiased;
        }

        @media (min-width: 992px) {
            body {
                padding-bottom: 0;
            }
        }

        /* Navbar Header */
        .navbar-so {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--so-border);
            padding: 0.9rem 0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.03);
            transition: all 0.25s ease;
        }

        .brand-badge {
            background: linear-gradient(135deg, #D90429 0%, #8D001B 100%);
            color: #FFFFFF;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(217, 4, 41, 0.35);
        }

        .brand-text-title {
            font-weight: 800;
            letter-spacing: -0.6px;
            color: var(--so-navy);
            font-size: 1.25rem;
            line-height: 1.1;
        }

        .brand-text-subtitle {
            font-size: 0.65rem;
            letter-spacing: 1.2px;
            font-weight: 700;
            color: var(--so-primary);
            text-transform: uppercase;
        }

        .nav-link-so {
            color: #475569;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.55rem 1rem !important;
            border-radius: 10px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .nav-link-so:hover {
            color: var(--so-primary);
            background-color: var(--so-surface);
        }

        .nav-link-so.active {
            color: var(--so-primary);
            background-color: var(--so-surface);
            font-weight: 700;
        }

        /* Card System */
        .card-so {
            background: #FFFFFF;
            border: 1px solid var(--so-border);
            border-radius: var(--so-radius);
            box-shadow: var(--so-shadow);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card-so-interactive {
            cursor: pointer;
        }

        .card-so-interactive:hover {
            transform: translateY(-3px);
            border-color: rgba(217, 4, 41, 0.3);
            box-shadow: var(--so-shadow-hover);
        }

        /* Buttons */
        .btn-so-primary {
            background: linear-gradient(135deg, #D90429 0%, #EF233C 100%);
            color: #FFFFFF;
            border: none;
            font-weight: 600;
            border-radius: 12px;
            padding: 0.65rem 1.35rem;
            box-shadow: 0 4px 14px rgba(217, 4, 41, 0.28);
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-so-primary:hover {
            background: linear-gradient(135deg, #B80323 0%, #8D001B 100%);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(217, 4, 41, 0.38);
        }

        .btn-so-outline {
            border: 1.5px solid var(--so-border);
            color: var(--so-text);
            background: #FFFFFF;
            font-weight: 600;
            border-radius: 12px;
            padding: 0.6rem 1.25rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
        }

        .btn-so-outline:hover {
            border-color: var(--so-primary);
            color: var(--so-primary);
            background-color: var(--so-surface);
        }

        /* Status Badges */
        .badge-status {
            padding: 0.35rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .badge-status-pending { background-color: #FEF3C7; color: #D97706; }
        .badge-status-paid { background-color: #DCFCE7; color: #16A34A; }
        .badge-status-processing { background-color: #DBEAFE; color: #2563EB; }
        .badge-status-success { background-color: #DCFCE7; color: #16A34A; }
        .badge-status-failed { background-color: #FEE2E2; color: #DC2626; }
        .badge-status-expired { background-color: #F1F5F9; color: #64748B; }

        /* Provider Badges System */
        .provider-logo-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.85rem;
            color: #FFFFFF;
            flex-shrink: 0;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        .provider-telkomsel { background: linear-gradient(135deg, #ED0226, #B7001A); }
        .provider-im3 { background: linear-gradient(135deg, #FFCC00, #ED1C24); color: #000; }
        .provider-xl { background: linear-gradient(135deg, #002DBB, #00A3FF); }
        .provider-axis { background: linear-gradient(135deg, #7B1FA2, #E91E63); }
        .provider-tri { background: linear-gradient(135deg, #1A1A1A, #FF6F00); }
        .provider-smartfren { background: linear-gradient(135deg, #E91E63, #D81B60); }
        .provider-byu { background: linear-gradient(135deg, #00E676, #00B0FF); color: #000; }
        .provider-liveon { background: linear-gradient(135deg, #3D5AFE, #2979FF); }

        /* Mobile Bottom Nav */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 66px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border-top: 1px solid var(--so-border);
            display: flex;
            align-items: center;
            justify-content: space-around;
            z-index: 1040;
            box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.05);
        }

        .bottom-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--so-muted);
            font-size: 0.72rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .bottom-nav-item svg {
            width: 20px;
            height: 20px;
            margin-bottom: 3px;
        }

        .bottom-nav-item.active {
            color: var(--so-primary);
            font-weight: 700;
        }

        /* Footer */
        .footer-so {
            background: #FFFFFF;
            border-top: 1px solid var(--so-border);
            margin-top: auto;
            padding: 2.25rem 0 1.75rem;
        }

        /* SERVER ONE Modern Pagination Styles */
        .so-pagination-wrapper {
            margin: 0;
            padding: 0.75rem 1rem;
        }

        .so-pagination-controls .pagination {
            display: flex;
            align-items: center;
            gap: 4px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .so-pagination-controls .page-item {
            margin: 0;
        }

        .so-pagination-controls .so-page-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 34px !important;
            height: 34px !important;
            padding: 0 10px !important;
            font-size: 0.85rem !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            border: 1px solid var(--so-border) !important;
            background-color: #FFFFFF !important;
            color: var(--so-text) !important;
            text-decoration: none !important;
            transition: all 0.2s ease !important;
            box-shadow: none !important;
            line-height: 1 !important;
        }

        .so-pagination-controls .so-page-btn:hover:not(.active):not([disabled]) {
            background-color: var(--so-surface) !important;
            border-color: rgba(217, 4, 41, 0.35) !important;
            color: var(--so-primary) !important;
        }

        .so-pagination-controls .page-item.active .so-page-btn,
        .so-pagination-controls .so-page-btn.active {
            background-color: var(--so-primary) !important;
            border-color: var(--so-primary) !important;
            color: #FFFFFF !important;
            box-shadow: 0 2px 8px rgba(217, 4, 41, 0.3) !important;
        }

        .so-pagination-controls .page-item.disabled .so-page-btn {
            background-color: #F8FAFC !important;
            border-color: #E2E8F0 !important;
            color: #94A3B8 !important;
            cursor: not-allowed !important;
            opacity: 0.7 !important;
        }

        .so-pagination-controls svg,
        .so-pagination-controls [data-lucide] {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            stroke-width: 2.2 !important;
            display: block !important;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Main Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-so sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center text-decoration-none" href="{{ route('user.dashboard') }}">
                <x-brand-logo variant="light" size="md" />
            </a>

            <!-- Mobile Notification Action -->
            <div class="d-flex align-items-center gap-2 d-lg-none">
                <a href="{{ route('user.notifications.index') }}" class="btn btn-light rounded-circle position-relative p-2 text-secondary">
                    <i data-lucide="bell" style="width: 20px; height: 20px;"></i>
                    @php $unreadCount = Auth::user()->notifications()->where('is_read', false)->count(); @endphp
                    @if($unreadCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
            </div>

            <!-- Desktop Nav Items -->
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link nav-link-so {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                            <i data-lucide="layout-grid" style="width: 17px; height: 17px;"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-so {{ request()->routeIs('user.pulsa') ? 'active' : '' }}" href="{{ route('user.pulsa') }}">
                            <i data-lucide="smartphone" style="width: 17px; height: 17px;"></i> Beli Pulsa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-so {{ request()->routeIs('user.internet') ? 'active' : '' }}" href="{{ route('user.internet') }}">
                            <i data-lucide="wifi" style="width: 17px; height: 17px;"></i> Paket Internet
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-so {{ request()->routeIs('user.transactions.*') ? 'active' : '' }}" href="{{ route('user.transactions.index') }}">
                            <i data-lucide="receipt" style="width: 17px; height: 17px;"></i> Riwayat Transaksi
                        </a>
                    </li>
                </ul>

                <!-- User Profile & Notifications -->
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('user.notifications.index') }}" class="btn btn-light border rounded-circle position-relative p-2 text-secondary d-none d-lg-inline-flex" title="Notifikasi Akun">
                        <i data-lucide="bell" style="width: 19px; height: 19px;"></i>
                        @if($unreadCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </a>

                    <div class="dropdown">
                        <button class="btn btn-light border d-flex align-items-center gap-2 rounded-pill px-3 py-1 shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.85rem;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="d-none d-md-inline fw-semibold text-dark text-truncate" style="max-width: 150px;">
                                {{ Auth::user()->name }}
                            </span>
                            <i data-lucide="chevron-down" style="width: 15px; height: 15px;" class="text-muted"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2 p-2" style="min-width: 240px;">
                            <li class="px-3 py-2 border-bottom mb-1">
                                <div class="fw-bold text-dark">{{ Auth::user()->name }}</div>
                                <div class="small text-muted">{{ Auth::user()->phone }}</div>
                                <div class="mt-1">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1" style="font-size: 0.7rem;">
                                        Pelanggan Aktif
                                    </span>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 rounded-3 d-flex align-items-center gap-2" href="{{ route('user.profile.show') }}">
                                    <i data-lucide="user" style="width: 16px; height: 16px;" class="text-primary"></i> Pengaturan Akun
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 rounded-3 d-flex align-items-center gap-2" href="{{ route('user.transactions.index') }}">
                                    <i data-lucide="history" style="width: 16px; height: 16px;" class="text-primary"></i> Riwayat Pembelian
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 rounded-3 text-danger d-flex align-items-center gap-2">
                                        <i data-lucide="log-out" style="width: 16px; height: 16px;"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Alert Notifications -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm d-flex align-items-center gap-2 py-3" role="alert">
                <i data-lucide="check-circle-2" class="text-success flex-shrink-0" style="width: 22px; height: 22px;"></i>
                <div class="fw-medium">{{ session('success') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 shadow-sm d-flex align-items-center gap-2 py-3" role="alert">
                <i data-lucide="alert-triangle" class="text-danger flex-shrink-0" style="width: 22px; height: 22px;"></i>
                <div class="fw-medium">{{ session('error') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show border-0 rounded-4 shadow-sm d-flex align-items-center gap-2 py-3" role="alert">
                <i data-lucide="info" class="text-primary flex-shrink-0" style="width: 22px; height: 22px;"></i>
                <div class="fw-medium">{{ session('info') }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <!-- Main Content Body -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Mobile Bottom Navigation (Screens < 992px) -->
    <div class="bottom-nav d-lg-none">
        <a href="{{ route('user.dashboard') }}" class="bottom-nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-grid"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('user.pulsa') }}" class="bottom-nav-item {{ request()->routeIs('user.pulsa') ? 'active' : '' }}">
            <i data-lucide="smartphone"></i>
            <span>Pulsa</span>
        </a>
        <a href="{{ route('user.internet') }}" class="bottom-nav-item {{ request()->routeIs('user.internet') ? 'active' : '' }}">
            <i data-lucide="wifi"></i>
            <span>Internet</span>
        </a>
        <a href="{{ route('user.transactions.index') }}" class="bottom-nav-item {{ request()->routeIs('user.transactions.*') ? 'active' : '' }}">
            <i data-lucide="receipt"></i>
            <span>Riwayat</span>
        </a>
        <a href="{{ route('user.profile.show') }}" class="bottom-nav-item {{ request()->routeIs('user.profile.*') ? 'active' : '' }}">
            <i data-lucide="user"></i>
            <span>Profil</span>
        </a>
    </div>

    <!-- Footer Desktop -->
    <footer class="footer-so d-none d-lg-block">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <x-brand-logo variant="light" size="sm" :showTagline="false" />
                        <span class="text-muted small">&bull; Platform Telekomunikasi &amp; Layanan Digital</span>
                    </div>
                    <small class="text-muted d-block">&copy; {{ date('Y') }} SERVER ONE. Hak cipta dilindungi undang-undang.</small>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-inline-flex align-items-center gap-2">
                        <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill fw-semibold">
                            <i data-lucide="qr-code" style="width: 14px; height: 14px;" class="me-1"></i> QRIS Dinamis
                        </span>
                        <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill fw-semibold">
                            <i data-lucide="zap" style="width: 14px; height: 14px;" class="me-1 text-warning"></i> Aktivasi Cepat
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-semibold">
                            <i data-lucide="shield-check" style="width: 14px; height: 14px;" class="me-1"></i> Transaksi Terenkripsi
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize Lucide Icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
    @yield('scripts')
</body>
</html>
