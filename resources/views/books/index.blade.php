@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')

{{-- ============================================================
     HEADER
============================================================ --}}
<div class="bk-head" data-aos="fade-down">
    <div class="bk-head-left">
        <span class="bk-head-tag">
            <i class="fas fa-book"></i> Manajemen Koleksi
        </span>
        <h1 class="bk-head-title">
            Data <em>Buku</em>
        </h1>
        <p class="bk-head-sub">
            Kelola koleksi buku perpustakaan digital
        </p>
    </div>
    <div class="bk-head-right">
        <a href="{{ route('books.create') }}" class="bk-head-btn">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
    </div>
</div>

{{-- ============================================================
     STAT CARDS — DARI DATABASE
============================================================ --}}
@php
    $totalBuku = $books->count();
    $totalDipinjam = count($borrowedBookIds);
    $totalTersedia = $totalBuku - $totalDipinjam;
    $totalStok = $books->sum('stok');
@endphp

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6" data-aos="fade-up">
        <div class="bk-stat">
            <div class="bk-stat-icon bk-icon-blue">
                <i class="fas fa-book"></i>
            </div>
            <div class="bk-stat-info">
                <span class="bk-stat-label">Total Buku</span>
                <h3 class="bk-stat-value">{{ $totalBuku }}</h3>
                <span class="bk-stat-note">Koleksi terdaftar</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="50">
        <div class="bk-stat">
            <div class="bk-stat-icon bk-icon-green">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="bk-stat-info">
                <span class="bk-stat-label">Tersedia</span>
                <h3 class="bk-stat-value">{{ $totalTersedia }}</h3>
                <span class="bk-stat-note">Siap dipinjam</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="bk-stat">
            <div class="bk-stat-icon bk-icon-pink">
                <i class="fas fa-clock"></i>
            </div>
            <div class="bk-stat-info">
                <span class="bk-stat-label">Dipinjam</span>
                <h3 class="bk-stat-value">{{ $totalDipinjam }}</h3>
                <span class="bk-stat-note">Sedang keluar</span>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
        <div class="bk-stat">
            <div class="bk-stat-icon bk-icon-pink">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="bk-stat-info">
                <span class="bk-stat-label">Total Stok</span>
                <h3 class="bk-stat-value">{{ $totalStok }}</h3>
                <span class="bk-stat-note">Eksemplar fisik</span>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================
     FILTER & SEARCH
============================================================ --}}
<div class="bk-filter" data-aos="fade-up">
    <div class="bk-search">
        <i class="fas fa-search"></i>
        <input type="text" id="searchBook"
               placeholder="Cari judul, penulis, atau ISBN...">
    </div>
    <div class="bk-pills">
        <button type="button" class="bk-pill is-active" onclick="filterBook('all', this)">
            <i class="fas fa-list"></i> Semua
        </button>
        <button type="button" class="bk-pill" onclick="filterBook('tersedia', this)">
            <i class="fas fa-check-circle"></i> Tersedia
        </button>
        <button type="button" class="bk-pill" onclick="filterBook('dipinjam', this)">
            <i class="fas fa-clock"></i> Dipinjam
        </button>
    </div>
</div>

{{-- ============================================================
     GRID BUKU — DARI DATABASE
============================================================ --}}
<div class="row g-4">
    @forelse($books as $book)
        @php
            $isDipinjam = in_array($book->id, $borrowedBookIds);

            $fotoUrl = null;
            if ($book->foto) {
                $fotoUrl = \Illuminate\Support\Str::startsWith($book->foto, ['http://', 'https://'])
                    ? $book->foto
                    : asset($book->foto);
            }
        @endphp

        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 book-item"
             data-status="{{ $isDipinjam ? 'dipinjam' : 'tersedia' }}"
             data-search="{{ strtolower($book->judul . ' ' . $book->penulis . ' ' . ($book->isbn ?? '')) }}"
             data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 30 }}">

            {{-- Card buku — klik untuk buka modal detail --}}
            <button type="button" class="book-link-btn"
                    onclick='openBookDetail(
                        {{ $book->id }},
                        @json($book->judul),
                        @json($book->penulis),
                        @json($fotoUrl),
                        @json($book->isbn ?? "-"),
                        {{ $book->stok ?? 0 }},
                        "{{ $isDipinjam ? 'dipinjam' : 'tersedia' }}",
                        @json($book->deskripsi ?? ""),
                        @json($book->kategori ?? "Fiksi")
                    )'>
                <div class="book-c">
                    <div class="book-c-img">
                        @if($fotoUrl)
                            <img src="{{ $fotoUrl }}" alt="{{ $book->judul }}" loading="lazy"
                                 onerror="this.parentElement.innerHTML='<div class=\'book-c-ph\'><i class=\'fas fa-book\'></i></div>'">
                        @else
                            <div class="book-c-ph">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif

                        <div class="book-c-badge">
                            {{ $isDipinjam ? 'Dipinjam' : 'Tersedia' }}
                        </div>

                        <div class="book-c-hover">
                            <span><i class="fas fa-eye"></i> Lihat Detail</span>
                        </div>
                    </div>

                    <div class="book-c-info">
                        <h6>{{ $book->judul }}</h6>
                        <p>{{ $book->penulis }}</p>
                        <div class="book-c-footer">
                            <span class="book-c-stok">
                                <i class="fas fa-layer-group"></i> Stok {{ $book->stok }}
                            </span>
                            <i class="fas fa-arrow-right book-c-arrow"></i>
                        </div>
                    </div>
                </div>
            </button>

            {{-- Tombol admin: Edit & Hapus --}}
            <div class="bk-admin-actions">
                <a href="{{ route('books.edit', $book->id) }}" class="bk-admin-btn bk-admin-edit">
                    <i class="fas fa-pen"></i> Edit
                </a>
                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="js-delete-form" style="flex:1;">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="bk-admin-btn bk-admin-del js-delete" style="width:100%;">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-12" data-aos="fade-up">
            <div class="bk-empty">
                <div class="bk-empty-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h4>Belum Ada Buku</h4>
                <p>Mulai tambahkan buku pertama Anda untuk membangun koleksi</p>
                <a href="{{ route('books.create') }}" class="bk-head-btn">
                    <i class="fas fa-plus"></i> Tambah Buku Sekarang
                </a>
            </div>
        </div>
    @endforelse
</div>

{{-- No Result --}}
<div class="bk-empty" id="bkNoResult" style="display: none; margin-top: 24px;">
    <div class="bk-empty-icon">
        <i class="fas fa-search"></i>
    </div>
    <h4>Tidak Ditemukan</h4>
    <p>Tidak ada buku yang cocok dengan filter atau pencarian Anda</p>
</div>

{{-- ============================================================
     MODAL DETAIL BUKU
============================================================ --}}
<div class="book-modal" id="bookModal" onclick="closeBookDetail(event)">
    <div class="book-modal-inner" onclick="event.stopPropagation();">
        <button type="button" class="book-modal-close" onclick="closeBookDetail(event)">
            <i class="fas fa-times"></i>
        </button>

        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <div class="book-modal-cover">
                    <img id="modalCover" src="" alt="Cover Buku">
                </div>
            </div>

            <div class="col-lg-7">
                <div class="book-modal-info">
                    <span class="book-modal-cat" id="modalKategori">Kategori</span>
                    <h3 class="book-modal-title" id="modalTitle">Judul Buku</h3>
                    <p class="book-modal-author" id="modalAuthor">oleh Penulis</p>

                    <div class="book-modal-meta">
                        <div class="book-modal-meta-item">
                            <i class="fas fa-barcode"></i>
                            <div>
                                <span class="meta-label">ISBN</span>
                                <span class="meta-val" id="modalIsbn">-</span>
                            </div>
                        </div>
                        <div class="book-modal-meta-item">
                            <i class="fas fa-layer-group"></i>
                            <div>
                                <span class="meta-label">Stok</span>
                                <span class="meta-val" id="modalStok">-</span>
                            </div>
                        </div>
                        <div class="book-modal-meta-item">
                            <i class="fas fa-circle-check"></i>
                            <div>
                                <span class="meta-label">Status</span>
                                <span class="meta-val" id="modalStatus">-</span>
                            </div>
                        </div>
                    </div>

                    <div class="book-modal-desc">
                        <h6>Deskripsi</h6>
                        <p id="modalDesc">Deskripsi buku akan tampil di sini...</p>
                    </div>

                    <div class="book-modal-btns">
                        <a href="#" id="modalEditBtn" class="btn-modal-primary">
                            <i class="fas fa-pen"></i> Edit Buku
                        </a>
                        <button type="button" class="btn-modal-ghost" onclick="closeBookDetail(event)">
                            Tutup
                        </button>
                    </div>
                </div>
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
    /* ============ HEADER ============ */
    .bk-head {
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

    .bk-head-left { flex: 1; min-width: 200px; }

    .bk-head-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--accent-2);
        font-family: 'Fraunces', Georgia, serif;
        font-style: italic;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 8px;
    }

    .bk-head-tag i { font-style: normal; font-size: 14px; }

    .bk-head-title {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 1.75rem;
        color: var(--ink);
        margin: 0 0 6px 0;
        letter-spacing: -0.6px;
    }

    .bk-head-title em {
        color: var(--accent-2);
        font-style: italic;
        font-weight: 500;
    }

    .bk-head-sub {
        color: var(--ink-2);
        font-size: 0.92rem;
        margin: 0;
    }

    .bk-head-btn {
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

    .bk-head-btn:hover {
        background: var(--primary-2);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(74, 123, 168, 0.4);
    }

    /* ============ STAT CARDS ============ */
    .bk-stat {
        background: #fff;
        border-radius: 14px;
        padding: 18px 20px;
        border: 1px solid var(--line);
        box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.25s;
        height: 100%;
    }

    .bk-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(74, 123, 168, 0.12);
    }

    .bk-stat-icon {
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

    .bk-icon-blue {
        background: linear-gradient(135deg, var(--primary) 0%, #6b95b8 100%);
        box-shadow: 0 6px 18px rgba(74, 123, 168, 0.3);
    }

    .bk-icon-green {
        background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        box-shadow: 0 6px 18px rgba(16, 185, 129, 0.3);
    }

    .bk-icon-pink {
        background: linear-gradient(135deg, var(--accent-2) 0%, var(--pink-bright) 100%);
        box-shadow: 0 6px 18px rgba(201, 122, 146, 0.3);
    }

    .bk-stat-info { min-width: 0; }

    .bk-stat-label {
        display: block;
        color: var(--muted);
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
    }

    .bk-stat-value {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        font-size: 1.5rem;
        color: var(--ink);
        line-height: 1;
        margin: 0 0 4px 0;
    }

    .bk-stat-note {
        color: var(--muted);
        font-size: 0.72rem;
    }

    /* ============ FILTER ============ */
    .bk-filter {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        background: #fff;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 24px;
        border: 1px solid var(--line);
        box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
    }

    .bk-search {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .bk-search i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--muted);
        font-size: 14px;
    }

    .bk-search input {
        width: 100%;
        padding: 11px 18px 11px 42px;
        border-radius: 10px;
        border: 1px solid var(--line);
        background: var(--bg-2);
        font-size: 0.9rem;
        color: var(--ink);
        outline: none;
        transition: all 0.25s;
    }

    .bk-search input:focus {
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(74, 123, 168, 0.1);
    }

    .bk-pills {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .bk-pill {
        padding: 10px 16px;
        border-radius: 10px;
        border: 1px solid var(--line);
        background: transparent;
        color: var(--ink-2);
        font-weight: 600;
        font-size: 0.82rem;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .bk-pill:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: var(--pink-soft);
    }

    .bk-pill.is-active {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(74, 123, 168, 0.3);
    }

    /* ============ BOOK CARD ============ */
    .book-link-btn {
        border: none;
        background: transparent;
        padding: 0;
        text-align: left;
        width: 100%;
        cursor: pointer;
        display: block;
    }

    .book-c {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--line);
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .book-link-btn:hover .book-c {
        transform: translateY(-6px);
        box-shadow: 0 25px 50px -12px rgba(74, 123, 168, 0.35);
        border-color: var(--primary);
    }

    /* ============ COVER BUKU (DIPER PANJANG) ============ */
    .book-c-img {
        width: 100%;
        height: 360px;
        background: var(--bg-2);
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }

    .book-c-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s;
    }

    .book-link-btn:hover .book-c-img img { transform: scale(1.06); }

    .book-c-ph {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: var(--line-2);
        font-size: 56px;
    }

    .book-c-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        background: #fff;
        color: var(--primary);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 1px solid var(--primary);
    }

    .book-c-hover {
        position: absolute;
        inset: 0;
        background: rgba(74, 123, 168, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .book-link-btn:hover .book-c-hover { opacity: 1; }

    .book-c-hover span {
        background: #fff;
        color: var(--primary);
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .book-c-info {
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .book-c-info h6 {
        font-family: 'Fraunces', Georgia, serif;
        font-size: 1rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 5px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .book-c-info p {
        font-size: 0.83rem;
        color: var(--muted);
        margin: 0 0 14px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-style: italic;
        font-weight: 500;
    }

    .book-c-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 12px;
        border-top: 1px solid var(--line);
    }

    .book-c-stok {
        color: var(--primary);
        font-size: 11px;
        font-weight: 600;
    }

    .book-c-stok i { margin-right: 4px; }

    .book-c-arrow {
        color: var(--muted-2);
        font-size: 13px;
        transition: all 0.3s;
    }

    .book-link-btn:hover .book-c-arrow {
        color: var(--primary);
        transform: translateX(4px);
    }

    /* ============ ADMIN ACTIONS ============ */
    .bk-admin-actions {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }

    .bk-admin-btn {
        flex: 1;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        text-align: center;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid var(--line);
        background: #fff;
    }

    .bk-admin-edit { color: var(--primary); }

    .bk-admin-edit:hover {
        background: var(--pink-soft);
        border-color: var(--primary);
        color: var(--primary);
    }

    .bk-admin-del { color: #dc2626; }

    .bk-admin-del:hover {
        background: #fee2e2;
        border-color: #dc2626;
        color: #dc2626;
    }

    /* ============ EMPTY ============ */
    .bk-empty {
        text-align: center;
        padding: 70px 20px;
        background: #fff;
        border-radius: 18px;
        border: 1px solid var(--line);
    }

    .bk-empty-icon {
        width: 90px;
        height: 90px;
        margin: 0 auto 20px;
        background: var(--pink-soft);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        color: var(--primary);
    }

    .bk-empty h4 {
        font-family: 'Fraunces', Georgia, serif;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 8px;
    }

    .bk-empty p {
        color: var(--muted);
        font-size: 0.9rem;
        margin-bottom: 20px;
    }

    /* ============ MODAL ============ */
    .book-modal {
        position: fixed;
        inset: 0;
        background: rgba(30, 42, 58, 0.75);
        backdrop-filter: blur(6px);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s, visibility 0.3s;
    }

    .book-modal.is-open {
        opacity: 1;
        visibility: visible;
    }

    .book-modal-inner {
        background: var(--bg);
        border-radius: 24px;
        padding: 40px;
        max-width: 960px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
        transform: scale(0.92) translateY(20px);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.5);
    }

    .book-modal.is-open .book-modal-inner {
        transform: scale(1) translateY(0);
    }

    .book-modal-close {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: var(--pink-soft);
        color: var(--primary);
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: all 0.2s;
        z-index: 10;
    }

    .book-modal-close:hover {
        background: var(--primary);
        color: #fff;
        transform: rotate(90deg);
    }

    .book-modal-cover {
        width: 100%;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 20px 40px -10px rgba(74, 123, 168, 0.3);
        aspect-ratio: 2 / 3;
        background: var(--bg-2);
    }

    .book-modal-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .book-modal-info { padding: 10px 20px; }

    .book-modal-cat {
        display: inline-block;
        background: var(--pink-soft);
        color: var(--primary);
        padding: 5px 14px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 16px;
    }

    .book-modal-title {
        font-family: 'Fraunces', Georgia, serif;
        font-size: 2rem;
        font-weight: 700;
        color: var(--ink);
        line-height: 1.15;
        letter-spacing: -0.8px;
        margin-bottom: 8px;
    }

    .book-modal-author {
        font-size: 1rem;
        color: var(--primary);
        font-style: italic;
        font-weight: 500;
        margin-bottom: 24px;
    }

    .book-modal-meta {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        padding: 20px 0;
        border-top: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
        margin-bottom: 20px;
    }

    .book-modal-meta-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .book-modal-meta-item i {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--pink-soft);
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .book-modal-meta-item > div {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .meta-label {
        font-size: 10px;
        color: var(--muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .meta-val {
        font-size: 0.88rem;
        color: var(--ink);
        font-weight: 700;
    }

    .book-modal-desc { margin-bottom: 24px; }

    .book-modal-desc h6 {
        font-family: 'Fraunces', Georgia, serif;
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 8px;
    }

    .book-modal-desc p {
        font-size: 0.9rem;
        color: var(--ink-2);
        line-height: 1.7;
        margin: 0;
    }

    .book-modal-btns { display: flex; gap: 10px; flex-wrap: wrap; }

    .btn-modal-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--primary);
        color: #fff !important;
        padding: 13px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.25s;
    }

    .btn-modal-primary:hover {
        background: var(--primary-2);
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(74, 123, 168, 0.35);
        color: #fff;
    }

    .btn-modal-ghost {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: transparent;
        color: var(--primary);
        padding: 13px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        border: 1.5px solid var(--primary);
        cursor: pointer;
        transition: all 0.25s;
    }

    .btn-modal-ghost:hover {
        background: var(--primary);
        color: #fff;
    }

    /* ============ RESPONSIVE ============ */
    @media (max-width: 1200px) {
        .book-c-img {
            height: 320px;
        }
    }

    @media (max-width: 992px) {
        .book-c-img {
            height: 300px;
        }
    }

    @media (max-width: 768px) {
        .bk-head { padding: 20px; }
        .bk-head-title { font-size: 1.4rem; }
        .bk-filter { flex-direction: column; align-items: stretch; padding: 14px; }
        .bk-pills { width: 100%; }
        .bk-pill { flex: 1; justify-content: center; padding: 10px 12px; font-size: 0.78rem; }
        .bk-stat-value { font-size: 1.3rem; }
        .book-c-img { height: 280px; }
        .book-modal-inner { padding: 24px; }
        .book-modal-cover { max-width: 200px; margin: 0 auto; }
        .book-modal-info { padding: 10px 0; text-align: center; }
        .book-modal-title { font-size: 1.4rem; }
        .book-modal-meta { grid-template-columns: 1fr; }
    }

    @media (max-width: 576px) {
        .book-c-img {
            height: 380px;   /* di HP 1 kolom, cover lebih tinggi */
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function openBookDetail(id, judul, penulis, foto, isbn, stok, status, deskripsi, kategori) {
        var modal = document.getElementById('bookModal');
        document.getElementById('modalCover').src = foto || 'https://via.placeholder.com/300x400/fbe4eb/4a7ba8?text=' + encodeURIComponent(judul);
        document.getElementById('modalCover').alt = judul;
        document.getElementById('modalKategori').textContent = kategori || 'Fiksi';
        document.getElementById('modalTitle').textContent = judul;
        document.getElementById('modalAuthor').textContent = 'oleh ' + penulis;
        document.getElementById('modalIsbn').textContent = isbn || '-';
        document.getElementById('modalStok').textContent = stok + ' buku';
        document.getElementById('modalStatus').textContent = status === 'tersedia' ? 'Tersedia' : 'Dipinjam';
        document.getElementById('modalDesc').textContent = deskripsi || 'Koleksi terbaik dari perpustakaan digital kami.';
        document.getElementById('modalEditBtn').href = '/books/' + id + '/edit';

        modal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    function closeBookDetail(e) {
        if (e) e.stopPropagation();
        document.getElementById('bookModal').classList.remove('is-open');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeBookDetail();
    });

    function filterBook(filter, btn) {
        document.querySelectorAll('.bk-pill').forEach(function(b) {
            b.classList.remove('is-active');
        });
        btn.classList.add('is-active');

        var searchBox = document.getElementById('searchBook');
        if (searchBox) searchBox.value = '';

        var items = document.querySelectorAll('.book-item');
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

        var noResult = document.getElementById('bkNoResult');
        if (noResult) {
            noResult.style.display = (visible === 0 && items.length > 0) ? 'block' : 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var searchInput = document.getElementById('searchBook');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                var term = this.value.toLowerCase().trim();
                var items = document.querySelectorAll('.book-item');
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

                var noResult = document.getElementById('bkNoResult');
                if (noResult) {
                    noResult.style.display = (visible === 0 && term.length > 0) ? 'block' : 'none';
                }
            });
        }

        document.querySelectorAll('.js-delete').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const form = this.closest('form');
                const judul = this.closest('.book-item')
                                  ?.querySelector('.book-c-info h6')
                                  ?.textContent
                                  ?.trim() || 'buku ini';

                if (confirm('Yakin ingin menghapus buku "' + judul + '"?\n\nData yang sudah dihapus tidak dapat dikembalikan.')) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush