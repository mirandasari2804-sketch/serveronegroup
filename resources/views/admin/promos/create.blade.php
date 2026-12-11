@extends('layouts.admin')

@section('title', 'Buat Promo Baru')
@section('page_title', 'Buat Kode Promo')
@section('page_description', 'Konfigurasi diskon promosi untuk meningkatkan volume penjualan pulsa & internet.')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card card-admin p-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <h5 class="fw-bold text-dark mb-0">Form Tambah Promo</h5>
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

            <form action="{{ route('admin.promos.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nama Promo</label>
                    <input type="text" name="promo_name" class="form-control" placeholder="Contoh: Diskon Pengguna Baru" value="{{ old('promo_name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Kode Promo (Huruf Kapital & Angka)</label>
                    <input type="text" name="promo_code" class="form-control text-uppercase font-monospace" placeholder="SERVERONE10" value="{{ old('promo_code') }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Jenis Diskon</label>
                        <select name="discount_type" class="form-select" required>
                            <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                            <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nilai Potongan</label>
                        <input type="number" step="any" name="discount_value" class="form-control" placeholder="10 (untuk 10%) atau 5000 (untuk Rp 5.000)" value="{{ old('discount_value') }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Tanggal Mulai Berlaku</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', now()->toDateString()) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Tanggal Berakhir</label>
                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', now()->addDays(30)->toDateString()) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Deskripsi Promo</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Ketentuan atau informasi promo...">{{ old('description') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Status Promo</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.promos.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-plus-lg me-1"></i> Simpan Promo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
