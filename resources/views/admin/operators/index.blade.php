@extends('layouts.admin')

@section('title', 'Manajemen Provider')
@section('page_title', 'Manajemen Provider Telekomunikasi')
@section('page_description', 'Kelola daftar 8 provider seluler: Telkomsel, IM3 Indosat, XL, AXIS, Tri, Smartfren, by.U, dan Live.On.')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold text-dark mb-0">Daftar Provider Telekomunikasi</h5>
        <small class="text-muted">Total {{ $operators->count() }} provider terintegrasi di sistem SERVER ONE</small>
    </div>
    <a href="{{ route('admin.operators.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold d-flex align-items-center gap-1">
        <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Tambah Provider Baru
    </a>
</div>

<div class="row g-3">
    @foreach($operators as $op)
        <div class="col-md-6 col-xl-3">
            <div class="card card-admin p-4 h-100 d-flex flex-column justify-content-between shadow-sm">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="rounded-3 bg-light border p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i data-lucide="radio" style="width: 24px; height: 24px;" class="text-primary"></i>
                        </div>
                        <span class="badge {{ $op->status === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary text-white' }} rounded-pill px-2 py-1">
                            {{ $op->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <h5 class="fw-bold text-dark mb-1">{{ $op->operator_name }}</h5>
                    <p class="text-muted small mb-3">{{ $op->description ?? 'Layanan telekomunikasi seluler prabayar & kuota internet.' }}</p>
                </div>

                <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="badge bg-light text-dark border rounded-pill">
                        <i data-lucide="package" style="width: 12px; height: 12px;" class="me-1"></i>{{ $op->products_count }} Produk
                    </span>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.operators.edit', $op->id) }}" class="btn btn-light border text-secondary" title="Edit">
                            <i data-lucide="edit" style="width: 14px; height: 14px;"></i>
                        </a>
                        <form action="{{ route('admin.operators.destroy', $op->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus operator ini beserta seluruh produknya?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-light border text-danger" title="Hapus">
                                <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
@endsection