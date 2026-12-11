<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - SERVER ONE</title>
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
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <style>
        :root {
            --so-primary: #C8102E;
            --so-primary-hover: #8B001B;
            --so-primary-light: #FFF0F2;
            --so-secondary: #F21D3D;
            --so-dark-red: #8B001B;
            --so-navy: #8B001B;
            --so-surface: #FFFFFF;
            --so-bg: #F8F9FC;
            --so-text: #202124;
            --so-muted: #64748B;
            --so-border: #F1D4D8;
            --so-border-light: #FFF0F2;
            --so-radius: 14px;
            --so-radius-sm: 10px;
            --so-shadow-sm: 0 2px 6px 0 rgba(139, 0, 27, 0.05);
            --so-shadow: 0 6px 20px -2px rgba(139, 0, 27, 0.08);
            --so-shadow-hover: 0 12px 28px -4px rgba(200, 16, 46, 0.18);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--so-bg);
            color: var(--so-text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* Bootstrap Primary Theme Overrides for SERVER ONE */
        .btn-primary {
            background: linear-gradient(135deg, #C8102E 0%, #F21D3D 100%) !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(200, 16, 46, 0.25);
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background: linear-gradient(135deg, #8B001B 0%, #C8102E 100%) !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(200, 16, 46, 0.35);
        }
        .btn-outline-primary {
            color: #C8102E !important;
            border: 1.5px solid #C8102E !important;
            background-color: transparent !important;
            transition: all 0.2s ease;
        }
        .btn-outline-primary:hover, .btn-outline-primary:focus, .btn-outline-primary:active {
            background-color: #C8102E !important;
            border-color: #C8102E !important;
            color: #ffffff !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(200, 16, 46, 0.22);
        }
        .text-primary {
            color: #C8102E !important;
        }
        .bg-primary {
            background-color: #C8102E !important;
        }
        .bg-primary-subtle {
            background-color: #FFF0F2 !important;
            color: #C8102E !important;
        }
        .border-primary {
            border-color: #C8102E !important;
        }
        .form-check-input:checked {
            background-color: #C8102E !important;
            border-color: #C8102E !important;
        }
        .nav-pills .nav-link.active {
            background-color: #C8102E !important;
        }

        /* Admin Wrapper */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar: Deep Maroon & Crimson Brand Identity */
        .admin-sidebar {
            width: 265px;
            background: linear-gradient(180deg, #8B001B 0%, #680013 55%, #4A000D 100%);
            border-right: 1px solid rgba(139, 0, 27, 0.4);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: all 0.25s ease;
            z-index: 1040;
            position: sticky;
            top: 0;
            height: 100vh;
            box-shadow: 4px 0 24px rgba(74, 0, 13, 0.18);
        }

        .sidebar-brand {
            padding: 1.35rem 1.4rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(0, 0, 0, 0.12);
            display: flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
            color: #FFFFFF;
        }

        .brand-badge {
            background: linear-gradient(135deg, #FFFFFF 0%, #FFF0F2 100%);
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #C8102E;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.22);
            flex-shrink: 0;
        }

        .sidebar-menu {
            padding: 1.35rem 0.95rem;
            flex-grow: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            padding: 0.8rem 1rem;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            border-radius: 12px;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .sidebar-link svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
            color: #FFB3C1;
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            color: #FFFFFF;
            background-color: rgba(255, 240, 242, 0.14);
            transform: translateX(3px);
        }

        .sidebar-link:hover svg {
            color: #FFFFFF;
        }

        .sidebar-link.active {
            color: #FFFFFF;
            background: linear-gradient(135deg, #C8102E 0%, #F21D3D 100%);
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }

        .sidebar-link.active svg {
            color: #FFFFFF;
            stroke-width: 2.3;
        }

        /* Sidebar Profile Bottom */
        .sidebar-profile-card {
            padding: 1.1rem 1.15rem;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            background-color: rgba(0, 0, 0, 0.22);
        }

        .user-avatar-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, #C8102E 0%, #F21D3D 100%);
            color: #FFFFFF;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            flex-shrink: 0;
            border: 2px solid rgba(255, 240, 242, 0.5);
        }

        .sidebar-logout-btn {
            background: rgba(200, 16, 46, 0.38);
            border: 1px solid rgba(255, 179, 193, 0.38);
            color: #FFFFFF;
            transition: all 0.2s ease;
        }
        .sidebar-logout-btn:hover {
            background: #C8102E;
            border-color: #FFFFFF;
            color: #FFFFFF;
            transform: translateY(-1px);
        }

        /* Main Section */
        .admin-main {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            background-color: var(--so-bg);
        }

        .admin-header {
            background: linear-gradient(90deg, #FFFFFF 0%, #FFF8F9 100%);
            backdrop-filter: blur(8px);
            border-top: 3px solid #C8102E;
            border-bottom: 1px solid #FAD2D8;
            padding: 0.95rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 2px 10px rgba(139, 0, 27, 0.04);
        }

        .admin-content {
            padding: 2rem;
            flex-grow: 1;
        }

        /* Cards with Red Accents */
        .card-admin {
            background: #FFFFFF;
            border: 1px solid #F1D4D8;
            border-radius: var(--so-radius);
            box-shadow: var(--so-shadow-sm);
            transition: all 0.22s ease;
        }

        .card-admin-hover:hover {
            box-shadow: var(--so-shadow-hover);
            border-color: rgba(200, 16, 46, 0.35);
            transform: translateY(-3px);
        }

        /* Table Styling with Red Tint Header */
        .table-admin {
            margin-bottom: 0;
        }

        .table-admin thead th {
            background-color: #FFF0F2;
            color: #8B001B;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.95rem 1rem;
            border-bottom: 1.5px solid #FAD2D8;
        }

        .table-admin tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #F8E8EA;
            font-size: 0.88rem;
        }

        .table-admin tbody tr:hover td {
            background-color: #FFF8F9;
        }

        /* Status Badges */
        .badge-status {
            padding: 0.35rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 50rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }
        .badge-status-pending { background-color: #FEF3C7; color: #D97706; }
        .badge-status-processing { background-color: #DBEAFE; color: #2563EB; }
        .badge-status-success, .badge-status-paid { background-color: #DCFCE7; color: #16A34A; }
        .badge-status-failed { background-color: #FEE2E2; color: #DC2626; }
        .badge-status-expired { background-color: #F1F5F9; color: #64748B; }

        /* Modern Pagination Styles */
        .so-pagination-wrapper {
            margin: 0;
            padding: 0.85rem 1.25rem;
            background: #FFFFFF;
            border-top: 1px solid var(--so-border);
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
            min-width: 32px !important;
            height: 32px !important;
            padding: 0 8px !important;
            font-size: 0.82rem !important;
            font-weight: 600 !important;
            border-radius: 8px !important;
            border: 1px solid var(--so-border) !important;
            background-color: #FFFFFF !important;
            color: var(--so-text) !important;
            text-decoration: none !important;
            transition: all 0.15s ease !important;
        }

        .so-pagination-controls .so-page-btn:hover:not(.active):not([disabled]) {
            background-color: var(--so-primary-light) !important;
            border-color: rgba(217, 4, 41, 0.35) !important;
            color: var(--so-primary) !important;
        }

        .so-pagination-controls .page-item.active .so-page-btn,
        .so-pagination-controls .so-page-btn.active {
            background-color: var(--so-primary) !important;
            border-color: var(--so-primary) !important;
            color: #FFFFFF !important;
        }

        .so-pagination-controls .page-item.disabled .so-page-btn {
            background-color: #F8FAFC !important;
            border-color: #E2E8F0 !important;
            color: #94A3B8 !important;
            cursor: not-allowed !important;
        }

        .so-pagination-controls svg,
        .so-pagination-controls [data-lucide] {
            width: 14px !important;
            height: 14px !important;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                position: fixed;
                left: -270px;
                top: 0;
                bottom: 0;
                height: 100vh;
                box-shadow: 0 0 25px rgba(0, 0, 0, 0.15);
            }
            .admin-sidebar.show {
                left: 0;
            }
            .admin-header {
                padding: 0.85rem 1.25rem;
            }
            .admin-content {
                padding: 1.25rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

<div class="admin-wrapper">
    <!-- Sidebar: Deep Maroon & Crimson Design with 5 Core Menus -->
    <aside class="admin-sidebar" id="adminSidebar">
        <!-- Brand Header -->
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <x-brand-logo variant="dark" size="sm" />
        </a>

        <!-- 5 Core Navigation Menus -->
        <div class="sidebar-menu">
            <!-- 1. Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>

            <!-- 2. Produk -->
            <a href="{{ route('admin.products.index') }}" class="sidebar-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i data-lucide="package"></i>
                <span>Produk</span>
            </a>

            <!-- 3. Transaksi -->
            <a href="{{ route('admin.transactions.index') }}" class="sidebar-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                <i data-lucide="receipt"></i>
                <span>Transaksi</span>
            </a>

            <!-- 4. Pengguna -->
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i data-lucide="users"></i>
                <span>Pengguna</span>
            </a>

            <!-- 5. Laporan -->
            <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i data-lucide="file-spreadsheet"></i>
                <span>Laporan</span>
            </a>
        </div>

        <!-- Bottom Profile & Logout -->
        <div class="sidebar-profile-card">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="user-avatar-circle">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="overflow-hidden flex-grow-1">
                    <div class="fw-bold text-white text-truncate small">{{ Auth::user()->name }}</div>
                    <div style="font-size: 0.72rem; color: #FFB3C1;">Administrator</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn sidebar-logout-btn btn-sm w-100 rounded-3 d-flex align-items-center justify-content-center gap-2 py-2 fw-semibold" style="font-size: 0.8rem;">
                    <i data-lucide="log-out" style="width: 14px; height: 14px;"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Section -->
    <div class="admin-main">
        <!-- Top Navbar -->
        <header class="admin-header">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-primary d-lg-none rounded-3 p-2" type="button" id="sidebarToggleBtn">
                    <i data-lucide="menu" style="width: 20px; height: 20px;"></i>
                </button>
                <div class="d-flex align-items-center gap-2">
                    <span class="d-none d-sm-inline-block rounded-pill" style="width: 4px; height: 34px; background: linear-gradient(180deg, #C8102E, #F21D3D);"></span>
                    <div>
                        <h5 class="mb-0 fw-extrabold" style="color: #8B001B;">@yield('page_title', 'Dashboard')</h5>
                        <small class="text-muted">@yield('page_description', 'Pusat Manajemen Layanan Telekomunikasi SERVER ONE')</small>
                    </div>
                </div>
            </div>

            <!-- Header Right Profile -->
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.transactions.index') }}" class="btn rounded-circle p-2 position-relative d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: #FFF0F2; color: #C8102E; border: 1px solid #FAD2D8;" title="Aktivitas Transaksi">
                    <i data-lucide="bell" style="width: 17px; height: 17px;"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 rounded-circle" style="background-color: #F21D3D; border: 2px solid #FFFFFF;"></span>
                </a>
                <a href="{{ route('user.dashboard') }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 fw-semibold d-none d-sm-inline-flex align-items-center gap-2 ms-1" title="Buka Portal Pengguna">
                    <i data-lucide="external-link" style="width: 14px; height: 14px;"></i> Portal Pengguna
                </a>
                <div class="d-flex align-items-center gap-2 ms-2 ps-3" style="border-left: 1px solid #FAD2D8;">
                    <div class="user-avatar-circle" style="width: 34px; height: 34px; font-size: 0.8rem;">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="d-none d-md-block text-start">
                        <div class="fw-bold text-dark small" style="line-height: 1.1;">{{ Auth::user()->name }}</div>
                        <div class="fw-semibold" style="font-size: 0.7rem; color: #C8102E;">Admin</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Alerts -->
        <div class="px-4 pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 shadow-sm d-flex align-items-center gap-2 mb-0" role="alert">
                    <i data-lucide="check-circle" class="text-success" style="width: 18px; height: 18px;"></i>
                    <div class="small fw-medium">{{ session('success') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 shadow-sm d-flex align-items-center gap-2 mb-0" role="alert">
                    <i data-lucide="alert-circle" class="text-danger" style="width: 18px; height: 18px;"></i>
                    <div class="small fw-medium">{{ session('error') }}</div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        <!-- Dynamic Content Body -->
        <div class="admin-content">
            @yield('content')
        </div>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggleBtn')?.addEventListener('click', function() {
        document.getElementById('adminSidebar')?.classList.toggle('show');
    });

    // Close mobile drawer when clicking outside
    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('adminSidebar');
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        if (sidebar && sidebar.classList.contains('show') && !sidebar.contains(e.target) && !toggleBtn?.contains(e.target)) {
            sidebar.classList.remove('show');
        }
    });

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
@yield('scripts')
</body>
</html>
