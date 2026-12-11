@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

{{-- ============================================================
     HEADER
============================================================ --}}
<div class="page-head" data-aos="fade-down">
    <div class="page-head-left">
        <span class="page-eyebrow">
            <i class="fas fa-circle"></i>
            Dashboard
        </span>
        <h1 class="page-title">
            Hai, {{ Auth::user()->name }} 👋
        </h1>
        <p class="page-desc">
            Ada <strong>{{ $activePeminjaman }}</strong> buku sedang dipinjam
            @if($overduePeminjaman > 0)
                , <span class="text-warn">{{ $overduePeminjaman }} terlambat</span>
            @endif
            hari ini.
        </p>
    </div>
    <div class="page-head-right">
        <div class="head-stat">
            <div class="head-stat-icon icon-primary">
                <i class="fas fa-book"></i>
            </div>
            <div>
                <div class="head-stat-val">{{ $totalBooks }}</div>
                <div class="head-stat-lbl">Buku</div>
            </div>
        </div>
        <div class="head-stat">
            <div class="head-stat-icon icon-success">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <div class="head-stat-val">{{ $totalSiswa }}</div>
                <div class="head-stat-lbl">Siswa</div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     STAT CARDS
============================================================ --}}
<div class="row g-3 mb-3">
    <div class="col-xl-3 col-md-6" data-aos="fade-up">
        <div class="stat">
            <div class="stat-icon icon-primary">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-info">
                <span class="stat-label">Total Buku</span>
                <h3 class="stat-value">{{ $totalBooks }}</h3>
                <span class="stat-note">Koleksi tersedia</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="50">
        <div class="stat">
            <div class="stat-icon icon-success">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-info">
                <span class="stat-label">Total Siswa</span>
                <h3 class="stat-value">{{ $totalSiswa }}</h3>
                <span class="stat-note">Siswa terdaftar</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="stat">
            <div class="stat-icon icon-info">
                <i class="fas fa-hand-holding-heart"></i>
            </div>
            <div class="stat-info">
                <span class="stat-label">Total Peminjaman</span>
                <h3 class="stat-value">{{ $totalPeminjaman }}</h3>
                <span class="stat-note">Semua transaksi</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
        <div class="stat">
            <div class="stat-icon icon-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <span class="stat-label">Sedang Dipinjam</span>
                <h3 class="stat-value">{{ $activePeminjaman }}</h3>
                <span class="stat-note {{ $overduePeminjaman > 0 ? 'text-warning' : '' }}">
                    {{ $overduePeminjaman }} terlambat
                </span>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     CHART & RINGKASAN
============================================================ --}}
<div class="row g-3 mb-3">
    <div class="col-lg-8" data-aos="fade-up">
        <div class="panel h-100">
            <div class="panel-head">
                <div>
                    <h5 class="panel-title">Statistik Peminjaman</h5>
                    <p class="panel-desc">Data 12 bulan terakhir</p>
                </div>
                <div class="panel-tabs">
                    <button type="button" class="tab active">Bulanan</button>
                </div>
            </div>
            <div class="panel-body">
                <div class="chart-wrap">
                    <canvas id="statistikChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="50">
        <div class="panel h-100">
            <div class="panel-head">
                <div>
                    <h5 class="panel-title">Ringkasan Koleksi</h5>
                    <p class="panel-desc">Kondisi buku saat ini</p>
                </div>
            </div>
            <div class="panel-body">
                <div class="coll-item">
                    <div class="coll-head">
                        <span class="coll-label">
                            <span class="coll-dot dot-primary"></span>
                            Buku Tersedia
                        </span>
                        <span class="coll-value">{{ $bukuTersedia }}</span>
                    </div>
                    <div class="prog">
                        <div class="prog-bar prog-primary" style="width: {{ $persenTersedia }}%"></div>
                    </div>
                    <span class="coll-note">{{ $persenTersedia }}% dari total buku</span>
                </div>

                <div class="coll-item">
                    <div class="coll-head">
                        <span class="coll-label">
                            <span class="coll-dot dot-info"></span>
                            Sedang Dipinjam
                        </span>
                        <span class="coll-value">{{ $bukuDipinjam }}</span>
                    </div>
                    <div class="prog">
                        <div class="prog-bar prog-info" style="width: {{ $persenDipinjam }}%"></div>
                    </div>
                    <span class="coll-note">{{ $persenDipinjam }}% dari total buku</span>
                </div>

                @php
                    $persenTerlambat = $totalPeminjaman > 0
                        ? round(($overduePeminjaman / $totalPeminjaman) * 100)
                        : 0;
                @endphp
                <div class="coll-item">
                    <div class="coll-head">
                        <span class="coll-label">
                            <span class="coll-dot dot-danger"></span>
                            Terlambat
                        </span>
                        <span class="coll-value text-danger">{{ $overduePeminjaman }}</span>
                    </div>
                    <div class="prog">
                        <div class="prog-bar prog-danger" style="width: {{ $persenTerlambat }}%"></div>
                    </div>
                    <span class="coll-note">{{ $persenTerlambat }}% dari total peminjaman</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     BUKU POPULER & PEMINJAMAN TERBARU
============================================================ --}}
<div class="row g-3 mb-3">
    <div class="col-lg-7" data-aos="fade-up">
        <div class="panel h-100">
            <div class="panel-head">
                <div>
                    <h5 class="panel-title">Buku Populer</h5>
                    <p class="panel-desc">Paling sering dipinjam</p>
                </div>
                <a href="{{ route('books.index') }}" class="panel-link">
                    Lihat semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="panel-body no-pad">
                @forelse($topBooks as $i => $item)
                    <div class="list-row">
                        <div class="list-rank">{{ $i + 1 }}</div>
                        <div class="list-info">
                            <div class="list-title">{{ $item->book->judul ?? 'Tanpa Judul' }}</div>
                            <div class="list-sub">
                                <i class="fas fa-user-edit"></i>
                                {{ $item->book->penulis ?? 'Tanpa Penulis' }}
                            </div>
                        </div>
                        <div class="list-badge">
                            {{ $item->total }}x
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <i class="fas fa-book"></i>
                        <h6>Belum Ada Data</h6>
                        <p>Data buku populer akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-5" data-aos="fade-up" data-aos-delay="50">
        <div class="panel h-100">
            <div class="panel-head">
                <div>
                    <h5 class="panel-title">Peminjaman Terbaru</h5>
                    <p class="panel-desc">5 transaksi terakhir</p>
                </div>
            </div>
            <div class="panel-body">
                <div class="timeline">
                    @forelse($recentPeminjaman as $p)
                        <div class="tl-item">
                            <div class="tl-marker"></div>
                            <div class="tl-content">
                                <p class="tl-text">
                                    <strong>{{ $p->siswa->nama ?? 'Siswa' }}</strong>
                                    {{ $p->approval_status === 'pending' ? 'mengajukan permintaan peminjaman' : ($p->approval_status === 'rejected' ? 'permintaan peminjaman ditolak:' : 'meminjam') }}
                                    <em>{{ $p->book->judul ?? 'Buku' }}</em>
                                </p>
                                <span class="tl-time">
                                    <i class="far fa-clock"></i>
                                    {{ \Carbon\Carbon::parse($p->created_at)->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="empty small">
                            <i class="fas fa-history"></i>
                            <h6>Belum Ada Aktivitas</h6>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     SISWA PALING AKTIF
============================================================ --}}
<div class="row g-3">
    <div class="col-12" data-aos="fade-up">
        <div class="panel">
            <div class="panel-head">
                <div>
                    <h5 class="panel-title">Siswa Paling Aktif</h5>
                    <p class="panel-desc">Berdasarkan jumlah peminjaman</p>
                </div>
                <a href="{{ route('siswa.index') }}" class="panel-link">
                    Lihat semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="panel-body no-pad">
                @forelse($topSiswa as $i => $item)
                    <div class="list-row">
                        <div class="list-rank">{{ $i + 1 }}</div>
                        <div class="list-info">
                            <div class="list-title">{{ $item->siswa->nama ?? 'Tanpa Nama' }}</div>
                            <div class="list-sub">
                                <i class="fas fa-school"></i>
                                {{ $item->siswa->kelas ?? '-' }}
                                @if($item->siswa->jurusan) • {{ $item->siswa->jurusan }} @endif
                            </div>
                        </div>
                        <div class="list-badge">
                            {{ $item->total }}x
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <i class="fas fa-user-graduate"></i>
                        <h6>Belum Ada Data</h6>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

{{-- ============================================================
     STYLES
============================================================ --}}
@push('styles')
<style>
    :root {
        --primary: #2563eb;
        --primary-dark: #1d4ed8;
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

    /* ============ HEADER ============ */
    .page-head {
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

    .page-head-left { flex: 1; min-width: 240px; }

    .page-eyebrow {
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

    .page-eyebrow i {
        font-size: 6px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 6px 0;
        letter-spacing: -0.4px;
        line-height: 1.2;
    }

    .page-desc {
        color: var(--gray-500);
        font-size: 0.9rem;
        margin: 0;
        line-height: 1.5;
    }

    .page-desc strong {
        color: var(--gray-900);
        font-weight: 600;
    }

    .page-desc .text-warn {
        color: var(--warning);
        font-weight: 600;
    }

    .page-head-right {
        display: flex;
        gap: 10px;
    }

    .head-stat {
        display: flex;
        align-items: center;
        gap: 10px;
        background: var(--gray-50);
        border: 1px solid var(--gray-100);
        border-radius: 10px;
        padding: 10px 14px;
    }

    .head-stat-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .head-stat-icon.icon-primary { background: var(--primary-soft); color: var(--primary); }
    .head-stat-icon.icon-success { background: var(--success-soft); color: var(--success); }

    .head-stat-val {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--gray-900);
        line-height: 1.1;
    }

    .head-stat-lbl {
        font-size: 0.68rem;
        color: var(--gray-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
    }

    /* ============ STAT CARD ============ */
    .stat {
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

    .stat:hover {
        border-color: var(--gray-300);
        box-shadow: 0 4px 16px -4px rgba(0,0,0,0.06);
        transform: translateY(-2px);
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-icon.icon-primary { background: var(--primary-soft); color: var(--primary); }
    .stat-icon.icon-success { background: var(--success-soft); color: var(--success); }
    .stat-icon.icon-info    { background: var(--info-soft); color: var(--info); }
    .stat-icon.icon-warning { background: var(--warning-soft); color: var(--warning); }

    .stat-info { min-width: 0; flex-grow: 1; }

    .stat-label {
        display: block;
        color: var(--gray-500);
        font-size: 0.78rem;
        font-weight: 500;
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--gray-900);
        margin: 0 0 3px 0;
        line-height: 1.05;
        letter-spacing: -0.5px;
    }

    .stat-note {
        color: var(--gray-500);
        font-size: 0.75rem;
    }

    .stat-note.text-warning {
        color: var(--warning);
        font-weight: 500;
    }

    /* ============ PANEL ============ */
    .panel {
        background: #fff;
        border: 1px solid var(--gray-200);
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
    }

    .panel-head {
        padding: 18px 22px;
        border-bottom: 1px solid var(--gray-100);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .panel-title {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--gray-900);
        margin: 0 0 2px 0;
    }

    .panel-desc {
        color: var(--gray-500);
        font-size: 0.78rem;
        margin: 0;
    }

    .panel-link {
        color: var(--primary);
        font-size: 0.8rem;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        transition: gap 0.2s;
    }

    .panel-link:hover {
        color: var(--primary-dark);
        gap: 8px;
    }

    .panel-link i { font-size: 10px; }

    .panel-tabs {
        display: flex;
        gap: 4px;
        background: var(--gray-100);
        padding: 3px;
        border-radius: 8px;
    }

    .panel-tabs .tab {
        background: transparent;
        border: none;
        color: var(--gray-500);
        font-size: 0.75rem;
        font-weight: 500;
        padding: 5px 12px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .panel-tabs .tab.active {
        background: #fff;
        color: var(--gray-900);
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }

    .panel-body { padding: 22px; }
    .panel-body.no-pad { padding: 0; }

    /* ============ CHART ============ */
    .chart-wrap {
        position: relative;
        height: 260px;
        width: 100%;
    }

    /* ============ COLLECTION ITEM ============ */
    .coll-item {
        padding: 14px 0;
        border-bottom: 1px solid var(--gray-100);
    }

    .coll-item:first-child { padding-top: 0; }
    .coll-item:last-child { padding-bottom: 0; border-bottom: none; }

    .coll-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .coll-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--gray-700);
        font-size: 0.85rem;
        font-weight: 500;
    }

    .coll-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .coll-dot.dot-primary { background: var(--primary); }
    .coll-dot.dot-info    { background: var(--info); }
    .coll-dot.dot-danger  { background: var(--danger); }

    .coll-value {
        color: var(--gray-900);
        font-size: 1rem;
        font-weight: 700;
    }

    .coll-value.text-danger { color: var(--danger); }

    .prog {
        height: 6px;
        background: var(--gray-100);
        border-radius: 99px;
        overflow: hidden;
    }

    .prog-bar {
        height: 100%;
        border-radius: 99px;
        transition: width 0.5s ease;
    }

    .prog-primary { background: var(--primary); }
    .prog-info    { background: var(--info); }
    .prog-danger  { background: var(--danger); }

    .coll-note {
        display: block;
        color: var(--gray-500);
        font-size: 0.72rem;
        margin-top: 6px;
    }

    /* ============ LIST ROW ============ */
    .list-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 22px;
        border-bottom: 1px solid var(--gray-100);
        transition: background 0.15s;
    }

    .list-row:hover { background: var(--gray-50); }
    .list-row:last-child { border-bottom: none; }

    .list-rank {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        background: var(--gray-100);
        color: var(--gray-700);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    .list-row:nth-child(1) .list-rank { background: #fef3c7; color: #b45309; }
    .list-row:nth-child(2) .list-rank { background: var(--gray-200); color: var(--gray-700); }
    .list-row:nth-child(3) .list-rank { background: #fed7aa; color: #c2410c; }

    .list-info { flex-grow: 1; min-width: 0; }

    .list-title {
        color: var(--gray-900);
        font-size: 0.9rem;
        font-weight: 500;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .list-sub {
        color: var(--gray-500);
        font-size: 0.76rem;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .list-sub i { font-size: 10px; }

    .list-badge {
        background: var(--gray-100);
        color: var(--gray-700);
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    /* ============ TIMELINE ============ */
    .timeline { position: relative; }

    .tl-item {
        display: flex;
        gap: 14px;
        padding: 10px 0;
        position: relative;
    }

    .tl-item:not(:last-child)::before {
        content: '';
        position: absolute;
        left: 5px;
        top: 26px;
        bottom: -10px;
        width: 1px;
        background: var(--gray-200);
    }

    .tl-marker {
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid var(--primary);
        flex-shrink: 0;
        margin-top: 5px;
        z-index: 1;
    }

    .tl-content { flex-grow: 1; min-width: 0; }

    .tl-text {
        color: var(--gray-700);
        font-size: 0.85rem;
        margin: 0 0 3px 0;
        line-height: 1.4;
    }

    .tl-text strong {
        color: var(--gray-900);
        font-weight: 600;
    }

    .tl-text em {
        color: var(--primary);
        font-style: normal;
        font-weight: 500;
    }

    .tl-time {
        color: var(--gray-500);
        font-size: 0.72rem;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    /* ============ EMPTY ============ */
    .empty {
        padding: 50px 20px;
        text-align: center;
    }

    .empty.small { padding: 30px 16px; }

    .empty i {
        font-size: 36px;
        color: var(--gray-300);
        margin-bottom: 12px;
    }

    .empty h6 {
        color: var(--gray-700);
        font-size: 0.9rem;
        font-weight: 600;
        margin: 0 0 4px 0;
    }

    .empty p {
        color: var(--gray-500);
        font-size: 0.8rem;
        margin: 0;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 768px) {
        .page-head { padding: 20px; }
        .page-title { font-size: 1.2rem; }
        .page-head-right { width: 100%; }
        .head-stat { flex: 1; }
        .stat-value { font-size: 1.5rem; }
        .stat-icon { width: 44px; height: 44px; font-size: 18px; }
        .panel-body { padding: 18px; }
        .list-row { padding: 12px 18px; gap: 10px; }
        .chart-wrap { height: 220px; }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const canvas = document.getElementById('statistikChart');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, 'rgba(37, 99, 235, 0.18)');
        gradient.addColorStop(1, 'rgba(37, 99, 235, 0.01)');

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                         'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [{
                    label: 'Peminjaman',
                    data: @json($chartData),
                    borderColor: '#2563eb',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#2563eb',
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        titleFont: { size: 12, weight: '600' },
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: (context) => context.parsed.y + ' peminjaman'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f3f4f6', drawBorder: false },
                        ticks: {
                            color: '#9ca3af',
                            font: { size: 11 },
                            precision: 0,
                            padding: 8,
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#9ca3af',
                            font: { size: 11 },
                            padding: 8,
                        }
                    }
                }
            }
        });
    }
</script>
@endpush