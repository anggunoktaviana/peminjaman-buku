@extends('layouts.app')

@section('title', 'Portal Siswa')

@section('content')

{{-- ============================================================
     HERO
============================================================ --}}
<div class="ps-header" data-aos="fade-down">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-4">
        <div class="d-flex align-items-center gap-3">
            <div class="ps-avatar">
                {{ Str::substr(Auth::user()->name, 0, 1) }}
            </div>
            <div>
                <span class="ps-badge">
                    <i class="fas fa-circle"></i> Online
                </span>
                <h1 class="ps-title">Halo, {{ Auth::user()->name }}!</h1>
                <p class="ps-sub">Selamat datang kembali di portal perpustakaan digital</p>
            </div>
        </div>
        
        <div class="ps-info-chips">
            <div class="ps-chip">
                <div class="ps-chip-icon icon-primary"><i class="fas fa-id-badge"></i></div>
                <div>
                    <div class="ps-chip-lbl">NIS</div>
                    <div class="ps-chip-val">{{ Auth::user()->nis ?? '-' }}</div>
                </div>
            </div>
            <div class="ps-chip">
                <div class="ps-chip-icon icon-success"><i class="fas fa-graduation-cap"></i></div>
                <div>
                    <div class="ps-chip-lbl">Kelas</div>
                    <div class="ps-chip-val">{{ Auth::user()->kelas ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     STAT CARDS
============================================================ --}}
<div class="row g-3 mb-4">
    <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="ps-stat">
            <div class="ps-stat-icon icon-primary">
                <i class="fas fa-book-reader"></i>
            </div>
            <div class="ps-stat-info">
                <span class="ps-stat-lbl">Buku Dipinjam</span>
                <h3 class="ps-stat-val">{{ $peminjamanSaya->filter(function($item) { return $item->approval_status === 'approved' && $item->status === 'dipinjam'; })->count() }}</h3>
                <span class="ps-stat-note">Sedang dipinjam</span>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="ps-stat">
            <div class="ps-stat-icon icon-success">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="ps-stat-info">
                <span class="ps-stat-lbl">Sudah Dikembalikan</span>
                <h3 class="ps-stat-val">{{ $peminjamanSaya->where('status', 'dikembalikan')->count() }}</h3>
                <span class="ps-stat-note">Selesai dipinjam</span>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="ps-stat">
            <div class="ps-stat-icon icon-info">
                <i class="fas fa-history"></i>
            </div>
            <div class="ps-stat-info">
                <span class="ps-stat-lbl">Total Peminjaman</span>
                <h3 class="ps-stat-val">{{ $peminjamanSaya->count() }}</h3>
                <span class="ps-stat-note">Semua transaksi</span>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     BUKU POPULER
============================================================ --}}
<div class="ps-section-head" data-aos="fade-up">
    <div>
        <span class="ps-section-badge">
            <i class="fas fa-fire"></i> Populer
        </span>
        <h2 class="ps-section-title">Buku Populer</h2>
        <p class="ps-section-sub">Koleksi buku yang sedang tersedia untuk dipinjam</p>
    </div>
    <a href="{{ route('siswa.books') }}" class="ps-btn-secondary">
        Lihat Semua <i class="fas fa-arrow-right"></i>
    </a>
</div>

<div class="row g-4 mb-5">
    @forelse($books as $book)
    <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 40 }}">
        <div class="ps-book-card">
            <div class="ps-book-img">
                @if($book->foto)
                    @php
                        $fotoUrl = Str::startsWith($book->foto, ['http://', 'https://'])
                            ? $book->foto
                            : asset($book->foto);
                    @endphp
                    <img src="{{ $fotoUrl }}" alt="{{ $book->judul }}"
                         onerror="this.parentElement.innerHTML='<div class=\'ps-book-ph\'><i class=\'fas fa-book\'></i></div>'">
                @else
                    <div class="ps-book-ph"><i class="fas fa-book"></i></div>
                @endif

                <span class="ps-book-badge">
                    <i class="fas fa-circle"></i> Tersedia
                </span>

                <div class="ps-book-overlay">
                    <a href="{{ route('katalog.show', $book) }}" class="ps-book-btn" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    @if($book->stok > 0)
                        <form action="{{ route('siswa.pinjam', $book) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="button" class="ps-book-btn ps-book-btn-primary" title="Pinjam"
        onclick="showConfirm('Yakin ingin meminjam buku ini?', function() { this.closest('form').submit(); }.bind(this), 'Pinjam Buku')">
                                <i class="fas fa-hand-holding-heart"></i>
                            </button>
                        </form>
                    @else
                        <button class="ps-book-btn" disabled style="opacity:0.5;cursor:not-allowed;" title="Stok Habis">
                            <i class="fas fa-times"></i>
                        </button>
                    @endif
                </div>
            </div>
            <div class="ps-book-info">
                <h6 class="ps-book-title" title="{{ $book->judul }}">{{ $book->judul }}</h6>
                <p class="ps-book-author">
                    <i class="fas fa-pen-nib"></i> {{ $book->penulis }}
                </p>
                <div class="ps-book-footer">
                    <span class="ps-book-stock">
                        <i class="fas fa-layer-group"></i> {{ $book->stok }}
                    </span>
                    <span class="ps-book-cat">Buku</span>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="ps-empty">
            <div class="ps-empty-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <h4>Belum Ada Buku</h4>
            <p>Koleksi buku belum tersedia saat ini</p>
        </div>
    </div>
    @endforelse
</div>

{{-- ============================================================
     AKTIVITAS TERBARU
============================================================ --}}
<div class="ps-section-head" data-aos="fade-up">
    <div>
        <span class="ps-section-badge">
            <i class="fas fa-clock"></i> Aktivitas
        </span>
        <h2 class="ps-section-title">Aktivitas Terbaru</h2>
        <p class="ps-section-sub">Riwayat peminjaman terakhir Anda</p>
    </div>
    <a href="{{ route('siswa.riwayat') }}" class="ps-btn-secondary">
        Lihat Semua <i class="fas fa-arrow-right"></i>
    </a>
</div>

<div class="ps-activity" data-aos="fade-up">
    @if($peminjamanSaya->count() > 0)
        @foreach($peminjamanSaya->take(5) as $item)
        @php
            $activityStatus = $item->approval_status === 'pending'
                ? 'Menunggu Persetujuan'
                : ($item->approval_status === 'rejected' ? 'Tidak Disetujui' : ucfirst($item->status));
        @endphp
        <div class="ps-act-item">
            <div class="ps-act-icon {{ $item->approval_status === 'pending' ? 'icon-info' : ($item->approval_status === 'rejected' ? 'icon-danger' : ($item->status == 'dipinjam' ? 'icon-warning' : 'icon-success')) }}">
                <i class="fas fa-{{ $item->approval_status === 'pending' ? 'hourglass-half' : ($item->approval_status === 'rejected' ? 'times' : ($item->status == 'dipinjam' ? 'book-reader' : 'check')) }}"></i>
            </div>
            <div class="ps-act-info">
                <h6 class="ps-act-title">{{ $item->book->judul }}</h6>
                <p class="ps-act-meta">
                    <span><i class="fas fa-calendar-plus"></i> Pinjam: {{ $item->tanggal_pinjam->format('d M Y') }}</span>
                    <span class="dot">•</span>
                    <span><i class="fas fa-calendar-check"></i> Kembali: {{ $item->tanggal_kembali->format('d M Y') }}</span>
                </p>
            </div>
            <span class="ps-act-badge {{ $item->approval_status === 'pending' ? 'badge-active' : ($item->approval_status === 'rejected' ? 'badge-done' : ($item->status == 'dipinjam' ? 'badge-active' : 'badge-done')) }}">
                {{ $activityStatus }}
            </span>
        </div>
        @endforeach
    @else
        <div class="ps-empty">
            <div class="ps-empty-icon">
                <i class="fas fa-history"></i>
            </div>
            <h4>Belum Ada Aktivitas</h4>
            <p>Yuk mulai pinjam buku pertamamu sekarang!</p>
            <a href="{{ route('siswa.books') }}" class="ps-btn-primary">
                <i class="fas fa-book"></i> Jelajahi Buku
            </a>
        </div>
    @endif
</div>

@endsection

{{-- ============================================================
     STYLES
============================================================ --}}
@push('styles')
<style>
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

/* ==================== HERO / HEADER ==================== */
.ps-header {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    padding: 24px 26px;
    margin-bottom: 20px;
}
.ps-avatar {
    width: 64px;
    height: 64px;
    background: var(--primary);
    color: #fff;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    font-weight: 700;
    flex-shrink: 0;
}
.ps-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--success);
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 4px;
}
.ps-badge i { font-size: 6px; animation: pulse 2s infinite; }
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
.ps-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 4px 0;
    letter-spacing: -0.4px;
}
.ps-sub {
    color: var(--gray-500);
    font-size: 0.9rem;
    margin: 0;
}

.ps-info-chips {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.ps-chip {
    display: flex;
    align-items: center;
    gap: 12px;
    background: var(--gray-50);
    padding: 10px 16px;
    border-radius: 10px;
    border: 1px solid var(--gray-200);
}
.ps-chip-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.ps-chip-lbl {
    font-size: 10px;
    color: var(--gray-500);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.ps-chip-val {
    font-size: 14px;
    font-weight: 700;
    color: var(--gray-900);
    margin-top: 2px;
}

/* ==================== STATS ==================== */
.ps-stat {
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
.ps-stat:hover {
    border-color: var(--gray-300);
    box-shadow: 0 4px 16px -4px rgba(0,0,0,0.06);
    transform: translateY(-2px);
}
.ps-stat-icon {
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

.ps-stat-info { min-width: 0; flex-grow: 1; }
.ps-stat-lbl {
    display: block;
    color: var(--gray-500);
    font-size: 0.78rem;
    font-weight: 500;
    margin-bottom: 4px;
}
.ps-stat-val {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 3px 0;
    line-height: 1.05;
    letter-spacing: -0.5px;
}
.ps-stat-note {
    color: var(--gray-500);
    font-size: 0.75rem;
}

/* ==================== SECTION HEAD ==================== */
.ps-section-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.ps-section-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary);
    font-size: 0.72rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    margin-bottom: 8px;
}
.ps-section-title {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--gray-900);
    letter-spacing: -0.4px;
    margin: 0 0 4px;
}
.ps-section-sub {
    font-size: 0.9rem;
    color: var(--gray-500);
    margin: 0;
}
.ps-btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--gray-500);
    font-weight: 600;
    font-size: 0.85rem;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 8px;
    border: 1px solid var(--gray-200);
    transition: all 0.25s;
    background: #fff;
}
.ps-btn-secondary:hover {
    background: var(--gray-50);
    color: var(--gray-700);
    border-color: var(--gray-300);
}

/* ==================== BOOK CARD ==================== */
.ps-book-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--gray-200);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.ps-book-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -8px rgba(0,0,0,0.1);
    border-color: var(--gray-300);
}
.ps-book-img {
    height: 280px;
    background: var(--gray-100);
    position: relative;
    overflow: hidden;
}
.ps-book-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}
.ps-book-card:hover .ps-book-img img {
    transform: scale(1.05);
}
.ps-book-ph {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: var(--gray-300);
    font-size: 50px;
}
.ps-book-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: var(--success-soft);
    color: var(--success);
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    border: 1px solid var(--success);
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.ps-book-badge i { font-size: 6px; }

.ps-book-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 40%, rgba(37, 99, 235, 0.9) 100%);
    display: flex;
    align-items: flex-end;
    justify-content: center;
    gap: 10px;
    padding-bottom: 22px;
    opacity: 0;
    transition: opacity 0.3s;
}
.ps-book-card:hover .ps-book-overlay { opacity: 1; }
.ps-book-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: #fff;
    border: none;
    color: var(--primary);
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transform: translateY(15px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.ps-book-card:hover .ps-book-btn { transform: translateY(0); }
.ps-book-btn:hover {
    background: var(--primary);
    color: #fff;
    transform: translateY(0) scale(1.1);
}
.ps-book-btn-primary:hover {
    background: var(--success);
}

.ps-book-info {
    padding: 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
}
.ps-book-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 6px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.ps-book-author {
    font-size: 0.8rem;
    color: var(--gray-500);
    margin: 0 0 12px;
    display: flex;
    align-items: center;
    gap: 6px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.ps-book-author i { color: var(--primary); font-size: 11px; }
.ps-book-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--gray-100);
}
.ps-book-stock {
    background: var(--primary-soft);
    color: var(--primary);
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
}
.ps-book-cat {
    font-size: 10px;
    color: var(--gray-500);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ==================== ACTIVITY ==================== */
.ps-activity {
    background: #fff;
    border-radius: 12px;
    border: 1px solid var(--gray-200);
    overflow: hidden;
}
.ps-act-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 22px;
    border-bottom: 1px solid var(--gray-100);
    transition: background 0.15s;
}
.ps-act-item:last-child { border-bottom: none; }
.ps-act-item:hover { background: var(--gray-50); }

.ps-act-icon {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}
.ps-act-info { flex: 1; min-width: 0; }
.ps-act-title {
    font-weight: 600;
    color: var(--gray-900);
    margin: 0 0 4px;
    font-size: 0.95rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.ps-act-meta {
    color: var(--gray-500);
    font-size: 0.78rem;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}
.ps-act-meta i { color: var(--primary); font-size: 10px; }
.ps-act-meta .dot { color: var(--gray-300); }

.ps-act-badge {
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    flex-shrink: 0;
}
.badge-active { background: var(--warning-soft); color: var(--warning); }
.badge-done { background: var(--success-soft); color: var(--success); }

/* ==================== EMPTY ==================== */
.ps-empty {
    text-align: center;
    padding: 60px 20px;
}
.ps-empty-icon {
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
.ps-empty h4 {
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 8px;
    font-size: 1.1rem;
}
.ps-empty p {
    color: var(--gray-500);
    margin-bottom: 20px;
    font-size: 0.9rem;
}
.ps-btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary);
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.25s;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    font-size: 0.85rem;
    border: none;
}
.ps-btn-primary:hover {
    color: white;
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .ps-header { padding: 20px; }
    .ps-avatar { width: 56px; height: 56px; font-size: 22px; }
    .ps-title { font-size: 1.2rem; }
    .ps-sub { font-size: 0.85rem; }
    .ps-stat-val { font-size: 1.5rem; }
    .ps-stat-icon { width: 44px; height: 44px; font-size: 18px; }
    .ps-section-title { font-size: 1.2rem; }
    .ps-section-head { flex-direction: column; align-items: flex-start; }
    .ps-act-item { padding: 14px 18px; flex-wrap: wrap; }
    .ps-act-badge { align-self: flex-start; margin-left: 60px; }
    .ps-book-img { height: 240px; }
}
</style>
@endpush