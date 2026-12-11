@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')

{{-- ============================================================
     HEADER
============================================================ --}}
<div class="sw-head" data-aos="fade-down">
    <div class="sw-head-left">
        <span class="sw-head-tag">
            <i class="fas fa-users"></i> Manajemen Anggota
        </span>
        <h1 class="sw-head-title">
            Data Siswa
        </h1>
        <p class="sw-head-sub">
            Kelola data siswa yang terdaftar di perpustakaan
        </p>
    </div>
    <div class="sw-head-right">
        <a href="{{ route('siswa.create') }}" class="sw-head-btn">
            <i class="fas fa-user-plus"></i> Tambah Siswa
        </a>
    </div>
</div>

{{-- ============================================================
     MINI STAT CARDS
============================================================ --}}
@php
    $totalAktif = $siswas->where('status', 'aktif')->count() ?? 0;
    $totalNonaktif = $siswas->where('status', 'nonaktif')->count() ?? 0;
    $totalLaki = $siswas->where('jenis_kelamin', 'L')->count() ?? 0;
    $totalPerempuan = $siswas->where('jenis_kelamin', 'P')->count() ?? 0;
@endphp

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6" data-aos="fade-up">
        <div class="sw-mini sw-mini-blue">
            <div class="sw-mini-icon"><i class="fas fa-users"></i></div>
            <div class="sw-mini-info">
                <div class="sw-mini-num">{{ $siswas->count() }}</div>
                <div class="sw-mini-lbl">Total Siswa</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="50">
        <div class="sw-mini sw-mini-green">
            <div class="sw-mini-icon"><i class="fas fa-user-check"></i></div>
            <div class="sw-mini-info">
                <div class="sw-mini-num">{{ $totalAktif }}</div>
                <div class="sw-mini-lbl">Siswa Aktif</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="sw-mini sw-mini-pink">
            <div class="sw-mini-icon"><i class="fas fa-user-slash"></i></div>
            <div class="sw-mini-info">
                <div class="sw-mini-num">{{ $totalNonaktif }}</div>
                <div class="sw-mini-lbl">Nonaktif</div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
        <div class="sw-mini sw-mini-pink">
            <div class="sw-mini-icon"><i class="fas fa-venus-mars"></i></div>
            <div class="sw-mini-info">
                <div class="sw-mini-num">{{ $totalLaki }} / {{ $totalPerempuan }}</div>
                <div class="sw-mini-lbl">L / P</div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     TOOLBAR
============================================================ --}}
<div class="sw-toolbar" data-aos="fade-up">
    <form action="{{ route('siswa.index') }}" method="GET" class="sw-toolbar-form">
        <div class="sw-search">
            <i class="fas fa-search"></i>
            <input type="text" name="search"
                   placeholder="Cari nama, NIS, atau kelas..."
                   value="{{ request('search') }}">
        </div>

        <div class="sw-filter">
            <a href="{{ route('siswa.index') }}"
               class="sw-filter-btn {{ !request('status') ? 'is-active' : '' }}">
                <i class="fas fa-list"></i> Semua
            </a>
            <a href="{{ route('siswa.index', ['status' => 'aktif']) }}"
               class="sw-filter-btn {{ request('status') == 'aktif' ? 'is-active' : '' }}">
                <i class="fas fa-check-circle"></i> Aktif
            </a>
            <a href="{{ route('siswa.index', ['status' => 'nonaktif']) }}"
               class="sw-filter-btn {{ request('status') == 'nonaktif' ? 'is-active' : '' }}">
                <i class="fas fa-user-slash"></i> Nonaktif
            </a>
        </div>
    </form>
</div>

{{-- ============================================================
     GRID SISWA
============================================================ --}}
<div class="row g-4">
    @forelse($siswas as $siswa)
        <div class="col-xl-3 col-lg-4 col-md-6" data-aos="fade-up">
            <div class="sw-card">
                {{-- Header warna --}}
                <div class="sw-card-header">
                    <span class="sw-status {{ $siswa->status == 'aktif' ? 'is-aktif' : 'is-nonaktif' }}">
                        <span class="sw-dot"></span>
                        {{ $siswa->status == 'aktif' ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                {{-- Avatar --}}
                <div class="sw-avatar-wrap">
                    <div class="sw-avatar">
                        @if($siswa->foto)
                            <img src="{{ asset($siswa->foto) }}" alt="{{ $siswa->nama }}">
                        @else
                            {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                        @endif
                    </div>
                </div>

                {{-- Info --}}
                <div class="sw-card-body">
                    <h5 class="sw-name">{{ $siswa->nama }}</h5>
                    <p class="sw-nis">
                        <i class="fas fa-id-card"></i> {{ $siswa->nis ?? '-' }}
                    </p>

                    <div class="sw-meta">
                        <span class="sw-meta-item">
                            <i class="fas fa-school"></i>
                            {{ $siswa->kelas ?? '-' }}
                        </span>
                        @if($siswa->jurusan)
                            <span class="sw-meta-item">
                                <i class="fas fa-graduation-cap"></i>
                                {{ $siswa->jurusan }}
                            </span>
                        @endif
                    </div>

                    <div class="sw-gender">
                        @if($siswa->jenis_kelamin == 'L')
                            <span class="sw-gender-badge sw-gender-l">
                                <i class="fas fa-mars"></i> Laki-laki
                            </span>
                        @elseif($siswa->jenis_kelamin == 'P')
                            <span class="sw-gender-badge sw-gender-p">
                                <i class="fas fa-venus"></i> Perempuan
                            </span>
                        @else
                            <span class="sw-gender-badge sw-gender-n">-</span>
                        @endif
                    </div>
                </div>

                {{-- Actions --}}
                <div class="sw-actions">
                    <a href="{{ route('siswa.show', $siswa->id) }}" class="sw-btn sw-btn-view" title="Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('siswa.edit', $siswa->id) }}" class="sw-btn sw-btn-edit" title="Edit">
                        <i class="fas fa-pen"></i>
                    </a>
                    <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="sw-action-form js-delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="sw-btn sw-btn-del js-delete" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
    <div class="col-12" data-aos="fade-up">
        <div class="sw-empty">
            <div class="sw-empty-icon">
                <i class="fas fa-user-slash"></i>
            </div>
            <h4>
                @if(request('status') == 'nonaktif')
                    Tidak Ada Siswa Nonaktif
                @elseif(request('status') == 'aktif')
                    Tidak Ada Siswa Aktif
                @else
                    Belum Ada Data Siswa
                @endif
            </h4>
            <p>Siswa akan muncul di sini saat data ditambahkan.</p>
        </div>
    </div>
@endforelse
</div>

{{-- ============================================================
     PAGINATION
============================================================ --}}
@if(method_exists($siswas, 'links') && $siswas->hasPages())
    <div class="sw-pagination mt-4" data-aos="fade-up">
        {{ $siswas->links() }}
    </div>
@endif

@endsection

{{-- ============================================================
     STYLES
============================================================ --}}
@push('styles')
<style>
    /* ============================================
       HEADER
    ============================================ */
    .sw-head {
        background: #fff;
        padding: 26px 28px;
        border-radius: 18px;
        box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
        margin-bottom: 24px;
        border: 1px solid var(--line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .sw-head-left { flex: 1; min-width: 200px; }

    /* ✏️ UBAH FONT: Dari Fraunces italic pink → Inter uppercase */
    .sw-head-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--primary);
        font-family: 'Inter', sans-serif;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }

    .sw-head-tag i { font-size: 13px; }

    /* ✏️ UBAH FONT: Dari Fraunces → Inter */
    .sw-head-title {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 1.6rem;
        color: var(--ink);
        margin: 0 0 6px 0;
        letter-spacing: -0.6px;
        line-height: 1.2;
    }

    .sw-head-sub {
        color: var(--ink-2);
        font-size: 0.9rem;
        margin: 0;
    }

    .sw-head-btn {
        background: var(--primary);
        color: #fff !important;
        padding: 12px 22px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s;
        box-shadow: 0 6px 16px rgba(74, 123, 168, 0.3);
        border: none;
    }

    .sw-head-btn:hover {
        background: var(--primary-2);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(74, 123, 168, 0.4);
    }

    /* ============================================
       MINI STAT
    ============================================ */
    .sw-mini {
        background: #fff;
        padding: 18px 20px;
        border-radius: 14px;
        border: 1px solid var(--line);
        box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.25s;
        height: 100%;
    }

    .sw-mini:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(74, 123, 168, 0.12);
    }

    .sw-mini-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #fff;
        flex-shrink: 0;
    }

    .sw-mini-blue .sw-mini-icon {
        background: linear-gradient(135deg, var(--primary) 0%, #6b95b8 100%);
        box-shadow: 0 6px 18px rgba(74, 123, 168, 0.3);
    }

    .sw-mini-green .sw-mini-icon {
        background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.3);
    }

    .sw-mini-pink .sw-mini-icon {
        background: linear-gradient(135deg, var(--accent-2) 0%, var(--pink-bright) 100%);
        box-shadow: 0 6px 18px rgba(201, 122, 146, 0.3);
    }

    .sw-mini-info { min-width: 0; }

    /* ✏️ UBAH FONT: Dari Fraunces → Inter */
    .sw-mini-num {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 1.4rem;
        color: var(--ink);
        line-height: 1;
        letter-spacing: -0.5px;
    }

    .sw-mini-lbl {
        color: var(--muted);
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 4px;
    }

    /* ============================================
       TOOLBAR
    ============================================ */
    .sw-toolbar {
        background: #fff;
        padding: 14px 18px;
        border-radius: 14px;
        border: 1px solid var(--line);
        box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
        margin-bottom: 24px;
    }

    .sw-toolbar-form {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .sw-search {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .sw-search i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 14px;
        pointer-events: none;
    }

    .sw-search input {
        width: 100%;
        padding: 11px 18px 11px 42px;
        border-radius: 10px;
        border: 1px solid var(--line);
        background: var(--bg-2);
        font-size: 0.9rem;
        color: var(--ink);
        transition: all 0.25s;
        font-family: inherit;
    }

    .sw-search input:focus {
        outline: none;
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(74, 123, 168, 0.1);
    }

    .sw-search input::placeholder { color: var(--muted); }

    .sw-filter {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .sw-filter-btn {
        background: transparent;
        color: var(--ink-2) !important;
        padding: 10px 16px;
        border-radius: 10px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid var(--line);
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .sw-filter-btn:hover {
        border-color: var(--primary);
        color: var(--primary) !important;
        background: var(--pink-soft);
    }

    .sw-filter-btn.is-active {
        background: var(--primary);
        color: #fff !important;
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(74, 123, 168, 0.3);
    }

    /* ============================================
       SISWA CARD
    ============================================ */
    .sw-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid var(--line);
        overflow: hidden;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
        position: relative;
    }

    .sw-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 45px -12px rgba(74, 123, 168, 0.25);
        border-color: var(--primary);
    }

    .sw-card-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-2) 100%);
        height: 66px;
        position: relative;
        display: flex;
        justify-content: flex-end;
        padding: 12px 14px;
    }

    .sw-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.95);
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .sw-status.is-aktif { color: #155724; }
    .sw-status.is-nonaktif { color: #721c24; }

    .sw-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .sw-status.is-aktif .sw-dot {
        animation: pulseDot 2s infinite;
    }

    @keyframes pulseDot {
        0%, 100% { box-shadow: 0 0 0 0 currentColor; opacity: 1; }
        50% { box-shadow: 0 0 0 4px transparent; opacity: 0.7; }
    }

    .sw-avatar-wrap {
        margin-top: -32px;
        display: flex;
        justify-content: center;
        position: relative;
        z-index: 2;
    }

    /* ✏️ UBAH FONT: Dari Fraunces → Inter */
    .sw-avatar {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-2) 0%, var(--pink-bright) 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 22px;
        border: 4px solid #fff;
        box-shadow: 0 8px 20px rgba(201, 122, 146, 0.35);
        overflow: hidden;
    }

    .sw-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .sw-card-body {
        padding: 14px 18px 10px;
        text-align: center;
        flex-grow: 1;
    }

    /* ✏️ UBAH FONT: Dari Fraunces → Inter, non-italic */
    .sw-name {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        color: var(--ink);
        font-size: 1rem;
        margin: 0 0 6px 0;
        letter-spacing: -0.2px;
        line-height: 1.3;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* ✏️ UBAH FONT: Hapus italic */
    .sw-nis {
        color: var(--muted);
        font-size: 0.75rem;
        font-style: normal;
        font-weight: 500;
        margin: 0 0 12px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .sw-meta {
        display: flex;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 10px;
    }

    .sw-meta-item {
        background: var(--bg-2);
        color: var(--ink-2);
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        border: 1px solid var(--line);
    }

    .sw-meta-item i { color: var(--primary); font-size: 10px; }

    .sw-gender {
        display: flex;
        justify-content: center;
    }

    .sw-gender-badge {
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.68rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        letter-spacing: 0.3px;
    }

    .sw-gender-l { background: #dbeafe; color: #1e40af; }
    .sw-gender-p { background: #fce7f3; color: #9d174d; }
    .sw-gender-n { background: #f3f4f6; color: #6b7280; }

    /* ============================================
       ACTIONS
    ============================================ */
    .sw-actions {
        display: flex;
        border-top: 1px solid var(--line);
        margin-top: auto;
    }

    .sw-action-form {
        flex: 1;
        display: flex;
    }

    .sw-btn {
        flex: 1;
        padding: 11px;
        background: #fff;
        border: none;
        color: var(--muted);
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        border-right: 1px solid var(--line);
    }

    .sw-btn:last-child,
    .sw-action-form:last-child .sw-btn {
        border-right: none;
    }

    .sw-btn-view:hover { background: var(--pink-soft); color: var(--primary); }
    .sw-btn-edit:hover { background: var(--pink-soft); color: var(--accent-2); }
    .sw-btn-del:hover  { background: #fee2e2; color: #dc2626; }

    /* ============================================
       EMPTY
    ============================================ */
    .sw-empty {
        padding: 70px 20px;
        text-align: center;
        background: #fff;
        border-radius: 18px;
        border: 1px solid var(--line);
    }

    .sw-empty-icon {
        font-size: 70px;
        color: var(--line-2);
        margin-bottom: 18px;
    }

    /* ✏️ UBAH FONT: Dari Fraunces → Inter */
    .sw-empty h4 {
        font-family: 'Inter', sans-serif;
        color: var(--ink);
        font-weight: 700;
        margin-bottom: 8px;
    }

    .sw-empty p {
        color: var(--muted);
        font-size: 0.9rem;
        margin-bottom: 20px;
    }

    /* ============================================
       PAGINATION
    ============================================ */
    .sw-pagination nav { display: flex; justify-content: center; }
    .sw-pagination .pagination { gap: 6px; margin: 0; }
    .sw-pagination .page-link {
        border-radius: 10px !important;
        border: 1px solid var(--line) !important;
        color: var(--ink-2) !important;
        padding: 8px 14px !important;
        font-weight: 600 !important;
        font-size: 0.85rem !important;
        transition: all 0.2s !important;
    }
    .sw-pagination .page-link:hover {
        background: var(--pink-soft) !important;
        color: var(--primary) !important;
        border-color: var(--primary) !important;
    }
    .sw-pagination .active .page-link {
        background: var(--primary) !important;
        color: #fff !important;
        border-color: var(--primary) !important;
    }

    /* ============================================
       RESPONSIVE
    ============================================ */
    @media (max-width: 768px) {
        .sw-head { padding: 20px; }
        .sw-head-title { font-size: 1.3rem; }
        .sw-toolbar-form { flex-direction: column; }
        .sw-search { width: 100%; }
        .sw-filter { width: 100%; justify-content: center; }
        .sw-mini-num { font-size: 1.2rem; }
    }
</style>
@endpush

@push('scripts')
<script>
    document.querySelectorAll('.js-delete').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const form = this.closest('form');
            const nama = this.closest('.sw-card')
                             ?.querySelector('.sw-name')
                             ?.textContent
                             ?.trim() || 'siswa ini';

            if (confirm('Yakin ingin menghapus data "' + nama + '"?\n\nData yang sudah dihapus tidak dapat dikembalikan.')) {
                form.submit();
            }
        });
    });
</script>
@endpush