@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
<!-- Header -->
<div class="pj-header" data-aos="fade-down">
    <div class="pj-header-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="pj-header-badge">
                    <i class="fas fa-circle"></i> Manajemen Transaksi
                </span>
                <h1 class="pj-header-title">Data Peminjaman</h1>
                <p class="pj-header-sub">Kelola transaksi peminjaman dan pengembalian buku</p>
            </div>
            <a href="{{ route('peminjamen.create') }}" class="pj-btn-primary">
                <i class="fas fa-plus"></i> Tambah Peminjaman
            </a>
        </div>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-3">
    <div class="col-xl-3 col-md-6" data-aos="fade-up">
        <div class="pj-stat">
            <div class="pj-stat-icon icon-primary">
                <i class="fas fa-bookmark"></i>
            </div>
            <div class="pj-stat-info">
                <span class="pj-stat-lbl">Total Transaksi</span>
                <h3 class="pj-stat-val">{{ $peminjamen->count() }}</h3>
                <span class="pj-stat-note">Semua transaksi</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="50">
        <div class="pj-stat">
            <div class="pj-stat-icon icon-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="pj-stat-info">
                <span class="pj-stat-lbl">Sedang Dipinjam</span>
                <h3 class="pj-stat-val">{{ $peminjamen->where('approval_status', 'approved')->where('status', 'dipinjam')->count() }}</h3>
                <span class="pj-stat-note">Buku belum kembali</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="pj-stat">
            <div class="pj-stat-icon icon-success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="pj-stat-info">
                <span class="pj-stat-lbl">Dikembalikan</span>
                <h3 class="pj-stat-val">{{ $peminjamen->where('status', 'dikembalikan')->count() }}</h3>
                <span class="pj-stat-note">Selesai dipinjam</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
        <div class="pj-stat">
            <div class="pj-stat-icon icon-danger">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="pj-stat-info">
                <span class="pj-stat-lbl">Terlambat</span>
                <h3 class="pj-stat-val">{{ $peminjamen->filter(function($p) { return $p->approval_status === 'approved' && $p->status == 'dipinjam' && $p->isOverdue(); })->count() }}</h3>
                <span class="pj-stat-note text-danger">Melewati batas</span>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="pj-filter" data-aos="fade-up">
    <div class="pj-search">
        <i class="fas fa-search"></i>
        <input type="text" id="searchPeminjaman" placeholder="Cari nama peminjam atau judul buku...">
    </div>
    <div class="pj-filter-pills">
        <button type="button" class="pj-pill active" onclick="filterPj('all', this)">
            <i class="fas fa-list"></i> Semua
        </button>
        <button type="button" class="pj-pill" onclick="filterPj('menunggu', this)">
            <i class="fas fa-hourglass-half"></i> Menunggu Persetujuan ({{ $peminjamen->where('approval_status', 'pending')->count() }})
        </button>
        <button type="button" class="pj-pill" onclick="filterPj('ditolak', this)">
            <i class="fas fa-times-circle"></i> Tidak Disetujui ({{ $peminjamen->where('approval_status', 'rejected')->count() }})
        </button>
        <button type="button" class="pj-pill" onclick="filterPj('dipinjam', this)">
            <i class="fas fa-clock"></i> Dipinjam
        </button>
        <button type="button" class="pj-pill" onclick="filterPj('dikembalikan', this)">
            <i class="fas fa-check-circle"></i> Dikembalikan
        </button>
    </div>
</div>

<!-- Cards -->
<div class="row g-4">
    @forelse($peminjamen as $item)
    @php
        $displayStatus = $item->approval_status === 'pending'
            ? 'menunggu'
            : ($item->approval_status === 'rejected' ? 'ditolak' : $item->status);
    @endphp
    <div class="col-xl-6 pj-item"
         data-status="{{ $displayStatus }}"
         data-search="{{ strtolower(($item->siswa->nama ?? $item->nama_peminjam ?? '') . ' ' . ($item->book->judul ?? '')) }}"
         data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 30 }}">
        
        <div class="pj-card {{ $item->isOverdue() ? 'pj-card-overdue' : '' }}">
            <!-- Cover -->
            <div class="pj-cover">
                @if($item->book->foto)
                    @php
                        $fotoUrl = Str::startsWith($item->book->foto, ['http://', 'https://']) 
                            ? $item->book->foto 
                            : asset($item->book->foto);
                    @endphp
                    <img src="{{ $fotoUrl }}" alt="{{ $item->book->judul }}"
                         onerror="this.parentElement.innerHTML='<div class=\'pj-cover-ph\'><i class=\'fas fa-book\'></i></div>'">
                @else
                    <div class="pj-cover-ph"><i class="fas fa-book"></i></div>
                @endif
                
                <div class="pj-cover-badges">
                    @if($item->approval_status === 'pending')
                        <span class="pj-badge badge-pending"><i class="fas fa-hourglass-half"></i> Menunggu Persetujuan</span>
                    @elseif($item->approval_status === 'rejected')
                        <span class="pj-badge badge-rejected"><i class="fas fa-times-circle"></i> Tidak Disetujui</span>
                    @else
                        <span class="pj-badge {{ $item->status == 'dipinjam' ? 'badge-active' : 'badge-done' }}">
                            <i class="fas fa-{{ $item->status == 'dipinjam' ? 'clock' : 'check-circle' }}"></i>
                            {{ ucfirst($item->status) }}
                        </span>
                    @endif
                    @if($item->isOverdue())
                        <span class="pj-badge badge-overdue">
                            <i class="fas fa-exclamation-triangle"></i> Terlambat
                        </span>
                    @endif
                </div>
            </div>
            
            <!-- Info -->
            <div class="pj-info">
                <h6 class="pj-title" title="{{ $item->book->judul }}">{{ $item->book->judul }}</h6>
                <p class="pj-author">
                    <i class="fas fa-pen-nib"></i> {{ $item->book->penulis }}
                </p>
                
                <!-- Peminjam -->
                <div class="pj-person">
                    <div class="pj-person-avatar">
                        {{ Str::substr($item->siswa->nama ?? $item->nama_peminjam ?? 'A', 0, 1) }}
                    </div>
                    <div>
                        <div class="pj-person-label">Peminjam</div>
                        <div class="pj-person-name">{{ $item->siswa->nama ?? $item->nama_peminjam ?? '-' }}</div>
                    </div>
                </div>
                
                <!-- Dates -->
                <div class="pj-dates">
                    <div class="pj-date">
                        <div class="pj-date-icon icon-primary">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div>
                            <div class="pj-date-label">Pinjam</div>
                            <div class="pj-date-value">{{ $item->tanggal_pinjam->format('d M Y') }}</div>
                        </div>
                    </div>
                    
                    <i class="fas fa-arrow-right pj-arrow"></i>
                    
                    <div class="pj-date">
                        <div class="pj-date-icon icon-success">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div>
                            <div class="pj-date-label">Kembali</div>
                            <div class="pj-date-value">{{ $item->tanggal_kembali->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>

                @php($currentFine = $item->currentFineAmount())
                @if($item->isOverdue() || $currentFine > 0 || $item->denda_dibayar_at)
                    <div class="alert {{ $item->denda_dibayar_at ? 'alert-success' : 'alert-warning' }} py-2 mb-3">
                        Denda keterlambatan: <strong>Rp{{ number_format($currentFine, 0, ',', '.') }}</strong>
                        @if($item->denda_dibayar_at)
                            <span class="ms-1">Lunas</span>
                        @elseif($item->status === 'dikembalikan')
                            <span class="ms-1">Belum dibayar</span>
                            <form action="{{ route('peminjamen.pay-fine', $item) }}" method="POST" class="mt-2">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success btn-sm">
                                    Tandai sudah dibayar
                                </button>
                            </form>
                        @else
                            <span class="ms-1">Denda dihitung Rp2.000 per hari keterlambatan.</span>
                        @endif
                    </div>
                @endif
                
                <!-- Actions -->
                <div class="pj-actions">
                    @if($item->approval_status === 'pending')
                        <form action="{{ route('peminjamen.approve', $item) }}" method="POST" class="flex-fill">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="pj-btn pj-btn-edit" style="width: 100%;">
                                <i class="fas fa-check"></i> Setujui
                            </button>
                        </form>
                        <form action="{{ route('peminjamen.reject', $item) }}" method="POST" class="flex-fill">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="pj-btn pj-btn-delete" style="width: 100%;">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </form>
                    @elseif($item->approval_status === 'approved' && $item->status === 'dipinjam')
                        <form action="{{ route('peminjamen.return', $item) }}" method="POST" class="flex-fill">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="pj-btn pj-btn-edit" style="width: 100%;">
                                <i class="fas fa-undo"></i> Tandai Dikembalikan
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('peminjamen.edit', $item) }}" class="pj-btn pj-btn-edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('peminjamen.destroy', $item) }}" method="POST" class="flex-fill">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="pj-btn pj-btn-delete" style="width: 100%;"
                                onclick="showConfirm('Yakin ingin menghapus peminjaman ini?', function() { this.closest('form').submit(); }.bind(this), 'Hapus Peminjaman')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="pj-empty">
            <div class="pj-empty-icon">
                <i class="fas fa-hand-holding-heart"></i>
            </div>
            <h4>Belum Ada Data Peminjaman</h4>
            <p>Belum ada transaksi peminjaman yang tercatat</p>
            <a href="{{ route('peminjamen.create') }}" class="pj-btn-primary">
                <i class="fas fa-plus"></i> Tambah Peminjaman
            </a>
        </div>
    </div>
    @endforelse
</div>

<!-- No Result -->
<div class="pj-empty" id="pjNoResult" style="display: none; margin-top: 24px;">
    <div class="pj-empty-icon">
        <i class="fas fa-search"></i>
    </div>
    <h4>Tidak Ditemukan</h4>
    <p>Tidak ada peminjaman dengan filter atau pencarian Anda</p>
</div>

<style>
/* ==================== VARIABEL WARNA DASHBOARD ==================== */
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

/* ==================== HEADER ==================== */
.pj-header {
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
.pj-header-content { flex: 1; min-width: 240px; }
.pj-header-badge {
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
.pj-header-badge i { font-size: 6px; animation: pulse 2s infinite; }
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
.pj-header-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 6px 0;
    letter-spacing: -0.4px;
    line-height: 1.2;
}
.pj-header-sub {
    color: var(--gray-500);
    font-size: 0.9rem;
    margin: 0;
    line-height: 1.5;
}
.pj-btn-primary {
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
.pj-btn-primary:hover {
    color: white;
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}

/* ==================== STATS ==================== */
.pj-stat {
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
.pj-stat:hover {
    border-color: var(--gray-300);
    box-shadow: 0 4px 16px -4px rgba(0,0,0,0.06);
    transform: translateY(-2px);
}
.pj-stat-icon {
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
.icon-warning { background: var(--warning-soft); color: var(--warning); }
.icon-danger  { background: var(--danger-soft); color: var(--danger); }

.pj-stat-info { min-width: 0; flex-grow: 1; }
.pj-stat-lbl {
    display: block;
    color: var(--gray-500);
    font-size: 0.78rem;
    font-weight: 500;
    margin-bottom: 4px;
}
.pj-stat-val {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0 0 3px 0;
    line-height: 1.05;
    letter-spacing: -0.5px;
}
.pj-stat-note {
    color: var(--gray-500);
    font-size: 0.75rem;
}
.pj-stat-note.text-danger {
    color: var(--danger);
    font-weight: 500;
}

/* ==================== FILTER ==================== */
.pj-filter {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
    background: #fff;
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 20px;
    border: 1px solid var(--gray-200);
}
.pj-search {
    position: relative;
    flex: 1;
    min-width: 240px;
}
.pj-search i {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray-400);
    font-size: 14px;
}
.pj-search input {
    width: 100%;
    padding: 10px 16px 10px 42px;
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
.pj-search input::placeholder { color: var(--gray-400); font-weight: 400; }
.pj-search input:focus {
    border-color: var(--primary);
    background: white;
    box-shadow: 0 0 0 4px var(--primary-soft);
}
.pj-filter-pills { display: flex; gap: 8px; flex-wrap: wrap; }
.pj-pill {
    padding: 8px 16px;
    border-radius: 8px;
    border: 1px solid var(--gray-200);
    background: white;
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
.pj-pill:hover { border-color: var(--primary); color: var(--primary); }
.pj-pill.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

/* ==================== LOAN CARD ==================== */
.pj-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--gray-200);
    transition: all 0.3s ease;
    display: flex;
    height: 100%;
    min-height: 320px;
}
.pj-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -8px rgba(0,0,0,0.1);
    border-color: var(--gray-300);
}
.pj-card-overdue {
    border-color: #fecaca;
    background: linear-gradient(180deg, #ffffff 0%, #fef2f2 100%);
}
.pj-cover {
    width: 180px;
    flex-shrink: 0;
    position: relative;
    overflow: hidden;
    background: var(--gray-100);
}
.pj-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s;
}
.pj-card:hover .pj-cover img { transform: scale(1.05); }
.pj-cover-ph {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: var(--gray-300);
    font-size: 50px;
}
.pj-cover-badges {
    position: absolute;
    top: 10px;
    left: 10px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.pj-badge {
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
.badge-active { background: #fef3c7; color: #b45309; }
.badge-done { background: #d1fae5; color: #065f46; }
.badge-pending { background: #dbeafe; color: #1d4ed8; }
.badge-rejected { background: #fee2e2; color: #b91c1c; }
.badge-overdue { background: #fee2e2; color: #991b1b; animation: pulseBadge 1.5s infinite; }
@keyframes pulseBadge {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.03); }
}

.pj-info {
    flex: 1;
    padding: 18px;
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.pj-title {
    font-size: 1rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    letter-spacing: -0.3px;
}
.pj-author {
    font-size: 0.8rem;
    color: var(--gray-500);
    margin: 0 0 12px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.pj-author i { color: var(--primary); font-size: 11px; }

.pj-person {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    background: var(--gray-50);
    border-radius: 8px;
    margin-bottom: 10px;
    border: 1px solid var(--gray-100);
}
.pj-person-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--primary);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
    flex-shrink: 0;
}
.pj-person-label {
    font-size: 9px;
    color: var(--gray-500);
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.pj-person-name {
    font-size: 0.85rem;
    color: var(--gray-900);
    font-weight: 700;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.pj-dates {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    background: var(--gray-50);
    border-radius: 8px;
    margin-bottom: 12px;
    border: 1px solid var(--gray-100);
}
.pj-date {
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
    min-width: 0;
}
.pj-date-icon {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    flex-shrink: 0;
}
.pj-date-label {
    font-size: 9px;
    color: var(--gray-500);
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.pj-date-value {
    font-size: 12px;
    color: var(--gray-900);
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.pj-arrow {
    color: var(--gray-300);
    font-size: 10px;
}

.pj-actions {
    display: flex;
    gap: 8px;
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--gray-100);
}
.pj-btn {
    padding: 8px 14px;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.25s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex: 1;
    font-family: inherit;
}
.pj-btn-edit {
    background: var(--primary-soft);
    color: var(--primary);
}
.pj-btn-edit:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-1px);
}
.pj-btn-delete {
    background: var(--danger-soft);
    color: var(--danger);
}
.pj-btn-delete:hover {
    background: var(--danger);
    color: white;
    transform: translateY(-1px);
}

/* ==================== EMPTY ==================== */
.pj-empty {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid var(--gray-200);
}
.pj-empty-icon {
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
.pj-empty h4 {
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 8px;
    font-size: 1.1rem;
}
.pj-empty p { color: var(--gray-500); margin-bottom: 20px; font-size: 0.9rem; }

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .pj-header { padding: 20px; }
    .pj-header-title { font-size: 1.2rem; }
    .pj-stat-val { font-size: 1.5rem; }
    .pj-stat-icon { width: 44px; height: 44px; font-size: 18px; }
    .pj-filter { flex-direction: column; align-items: stretch; padding: 12px; }
    .pj-filter-pills { width: 100%; }
    .pj-pill { flex: 1; justify-content: center; padding: 8px 10px; font-size: 0.75rem; }
    .pj-card { flex-direction: column; min-height: auto; }
    .pj-cover { width: 100%; height: 200px; }
    .pj-dates { flex-direction: column; align-items: flex-start; }
    .pj-arrow { display: none; }
    .pj-date { width: 100%; }
}
</style>

<script>
function filterPj(filter, btn) {
    document.querySelectorAll('.pj-pill').forEach(function(b) {
        b.classList.remove('active');
    });
    btn.classList.add('active');
    
    var searchBox = document.getElementById('searchPeminjaman');
    if (searchBox) searchBox.value = '';
    
    var items = document.querySelectorAll('.pj-item');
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
    
    var noResult = document.getElementById('pjNoResult');
    if (noResult) {
        noResult.style.display = (visible === 0 && items.length > 0) ? 'block' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('searchPeminjaman');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var term = this.value.toLowerCase().trim();
            var items = document.querySelectorAll('.pj-item');
            var visible = 0;
            
            items.forEach(function(item) {
                var search = (item.getAttribute('data-search') || '').toLowerCase();
                if (search.indexOf(term) > -1) {
                    item.style.display = '';
                    visible++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            var noResult = document.getElementById('pjNoResult');
            if (noResult) {
                noResult.style.display = (visible === 0 && term.length > 0) ? 'block' : 'none';
            }
        });
    }
});
</script>
@endsection