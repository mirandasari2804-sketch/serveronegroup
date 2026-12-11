@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Ikhtisar Penjualan')
@section('page_description', 'Pantau performa transaksi, pendapatan, dan aktivitas pelanggan SERVER ONE.')

@section('content')
<!-- Header Action: Banner Ikhtisar Penjualan -->
<div class="card border-0 rounded-4 mb-4 overflow-hidden position-relative shadow-sm" style="background: linear-gradient(135deg, #8B001B 0%, #C8102E 65%, #F21D3D 100%);">
    <div class="position-absolute end-0 top-0 translate-middle-y rounded-circle bg-white opacity-10 pointer-events-none" style="width: 260px; height: 260px; filter: blur(45px);"></div>
    <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3 position-relative z-1">
        <div class="text-white">
            <h4 class="fw-extrabold mb-1">Ikhtisar Penjualan</h4>
            <p class="text-white text-opacity-85 small mb-0">Statistik real-time aktivitas transaksi dan pendapatan platform SERVER ONE.</p>
        </div>
        <a href="{{ route('admin.reports.index') }}" class="btn rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 fw-bold shadow-sm" style="background-color: #FFFFFF; color: #C8102E; transition: all 0.2s ease;">
            <i data-lucide="file-spreadsheet" style="width: 16px; height: 16px;"></i>
            <span>Lihat Laporan</span>
        </a>
    </div>
</div>

<!-- 4 KPI Statistic Cards -->
<div class="row g-3 mb-4">
    <!-- 1. Total Transaksi -->
    <div class="col-sm-6 col-xl-3">
        <div class="card card-admin p-4 h-100 card-admin-hover" style="border-top: 4px solid #C8102E; background: linear-gradient(180deg, #FFFFFF 0%, #FFF8F9 100%);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="small fw-bold text-uppercase" style="color: #8B001B;">Total Transaksi</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background-color: #FFF0F2; color: #C8102E; border: 1px solid #FAD2D8;">
                    <i data-lucide="receipt" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <h3 class="fw-extrabold text-dark mb-1">{{ number_format($totalTransactions, 0, ',', '.') }}</h3>
            <small class="text-muted d-flex align-items-center gap-1">
                <i data-lucide="check-circle" style="width: 13px; height: 13px; color: #C8102E;"></i>
                <span>Seluruh transaksi tercatat</span>
            </small>
        </div>
    </div>

    <!-- 2. Total Pendapatan -->
    <div class="col-sm-6 col-xl-3">
        <div class="card card-admin p-4 h-100 card-admin-hover" style="border-top: 4px solid #C8102E; background: linear-gradient(180deg, #FFFFFF 0%, #FFF8F9 100%);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="small fw-bold text-uppercase" style="color: #8B001B;">Total Pendapatan</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background-color: #FFF0F2; color: #C8102E; border: 1px solid #FAD2D8;">
                    <i data-lucide="wallet" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <h3 class="fw-extrabold mb-1" style="color: #8B001B;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <small class="text-muted d-flex align-items-center gap-1">
                <i data-lucide="trending-up" style="width: 13px; height: 13px; color: #C8102E;"></i>
                <span>Dari transaksi berhasil</span>
            </small>
        </div>
    </div>

    <!-- 3. Pengguna Aktif -->
    <div class="col-sm-6 col-xl-3">
        <div class="card card-admin p-4 h-100 card-admin-hover" style="border-top: 4px solid #F21D3D; background: linear-gradient(180deg, #FFFFFF 0%, #FFF0F2 100%);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="small fw-bold text-uppercase" style="color: #C8102E;">Pengguna Aktif</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background-color: #FFE0E6; color: #F21D3D; border: 1px solid #FFB3C1;">
                    <i data-lucide="users" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <h3 class="fw-extrabold text-dark mb-1">{{ number_format($totalUsers, 0, ',', '.') }}</h3>
            <small class="text-muted d-flex align-items-center gap-1">
                <i data-lucide="user-check" style="width: 13px; height: 13px; color: #F21D3D;"></i>
                <span>Pelanggan terdaftar</span>
            </small>
        </div>
    </div>

    <!-- 4. Total Laba -->
    <div class="col-sm-6 col-xl-3">
        <div class="card card-admin p-4 h-100 card-admin-hover" style="border-top: 4px solid #8B001B; background: linear-gradient(180deg, #FFFFFF 0%, #FFF8F9 100%);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="small fw-bold text-uppercase" style="color: #8B001B;">Total Laba</span>
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background-color: #FFF0F2; color: #C8102E; border: 1px solid #FAD2D8;">
                    <i data-lucide="trending-up" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <h3 class="fw-extrabold mb-1" style="color: #8B001B;">Rp {{ number_format($totalProfit, 0, ',', '.') }}</h3>
            <small class="text-muted d-flex align-items-center gap-1">
                <i data-lucide="check-circle" style="width: 13px; height: 13px; color: #C8102E;"></i>
                <span>Keuntungan dari transaksi berhasil</span>
            </small>
        </div>
    </div>
</div>

<!-- Chart & Best Selling Products Section -->
<div class="row g-4 mb-4">
    <!-- B. Grafik Pendapatan 7 Hari Terakhir -->
    <div class="col-lg-8">
        <div class="card card-admin p-4 h-100" style="border-top: 3px solid #C8102E;">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom: 1px solid #FAD2D8;">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #8B001B;">Pendapatan 7 Hari Terakhir</h5>
                    <p class="text-muted small mb-0">Tren pergerakan nominal transaksi berhasil harian.</p>
                </div>
                <span class="badge fw-semibold px-3 py-1 rounded-pill small" style="background-color: #FFF0F2; color: #C8102E; border: 1px solid #FAD2D8;">
                    7 Hari Terakhir
                </span>
            </div>
            <div style="height: 320px; position: relative;">
                <canvas id="revenueLineChart"></canvas>
            </div>
        </div>
    </div>

    <!-- C. Produk Terlaris -->
    <div class="col-lg-4">
        <div class="card card-admin p-4 h-100" style="border-top: 3px solid #8B001B;">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom: 1px solid #FAD2D8;">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #8B001B;">Produk Terlaris</h5>
                    <p class="text-muted small mb-0">Peringkat penjualan tertinggi.</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="small text-primary text-decoration-none fw-semibold">
                    Semua Produk &rarr;
                </a>
            </div>

            <div class="list-group list-group-flush mt-2">
                @forelse($topProducts as $index => $prod)
                    <div class="list-group-item px-0 py-3 border-bottom d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex align-items-center gap-3 overflow-hidden">
                            <!-- Rank Badge -->
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-extrabold small flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem; {{ $index === 0 ? 'background: linear-gradient(135deg, #C8102E, #F21D3D); color: #FFFFFF;' : ($index === 1 ? 'background-color: #8B001B; color: #FFFFFF;' : ($index === 2 ? 'background-color: #FFE0E6; color: #C8102E; border: 1px solid #FFB3C1;' : 'background-color: #FFF8F9; color: #64748B; border: 1px solid #FAD2D8;')) }}">
                                #{{ $index + 1 }}
                            </div>
                            <div class="overflow-hidden">
                                <div class="fw-bold text-dark text-truncate small" title="{{ $prod->product_name }}">
                                    {{ $prod->product_name }}
                                </div>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <span class="badge rounded-pill text-xs px-2 py-0" style="font-size: 0.68rem; {{ $prod->category?->category_name === 'Pulsa' ? 'background-color: #FFF0F2; color: #C8102E;' : 'background-color: #FFE0E6; color: #8B001B;' }}">
                                        {{ $prod->category?->category_name ?? 'Layanan' }}
                                    </span>
                                    <span class="text-muted text-xs" style="font-size: 0.72rem;">{{ $prod->operator?->operator_name }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <span class="badge text-white rounded-pill px-3 py-1 fw-bold" style="font-size: 0.75rem; background: linear-gradient(135deg, #C8102E, #F21D3D);">
                                {{ $prod->transaction_details_count }} Terjual
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted small">
                        <i data-lucide="inbox" style="width: 32px; height: 32px;" class="mb-2 d-inline-block text-muted"></i>
                        <p class="mb-0">Belum ada riwayat penjualan produk.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Terbaru Table -->
<div class="card card-admin overflow-hidden" style="border-top: 3px solid #C8102E;">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2" style="background: linear-gradient(90deg, #FFF8F9 0%, #FFFFFF 100%);">
        <div>
            <h5 class="fw-bold mb-1" style="color: #8B001B;">Transaksi Terbaru</h5>
            <small class="text-muted">Aktivitas pesanan pelanggan SERVER ONE terkini</small>
        </div>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
            Lihat Semua Transaksi
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-admin align-middle">
            <thead>
                <tr>
                    <th class="ps-4">No. Invoice</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Total</th>
                    <th>Status QRIS</th>
                    <th>Status Layanan</th>
                    <th>Waktu</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $trx)
                    <tr>
                        <td class="ps-4">
                            <span class="font-monospace fw-bold text-dark">{{ $trx->transaction_code }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $trx->user->name }}</div>
                            <small class="text-muted">{{ $trx->user->email }}</small>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $trx->details->first()?->product_name ?? '-' }}</div>
                            <small class="text-muted font-monospace">{{ $trx->details->first()?->phone_number ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="fw-bold text-primary">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            @if($trx->payment_status === 'pending')
                                <span class="badge-status badge-status-pending">Menunggu QRIS</span>
                            @elseif($trx->payment_status === 'paid')
                                <span class="badge-status badge-status-paid">Dibayar</span>
                            @elseif($trx->payment_status === 'expired')
                                <span class="badge-status badge-status-expired">Kedaluwarsa</span>
                            @else
                                <span class="badge-status badge-status-failed">{{ ucfirst($trx->payment_status) }}</span>
                            @endif
                        </td>
                        <td>
                            @if($trx->transaction_status === 'success')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1 rounded-pill text-xs fw-semibold">Berhasil</span>
                            @elseif($trx->transaction_status === 'processing')
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1 rounded-pill text-xs fw-semibold">Diproses</span>
                            @elseif($trx->transaction_status === 'pending')
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2 py-1 rounded-pill text-xs fw-semibold">Pending</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1 rounded-pill text-xs fw-semibold">Gagal</span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            {{ $trx->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1" style="font-size: 0.78rem;">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i data-lucide="inbox" style="width: 32px; height: 32px;" class="mb-2 d-inline-block"></i>
                            <p class="mb-0 small">Belum ada transaksi di sistem.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const ctx = document.getElementById('revenueLineChart').getContext('2d');
    const chartLabels = {!! json_encode($chartLabels) !!};
    const revenueData = {!! json_encode($chartRevenueData) !!};

    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(200, 16, 46, 0.32)');
    gradient.addColorStop(0.6, 'rgba(242, 29, 61, 0.12)');
    gradient.addColorStop(1, 'rgba(255, 240, 242, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Pendapatan Harian',
                data: revenueData,
                borderColor: '#C8102E',
                borderWidth: 3,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#F21D3D',
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 2,
                pointRadius: 4.5,
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    backgroundColor: '#8B001B',
                    titleFont: { family: 'Plus Jakarta Sans', size: 12 },
                    bodyFont: { family: 'Plus Jakarta Sans', size: 13, weight: 'bold' },
                    padding: 12,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            return 'Pendapatan: Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { family: 'Plus Jakarta Sans', size: 11 },
                        color: '#64748B'
                    }
                },
                y: {
                    grid: {
                        color: '#F1F5F9',
                        drawBorder: false,
                    },
                    ticks: {
                        font: { family: 'Plus Jakarta Sans', size: 11 },
                        color: '#64748B',
                        callback: function(val) {
                            if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(1) + ' jt';
                            if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + ' rb';
                            return 'Rp ' + val;
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
