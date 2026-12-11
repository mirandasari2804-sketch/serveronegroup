@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}" class="text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Notifikasi</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h3 class="fw-extrabold text-dark mb-1">Pusat Notifikasi</h3>
                <p class="text-muted small mb-0">Informasi riwayat tagihan, konfirmasi pembayaran QRIS, dan pembaruan aktivasi layanan Anda.</p>
            </div>
            @if($notifications->where('is_read', false)->count() > 0)
                <form action="{{ route('user.notifications.readAll') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                        <i data-lucide="check-check" style="width: 15px; height: 15px;" class="me-1"></i> Tandai Semua Sudah Dibaca
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="card card-so p-3 shadow-sm">
        @forelse($notifications as $notif)
            <div class="p-3 mb-2 rounded-3 border d-flex align-items-start justify-content-between gap-3 {{ $notif->is_read ? 'bg-white' : 'bg-primary-subtle border-primary-subtle' }}">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-circle p-2 {{ $notif->is_read ? 'bg-light text-secondary' : 'bg-primary text-white' }} d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                        <i data-lucide="bell" style="width: 20px; height: 20px;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 {{ $notif->is_read ? 'text-dark' : 'text-primary' }}">{{ $notif->title }}</h6>
                        <p class="text-muted small mb-1">{{ $notif->message }}</p>
                        <small class="text-xs text-muted d-flex align-items-center gap-1">
                            <i data-lucide="clock" style="width: 12px; height: 12px;"></i> {{ $notif->created_at->diffForHumans() }} ({{ $notif->created_at->format('d M Y H:i') }})
                        </small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    @if(!$notif->is_read)
                        <form action="{{ route('user.notifications.read', $notif->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light border text-primary rounded-circle" title="Tandai dibaca" style="width: 34px; height: 34px; padding: 0;">
                                <i data-lucide="check" style="width: 16px; height: 16px;"></i>
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('user.notifications.destroy', $notif->id) }}" method="POST" onsubmit="return confirm('Hapus notifikasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light border text-danger rounded-circle" title="Hapus" style="width: 34px; height: 34px; padding: 0;">
                            <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i data-lucide="bell-off" style="width: 44px; height: 44px;" class="d-block mx-auto mb-2 text-muted"></i>
                <p class="small mb-0">Belum ada notifikasi untuk Anda saat ini.</p>
            </div>
        @endforelse

        @if($notifications->hasPages())
            <div class="px-3 py-2 border-top">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
@endsection