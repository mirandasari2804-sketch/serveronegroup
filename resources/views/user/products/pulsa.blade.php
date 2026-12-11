@extends('layouts.app')

@section('title', 'Beli Pulsa Reguler')

@section('content')
<div class="container py-4">

    <!-- Top Navigation / Breadcrumb -->
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Beli Pulsa</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="fw-extrabold text-dark mb-1">Pengisian Pulsa Reguler</h3>
                <p class="text-muted small mb-0">Isi ulang pulsa prabayar semua operator dengan harga kompetitif dan aktivasi otomatis.</p>
            </div>
            <!-- Category Switcher Pill -->
            <div class="bg-white border rounded-pill p-1 shadow-sm d-inline-flex gap-1">
                <a href="{{ route('user.pulsa') }}" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">
                    <i data-lucide="smartphone" style="width: 15px; height: 15px;" class="me-1"></i> Pulsa
                </a>
                <a href="{{ route('user.internet') }}" class="btn btn-light btn-sm rounded-pill px-4 fw-semibold text-secondary">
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
                    <label class="form-label small fw-semibold text-secondary mb-2">Pilih Operator</label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($operators as $op)
                            <a href="{{ route('user.pulsa', ['operator_id' => $op->id]) }}" 
                               class="btn {{ $selectedOperatorId == $op->id ? 'btn-so-primary' : 'btn-outline-secondary' }} rounded-pill px-3 py-2 btn-sm fw-semibold operator-pill">
                                {{ $op->operator_name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Step 2: Choose Pulsa Nominal -->
            <div class="card card-so p-4 mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width: 26px; height: 26px; font-size: 0.85rem;">2</span>
                        <h5 class="fw-bold text-dark mb-0">Pilih Nominal Pulsa</h5>
                    </div>

                    <!-- Search within products -->
                    <div class="input-group input-group-sm" style="max-width: 220px;">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i data-lucide="search" style="width: 14px; height: 14px;"></i></span>
                        <input type="text" id="searchNominal" class="form-control border-start-0 ps-0" placeholder="Cari nominal...">
                    </div>
                </div>

                <div class="row g-3" id="productListContainer">
                    @php
                        $providerLogos = [
                            'Telkomsel' => ['cls' => 'provider-telkomsel', 'short' => 'TSEL'],
                            'IM3 Indosat' => ['cls' => 'provider-im3', 'short' => 'IM3'],
                            'XL' => ['cls' => 'provider-xl', 'short' => 'XL'],
                            'AXIS' => ['cls' => 'provider-axis', 'short' => 'AXIS'],
                            'Tri' => ['cls' => 'provider-tri', 'short' => '3'],
                            'Smartfren' => ['cls' => 'provider-smartfren', 'short' => 'SMART'],
                            'by.U' => ['cls' => 'provider-byu', 'short' => 'by.U'],
                        ];
                    @endphp
                    @forelse($products as $prod)
                        @php
                            $opName = $prod->operator?->operator_name ?? '';
                            $pLogo = $providerLogos[$opName] ?? ['cls' => 'bg-primary text-white', 'short' => substr($opName, 0, 3)];
                        @endphp
                        <div class="col-6 col-md-6 col-lg-4 product-item" data-name="{{ strtolower($prod->product_name) }}">
                            <div class="card card-so card-so-interactive h-100 p-3 product-card border-2 d-flex flex-column justify-content-between rounded-3" 
                                 onclick="selectProduct({{ $prod->id }}, '{{ addslashes($prod->product_name) }}', {{ $prod->price }}, '{{ $prod->validity_period }}', '{{ addslashes($opName) }}', this)">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                                        <div class="d-flex align-items-center gap-1">
                                            <div class="provider-logo-badge {{ $pLogo['cls'] }}" style="width: 22px; height: 22px; font-size: 0.6rem; border-radius: 6px;">
                                                {{ $pLogo['short'] }}
                                            </div>
                                            <span class="fw-bold text-dark text-xs">{{ $opName }}</span>
                                        </div>
                                        <span class="badge bg-light text-secondary border small" style="font-size: 0.7rem;">
                                            <i data-lucide="clock" style="width: 10px; height: 10px;" class="me-1"></i>{{ $prod->validity_period }}
                                        </span>
                                    </div>

                                    <div class="my-2">
                                        <div class="fw-extrabold text-dark fs-5 mb-0">
                                            Rp {{ number_format((float) str_replace('.', '', $prod->quota ?? 0), 0, ',', '.') }}
                                        </div>
                                        <div class="text-muted text-xs">{{ $prod->product_name }}</div>
                                    </div>
                                </div>
                                <div class="mt-2 pt-2 border-top d-flex align-items-center justify-content-between">
                                    <div>
                                        <span class="text-xs text-muted d-block" style="font-size: 0.72rem;">Harga Jual</span>
                                        <span class="fw-extrabold text-primary fs-6">Rp {{ number_format($prod->price, 0, ',', '.') }}</span>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 btn-select-nominal fw-semibold" style="font-size: 0.75rem;">
                                        Pilih
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5 text-muted">
                            <i data-lucide="alert-circle" style="width: 32px; height: 32px;" class="mb-2 d-inline-block"></i>
                            <p class="small mb-0">Produk pulsa belum tersedia untuk operator yang dipilih.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Checkout Summary Card (Sticky) -->
        <div class="col-lg-4">
            <div class="card card-so p-4 sticky-top shadow-sm" style="top: 90px;">
                <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">Ringkasan Pembelian</h5>

                <div class="mb-3 pb-2 border-bottom">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Provider:</span>
                        <span class="fw-bold text-dark small" id="summaryProvider">{{ $selectedOperator->operator_name ?? '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Nomor HP Tujuan:</span>
                        <span class="fw-bold text-dark small font-monospace" id="summaryPhone">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Nominal Pulsa:</span>
                        <span class="fw-bold text-dark small text-truncate ms-2" id="summaryProduct">-</span>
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
                        <input type="text" id="promoInput" class="form-control text-uppercase font-monospace" placeholder="HEMAT5K">
                        <button class="btn btn-outline-primary fw-semibold" type="button" id="btnApplyPromo" onclick="applyPromo()">Gunakan</button>
                    </div>
                    <div id="promoFeedback" class="small mt-1"></div>
                </div>

                <!-- Price Breakdown -->
                <div class="mb-3 pb-3 border-bottom">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Harga Jual</span>
                        <span class="fw-semibold text-dark" id="summaryOriginalPrice">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 text-success" id="discountRow" style="display: none !important;">
                        <span class="small">Diskon Promo</span>
                        <span class="fw-semibold" id="summaryDiscount">- Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted small">Biaya Layanan</span>
                        <span class="text-success fw-bold small">GRATIS</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fw-bold text-dark">Total Pembayaran</span>
                    <span class="fw-extrabold text-primary fs-4" id="summaryFinalPrice">Rp 0</span>
                </div>

                <!-- Submit Button -->
                <button type="button" class="btn btn-so-primary w-100 py-3 shadow" id="btnCheckout" disabled onclick="openConfirmationModal()">
                    <i data-lucide="qr-code" style="width: 18px; height: 18px;"></i> Lanjut ke Pembayaran QRIS
                </button>

                <div class="mt-3 text-center">
                    <small class="text-muted d-flex align-items-center justify-content-center gap-1">
                        <i data-lucide="shield-check" style="width: 14px; height: 14px;" class="text-success"></i> Transaksi Aman & Terenkripsi
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Confirmation Before Checkout -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Konfirmasi Pembelian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <p class="text-muted small mb-3">Mohon periksa kembali nomor tujuan Anda sebelum melanjutkan ke pembayaran QRIS.</p>

                <div class="p-3 bg-light rounded-3 border mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Provider:</span>
                        <span class="fw-bold text-dark" id="modalConfirmProvider">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Nomor HP Tujuan:</span>
                        <span class="fw-bold font-monospace text-primary fs-6" id="modalConfirmPhone">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Nominal Pulsa:</span>
                        <span class="fw-bold text-dark" id="modalConfirmProduct">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Harga Jual:</span>
                        <span class="fw-semibold text-dark" id="modalConfirmOriginalPrice">-</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Biaya Layanan:</span>
                        <span class="text-success fw-bold small">GRATIS</span>
                    </div>
                    <div class="d-flex justify-content-between pt-2 border-top">
                        <span class="fw-bold text-dark small">Total Pembayaran:</span>
                        <span class="fw-extrabold text-primary fs-6" id="modalConfirmPrice">-</span>
                    </div>
                </div>

                <div class="alert alert-info py-2 px-3 small rounded-3 mb-0 d-flex align-items-center gap-2">
                    <i data-lucide="info" style="width: 16px; height: 16px;" class="text-primary flex-shrink-0"></i>
                    <div>Setelah konfirmasi, QRIS dinamis akan diterbitkan untuk segera dibayar.</div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Periksa Kembali</button>
                <form action="{{ route('user.checkout.store') }}" method="POST" id="checkoutForm">
                    @csrf
                    <input type="hidden" name="product_id" id="formProductId">
                    <input type="hidden" name="phone_number" id="formPhoneNumber">
                    <input type="hidden" name="promo_code" id="formPromoCode">
                    <button type="submit" class="btn btn-so-primary rounded-pill px-4" id="btnRealSubmit">
                        Ya, Bayar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
    .product-card {
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        border: 2px solid #E2E8F0;
        background: #FFFFFF;
    }
    .product-card:hover {
        transform: translateY(-2px);
        border-color: #FFA4B1;
        box-shadow: 0 8px 20px -4px rgba(217, 4, 41, 0.15);
    }
    .product-card.is-selected {
        border-color: #D90429 !important;
        background-color: #FFF0F2 !important;
        box-shadow: 0 4px 16px rgba(217, 4, 41, 0.18) !important;
    }
</style>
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

    function selectProduct(id, name, price, validity, operatorName, cardEl) {
        selectedProd = { id, name, price, validity, operatorName };

        // Reset all cards
        document.querySelectorAll('.product-card').forEach(c => {
            c.classList.remove('is-selected', 'border-primary', 'bg-primary-subtle');
            const btn = c.querySelector('.btn-select-nominal');
            if (btn) {
                btn.className = 'btn btn-sm btn-outline-primary rounded-pill px-3 py-1 btn-select-nominal fw-semibold';
                btn.textContent = 'Pilih';
            }
        });

        // Set selected card
        if (cardEl) {
            cardEl.classList.add('is-selected', 'border-primary', 'bg-primary-subtle');
            const btn = cardEl.querySelector('.btn-select-nominal');
            if (btn) {
                btn.className = 'btn btn-sm btn-primary rounded-pill px-3 py-1 btn-select-nominal fw-bold text-white';
                btn.innerHTML = '<i data-lucide="check" style="width: 12px; height: 12px;" class="me-1"></i>Dipilih';
                if (typeof lucide !== 'undefined') lucide.createIcons();
            }
        }

        document.getElementById('summaryProvider').textContent = operatorName || '-';
        document.getElementById('summaryProduct').textContent = name;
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
            feedback.innerHTML = '<span class="text-danger small">Pilih nominal pulsa terlebih dahulu.</span>';
            return;
        }

        if (!promoCode) {
            feedback.innerHTML = '<span class="text-danger small">Masukkan kode promo.</span>';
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
                feedback.innerHTML = `<span class="text-success small fw-semibold"><i data-lucide="check" style="width: 14px; height: 14px;"></i> ${data.message}</span>`;
                
                document.getElementById('discountRow').style.setProperty('display', 'flex', 'important');
                document.getElementById('summaryDiscount').textContent = '- Rp ' + data.discount.toLocaleString('id-ID');
                calculateTotal();
                if (typeof lucide !== 'undefined') lucide.createIcons();
            } else {
                feedback.innerHTML = `<span class="text-danger small">${data.message}</span>`;
            }
        })
        .catch(() => {
            feedback.innerHTML = '<span class="text-danger small">Gagal memvalidasi kode promo.</span>';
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

    // Search filter within product cards
    document.getElementById('searchNominal')?.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll('.product-item').forEach(item => {
            const name = item.getAttribute('data-name');
            item.style.display = name.includes(q) ? 'block' : 'none';
        });
    });

    function openConfirmationModal() {
        const phone = phoneInput.value.trim();
        if (!phone.startsWith('08') || phone.length < 10) {
            alert('Harap masukkan nomor HP Indonesia yang valid diawali 08 (minimal 10 digit).');
            return;
        }
        if (!selectedProd) {
            alert('Silakan pilih nominal pulsa.');
            return;
        }

        document.getElementById('modalConfirmProvider').textContent = selectedProd.operatorName || '-';
        document.getElementById('modalConfirmPhone').textContent = phone;
        document.getElementById('modalConfirmProduct').textContent = selectedProd.name;
        document.getElementById('modalConfirmOriginalPrice').textContent = 'Rp ' + selectedProd.price.toLocaleString('id-ID');
        document.getElementById('modalConfirmPrice').textContent = document.getElementById('summaryFinalPrice').textContent;

        const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        modal.show();
    }
</script>
@endsection
