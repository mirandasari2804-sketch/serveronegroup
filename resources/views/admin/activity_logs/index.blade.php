@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('page_title', 'Audit & Log Aktivitas Sistem')
@section('page_description', 'Pantau seluruh rekaman aktivitas pengguna, staf administrator, dan transaksi sistem SERVER ONE.')

@section('content')
<div class="card card-admin p-3 mb-4">
    <form action="{{ route('admin.activity-logs.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari aktivitas, deskripsi, nama user, email..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1">Cari Log</button>
            @if(request()->filled('search'))
                <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="card card-admin">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted small text-uppercase">
                <tr>
                    <th class="ps-3">Waktu Log</th>
                    <th>Pengguna</th>
                    <th>Aktivitas</th>
                    <th>Keterangan / Rincian</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td class="ps-3">
                            <small class="text-muted d-block">{{ $log->created_at->format('d M Y') }}</small>
                            <small class="text-xs text-muted font-monospace">{{ $log->created_at->format('H:i:s') }} WIB</small>
                        </td>
                        <td>
                            @if($log->user)
                                <div class="fw-semibold text-dark">{{ $log->user->name }}</div>
                                <small class="text-muted">{{ $log->user->email }} ({{ $log->user->role }})</small>
                            @else
                                <span class="badge bg-light text-muted border">System Automated</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary font-monospace text-xs">{{ $log->activity }}</span>
                        </td>
                        <td>
                            <div class="text-dark small" style="max-width: 400px;">{{ $log->description ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="font-monospace text-muted small">{{ $log->ip_address ?? '127.0.0.1' }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada rekaman log aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="px-3 py-2 border-top">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
