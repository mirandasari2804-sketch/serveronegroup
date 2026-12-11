@extends('layouts.admin')

@section('title', 'Manajemen Notifikasi')
@section('page_title', 'Broadcast Notifikasi Pengguna')
@section('page_description', 'Kirimkan notifikasi langsung ke akun pengguna atau umumkan pengumuman broadcast massal.')

@section('content')
<div class="row g-4 mb-4">
    <!-- Compose Notification Form -->
    <div class="col-lg-5">
        <div class="card card-admin p-4">
            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">
                <i class="bi bi-send-fill text-primary me-2"></i>Kirim Notifikasi Baru
            </h5>

            @if($errors->any())
                <div class="alert alert-danger rounded-3 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.notifications.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Target Penerima</label>
                    <select name="target_type" id="targetType" class="form-select" onchange="toggleUserSelect()" required>
                        <option value="all">Kirim ke SEMUA Pengguna Aktif (Broadcast)</option>
                        <option value="single">Kirim ke Pengguna Tertentu (Spesifik)</option>
                    </select>
                </div>

                <div class="mb-3" id="singleUserContainer" style="display: none;">
                    <label class="form-label small fw-semibold text-secondary">Pilih Pengguna</label>
                    <select name="user_id" class="form-select">
                        <option value="">Pilih pengguna...</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->phone }} - {{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Judul Notifikasi</label>
                    <input type="text" name="title" class="form-control" placeholder="Contoh: Flash Sale Paket Internet Telkomsel!" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Isi Pesan Notifikasi</label>
                    <textarea name="message" class="form-control" rows="4" placeholder="Tuliskan pesan lengkap yang akan tampil di dashboard user..." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-send me-1"></i> Kirim Notifikasi Sekarang
                </button>
            </form>
        </div>
    </div>

    <!-- Sent Notifications List -->
    <div class="col-lg-7">
        <div class="card card-admin p-4">
            <h5 class="fw-bold text-dark mb-3 pb-2 border-bottom">Riwayat Notifikasi Terkirim</h5>

            <div class="list-group list-group-flush">
                @forelse($notifications as $n)
                    <div class="list-group-item px-0 py-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="fw-bold text-dark mb-0">{{ $n->title }}</h6>
                            <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="text-muted small mb-2">{{ $n->message }}</p>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-secondary border">
                                Penerima: {{ $n->user?->name ?? 'User Deleted' }} ({{ $n->user?->phone ?? '-' }})
                            </span>
                            @if($n->is_read)
                                <span class="badge bg-success-subtle text-success">Sudah Dibaca</span>
                            @else
                                <span class="badge bg-secondary-subtle text-muted">Belum Dibaca</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        Belum ada riwayat notifikasi yang dikirim.
                    </div>
                @endforelse
            </div>

            @if($notifications->hasPages())
                <div class="px-3 py-2 border-top">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleUserSelect() {
        const type = document.getElementById('targetType').value;
        const container = document.getElementById('singleUserContainer');
        if (type === 'single') {
            container.style.display = 'block';
        } else {
            container.style.display = 'none';
        }
    }
</script>
@endsection
