@extends('layouts.admin')

@section('title', 'Katalog & Manajemen Produk')
@section('page_title', 'Katalog & Manajemen Produk')
@section('page_description', 'Kelola produk pulsa dan paket internet, harga jual, dan status ketersediaan di katalog pelanggan.')

@section('content')
<!-- Header Toolbar: Title & Add Button -->
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h4 class="fw-extrabold text-dark mb-1">Daftar Produk Telekomunikasi</h4>
        <p class="text-muted small mb-0">Kelola ketersediaan pulsa reguler dan paket data kuota untuk semua operator.</p>
    </div>
    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCreateProduct">
        <i data-lucide="plus-circle" style="width: 17px; height: 17px;"></i>
        <span>Tambah Produk</span>
    </button>
</div>

<!-- Main Card -->
<div class="card card-admin">
    <!-- Tab Filter & Search Bar Header -->
    <div class="p-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
        <!-- 3 Tabs: Semua, Pulsa, Paket Data -->
        <ul class="nav nav-pills gap-1">
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3 py-1 fw-semibold small {{ (!request('tab') || request('tab') === 'all') ? 'active bg-primary text-white' : 'text-secondary bg-light' }}" 
                   href="{{ route('admin.products.index', ['tab' => 'all'] + request()->except('tab', 'page')) }}">
                    Semua <span class="badge {{ (!request('tab') || request('tab') === 'all') ? 'bg-white text-primary' : 'bg-secondary bg-opacity-25 text-dark' }} rounded-pill ms-1">{{ $countAll }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3 py-1 fw-semibold small {{ request('tab') === 'pulsa' ? 'active bg-primary text-white' : 'text-secondary bg-light' }}" 
                   href="{{ route('admin.products.index', ['tab' => 'pulsa'] + request()->except('tab', 'page')) }}">
                    Pulsa <span class="badge {{ request('tab') === 'pulsa' ? 'bg-white text-primary' : 'bg-secondary bg-opacity-25 text-dark' }} rounded-pill ms-1">{{ $countPulsa }}</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link rounded-pill px-3 py-1 fw-semibold small {{ request('tab') === 'data' ? 'active bg-primary text-white' : 'text-secondary bg-light' }}" 
                   href="{{ route('admin.products.index', ['tab' => 'data'] + request()->except('tab', 'page')) }}">
                    Paket Data <span class="badge {{ request('tab') === 'data' ? 'bg-white text-primary' : 'bg-secondary bg-opacity-25 text-dark' }} rounded-pill ms-1">{{ $countData }}</span>
                </a>
            </li>
        </ul>

        <!-- Filter & Search Controls -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap">
            <input type="hidden" name="tab" value="{{ request('tab', 'all') }}">

            <!-- Operator Filter -->
            <select name="operator_id" class="form-select form-select-sm rounded-pill" style="min-width: 140px;" onchange="this.form.submit()">
                <option value="">Semua Provider</option>
                @foreach($operators as $op)
                    <option value="{{ $op->id }}" {{ request('operator_id') == $op->id ? 'selected' : '' }}>{{ $op->operator_name }}</option>
                @endforeach
            </select>

            <!-- Status Filter -->
            <select name="status" class="form-select form-select-sm rounded-pill" style="min-width: 120px;" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <!-- Search Input -->
            <div class="input-group input-group-sm" style="width: 200px;">
                <span class="input-group-text bg-light border-end-0 text-muted"><i data-lucide="search" style="width: 14px; height: 14px;"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari produk..." value="{{ request('search') }}">
            </div>

            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 fw-semibold">Cari</button>
            @if(request()->anyFilled(['search', 'operator_id', 'status']))
                <a href="{{ route('admin.products.index', ['tab' => request('tab', 'all')]) }}" class="btn btn-sm btn-light border rounded-pill px-2" title="Reset filter">
                    <i data-lucide="x" style="width: 14px; height: 14px;"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- Product Table -->
    <div class="table-responsive">
        <table class="table table-admin align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Nama Produk</th>
                    <th>Jenis</th>
                    <th>Kategori</th>
                    <th>Nominal / Kuota</th>
                    <th>Masa Berlaku</th>
                    <th>Harga Jual</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $prod)
                    @php
                        $isPulsa = strtolower($prod->category?->category_name ?? '') === 'pulsa';
                        $subCategory = 'Reguler';
                        if (!$isPulsa) {
                            $subCategory = ($prod->validity_days && $prod->validity_days <= 14) ? 'Harian' : 'Bulanan';
                        }
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-light text-secondary border fw-bold text-xs">{{ $prod->operator?->operator_name ?? '-' }}</span>
                                <div class="fw-bold text-dark">{{ $prod->product_name }}</div>
                            </div>
                            <small class="text-muted text-truncate d-block" style="max-width: 250px;">{{ $prod->description ?? '-' }}</small>
                        </td>
                        <td>
                            @if($isPulsa)
                                <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill">Pulsa</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">Paket Internet</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border rounded-pill text-xs">
                                {{ $subCategory }}
                            </span>
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $prod->quota ?? '-' }}</span>
                        </td>
                        <td>
                            <small class="text-muted d-flex align-items-center gap-1">
                                <i data-lucide="clock" style="width: 12px; height: 12px;"></i>
                                {{ $prod->validity_period ?? '-' }}
                            </small>
                        </td>
                        <td>
                            <span class="fw-extrabold text-primary">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                            @if($prod->cost_price)
                                <small class="text-muted d-block text-xs">Modal: Rp {{ number_format($prod->cost_price, 0, ',', '.') }}</small>
                            @endif
                        </td>
                        <td>
                            @if($prod->status === 'active')
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 text-xs fw-bold">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border rounded-pill px-2 py-1 text-xs">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group btn-group-sm">
                                <!-- Toggle Status Button -->
                                <form action="{{ route('admin.products.toggle-status', $prod->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-secondary btn-sm" title="{{ $prod->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i data-lucide="{{ $prod->status === 'active' ? 'eye-off' : 'eye' }}" style="width: 14px; height: 14px;"></i>
                                    </button>
                                </form>

                                <!-- Edit Product Modal Trigger -->
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="openEditModal({{ json_encode($prod) }})" title="Edit Produk">
                                    <i data-lucide="pencil" style="width: 14px; height: 14px;"></i>
                                </button>

                                <!-- Delete Product Button -->
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="confirmDeleteProduct({{ $prod->id }}, '{{ addslashes($prod->product_name) }}')" title="Hapus Produk">
                                    <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i data-lucide="alert-circle" style="width: 32px; height: 32px;" class="mb-2 d-inline-block text-muted"></i>
                            <p class="mb-0 small">Tidak ada produk ditemukan sesuai filter yang dipilih.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($products->hasPages())
        <div class="so-pagination-wrapper">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <span class="text-muted small">
                    Menampilkan <strong>{{ $products->firstItem() ?? 0 }}</strong> sampai <strong>{{ $products->lastItem() ?? 0 }}</strong> dari <strong>{{ $products->total() }}</strong> produk
                </span>
                <div class="so-pagination-controls">
                    {{ $products->links('vendor.pagination.bootstrap-5') }}
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal Tambah Produk Baru -->
<div class="modal fade" id="modalCreateProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">
            <form action="{{ route('admin.products.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom pb-3">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Tambah Produk Baru</h5>
                        <small class="text-muted">Masukkan rincian informasi produk pulsa atau paket data.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Jenis Produk <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select rounded-3" id="createCategoryId" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Provider <span class="text-danger">*</span></label>
                            <select name="operator_id" class="form-select rounded-3" required>
                                @foreach($operators as $op)
                                    <option value="{{ $op->id }}">{{ $op->operator_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="product_name" class="form-control rounded-3" placeholder="Contoh: Telkomsel InternetMAX 25 GB" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Nominal / Kuota <span class="text-danger">*</span></label>
                            <input type="text" name="quota" class="form-control rounded-3" placeholder="Contoh: 25 GB atau 50.000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Masa Berlaku <span class="text-danger">*</span></label>
                            <input type="text" name="validity_period" class="form-control rounded-3" placeholder="Contoh: 30 Hari" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Hari Aktif (Angka)</label>
                            <input type="number" name="validity_days" class="form-control rounded-3" placeholder="Contoh: 30" min="1">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control rounded-3" placeholder="65000" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Harga Modal (Rp)</label>
                            <input type="number" name="cost_price" class="form-control rounded-3" placeholder="62000" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Status Ketersediaan <span class="text-danger">*</span></label>
                            <select name="status" class="form-select rounded-3" required>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Deskripsi Produk</label>
                            <textarea name="description" class="form-control rounded-3" rows="2" placeholder="Keterangan rincian kuota, FUP, atau masa aktif paket..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Produk -->
<div class="modal fade" id="modalEditProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow">
            <form id="formEditProduct" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom pb-3">
                    <div>
                        <h5 class="modal-title fw-bold text-dark mb-0">Edit Produk</h5>
                        <small class="text-muted">Perbarui harga, masa aktif, atau status produk.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Jenis Produk <span class="text-danger">*</span></label>
                            <select name="category_id" id="editCategoryId" class="form-select rounded-3" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold text-secondary">Provider <span class="text-danger">*</span></label>
                            <select name="operator_id" id="editOperatorId" class="form-select rounded-3" required>
                                @foreach($operators as $op)
                                    <option value="{{ $op->id }}">{{ $op->operator_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="product_name" id="editProductName" class="form-control rounded-3" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Nominal / Kuota <span class="text-danger">*</span></label>
                            <input type="text" name="quota" id="editQuota" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Masa Berlaku <span class="text-danger">*</span></label>
                            <input type="text" name="validity_period" id="editValidityPeriod" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Hari Aktif (Angka)</label>
                            <input type="number" name="validity_days" id="editValidityDays" class="form-control rounded-3" min="1">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="editPrice" class="form-control rounded-3" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Harga Modal (Rp)</label>
                            <input type="number" name="cost_price" id="editCostPrice" class="form-control rounded-3" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-secondary">Status Ketersediaan <span class="text-danger">*</span></label>
                            <select name="status" id="editStatus" class="form-select rounded-3" required>
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold text-secondary">Deskripsi Produk</label>
                            <textarea name="description" id="editDescription" class="form-control rounded-3" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Perbarui Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Produk -->
<div class="modal fade" id="modalDeleteProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 rounded-4 shadow">
            <form id="formDeleteProduct" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px;">
                        <i data-lucide="trash-2" style="width: 24px; height: 24px;"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Hapus Produk?</h6>
                    <p class="text-muted small mb-0" id="deleteProductName">-</p>
                    <div class="text-xs text-danger mt-2">Tindakan ini tidak dapat dibatalkan.</div>
                </div>
                <div class="modal-footer border-0 p-3 pt-0 d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-3 btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-3 btn-sm fw-semibold">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditModal(prod) {
        document.getElementById('formEditProduct').action = `/admin/products/${prod.id}`;
        document.getElementById('editCategoryId').value = prod.category_id;
        document.getElementById('editOperatorId').value = prod.operator_id;
        document.getElementById('editProductName').value = prod.product_name;
        document.getElementById('editQuota').value = prod.quota || '';
        document.getElementById('editValidityPeriod').value = prod.validity_period || '';
        document.getElementById('editValidityDays').value = prod.validity_days || '';
        document.getElementById('editPrice').value = prod.price;
        document.getElementById('editCostPrice').value = prod.cost_price || '';
        document.getElementById('editStatus').value = prod.status;
        document.getElementById('editDescription').value = prod.description || '';

        const modal = new bootstrap.Modal(document.getElementById('modalEditProduct'));
        modal.show();
    }

    function confirmDeleteProduct(id, name) {
        document.getElementById('formDeleteProduct').action = `/admin/products/${id}`;
        document.getElementById('deleteProductName').textContent = name;
        const modal = new bootstrap.Modal(document.getElementById('modalDeleteProduct'));
        modal.show();
    }
</script>
@endsection
