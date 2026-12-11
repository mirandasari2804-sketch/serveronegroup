@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan')
@section('page_description', 'Analisis performa pendapatan, volume pesanan, dan kontribusi produk SERVER ONE.')

@section('content')
<!-- Header Toolbar: Title, Period Presets, and Export Buttons -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-extrabold text-dark mb-1">Laporan & Analitik Penjualan</h4>
        <p class="text-muted small mb-0">Periode: <strong>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong></p>
    </div>

    <!-- Export Action Buttons -->
    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('admin.reports.export-pdf', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status]) }}" class="btn btn-outline-danger rounded-pill px-3 py-2 btn-sm fw-semibold d-inline-flex align-items-center gap-2">
            <i data-lucide="file-text" style="width: 15px; height: 15px;"></i>
            <span>Export PDF</span>
        </a>
        <a href="{{ route('admin.reports.export-csv', ['start_date' => $startDate, 'end_date' => $endDate, 'status' => $status]) }}" class="btn btn-outline-success rounded-pill px-3 py-2 btn-sm fw-semibold d-inline-flex align-items-center gap-2">
            <i data-lucide="file-spreadsheet" style="width: 15px; height: 15px;"></i>
            <span>Export Excel / CSV</span>
        </a>
    </div>
</div>

<!-- Filter Period Buttons & Custom Date Range -->
<div class="card card-admin p-3 mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <!-- Period Presets -->
        <div class="d-flex flex-wrap gap-1">
            <a href="{{ route('admin.reports.index', ['period' => 'today']) }}" class="btn btn-sm rounded-pill px-3 fw-semibold {{ $period === 'today' ? 'btn-primary' : 'btn-light border' }}">
                Hari Ini
            </a>
            <a href="{{ route('admin.reports.index', ['period' => '7days']) }}" class="btn btn-sm rounded-pill px-3 fw-semibold {{ $period === '7days' ? 'btn-primary' : 'btn-light border' }}">
                7 Hari Terakhir
            </a>
            <a href="{{ route('admin.reports.index', ['period' => '30days']) }}" class="btn btn-sm rounded-pill px-3 fw-semibold {{ $period === '30days' ? 'btn-primary' : 'btn-light border' }}">
                30 Hari Terakhir
            </a>
            <a href="{{ route('admin.reports.index', ['period' => 'thismonth']) }}" class="btn btn-sm rounded-pill px-3 fw-semibold {{ $period === 'thismonth' ? 'btn-primary' : 'btn-light border' }}">
                Bulan Ini
            </a>
        </div>

        <!-- Custom Date Range Form -->
        <form action="{{ route('admin.reports.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap">
            <input type="hidden" name="period" value="custom">
            <div class="input-group input-group-sm" style="width: 150px;">
                <span class="input-group-text bg-light border-end-0 text-muted"><i data-lucide="calendar" style="width: 13px; height: 13px;"></i></span>
                <input type="date" name="start_date" class="form-control border-start-0 ps-0" value="{{ $startDate }}" required>
            </div>
            <span class="text-muted small">s/d</span>
            <div class="input-group input-group-sm" style="width: 150px;">
                <span class="input-group-text bg-light border-end-0 text-muted"><i data-lucide="calendar" style="width: 13px; height: 13px;"></i></span>
                <input type="date" name="end_date" class="form-control border-start-0 ps-0" value="{{ $endDate }}" required>
            </div>
            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">
                Filter
            </button>
        </form>
    </div>
</div>

<!-- 3 Statistic Cards -->
<div class="row g-3 mb-4">
    <!-- 1. Total Pendapatan -->
    <div class="col-md-4">
        <div class="card card-admin p-4 h-100 card-admin-hover">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small fw-bold text-uppercase">Total Pendapatan</span>
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i data-lucide="wallet" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <h3 class="fw-extrabold text-success mb-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            <small class="text-muted d-flex align-items-center gap-1">
                <i data-lucide="trending-up" style="width: 13px; height: 13px;" class="text-success"></i>
                <span>Akumulasi transaksi berhasil</span>
            </small>
        </div>
    </div>

    <!-- 2. Transaksi Berhasil -->
    <div class="col-md-4">
        <div class="card card-admin p-4 h-100 card-admin-hover">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small fw-bold text-uppercase">Transaksi Berhasil</span>
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i data-lucide="check-circle" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <h3 class="fw-extrabold text-dark mb-1">{{ number_format($successfulTrx, 0, ',', '.') }}</h3>
            <small class="text-muted d-flex align-items-center gap-1">
                <i data-lucide="shopping-bag" style="width: 13px; height: 13px;" class="text-primary"></i>
                <span>Pesanan selesai & aktif</span>
            </small>
        </div>
    </div>

    <!-- 3. Rata-rata per Transaksi -->
    <div class="col-md-4">
        <div class="card card-admin p-4 h-100 card-admin-hover">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small fw-bold text-uppercase">Rata-rata per Transaksi</span>
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                    <i data-lucide="calculator" style="width: 20px; height: 20px;"></i>
                </div>
            </div>
            <h3 class="fw-extrabold text-primary mb-1">Rp {{ number_format($averagePerTrx, 0, ',', '.') }}</h3>
            <small class="text-muted d-flex align-items-center gap-1">
                <i data-lucide="pie-chart" style="width: 13px; height: 13px;" class="text-info"></i>
                <span>Rata-rata belanja pelanggan</span>
            </small>
        </div>
    </div>
</div>

<!-- Section: Grafik Tren Pendapatan Harian (Bar Chart) -->
<div class="card card-admin p-4 mb-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div>
            <h5 class="fw-bold text-dark mb-1">Tren Pendapatan Harian</h5>
            <p class="text-muted small mb-0">Visualisasi pendapatan per hari pada periode laporan yang dipilih.</p>
        </div>
        @if($maxRevenueValue > 0)
            <div class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill small d-flex align-items-center gap-1">
                <i data-lucide="award" style="width: 14px; height: 14px;"></i>
                <span>Pendapatan Tertinggi: <strong>Rp {{ number_format($maxRevenueValue, 0, ',', '.') }}</strong> ({{ $maxRevenueDate }})</span>
            </div>
        @endif
    </div>
    <div style="height: 320px; position: relative;">
        <canvas id="dailyRevenueBarChart"></canvas>
    </div>
</div>

<!-- Section: Penjualan per Produk Table -->
<div class="card card-admin mb-4">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold text-dark mb-1">Analisis Penjualan per Produk</h5>
            <small class="text-muted">Kontribusi penjualan masing-masing paket terhadap total omzet</small>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-admin align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Nama Produk</th>
                    <th>Jumlah Terjual</th>
                    <th>Total Pendapatan</th>
                    <th style="width: 35%;">Kontribusi Penjualan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productAnalysis as $prod)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $prod['name'] }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fw-bold">
                                {{ $prod['sold_count'] }} Terjual
                            </span>
                        </td>
                        <td>
                            <span class="fw-extrabold text-primary">Rp {{ number_format($prod['revenue'], 0, ',', '.') }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 8px;">
                                    <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: {{ $prod['contribution_pct'] }}%;"></div>
                                </div>
                                <span class="fw-bold text-dark small" style="min-width: 45px;">{{ $prod['contribution_pct'] }}%</span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i data-lucide="inbox" style="width: 32px; height: 32px;" class="mb-2 d-inline-block text-muted"></i>
                            <p class="mb-0 small">Belum ada transaksi berhasil pada periode ini.</p>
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
    const ctx = document.getElementById('dailyRevenueBarChart').getContext('2d');
    const chartLabels = {!! json_encode($dailyChartLabels) !!};
    const revenueData = {!! json_encode($dailyChartRevenues) !!};

    const barGradient = ctx.createLinearGradient(0, 0, 0, 300);
    barGradient.addColorStop(0, '#F21D3D');
    barGradient.addColorStop(1, '#8B001B');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Pendapatan Harian',
                data: revenueData,
                backgroundColor: barGradient,
                hoverBackgroundColor: '#C8102E',
                borderRadius: 6,
                borderSkipped: false,
                barPercentage: 0.6,
                categoryPercentage: 0.8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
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
