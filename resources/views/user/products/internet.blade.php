@extends('layouts.app')

@section('title', 'Beli Paket Internet & Data')

@section('content')
<div class="container py-4">

    <!-- Top Navigation / Breadcrumb -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Paket Internet</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="fw-extrabold text-dark mb-1">Paket Data & Kuota Internet</h3>
                <p class="text-muted small mb-0">Pilihan paket internet harian, bulanan, dan unlimited dengan kecepatan maksimal.</p>
            </div>
            <!-- Category Switcher Pill -->
            <div class="bg-white border rounded-pill p-1 shadow-sm d-inline-flex gap-1">
                <a href="{{ route('user.pulsa') }}" class="btn btn-light btn-sm rounded-pill px-4 fw-semibold text-secondary">
                    <i data-lucide="smartphone" style="width: 15px; height: 15px;" class="me-1"></i> Pulsa
                </a>
                <a href="{{ route('user.internet') }}" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">
                    <i data-lucide="wifi" style="width: 15px; height: 15px;" class="me-1"></i> Paket Internet
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Form & Product Selection -->
        <div class="col-lg-8">
            <!-- Step 1: Destination Phone Number -->
            <div class="card card-so p-4 mb-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 0.85rem;">1</span>
                    <h5 class="fw-bold text-dark mb-0">Masukkan Nomor HP Tujuan</h5>
                </div>

                <div class="mb-3 position-relative">
                    <label class="form-label small fw-semibold text-secondary">Nomor Handphone (08...)</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i data-lucide="phone" style="width: 20px; height: 20px;"></i>
                        </span>
                        <input type="tel" id="destinationPhone" class="form-control border-start-0 ps-0" placeholder="081234567890" value="{{ Auth::user()->phone }}" required>
                        <span class="input-group-text bg-light border-start-0 fw-bold" id="detectedOperatorBadge" style="display: none;">
                            <span id="detectedOperatorName" class="badge bg-primary px-3 py-1 text-white">Telkomsel</span>
                        </span>
                    </div>
                    <div class="form-text small text-muted">Operator otomatis terdeteksi dari awalan 4 digit nomor Anda.</div>
                </div>

                <!-- Provider Selector Grid (8 Providers) -->
                <div>
                    <label class="form-label small fw-semibold text-secondary mb-2">Pilih Provider</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($operators as $op)
                            <a href="{{ route('user.internet', ['operator_id' => $op->id]) }}" 
                               class="btn {{ $selectedOperatorId == $op->id ? 'btn-so-primary' : 'btn-outline-secondary' }} rounded-pill px-3 py-2 btn-sm fw-semibold operator-pill">
                                {{ $op->operator_name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Step 2: Choose Internet Package -->
            <div class="card card-so p-4 mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 0.85rem;">2</span>
                        <h5 class="fw-bold text-dark mb-0">Pilih Paket Kuota</h5>
                    </div>

                    <!-- Search Filter -->
                    <div class="input-group input-group-sm" style="max-width: 240px;">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i data-lucide="search" style="width: 14px; height: 14px;"></i></span>
                        <input type="text" id="searchPackage" class="form-control border-start-0 ps-0" placeholder="Cari kuota atau nama...">
                    </div>
                </div>

                <!-- Package Duration Filter Tabs -->
                <div class="d-flex flex-wrap gap-2 mb-4 pb-2 border-bottom">
                    <button type="button" class="btn btn-sm btn-primary rounded-pill px-4 filter-validity active fw-semibold" data-filter="all">Semua</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-4 filter-validity text-secondary fw-semibold" data-filter="harian">Harian</button>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-4 filter-validity text-secondary fw-semibold" data-filter="bulanan">Bulanan</button>
                </div>

                <div class="row g-3" id="packageListContainer">
                    @forelse($products as $prod)
                        @php
                            $days = $prod->validity_days;
                            if (!$days && preg_match('/(\d+)\s*Hari/i', $prod->validity_period ?? '', $m)) {
                                $days = (int) $m[1];
                            }
                            $isHarian = ($days && $days <= 14);
                            $isBulanan = ($days && in_array($days, [28, 30]));
                            $catType = $isHarian ? 'harian' : ($isBulanan ? 'bulanan' : 'other');

                            $opName = $prod->operator?->operator_name ?? '';
                            $providerLogos = [
                                'Telkomsel' => ['cls' => 'provider-telkomsel', 'short' => 'TSEL'],
                                'IM3 Indosat' => ['cls' => 'provider-im3', 'short' => 'IM3'],
                                'XL' => ['cls' => 'provider-xl', 'short' => 'XL'],
                                'AXIS' => ['cls' => 'provider-axis', 'short' => 'AXIS'],
                                'Tri' => ['cls' => 'provider-tri', 'short' => '3'],
                                'Smartfren' => ['cls' => 'provider-smartfren', 'short' => 'SMART'],
                                'by.U' => ['cls' => 'provider-byu', 'short' => 'by.U'],
                            ];
                            $pLogo = $providerLogos[$opName] ?? ['cls' => 'bg-primary text-white', 'short' => substr($opName, 0, 3)];
                        @endphp
                        <div class="col-12 col-md-6 package-item" 
                             data-name="{{ strtolower($prod->product_name) }}" 
                             data-quota="{{ strtolower($prod->quota ?? '') }}" 
                             data-days="{{ $days ?? 0 }}"
                             data-type="{{ $catType }}">
                            <div class="card card-so card-so-interactive h-100 p-3 product-card border-2 d-flex flex-column justify-content-between shadow-sm" 
                                 onclick="selectProduct({{ $prod->id }}, '{{ addslashes($prod->product_name) }}', {{ $prod->price }}, '{{ $prod->validity_period }}', '{{ $prod->quota }}')">
                                <div>
                                    <!-- Header Card: Provider Badge, GB Quota & Validity -->
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="provider-logo-badge {{ $pLogo['cls'] }}" style="width: 28px; height: 28px; font-size: 0.7rem; border-radius: 8px;">
                                                {{ $pLogo['short'] }}
                                            </div>
                                            <span class="fw-bold text-dark text-xs">{{ $opName }}</span>
                                        </div>
                                        <span class="badge {{ $isHarian ? 'bg-info bg-opacity-10 text-info border border-info border-opacity-25' : 'bg-primary-subtle text-primary border border-primary-subtle' }} px-2 py-1 rounded-pill small">
                                            <i data-lucide="clock" style="width: 11px; height: 11px;" class="me-1"></i>{{ $prod->validity_period }}
                                        </span>
                                    </div>

                                    <!-- Product Identity: Quota Big Highlight & Name -->
                                    <div class="d-flex align-items-baseline gap-2 mb-1">
                                        <h4 class="fw-extrabold text-primary mb-0" style="letter-spacing: -0.5px;">{{ $prod->quota }}</h4>
                                        <span class="text-xs text-muted fw-semibold">Internet Utama</span>
                                    </div>

                                    <h6 class="fw-bold text-dark mb-1">{{ $prod->product_name }}</h6>
                                    <p class="text-muted small mb-3" style="font-size: 0.8rem; line-height: 1.4;">{{ $prod->description }}</p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <div>
                                        <span class="text-xs text-muted d-block">Harga</span>
                                        <span class="fw-extrabold text-primary fs-5">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold select-btn">
                                        Pilih Paket
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">
                            <i data-lucide="alert-circle" style="width: 40px; height: 40px;" class="d-block mx-auto mb-2 text-muted"></i>
                            Paket internet belum tersedia untuk provider ini.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Checkout Summary Card (Sticky) -->
        <div class="col-lg-4">
            <div class="card card-so p-4 sticky-top shadow-sm" style="top: 90px;">
                <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                    <h5 class="fw-bold text-dark mb-0">Ringkasan Pesanan</h5>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill small">QRIS Instan</span>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Nomor Tujuan:</span>
                        <span class="fw-semibold text-dark small" id="summaryPhone">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Paket Data:</span>
                        <span class="fw-semibold text-dark small text-truncate ms-2" id="summaryProduct" style="max-width: 180px;">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Total Kuota:</span>
                        <span class="fw-bold text-primary small" id="summaryQuota">-</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Masa Aktif:</span>
                        <span class="fw-semibold text-dark small" id="summaryValidity">-</span>
                    </div>
                </div>

                <!-- Promo Code Box -->
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Kode Promo (Opsional)</label>
                    <div class="input-group">
                        <input type="text" id="promoInput" class="form-control text-uppercase font-monospace" placeholder="SERVERONE10">
                        <button class="btn btn-outline-primary fw-semibold" type="button" id="btnApplyPromo" onclick="applyPromo()">Gunakan</button>
                    </div>
                    <div id="promoFeedback" class="small mt-1"></div>
                </div>

                <!-- Price Breakdown -->
                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Harga Paket</span>
                        <span class="fw-semibold text-dark" id="summaryOriginalPrice">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 text-success" id="discountRow" style="display: none !important;">
                        <span class="small">Potongan Promo</span>
                        <span class="fw-semibold" id="summaryDiscount">- Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Biaya Transaksi QRIS</span>
                        <span class="text-success fw-bold small">GRATIS</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold text-dark">Total Pembayaran</span>
                    <span class="fw-extrabold text-primary fs-4" id="summaryFinalPrice">Rp 0</span>
                </div>

                <!-- Form submission -->
                <form action="{{ route('user.checkout.store') }}" method="POST" id="checkoutForm">
                    @csrf
                    <input type="hidden" name="product_id" id="formProductId">
                    <input type="hidden" name="phone_number" id="formPhoneNumber">
                    <input type="hidden" name="promo_code" id="formPromoCode">

                    <button type="button" class="btn btn-so-primary w-100 py-3 d-flex align-items-center justify-content-center gap-2" id="btnCheckout" disabled onclick="openConfirmationModal()">
                        <i data-lucide="qr-code" style="width: 18px; height: 18px;"></i> Lanjut ke Pembayaran QRIS
                    </button>
                </form>

                <div class="mt-3 text-center">
                    <small class="text-muted d-flex align-items-center justify-content-center gap-1">
                        <i data-lucide="shield-check" style="width: 14px; height: 14px;" class="text-success"></i> Transaksi Aman & Terenkripsi
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Pembelian -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom pb-3">
                <h5 class="modal-title fw-bold text-dark">Konfirmasi Pembelian Paket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="text-muted small mb-3">Pastikan nomor handphone tujuan sudah sesuai sebelum melanjutkan pembayaran.</p>
                <div class="bg-light p-3 rounded-3 border mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Nomor Tujuan:</span>
                        <span class="fw-bold text-dark font-monospace" id="modalPhone">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Paket Internet:</span>
                        <span class="fw-bold text-dark" id="modalProduct">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Kuota:</span>
                        <span class="fw-bold text-primary" id="modalQuota">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Masa Aktif:</span>
                        <span class="fw-bold text-dark" id="modalValidity">-</span>
                    </div>
                    <div class="d-flex justify-content-between pt-2 mt-2 border-top">
                        <span class="fw-bold text-dark">Total Tagihan:</span>
                        <span class="fw-extrabold text-primary fs-5" id="modalPrice">Rp 0</span>
                    </div>
                </div>
                <div class="text-xs text-muted">
                    <i data-lucide="info" style="width: 13px; height: 13px;" class="me-1 text-primary"></i>
                    Kode QRIS dinamis akan langsung ditampilkan setelah konfirmasi.
                </div>
            </div>
            <div class="modal-footer border-top pt-2">
                <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Kembali</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="submitCheckout()">
                    Ya, Buat QRIS Sekarang
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let selectedProd = null;
    let appliedDiscount = 0;
    let currentPromoCode = '';

    const phoneInput = document.getElementById('destinationPhone');
    const badge = document.getElementById('detectedOperatorBadge');
    const badgeName = document.getElementById('detectedOperatorName');

    phoneInput.addEventListener('input', function() {
        const phone = this.value.trim();
        document.getElementById('summaryPhone').textContent = phone || '-';
        document.getElementById('formPhoneNumber').value = phone;

        if (phone.length >= 4) {
            fetch(`{{ route('user.detect-operator') }}?phone=${encodeURIComponent(phone)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.found) {
                        badge.style.display = 'inline-flex';
                        badgeName.textContent = data.operator_name;
                    } else {
                        badge.style.display = 'none';
                    }
                })
                .catch(() => {});
        } else {
            badge.style.display = 'none';
        }
        updateCheckoutButton();
    });

    document.getElementById('summaryPhone').textContent = phoneInput.value;
    document.getElementById('formPhoneNumber').value = phoneInput.value;

    function selectProduct(id, name, price, validity, quota) {
        selectedProd = { id, name, price, validity, quota };

        document.querySelectorAll('.product-card').forEach(c => {
            c.classList.remove('border-primary', 'bg-primary-subtle');
            const btn = c.querySelector('.select-btn');
            if (btn) {
                btn.classList.remove('btn-primary', 'text-white');
                btn.classList.add('btn-outline-primary');
                btn.textContent = 'Pilih Paket';
            }
        });

        event.currentTarget.classList.add('border-primary', 'bg-primary-subtle');
        const activeBtn = event.currentTarget.querySelector('.select-btn');
        if (activeBtn) {
            activeBtn.classList.remove('btn-outline-primary');
            activeBtn.classList.add('btn-primary', 'text-white');
            activeBtn.textContent = 'Dipilih ✓';
        }

        document.getElementById('summaryProduct').textContent = name;
        document.getElementById('summaryQuota').textContent = quota || '-';
        document.getElementById('summaryValidity').textContent = validity;
        document.getElementById('summaryOriginalPrice').textContent = 'Rp ' + price.toLocaleString('id-ID');
        document.getElementById('formProductId').value = id;

        // Reset promo
        appliedDiscount = 0;
        currentPromoCode = '';
        document.getElementById('promoInput').value = '';
        document.getElementById('promoFeedback').innerHTML = '';
        document.getElementById('discountRow').style.setProperty('display', 'none', 'important');
        document.getElementById('formPromoCode').value = '';

        calculateTotal();
        updateCheckoutButton();
    }

    function calculateTotal() {
        if (!selectedProd) return;
        const finalPrice = Math.max(0, selectedProd.price - appliedDiscount);
        document.getElementById('summaryFinalPrice').textContent = 'Rp ' + finalPrice.toLocaleString('id-ID');
    }

    function applyPromo() {
        const promoCode = document.getElementById('promoInput').value.trim();
        const feedback = document.getElementById('promoFeedback');

        if (!selectedProd) {
            feedback.innerHTML = '<span class="text-danger">Pilih paket internet terlebih dahulu.</span>';
            return;
        }

        if (!promoCode) {
            feedback.innerHTML = '<span class="text-danger">Masukkan kode promo.</span>';
            return;
        }

        fetch(`{{ route('user.check-promo') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                promo_code: promoCode,
                product_id: selectedProd.id
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                appliedDiscount = data.discount;
                currentPromoCode = data.promo_code;
                document.getElementById('formPromoCode').value = currentPromoCode;
                feedback.innerHTML = `<span class="text-success fw-semibold"><i data-lucide="check-circle" style="width: 14px; height: 14px;"></i> ${data.message}</span>`;
                
                document.getElementById('discountRow').style.setProperty('display', 'flex', 'important');
                document.getElementById('summaryDiscount').textContent = '- Rp ' + data.discount.toLocaleString('id-ID');
                calculateTotal();
                if (window.lucide) lucide.createIcons();
            } else {
                feedback.innerHTML = `<span class="text-danger"><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> ${data.message}</span>`;
                if (window.lucide) lucide.createIcons();
            }
        })
        .catch(() => {
            feedback.innerHTML = '<span class="text-danger">Gagal memvalidasi kode promo.</span>';
        });
    }

    function updateCheckoutButton() {
        const btn = document.getElementById('btnCheckout');
        const phone = phoneInput.value.trim();
        if (selectedProd && phone.length >= 10) {
            btn.removeAttribute('disabled');
        } else {
            btn.setAttribute('disabled', 'true');
        }
    }

    function openConfirmationModal() {
        const phone = phoneInput.value.trim();
        if (!phone.startsWith('08') || phone.length < 10) {
            alert('Harap masukkan nomor HP Indonesia yang valid diawali 08 (minimal 10 digit).');
            return;
        }
        if (!selectedProd) {
            alert('Silakan pilih paket internet terlebih dahulu.');
            return;
        }

        document.getElementById('modalPhone').textContent = phone;
        document.getElementById('modalProduct').textContent = selectedProd.name;
        document.getElementById('modalQuota').textContent = selectedProd.quota || '-';
        document.getElementById('modalValidity').textContent = selectedProd.validity;
        document.getElementById('modalPrice').textContent = document.getElementById('summaryFinalPrice').textContent;

        const modal = new bootstrap.Modal(document.getElementById('confirmationModal'));
        modal.show();
    }

    function submitCheckout() {
        document.getElementById('btnCheckout').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyiapkan QRIS...';
        document.getElementById('btnCheckout').setAttribute('disabled', 'true');
        document.getElementById('checkoutForm').submit();
    }

    // Integrated Filter: Search & Duration (Semua, Harian, Bulanan)
    let currentValidityFilter = 'all';

    function applyPackageFilters() {
        const term = (document.getElementById('searchPackage')?.value || '').toLowerCase().trim();

        document.querySelectorAll('.package-item').forEach(item => {
            const name = item.getAttribute('data-name') || '';
            const quota = item.getAttribute('data-quota') || '';
            const type = item.getAttribute('data-type') || 'other';

            const matchesSearch = !term || name.includes(term) || quota.includes(term);
            const matchesValidity = (currentValidityFilter === 'all') || (type === currentValidityFilter);

            if (matchesSearch && matchesValidity) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }

    // Search filter input listener
    document.getElementById('searchPackage')?.addEventListener('input', applyPackageFilters);

    // Duration filter buttons (Semua, Harian [1-14 Hari], Bulanan [28 / 30 Hari])
    document.querySelectorAll('.filter-validity').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-validity').forEach(b => {
                b.classList.remove('btn-primary', 'active');
                b.classList.add('btn-light', 'text-secondary', 'border');
            });
            this.classList.add('btn-primary', 'active');
            this.classList.remove('btn-light', 'text-secondary', 'border');

            currentValidityFilter = this.getAttribute('data-filter') || 'all';
            applyPackageFilters();
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
@endsection