@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_description', 'Kelola akun pelanggan terdaftar, nomor tersimpan, dan status keaktifan akun.')

@section('content')
<!-- Header Toolbar -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-extrabold text-dark mb-1">Daftar Pelanggan Terdaftar</h4>
        <p class="text-muted small mb-0">Pantau profil pelanggan, nomor telepon tersimpan, dan riwayat pesanan.</p>
    </div>
</div>

<!-- Main Table Card -->
<div class="card card-admin">
    <!-- Search & Filter Bar -->
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap w-100 justify-content-between">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Search Box -->
                <div class="input-group input-group-sm" style="width: 280px;">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i data-lucide="search" style="width: 14px; height: 14px;"></i></span>
                    <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari nama atau email..." value="{{ request('search') }}">
                </div>

                <!-- Status Filter -->
                <select name="status" class="form-select form-select-sm rounded-pill" style="width: 140px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>

                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">Cari</button>

                @if(request()->anyFilled(['search', 'status']))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light border rounded-pill px-2" title="Reset filter">
                        <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
                    </a>
                @endif
            </div>

            <span class="text-muted small">
                Total: <strong>{{ $users->total() }}</strong> Pengguna
            </span>
        </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-admin align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Pengguna</th>
                    <th>Email</th>
                    <th>Nomor Tersimpan</th>
                    <th>Tanggal Daftar</th>
                    <th>Status Akun</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    @php
                        $userData = [
                            'id' => $user->id,
                            'name' => $user->name,
                            'email' => $user->email,
                            'phone' => $user->phone ?? '-',
                            'created_at' => $user->created_at->format('d M Y, H:i') . ' WIB',
                            'status' => $user->status,
                            'transactions_count' => $user->transactions_count ?? 0,
                            'initial' => strtoupper(substr($user->name, 0, 1)),
                        ];
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="user-avatar-circle" style="width: 34px; height: 34px; font-size: 0.8rem;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $user->name }}</div>
                                    <small class="text-muted">ID: #{{ $user->id }} &bull; {{ $user->transactions_count }} transaksi</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-semibold text-secondary">{{ $user->email }}</span>
                        </td>
                        <td>
                            <span class="font-monospace text-dark fw-bold">{{ $user->phone ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="text-muted small">{{ $user->created_at->format('d M Y') }}</span>
                        </td>
                        <td>
                            @if($user->status === 'active')
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 text-xs fw-bold">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-2 py-1 text-xs">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <!-- Toggle Status Button -->
                                @if($user->id !== Auth::id())
                                    <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-secondary btn-sm" title="{{ $user->status === 'active' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                            <i data-lucide="{{ $user->status === 'active' ? 'user-x' : 'user-check' }}" style="width: 14px; height: 14px;"></i>
                                        </button>
                                    </form>
                                @endif

                                <!-- Detail Drawer Trigger -->
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 py-1 ms-1 d-inline-flex align-items-center gap-1" onclick="openUserDrawer({{ json_encode($userData) }})">
                                    <span>Detail</span>
                                    <i data-lucide="chevron-right" style="width: 13px; height: 13px;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i data-lucide="users" style="width: 32px; height: 32px;" class="mb-2 d-inline-block text-muted"></i>
                            <p class="mb-0 small">Tidak ada data pengguna ditemukan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
        <div class="so-pagination-wrapper">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <span class="text-muted small">
                    Menampilkan <strong>{{ $users->firstItem() ?? 0 }}</strong> sampai <strong>{{ $users->lastItem() ?? 0 }}</strong> dari <strong>{{ $users->total() }}</strong> pengguna
                </span>
                <div class="so-pagination-controls">
                    {{ $users->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Offcanvas Right Drawer: Detail Pengguna -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="drawerUserDetail" style="width: 440px;">
    <div class="offcanvas-header border-bottom py-3 px-4">
        <div>
            <h5 class="offcanvas-title fw-extrabold text-dark mb-0">Detail Profil Pelanggan</h5>
            <small class="text-muted">Informasi akun dan riwayat aktivitas</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-4">
        <!-- User Identity Header Card -->
        <div class="p-3 bg-light rounded-4 border mb-4 text-center">
            <div class="user-avatar-circle mx-auto mb-2" style="width: 52px; height: 52px; font-size: 1.25rem;" id="drawerUserAvatar">
                A
            </div>
            <h5 class="fw-bold text-dark mb-1" id="drawerUserName">-</h5>
            <div class="text-muted small mb-2" id="drawerUserEmail">-</div>
            <span class="badge rounded-pill px-3 py-1 text-xs" id="drawerUserStatusBadge">Status</span>
        </div>

        <!-- Section: Data Akun -->
        <div class="mb-4">
            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <i data-lucide="user-check" style="width: 16px; height: 16px;" class="text-primary"></i>
                <span>Data Pelanggan</span>
            </h6>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Nomor HP Tersimpan</span>
                <span class="fw-bold font-monospace text-primary" id="drawerUserPhone">-</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">Tanggal Pendaftaran</span>
                <span class="fw-semibold text-dark small" id="drawerUserCreatedAt">-</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted small">Total Transaksi</span>
                <span class="badge bg-primary text-white rounded-pill px-3" id="drawerUserTrxCount">0 Transaksi</span>
            </div>
        </div>

        <!-- Section: Riwayat Transaksi Terbaru Pengguna -->
        <div class="mb-4">
            <h6 class="fw-bold text-dark mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <i data-lucide="receipt" style="width: 16px; height: 16px;" class="text-primary"></i>
                <span>Riwayat Transaksi Terakhir</span>
            </h6>
            <div id="drawerUserTrxList" class="small">
                <div class="text-center py-3 text-muted">
                    Memuat riwayat transaksi...
                </div>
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
    function openUserDrawer(data) {
        document.getElementById('drawerUserName').textContent = data.name;
        document.getElementById('drawerUserEmail').textContent = data.email;
        document.getElementById('drawerUserPhone').textContent = data.phone;
        document.getElementById('drawerUserCreatedAt').textContent = data.created_at;
        document.getElementById('drawerUserTrxCount').textContent = data.transactions_count + ' Transaksi';
        document.getElementById('drawerUserAvatar').textContent = data.initial;

        const badge = document.getElementById('drawerUserStatusBadge');
        if (data.status === 'active') {
            badge.className = 'badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 text-xs fw-bold';
            badge.textContent = 'Akun Aktif';
        } else {
            badge.className = 'badge bg-secondary-subtle text-secondary border rounded-pill px-3 py-1 text-xs';
            badge.textContent = 'Akun Nonaktif';
        }

        // Fetch user transaction history dynamically
        const trxListContainer = document.getElementById('drawerUserTrxList');
        trxListContainer.innerHTML = '<div class="text-center py-3 text-muted">Memuat riwayat transaksi...</div>';

        fetch(`/admin/users/${data.id}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(resData => {
            if (resData.success && resData.user && resData.user.transactions) {
                const trxs = resData.user.transactions;
                if (trxs.length === 0) {
                    trxListContainer.innerHTML = '<div class="text-center py-3 text-muted small">Belum ada riwayat pesanan.</div>';
                    return;
                }

                let html = '<div class="list-group list-group-flush">';
                trxs.slice(0, 5).forEach(t => {
                    const detail = t.details && t.details.length > 0 ? t.details[0] : null;
                    const prodName = detail ? detail.product_name : 'Produk';
                    const isSuccess = t.transaction_status === 'success';
                    const badgeClass = isSuccess ? 'bg-success text-white' : 'bg-warning text-dark';
                    const statusText = isSuccess ? 'Berhasil' : (t.payment_status === 'paid' ? 'Dibayar' : 'Pending');

                    html += `
                        <div class="list-group-item px-0 py-2 border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold text-dark font-monospace text-xs">${t.transaction_code}</div>
                                <div class="text-muted text-xs">${prodName}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-extrabold text-primary text-xs">Rp ${Number(t.total_price).toLocaleString('id-ID')}</div>
                                <span class="badge ${badgeClass} text-xs py-0 px-2 rounded-pill">${statusText}</span>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                trxListContainer.innerHTML = html;
            } else {
                trxListContainer.innerHTML = '<div class="text-center py-3 text-muted small">Tidak ada data transaksi.</div>';
            }
        })
        .catch(() => {
            trxListContainer.innerHTML = '<div class="text-center py-3 text-muted small">Gagal memuat transaksi.</div>';
        });

        const drawer = new bootstrap.Offcanvas(document.getElementById('drawerUserDetail'));
        drawer.show();
    }
</script>
@endsection
