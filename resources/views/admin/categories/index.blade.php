@extends('layouts.admin')

@section('title', 'Manajemen Kategori')
@section('page_title', 'Manajemen Kategori Produk')
@section('page_description', 'Kelola klasifikasi produk telekomunikasi (Pulsa Reguler, Paket Internet, dll).')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold text-dark mb-0">Daftar Kategori Layanan</h5>
        <small class="text-muted">Total {{ $categories->count() }} kategori terdaftar</small>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori Baru
    </a>
</div>

<div class="card card-admin">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted small text-uppercase">
                <tr>
                    <th class="ps-3">Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Jumlah Produk</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-bold text-dark">{{ $cat->category_name }}</div>
                        </td>
                        <td>
                            <small class="text-muted">{{ $cat->description ?? '-' }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $cat->status === 'active' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary text-white' }}">
                                {{ ucfirst($cat->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $cat->products_count }} Produk</span>
                        </td>
                        <td class="text-end pe-3">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-light border text-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini beserta seluruh produknya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-light border text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
