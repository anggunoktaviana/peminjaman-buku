@extends('layouts.app')

@section('title', 'Peminjaman Saya')

@section('content')
<!-- Header -->
<div class="ps-pmj-header" data-aos="fade-down">
    <div class="ps-pmj-header-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="ps-pmj-header-badge">
                    <i class="fas fa-hand-holding-heart"></i> Transaksi Saya
                </span>
                <h1 class="ps-pmj-header-title">Peminjaman Saya</h1>
                <p class="ps-pmj-header-sub">Daftar buku yang sedang dan pernah Anda pinjam</p>
            </div>
            <a href="{{ route('siswa.books') }}" class="ps-pmj-btn-primary">
                <i class="fas fa-plus"></i> Pinjam Buku Lain
            </a>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6" data-aos="fade-up">
        <div class="ps-pmj-stat">
            <div class="ps-pmj-stat-icon icon-primary">
                <i class="fas fa-book-reader"></i>
            </div>
            <div class="ps-pmj-stat-info">
                <span class="ps-pmj-stat-lbl">Sedang Dipinjam</span>
                <h3 class="ps-pmj-stat-val">{{ $peminjaman->filter(function($item) { return $item->approval_status === 'approved' && $item->status === 'dipinjam'; })->count() }}</h3>
                <span class="ps-pmj-stat-note">Buku belum kembali</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="ps-pmj-stat">
            <div class="ps-pmj-stat-icon icon-success">
                <i class="fas fa-check-double"></i>
            </div>
            <div class="ps-pmj-stat-info">
                <span class="ps-pmj-stat-lbl">Sudah Dikembalikan</span>
                <h3 class="ps-pmj-stat-val">{{ $peminjaman->where('status', 'dikembalikan')->count() }}</h3>
                <span class="ps-pmj-stat-note">Selesai dipinjam</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="ps-pmj-stat">
            <div class="ps-pmj-stat-icon icon-danger">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="ps-pmj-stat-info">
                <span class="ps-pmj-stat-lbl">Terlambat</span>
                <h3 class="ps-pmj-stat-val">{{ $peminjaman->filter(function($p) { return $p->status == 'dipinjam' && $p->isOverdue(); })->count() }}</h3>
                <span class="ps-pmj-stat-note text-danger">Melewati batas</span>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
        <div class="ps-pmj-stat">
            <div class="ps-pmj-stat-icon icon-info">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="ps-pmj-stat-info">
                <span class="ps-pmj-stat-lbl">Menunggu Persetujuan</span>
                <h3 class="ps-pmj-stat-val">{{ $peminjaman->where('approval_status', 'pending')->count() }}</h3>
                <span class="ps-pmj-stat-note">Permintaan diproses admin</span>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
@if($peminjaman->count() > 0)
<div class="ps-pmj-filter" data-aos="fade-up">
    <button type="button" class="ps-pmj-filter-btn active" onclick="filterPmj('all', this)">
        <i class="fas fa-list"></i> Semua ({{ $peminjaman->count() }})
    </button>
    <button type="button" class="ps-pmj-filter-btn" onclick="filterPmj('menunggu', this)">
        <i class="fas fa-hourglass-half"></i> Menunggu ({{ $peminjaman->where('approval_status', 'pending')->count() }})
    </button>
    <button type="button" class="ps-pmj-filter-btn" onclick="filterPmj('dipinjam', this)">
        <i class="fas fa-clock"></i> Dipinjam ({{ $peminjaman->filter(function($item) { return $item->approval_status === 'approved' && $item->status === 'dipinjam'; })->count() }})
    </button>
    <button type="button" class="ps-pmj-filter-btn" onclick="filterPmj('ditolak', this)">
        <i class="fas fa-times-circle"></i> Ditolak ({{ $peminjaman->where('approval_status', 'rejected')->count() }})
    </button>
    <button type="button" class="ps-pmj-filter-btn" onclick="filterPmj('dikembalikan', this)">
        <i class="fas fa-check-circle"></i> Dikembalikan ({{ $peminjaman->where('status', 'dikembalikan')->count() }})
    </button>
</div>
@endif

<!-- Loans Grid -->
<div class="row g-4">
    @forelse($peminjaman as $item)
    @php
        $displayStatus = $item->approval_status === 'pending'
            ? 'menunggu'
            : ($item->approval_status === 'rejected' ? 'ditolak' : $item->status);
    @endphp
    <div class="col-lg-6 pmj-item"
         data-status="{{ $displayStatus }}"
         data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 30 }}">
        
        <div class="ps-pmj-card {{ $item->isOverdue() ? 'ps-pmj-card-overdue' : '' }}">
            <!-- Book Cover -->
            <div class="ps-pmj-cover">
                @if($item->book->foto)
                    @php
                        $fotoUrl = Str::startsWith($item->book->foto, ['http://', 'https://']) 
                            ? $item->book->foto 
                            : asset($item->book->foto);
                    @endphp
                    <img src="{{ $fotoUrl }}" alt="{{ $item->book->judul }}"
                         onerror="this.parentElement.innerHTML='<div class=\'ps-pmj-cover-ph\'><i class=\'fas fa-book\'></i></div>'">
                @else
                    <div class="ps-pmj-cover-ph"><i class="fas fa-book"></i></div>
                @endif
                
                <div class="ps-pmj-cover-badges">
                    @if($item->approval_status === 'pending')
                        <span class="ps-pmj-badge badge-pending"><i class="fas fa-hourglass-half"></i> Menunggu Persetujuan</span>
                    @elseif($item->approval_status === 'rejected')
                        <span class="ps-pmj-badge badge-rejected"><i class="fas fa-times-circle"></i> Tidak Disetujui</span>
                    @else
                        <span class="ps-pmj-badge {{ $item->status == 'dipinjam' ? 'badge-active' : 'badge-done' }}">
                            <i class="fas fa-{{ $item->status == 'dipinjam' ? 'clock' : 'check-circle' }}"></i>
                            {{ ucfirst($item->status) }}
                        </span>
                    @endif
                    @if($item->isOverdue())
                        <span class="ps-pmj-badge badge-overdue">
                            <i class="fas fa-exclamation-triangle"></i> Terlambat
                        </span>
                    @endif
                </div>
            </div>
            
            <!-- Info -->
            <div class="ps-pmj-info">
                <h6 class="ps-pmj-title" title="{{ $item->book->judul }}">{{ $item->book->judul }}</h6>
                <p class="ps-pmj-author">
                    <i class="fas fa-pen-nib"></i> {{ $item->book->penulis }}
                </p>
                
                <!-- Dates -->
                <div class="ps-pmj-dates">
                    <div class="ps-pmj-date">
                        <div class="ps-pmj-date-icon icon-primary">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div>
                            <div class="ps-pmj-date-label">Tanggal Pinjam</div>
                            <div class="ps-pmj-date-value">{{ $item->tanggal_pinjam->format('d M Y') }}</div>
                        </div>
                    </div>
                    
                    <i class="fas fa-arrow-right ps-pmj-arrow"></i>
                    
                    <div class="ps-pmj-date">
                        <div class="ps-pmj-date-icon icon-success">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div>
                            <div class="ps-pmj-date-label">{{ $item->approval_status === 'pending' ? 'Estimasi Kembali' : 'Tanggal Kembali' }}</div>
                            <div class="ps-pmj-date-value">{{ $item->tanggal_kembali->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Duration -->
                <div class="ps-pmj-duration">
                    <i class="fas fa-hourglass-half"></i>
                    Durasi: <strong>{{ $item->tanggal_pinjam->diffInDays($item->tanggal_kembali) }} hari</strong>
                </div>

                @php($currentFine = $item->currentFineAmount())
                @if($item->isOverdue() || $currentFine > 0 || $item->denda_dibayar_at)
                    <div class="alert {{ $item->denda_dibayar_at ? 'alert-success' : 'alert-warning' }} py-2">
                        Denda keterlambatan: <strong>Rp{{ number_format($currentFine, 0, ',', '.') }}</strong>
                        @if($item->denda_dibayar_at)
                            <span class="ms-1">Lunas</span>
                        @elseif($item->status === 'dikembalikan')
                            <span class="ms-1">Belum dibayar</span>
                        @elseif($currentFine > 0)
                            <span class="ms-1">Denda berjalan Rp2.000 per hari keterlambatan.</span>
                        @else
                            <span class="ms-1">Denda dihitung Rp2.000 per hari keterlambatan.</span>
                        @endif
                    </div>
                @endif
                
                <!-- Action -->
                <div class="ps-pmj-action">
                    @if($item->approval_status === 'pending')
                        <div class="ps-pmj-btn-done">
                            <i class="fas fa-hourglass-half"></i> Menunggu persetujuan admin
                        </div>
                    @elseif($item->approval_status === 'rejected')
                        <div class="ps-pmj-btn-done">
                            <i class="fas fa-times-circle"></i> Permintaan tidak disetujui admin
                        </div>
                    @elseif($item->status === 'dipinjam')
                        <div class="ps-pmj-btn-done">
                            <i class="fas fa-info-circle"></i> Pengembalian hanya dapat diproses oleh admin
                        </div>
                    @else
                        <div class="ps-pmj-btn-done">
                            <i class="fas fa-check-circle"></i> Sudah Dikembalikan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="ps-pmj-empty">
            <div class="ps-pmj-empty-icon">
                <i class="fas fa-book-reader"></i>
            </div>
            <h4>Belum Ada Peminjaman</h4>
            <p>Yuk mulai pinjam buku pertamamu dan jelajahi dunia baru!</p>
            <a href="{{ route('siswa.books') }}" class="ps-pmj-btn-primary">
                <i class="fas fa-book"></i> Jelajahi Buku
            </a>
        </div>
    </div>
    @endforelse
</div>

<!-- No Result -->
<div class="ps-pmj-empty" id="pmjNoResult" style="display: none; margin-top: 24px;">
    <div class="ps-pmj-empty-icon">
        <i class="fas fa-search"></i>
    </div>
    <h4>Tidak Ditemukan</h4>
    <p>Tidak ada peminjaman dengan filter yang Anda pilih</p>
</div>

<style>
/* ==================== VARIABEL WARNA ==================== */
:root {
    --primary: #2563eb;
    --primary-soft: #eff6ff;
    --success: #059669;
    --success-soft: #ecfdf5;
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
.icon-danger  { background: var(--danger-soft); color: var(--danger); }

/* ==================== HEADER ==================== */
.ps-pmj-header {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    padding: 24px 26px;
    margin-bottom: 20px;
}
.ps-pmj-header-badge {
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
.ps-pmj-header-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 6px 0;
    letter-spacing: -0.4px;
    line-height: 1.2;
}
.ps-pmj-header-sub {
    color: var(--gray-500);
    font-size: 0.9rem;
    margin: 0;
}
.ps-pmj-btn-primary {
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
.ps-pmj-btn-primary:hover {
    color: white;
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}

/* ==================== STATS ==================== */
.ps-pmj-stat {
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
.ps-pmj-stat:hover {
    border-color: var(--gray-300);
    box-shadow: 0 4px 16px -4px rgba(0,0,0,0.06);
    transform: translateY(-2px);
}
.ps-pmj-stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}
.ps-pmj-stat-info { min-width: 0; flex-grow: 1; }
.ps-pmj-stat-lbl {
    display: block;
    color: var(--gray-500);
    font-size: 0.78rem;
    font-weight: 500;
    margin-bottom: 4px;
}
.ps-pmj-stat-val {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 3px 0;
    line-height: 1.05;
    letter-spacing: -0.5px;
}
.ps-pmj-stat-note {
    color: var(--gray-500);
    font-size: 0.75rem;
}
.text-danger { color: var(--danger) !important; }

/* ==================== FILTER ==================== */
.ps-pmj-filter {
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
.ps-pmj-filter-btn {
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
.ps-pmj-filter-btn:hover {
    background: var(--gray-50);
    color: var(--primary);
}
.ps-pmj-filter-btn.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

/* ==================== LOAN CARD ==================== */
.ps-pmj-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--gray-200);
    transition: all 0.3s ease;
    display: flex;
    height: 100%;
    min-height: 300px;
}
.ps-pmj-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -8px rgba(0,0,0,0.1);
    border-color: var(--gray-300);
}
.ps-pmj-card-overdue {
    border-color: #fecaca;
    background: linear-gradient(180deg, #ffffff 0%, #fef2f2 100%);
}
.ps-pmj-cover {
    width: 180px;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
    background: var(--gray-100);
}
.ps-pmj-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}
.ps-pmj-card:hover .ps-pmj-cover img {
    transform: scale(1.05);
}
.ps-pmj-cover-ph {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: var(--gray-300);
    font-size: 50px;
}
.ps-pmj-cover-badges {
    position: absolute;
    top: 12px;
    left: 12px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.ps-pmj-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    width: fit-content;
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

.ps-pmj-info {
    flex: 1;
    padding: 18px;
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.ps-pmj-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.ps-pmj-author {
    font-size: 0.8rem;
    color: var(--gray-500);
    margin: 0 0 14px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.ps-pmj-author i { color: var(--primary); font-size: 11px; }

.ps-pmj-dates {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    background: var(--gray-50);
    border-radius: 10px;
    border: 1px solid var(--gray-100);
    margin-bottom: 12px;
}
.ps-pmj-date {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
    min-width: 0;
}
.ps-pmj-date-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    flex-shrink: 0;
}
.ps-pmj-date-label {
    font-size: 9px;
    color: var(--gray-500);
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.ps-pmj-date-value {
    font-size: 12px;
    color: var(--gray-900);
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.ps-pmj-arrow {
    color: var(--gray-300);
    font-size: 10px;
}

.ps-pmj-duration {
    background: var(--primary-soft);
    color: var(--primary);
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-bottom: 14px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    width: fit-content;
}

.ps-pmj-action {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--gray-100);
}
.ps-pmj-btn-return {
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 600;
    background: var(--primary);
    color: white;
    border: none;
    cursor: pointer;
    transition: all 0.25s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    font-family: inherit;
}
.ps-pmj-btn-return:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}
.ps-pmj-btn-done {
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 600;
    background: var(--success-soft);
    color: var(--success);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
}

/* ==================== EMPTY ==================== */
.ps-pmj-empty {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid var(--gray-200);
}
.ps-pmj-empty-icon {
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
.ps-pmj-empty h4 {
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 8px;
    font-size: 1.1rem;
}
.ps-pmj-empty p {
    color: var(--gray-500);
    font-size: 0.9rem;
    margin-bottom: 20px;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .ps-pmj-header { padding: 20px; }
    .ps-pmj-header-title { font-size: 1.2rem; }
    .ps-pmj-stat-val { font-size: 1.5rem; }
    .ps-pmj-stat-icon { width: 44px; height: 44px; font-size: 18px; }
    .ps-pmj-filter { width: 100%; }
    .ps-pmj-filter-btn { flex: 1; justify-content: center; padding: 8px 10px; font-size: 0.75rem; }
    .ps-pmj-card { flex-direction: column; min-height: auto; }
    .ps-pmj-cover { width: 100%; height: 200px; }
    .ps-pmj-dates { flex-direction: column; align-items: flex-start; }
    .ps-pmj-arrow { display: none; }
    .ps-pmj-date { width: 100%; }
}
</style>

<script>
function filterPmj(filter, btn) {
    document.querySelectorAll('.ps-pmj-filter-btn').forEach(function(b) {
        b.classList.remove('active');
    });
    btn.classList.add('active');
    
    var items = document.querySelectorAll('.pmj-item');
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
    
    var noResult = document.getElementById('pmjNoResult');
    if (noResult) {
        noResult.style.display = (visible === 0 && items.length > 0) ? 'block' : 'none';
    }
}
</script>
@endsection