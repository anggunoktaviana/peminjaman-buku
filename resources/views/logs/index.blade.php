@extends('layouts.app')

@section('title', 'Log Aktivitas')

@section('content')

{{-- ============================================================
     HEADER
============================================================ --}}
<div class="la-header" data-aos="fade-down">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="la-header-badge">
                <i class="fas fa-circle"></i> Riwayat Sistem
            </span>
            <h1 class="la-header-title">Log Aktivitas</h1>
            <p class="la-header-sub">Riwayat aktivitas pengguna di sistem perpustakaan</p>
        </div>
        @if($stats['total'] > 0)
            <form action="{{ route('logs.clear') }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus semua log? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="la-btn-danger">
                    <i class="fas fa-trash"></i> Bersihkan Log
                </button>
            </form>
        @endif
    </div>
</div>

{{-- ============================================================
     STAT CARDS
============================================================ --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6" data-aos="fade-up">
        <div class="la-stat">
            <div class="la-stat-icon icon-primary">
                <i class="fas fa-list"></i>
            </div>
            <div class="la-stat-info">
                <span class="la-stat-lbl">Total Log</span>
                <h3 class="la-stat-val">{{ $stats['total'] }}</h3>
                <span class="la-stat-note">Semua aktivitas</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="50">
        <div class="la-stat">
            <div class="la-stat-icon icon-info">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="la-stat-info">
                <span class="la-stat-lbl">Aktivitas Hari Ini</span>
                <h3 class="la-stat-val">{{ $stats['today'] }}</h3>
                <span class="la-stat-note">Log hari ini</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="la-stat">
            <div class="la-stat-icon icon-success">
                <i class="fas fa-plus-circle"></i>
            </div>
            <div class="la-stat-info">
                <span class="la-stat-lbl">Data Dibuat</span>
                <h3 class="la-stat-val">{{ $stats['created'] }}</h3>
                <span class="la-stat-note">Aksi penambahan</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
        <div class="la-stat">
            <div class="la-stat-icon icon-danger">
                <i class="fas fa-trash"></i>
            </div>
            <div class="la-stat-info">
                <span class="la-stat-lbl">Data Dihapus</span>
                <h3 class="la-stat-val">{{ $stats['deleted'] }}</h3>
                <span class="la-stat-note">Aksi penghapusan</span>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     FILTER & SEARCH
============================================================ --}}
<div class="la-filter" data-aos="fade-up">
    <form action="{{ route('logs.index') }}" method="GET"
          class="d-flex gap-2 flex-wrap align-items-center">

        <div class="flex-grow-1 la-search" style="min-width: 200px;">
            <i class="fas fa-search"></i>
            <input type="text" name="search"
                   class="la-input"
                   placeholder="Cari deskripsi atau nama pengguna..."
                   value="{{ request('search') }}">
        </div>

        <select name="action" class="la-input la-select">
            <option value="">Semua Aksi</option>
            <option value="created" {{ request('action') == 'created' ? 'selected' : '' }}>Dibuat</option>
            <option value="updated" {{ request('action') == 'updated' ? 'selected' : '' }}>Diubah</option>
            <option value="deleted" {{ request('action') == 'deleted' ? 'selected' : '' }}>Dihapus</option>
            <option value="login"   {{ request('action') == 'login'   ? 'selected' : '' }}>Login</option>
            <option value="logout"  {{ request('action') == 'logout'  ? 'selected' : '' }}>Logout</option>
        </select>

        <select name="model" class="la-input la-select">
            <option value="">Semua Model</option>
            <option value="Book"       {{ request('model') == 'Book'       ? 'selected' : '' }}>Buku</option>
            <option value="Siswa"      {{ request('model') == 'Siswa'      ? 'selected' : '' }}>Siswa</option>
            <option value="Peminjaman" {{ request('model') == 'Peminjaman' ? 'selected' : '' }}>Peminjaman</option>
            <option value="User"       {{ request('model') == 'User'       ? 'selected' : '' }}>User</option>
        </select>

        <button type="submit" class="la-btn-primary">
            <i class="fas fa-filter"></i> Filter
        </button>

        @if(request()->hasAny(['search', 'action', 'model']))
            <a href="{{ route('logs.index') }}" class="la-btn-secondary">
                <i class="fas fa-times"></i> Reset
            </a>
        @endif
    </form>
</div>

{{-- ============================================================
     DAFTAR LOG
============================================================ --}}
<div class="la-card" data-aos="fade-up">
    <div class="la-card-header">
        <span>
            <i class="fas fa-list-ul"></i>
            Riwayat Aktivitas
        </span>
        <span class="la-badge-count">
            {{ $logs->total() }} log
        </span>
    </div>

    <div class="la-card-body">
        @forelse($logs as $log)
            <div class="la-log-item">
                {{-- Icon --}}
                <div class="la-log-icon la-log-icon-{{ $log->badge_color }}">
                    <i class="fas {{ $log->icon }}"></i>
                </div>

                {{-- Content --}}
                <div class="la-log-content">
                    <div class="la-log-desc">
                        {{ $log->description }}
                    </div>
                    <div class="la-log-meta">
                        <span class="la-log-meta-item">
                            <i class="fas fa-user"></i>
                            {{ $log->user_name ?? 'System' }}
                        </span>
                        <span class="la-log-meta-sep">•</span>
                        <span class="la-log-meta-item">
                            <i class="far fa-clock"></i>
                            {{ $log->created_at->diffForHumans() }}
                        </span>
                        @if($log->model)
                            <span class="la-log-meta-sep">•</span>
                            <span class="la-log-meta-item">
                                <i class="fas fa-cube"></i>
                                {{ $log->model }}
                                @if($log->model_id) #{{ $log->model_id }} @endif
                            </span>
                        @endif
                        @if($log->ip_address)
                            <span class="la-log-meta-sep">•</span>
                            <span class="la-log-meta-item">
                                <i class="fas fa-globe"></i>
                                {{ $log->ip_address }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Badge --}}
                <div class="la-log-badge la-log-badge-{{ $log->badge_color }}">
                    {{ ucfirst($log->action) }}
                </div>
            </div>
        @empty
            <div class="la-empty">
                <div class="la-empty-icon">
                    <i class="fas fa-history"></i>
                </div>
                <h5>Belum Ada Log Aktivitas</h5>
                <p>Semua aktivitas pengguna akan tercatat di sini secara otomatis.</p>
            </div>
        @endforelse
    </div>

    @if($logs->hasPages())
        <div class="la-card-footer">
            {{ $logs->links() }}
        </div>
    @endif
</div>

@endsection

{{-- ============================================================
     STYLES
============================================================ --}}
@push('styles')
<style>
/* ==================== VARIABEL WARNA DASHBOARD ==================== */
:root {
    --primary: #2563eb;
    --primary-soft: #eff6ff;
    --success: #059669;
    --success-soft: #ecfdf5;
    --info: #0891b2;
    --info-soft: #ecfeff;
    --warning: #d97706;
    --warning-soft: #fffbeb;
    --danger: #dc2626;
    --danger-soft: #fef2f2;
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-700: #374151;
    --gray-900: #111827;
}

/* ==================== HEADER ==================== */
.la-header {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    padding: 24px 26px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}
.la-header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary);
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    margin-bottom: 10px;
}
.la-header-badge i { font-size: 6px; animation: pulse 2s infinite; }
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
.la-header-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 6px 0;
    letter-spacing: -0.4px;
    line-height: 1.2;
}
.la-header-sub {
    color: var(--gray-500);
    font-size: 0.9rem;
    margin: 0;
    line-height: 1.5;
}
.la-btn-danger {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--danger);
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.25s;
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
    font-size: 0.85rem;
    border: none;
    cursor: pointer;
}
.la-btn-danger:hover {
    background: #b91c1c;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(220, 38, 38, 0.3);
}

/* ==================== STATS ==================== */
.la-stat {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.25s ease;
    height: 100%;
}
.la-stat:hover {
    border-color: var(--gray-300);
    box-shadow: 0 4px 16px -4px rgba(0,0,0,0.06);
    transform: translateY(-2px);
}
.la-stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.icon-primary { background: var(--primary-soft); color: var(--primary); }
.icon-success { background: var(--success-soft); color: var(--success); }
.icon-info    { background: var(--info-soft); color: var(--info); }
.icon-warning { background: var(--warning-soft); color: var(--warning); }
.icon-danger  { background: var(--danger-soft); color: var(--danger); }

.la-stat-info { min-width: 0; flex-grow: 1; }
.la-stat-lbl {
    display: block;
    color: var(--gray-500);
    font-size: 0.78rem;
    font-weight: 500;
    margin-bottom: 4px;
}
.la-stat-val {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 3px 0;
    line-height: 1.05;
    letter-spacing: -0.5px;
}
.la-stat-note {
    color: var(--gray-500);
    font-size: 0.75rem;
}

/* ==================== FILTER ==================== */
.la-filter {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 20px;
}
.la-search { position: relative; }
.la-search i {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray-400);
    font-size: 14px;
}
.la-input {
    width: 100%;
    padding: 10px 16px;
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    font-size: 0.9rem;
    background: var(--gray-50);
    color: var(--gray-900);
    outline: none;
    transition: all 0.25s;
    font-family: inherit;
    font-weight: 500;
}
.la-search .la-input { padding-left: 42px; }
.la-input::placeholder { color: var(--gray-400); font-weight: 400; }
.la-input:focus {
    border-color: var(--primary);
    background: white;
    box-shadow: 0 0 0 4px var(--primary-soft);
}
.la-select {
    min-width: 140px;
    cursor: pointer;
    appearance: auto;
}
.la-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary);
    color: white;
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.25s;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    font-size: 0.85rem;
    border: none;
    cursor: pointer;
}
.la-btn-primary:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}
.la-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: white;
    color: var(--gray-500);
    padding: 10px 18px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.25s;
    border: 1px solid var(--gray-200);
    font-size: 0.85rem;
}
.la-btn-secondary:hover {
    background: var(--gray-50);
    color: var(--gray-700);
}

/* ==================== CARD LIST ==================== */
.la-card {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    overflow: hidden;
}
.la-card-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--gray-100);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--gray-900);
}
.la-card-header i { color: var(--primary); margin-right: 6px; }
.la-badge-count {
    background: var(--gray-100);
    color: var(--gray-500);
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 600;
}
.la-card-body { padding: 0; }
.la-card-footer {
    border-top: 1px solid var(--gray-100);
    padding: 16px 24px;
}

/* ==================== LOG ITEM ==================== */
.la-log-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 16px 24px;
    border-bottom: 1px solid var(--gray-100);
    transition: background 0.15s;
}
.la-log-item:hover { background: var(--gray-50); }
.la-log-item:last-child { border-bottom: none; }

.la-log-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
}
.la-log-icon-primary   { background: var(--primary-soft); color: var(--primary); }
.la-log-icon-success   { background: var(--success-soft); color: var(--success); }
.la-log-icon-info      { background: var(--info-soft); color: var(--info); }
.la-log-icon-warning   { background: var(--warning-soft); color: var(--warning); }
.la-log-icon-danger    { background: var(--danger-soft); color: var(--danger); }
.la-log-icon-secondary { background: var(--gray-100); color: var(--gray-500); }

.la-log-content { flex-grow: 1; min-width: 0; }
.la-log-desc {
    color: var(--gray-900);
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 6px;
    line-height: 1.4;
}
.la-log-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    color: var(--gray-500);
    font-size: 0.75rem;
}
.la-log-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.la-log-meta-item i { font-size: 10px; }
.la-log-meta-sep { color: var(--gray-300); }

.la-log-badge {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    flex-shrink: 0;
}
.la-log-badge-primary   { background: var(--primary-soft); color: var(--primary); }
.la-log-badge-success   { background: var(--success-soft); color: var(--success); }
.la-log-badge-info      { background: var(--info-soft); color: var(--info); }
.la-log-badge-warning   { background: var(--warning-soft); color: var(--warning); }
.la-log-badge-danger    { background: var(--danger-soft); color: var(--danger); }
.la-log-badge-secondary { background: var(--gray-100); color: var(--gray-500); }

/* ==================== EMPTY ==================== */
.la-empty {
    text-align: center;
    padding: 60px 20px;
}
.la-empty-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: var(--gray-50);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    color: var(--gray-400);
}
.la-empty h5 {
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 8px;
    font-size: 1.1rem;
}
.la-empty p { color: var(--gray-500); font-size: 0.9rem; margin: 0; }

/* ==================== PAGINATION ==================== */
.la-card-footer nav { display: flex; justify-content: center; }
.la-card-footer .pagination { gap: 6px; margin: 0; }
.la-card-footer .page-link {
    border-radius: 8px !important;
    border: 1px solid var(--gray-200) !important;
    color: var(--gray-500) !important;
    padding: 8px 14px !important;
    font-weight: 600 !important;
    font-size: 0.85rem !important;
    transition: all 0.2s !important;
}
.la-card-footer .page-link:hover {
    background: var(--primary-soft) !important;
    color: var(--primary) !important;
    border-color: var(--primary) !important;
}
.la-card-footer .active .page-link {
    background: var(--primary) !important;
    color: #fff !important;
    border-color: var(--primary) !important;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .la-header { padding: 20px; }
    .la-header-title { font-size: 1.2rem; }
    .la-stat-val { font-size: 1.5rem; }
    .la-stat-icon { width: 44px; height: 44px; font-size: 18px; }
    .la-filter { padding: 12px; }
    .la-log-item { padding: 14px 18px; gap: 12px; }
    .la-log-icon { width: 36px; height: 36px; font-size: 13px; }
    .la-log-badge { display: none; }
}
</style>
@endpush