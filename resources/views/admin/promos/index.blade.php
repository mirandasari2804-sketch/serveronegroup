@extends('layouts.admin')

@section('title', 'Manajemen Promo')
@section('page_title', 'Manajemen Promo & Kupon Diskon')
@section('page_description', 'Kelola kode kupon, besaran potongan harga persentase / nominal tetap, dan masa berlaku.')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold text-dark mb-0">Daftar Kode Promo</h5>
        <small class="text-muted">Total {{ $promos->count() }} promo terdaftar</small>
    </div>
    <a href="{{ route('admin.promos.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Buat Promo Baru
    </a>
</div>

<div class="card card-admin">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted small text-uppercase">
                <tr>
                    <th class="ps-3">Nama Promo</th>
                    <th>Kode Promo</th>
                    <th>Tipe Diskon</th>
                    <th>Nilai Potongan</th>
                    <th>Periode Aktif</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($promos as $promo)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold text-dark">{{ $promo->promo_name }}</div>
                            <small class="text-muted text-truncate d-block" style="max-width: 250px;">{{ $promo->description ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-primary font-monospace fs-6">{{ $promo->promo_code }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $promo->discount_type === 'percentage' ? 'Persentase (%)' : 'Nominal Tetap (Rp)' }}
                            </span>
                        </td>
                        <td>
                            <span class="fw-bold text-success">
                                {{ $promo->discount_type === 'percentage' ? intval($promo->discount_value) . '%' : 'Rp ' . number_format($promo->discount_value, 0, ',', '.') }}
                            </span>
                        </td>
                        <td>
                            <small class="text-dark d-block">{{ $promo->start_date->format('d M Y') }} s/d</small>
                            <small class="text-dark fw-semibold">{{ $promo->end_date->format('d M Y') }}</small>
                        </td>
                        <td>
                            @if($promo->isValid())
                                <span class="badge bg-success-subtle text-success border border-success-subtle">Aktif & Berlaku</span>
                            @elseif($promo->status === 'active' && now()->greaterThan($promo->end_date))
                                <span class="badge bg-warning-subtle text-warning border">Expired</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.promos.edit', $promo->id) }}" class="btn btn-light border text-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.promos.destroy', $promo->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus promo ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light border text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada promo yang dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
