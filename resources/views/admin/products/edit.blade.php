@extends('layouts.admin')

@section('title', 'Edit Produk - ' . $product->product_name)
@section('page_title', 'Edit Produk')
@section('page_description', 'Perbarui detail harga, masa aktif, nominal, atau status produk.')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-admin p-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <h5 class="fw-bold text-dark mb-0">Form Edit Produk</h5>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">Batal</a>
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

            <form action="{{ route('admin.products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Operator</label>
                        <select name="operator_id" class="form-select" required>
                            @foreach($operators as $op)
                                <option value="{{ $op->id }}" {{ old('operator_id', $product->operator_id) == $op->id ? 'selected' : '' }}>{{ $op->operator_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nama Produk</label>
                    <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name) }}" required>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nominal / Kuota</label>
                        <input type="text" name="quota" class="form-control" value="{{ old('quota', $product->quota) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Masa Aktif</label>
                        <input type="text" name="validity_period" class="form-control" value="{{ old('validity_period', $product->validity_period) }}">
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Harga Jual (Rp)</label>
                        <input type="number" step="100" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Harga Modal (Rp)</label>
                        <input type="number" step="100" name="cost_price" class="form-control" value="{{ old('cost_price', $product->cost_price) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Deskripsi Produk</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Status Produk</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
