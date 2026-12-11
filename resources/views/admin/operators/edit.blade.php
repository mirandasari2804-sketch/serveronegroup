@extends('layouts.admin')

@section('title', 'Edit Operator - ' . $operator->operator_name)
@section('page_title', 'Edit Operator')
@section('page_description', 'Perbarui nama, status, atau deskripsi operator seluler.')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-admin p-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <h5 class="fw-bold text-dark mb-0">Form Edit Operator</h5>
                <a href="{{ route('admin.operators.index') }}" class="btn btn-outline-secondary btn-sm">Batal</a>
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

            <form action="{{ route('admin.operators.update', $operator->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Nama Operator</label>
                    <input type="text" name="operator_name" class="form-control" value="{{ old('operator_name', $operator->operator_name) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $operator->description) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Status Operator</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', $operator->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $operator->status) === 'inactive' ? 'selected' : '' }}>Nonaktif / Gangguan</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.operators.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
