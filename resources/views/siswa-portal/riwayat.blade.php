@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')
<!-- Header -->
<div class="ps-rw-header" data-aos="fade-down">
    <div class="ps-rw-header-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="ps-rw-header-badge">
                    <i class="fas fa-history"></i> Riwayat Saya
                </span>
                <h1 class="ps-rw-header-title">Riwayat Peminjaman</h1>
                <p class="ps-rw-header-sub">Semua riwayat peminjaman buku Anda tercatat di sini</p>
            </div>
            <a href="{{ route('siswa.books') }}" class="ps-rw-btn-primary">
                <i class="fas fa-plus"></i> Pinjam Buku
            </a>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="ps-rw-stat">
            <div class="ps-rw-stat-icon icon-primary">
                <i class="fas fa-book-reader"></i>
            </div>
            <div class="ps-rw-stat-info">
                <span class="ps-rw-stat-lbl">Sedang Dipinjam</span>
                <h3 class="ps-rw-stat-val">{{ $peminjaman->filter(function($item) { return $item->approval_status === 'approved' && $item->status === 'dipinjam'; })->count() }}</h3>
                <span class="ps-rw-stat-note">Buku belum kembali</span>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="ps-rw-stat">
            <div class="ps-rw-stat-icon icon-success">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="ps-rw-stat-info">
                <span class="ps-rw-stat-lbl">Sudah Dikembalikan</span>
                <h3 class="ps-rw-stat-val">{{ $peminjaman->where('status', 'dikembalikan')->count() }}</h3>
                <span class="ps-rw-stat-note">Selesai dipinjam</span>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="ps-rw-stat">
            <div class="ps-rw-stat-icon icon-info">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="ps-rw-stat-info">
                <span class="ps-rw-stat-lbl">Total Peminjaman</span>
                <h3 class="ps-rw-stat-val">{{ $peminjaman->count() }}</h3>
                <span class="ps-rw-stat-note">Semua transaksi</span>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
@if($peminjaman->count() > 0)
<div class="ps-rw-filter" data-aos="fade-up">
    <button type="button" class="ps-rw-filter-btn active" onclick="filterRiw('all', this)">
        <i class="fas fa-list"></i> Semua ({{ $peminjaman->count() }})
    </button>
    <button type="button" class="ps-rw-filter-btn" onclick="filterRiw('menunggu', this)">
        <i class="fas fa-hourglass-half"></i> Menunggu ({{ $peminjaman->where('approval_status', 'pending')->count() }})
    </button>
    <button type="button" class="ps-rw-filter-btn" onclick="filterRiw('dipinjam', this)">
        <i class="fas fa-clock"></i> Dipinjam ({{ $peminjaman->filter(function($item) { return $item->approval_status === 'approved' && $item->status === 'dipinjam'; })->count() }})
    </button>
    <button type="button" class="ps-rw-filter-btn" onclick="filterRiw('ditolak', this)">
        <i class="fas fa-times-circle"></i> Ditolak ({{ $peminjaman->where('approval_status', 'rejected')->count() }})
    </button>
    <button type="button" class="ps-rw-filter-btn" onclick="filterRiw('dikembalikan', this)">
        <i class="fas fa-check-circle"></i> Dikembalikan ({{ $peminjaman->where('status', 'dikembalikan')->count() }})
    </button>
</div>
@endif

<!-- Timeline -->
<div class="ps-rw-timeline" data-aos="fade-up">
    @if($peminjaman->count() > 0)
        @foreach($peminjaman as $index => $item)
        @php
            $displayStatus = $item->approval_status === 'pending'
                ? 'menunggu'
                : ($item->approval_status === 'rejected' ? 'ditolak' : $item->status);
        @endphp
        <div class="ps-rw-item"
             data-status="{{ $displayStatus }}"
             data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 30 }}">
            
            <!-- Timeline Dot -->
            <div class="ps-rw-line">
                <div class="ps-rw-dot {{ $item->approval_status === 'pending' || ($item->approval_status === 'approved' && $item->status == 'dipinjam') ? 'dot-active' : 'dot-done' }}">
                    <i class="fas fa-{{ $item->approval_status === 'pending' ? 'hourglass-half' : ($item->approval_status === 'rejected' ? 'times' : ($item->status == 'dipinjam' ? 'book-reader' : 'check')) }}"></i>
                </div>
            </div>
            
            <!-- Content -->
            <div class="ps-rw-content">
                <div class="ps-rw-card {{ $item->isOverdue() ? 'card-overdue' : '' }}">
                    <!-- Header -->
                    <div class="ps-rw-card-head">
                        <div class="ps-rw-book">
                            <div class="ps-rw-book-cover">
                                @if($item->book->foto)
                                    @php
                                        $fotoUrl = Str::startsWith($item->book->foto, ['http://', 'https://']) 
                                            ? $item->book->foto 
                                            : asset($item->book->foto);
                                    @endphp
                                    <img src="{{ $fotoUrl }}" alt="{{ $item->book->judul }}"
                                         onerror="this.parentElement.innerHTML='<i class=\'fas fa-book\'></i>'">
                                @else
                                    <i class="fas fa-book"></i>
                                @endif
                            </div>
                            <div>
                                <h6 class="ps-rw-book-title">{{ $item->book->judul }}</h6>
                                <p class="ps-rw-book-author">
                                    <i class="fas fa-pen-nib"></i> {{ $item->book->penulis }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="ps-rw-badges">
                            @if($item->approval_status === 'pending')
                                <span class="ps-rw-badge badge-pending"><i class="fas fa-hourglass-half"></i> Menunggu Persetujuan</span>
                            @elseif($item->approval_status === 'rejected')
                                <span class="ps-rw-badge badge-rejected"><i class="fas fa-times-circle"></i> Tidak Disetujui</span>
                            @else
                                <span class="ps-rw-badge {{ $item->status == 'dipinjam' ? 'badge-active' : 'badge-done' }}">
                                    <i class="fas fa-{{ $item->status == 'dipinjam' ? 'clock' : 'check-circle' }}"></i>
                                    {{ ucfirst($item->status) }}
                                </span>
                            @endif
                            @if($item->isOverdue())
                                <span class="ps-rw-badge badge-overdue">
                                    <i class="fas fa-exclamation-triangle"></i> Terlambat
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Dates -->
                    <div class="ps-rw-dates">
                        <div class="ps-rw-date">
                            <div class="ps-rw-date-icon icon-primary">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div>
                                <div class="ps-rw-date-label">Tanggal Pinjam</div>
                                <div class="ps-rw-date-value">{{ $item->tanggal_pinjam->format('d M Y') }}</div>
                            </div>
                        </div>
                        
                        <i class="fas fa-arrow-right ps-rw-arrow"></i>
                        
                        <div class="ps-rw-date">
                            <div class="ps-rw-date-icon icon-success">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <div class="ps-rw-date-label">Tanggal Kembali</div>
                                <div class="ps-rw-date-value">{{ $item->tanggal_kembali->format('d M Y') }}</div>
                            </div>
                        </div>
                        
                        <div class="ps-rw-duration">
                            <i class="fas fa-hourglass-half"></i>
                            {{ $item->tanggal_pinjam->diffInDays($item->tanggal_kembali) }} hari
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    @else
        <div class="ps-rw-empty">
            <div class="ps-rw-empty-icon">
                <i class="fas fa-history"></i>
            </div>
            <h4>Belum Ada Riwayat</h4>
            <p>Yuk mulai pinjam buku pertamamu dan jelajahi dunia baru!</p>
            <a href="{{ route('siswa.books') }}" class="ps-rw-btn-primary">
                <i class="fas fa-book"></i> Jelajahi Buku
            </a>
        </div>
    @endif
</div>

<!-- No Result -->
<div class="ps-rw-empty" id="riwNoResult" style="display: none;">
    <div class="ps-rw-empty-icon">
        <i class="fas fa-search"></i>
    </div>
    <h4>Tidak Ditemukan</h4>
    <p>Tidak ada riwayat dengan filter yang Anda pilih</p>
</div>

<style>
/* ==================== VARIABEL WARNA ==================== */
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

/* Icon helpers */
.icon-primary { background: var(--primary-soft); color: var(--primary); }
.icon-success { background: var(--success-soft); color: var(--success); }
.icon-info    { background: var(--info-soft); color: var(--info); }

/* ==================== HEADER ==================== */
.ps-rw-header {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    padding: 24px 26px;
    margin-bottom: 20px;
}
.ps-rw-header-badge {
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
.ps-rw-header-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 6px 0;
    letter-spacing: -0.4px;
    line-height: 1.2;
}
.ps-rw-header-sub {
    color: var(--gray-500);
    font-size: 0.9rem;
    margin: 0;
}
.ps-rw-btn-primary {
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
}
.ps-rw-btn-primary:hover {
    color: white;
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}

/* ==================== STATS ==================== */
.ps-rw-stat {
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
.ps-rw-stat:hover {
    border-color: var(--gray-300);
    box-shadow: 0 4px 16px -4px rgba(0,0,0,0.06);
    transform: translateY(-2px);
}
.ps-rw-stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.ps-rw-stat-info { min-width: 0; flex-grow: 1; }
.ps-rw-stat-lbl {
    display: block;
    color: var(--gray-500);
    font-size: 0.78rem;
    font-weight: 500;
    margin-bottom: 4px;
}
.ps-rw-stat-val {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 3px 0;
    line-height: 1.05;
    letter-spacing: -0.5px;
}
.ps-rw-stat-note {
    color: var(--gray-500);
    font-size: 0.75rem;
}

/* ==================== FILTER ==================== */
.ps-rw-filter {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 24px;
    padding: 8px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid var(--gray-200);
    width: fit-content;
}
.ps-rw-filter-btn {
    padding: 8px 16px;
    border-radius: 8px;
    border: 1px solid transparent;
    background: transparent;
    color: var(--gray-500);
    font-weight: 600;
    font-size: 0.82rem;
    cursor: pointer;
    transition: all 0.25s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: inherit;
}
.ps-rw-filter-btn:hover {
    background: var(--gray-50);
    color: var(--primary);
}
.ps-rw-filter-btn.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

/* ==================== TIMELINE ==================== */
.ps-rw-timeline {
    position: relative;
}
.ps-rw-item {
    display: flex;
    gap: 20px;
    position: relative;
    padding-bottom: 24px;
}
.ps-rw-item:last-child {
    padding-bottom: 0;
}
.ps-rw-line {
    position: relative;
    flex-shrink: 0;
}
.ps-rw-item:not(:last-child) .ps-rw-line::after {
    content: '';
    position: absolute;
    top: 60px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: calc(100% + 5px);
    background: linear-gradient(180deg, var(--gray-200), transparent);
}
.ps-rw-dot {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    position: relative;
    z-index: 2;
}
.dot-active {
    background: var(--warning-soft);
    color: var(--warning);
}
.dot-done {
    background: var(--success-soft);
    color: var(--success);
}
.ps-rw-content {
    flex: 1;
    min-width: 0;
}
.ps-rw-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid var(--gray-200);
    transition: all 0.25s;
}
.ps-rw-card:hover {
    border-color: var(--gray-300);
    box-shadow: 0 8px 24px -8px rgba(0,0,0,0.1);
}
.ps-rw-card.card-overdue {
    border-color: #fecaca;
    background: linear-gradient(180deg, #ffffff 0%, #fef2f2 100%);
}

/* Card Header */
.ps-rw-card-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 16px;
    flex-wrap: wrap;
}
.ps-rw-book {
    display: flex;
    gap: 14px;
    align-items: center;
    flex: 1;
    min-width: 0;
}
.ps-rw-book-cover {
    width: 48px;
    height: 64px;
    border-radius: 8px;
    background: var(--gray-100);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-400);
    font-size: 20px;
    flex-shrink: 0;
    overflow: hidden;
    border: 1px solid var(--gray-200);
}
.ps-rw-book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.ps-rw-book-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.ps-rw-book-author {
    font-size: 0.8rem;
    color: var(--gray-500);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}
.ps-rw-book-author i {
    color: var(--primary);
    font-size: 11px;
}
.ps-rw-badges {
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex-shrink: 0;
}
.ps-rw-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    white-space: nowrap;
}
.badge-active { background: var(--warning-soft); color: var(--warning); }
.badge-done { background: var(--success-soft); color: var(--success); }
.badge-pending { background: var(--primary-soft); color: var(--primary); }
.badge-rejected { background: #fee2e2; color: #b91c1c; }
.badge-overdue { background: var(--danger-soft); color: var(--danger); animation: pulseBadge 1.5s infinite; }
@keyframes pulseBadge {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.03); }
}

/* Dates */
.ps-rw-dates {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 14px;
    background: var(--gray-50);
    border-radius: 10px;
    border: 1px solid var(--gray-100);
    flex-wrap: wrap;
}
.ps-rw-date {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    min-width: 130px;
}
.ps-rw-date-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
}
.ps-rw-date-label {
    font-size: 9px;
    color: var(--gray-500);
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.ps-rw-date-value {
    font-size: 12px;
    color: var(--gray-900);
    font-weight: 700;
    margin-top: 2px;
}
.ps-rw-arrow {
    color: var(--gray-300);
    font-size: 10px;
}
.ps-rw-duration {
    background: var(--primary-soft);
    color: var(--primary);
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

/* ==================== EMPTY ==================== */
.ps-rw-empty {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid var(--gray-200);
}
.ps-rw-empty-icon {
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
.ps-rw-empty h4 {
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 8px;
    font-size: 1.1rem;
}
.ps-rw-empty p {
    color: var(--gray-500);
    font-size: 0.9rem;
    margin-bottom: 20px;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .ps-rw-header { padding: 20px; }
    .ps-rw-header-title { font-size: 1.2rem; }
    .ps-rw-stat-val { font-size: 1.5rem; }
    .ps-rw-stat-icon { width: 44px; height: 44px; font-size: 18px; }
    .ps-rw-filter { width: 100%; }
    .ps-rw-filter-btn { flex: 1; justify-content: center; padding: 8px 10px; font-size: 0.75rem; }
    .ps-rw-item { gap: 12px; }
    .ps-rw-dot { width: 40px; height: 40px; font-size: 15px; border-radius: 10px; }
    .ps-rw-item:not(:last-child) .ps-rw-line::after { top: 48px; }
    .ps-rw-card { padding: 16px; }
    .ps-rw-dates { flex-direction: column; align-items: flex-start; }
    .ps-rw-date { width: 100%; }
    .ps-rw-arrow { display: none; }
    .ps-rw-duration { align-self: flex-start; }
}
</style>

<script>
function filterRiw(filter, btn) {
    document.querySelectorAll('.ps-rw-filter-btn').forEach(function(b) {
        b.classList.remove('active');
    });
    btn.classList.add('active');
    
    var items = document.querySelectorAll('.ps-rw-item');
    var visible = 0;
    
    items.forEach(function(item) {
        var status = item.getAttribute('data-status');
        
        if (filter === 'all' || status === filter) {
            item.style.display = '';
            visible++;
        } else {
            item.style.display = 'none';
        }
    });
    
    var noResult = document.getElementById('riwNoResult');
    if (noResult) {
        noResult.style.display = (visible === 0 && items.length > 0) ? 'block' : 'none';
    }
}
</script>
@endsection