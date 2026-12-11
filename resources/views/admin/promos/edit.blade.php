@extends('layouts.admin')

@section('title', 'Edit Promo - ' . $promo->promo_code)
@section('page_title', 'Edit Kode Promo')
@section('page_description', 'Perbarui nilai diskon, kode kupon, atau periode berlaku promo.')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-admin p-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <h5 class="fw-bold text-dark mb-0">Form Edit Promo</h5>
                <a href="{{ route('admin.promos.index') }}" class="btn btn-outline-secondary btn-sm">Batal</a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger rounded-3 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.promos.update', $promo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nama Promo</label>
                    <input type="text" name="promo_name" class="form-control" value="{{ old('promo_name', $promo->promo_name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Kode Promo</label>
                    <input type="text" name="promo_code" class="form-control text-uppercase font-monospace" value="{{ old('promo_code', $promo->promo_code) }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Jenis Diskon</label>
                        <select name="discount_type" class="form-select" required>
                            <option value="percentage" {{ old('discount_type', $promo->discount_type) === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                            <option value="fixed" {{ old('discount_type', $promo->discount_type) === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nilai Potongan</label>
                        <input type="number" step="any" name="discount_value" class="form-control" value="{{ old('discount_value', $promo->discount_value) }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Tanggal Mulai Berlaku</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $promo->start_date->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Tanggal Berakhir</label>
                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $promo->end_date->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Deskripsi Promo</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $promo->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Status Promo</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', $promo->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $promo->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.promos.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
