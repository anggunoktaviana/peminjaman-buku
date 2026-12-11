@extends('layouts.landing')

@section('title', 'Katalog Buku - Perpustakaan Digital')

@section('content')

{{-- ============================================================
     MAPPING GAMBAR & NAMA MANUAL - EDIT DI SINI
     ============================================================ --}}
@php
    // ===== MAPPING GAMBAR =====
    // Kunci HARUS sama persis dengan kolom `judul` di database
    $gambarManual = [
        'Friend'                                => 'https://i.pinimg.com/736x/88/c1/ee/88c1ee9fde0e4be693dca35831a5ce2f.jpg',
        'Sapiens'                               => 'https://i.pinimg.com/1200x/2c/68/8a/2c688a5c3d5cece5faed493b07b132e3.jpg',
        'Atomic Habits'                         => 'https://i.pinimg.com/1200x/c2/60/b7/c260b7d964ef81b6b522ee5742cde640.jpg',
        'Bumi Manusia'                          => 'https://i.pinimg.com/736x/b6/44/84/b644848b5a8123603c55e9bab8d70902.jpg',
        'Perahu Kertas'                         => 'https://i.pinimg.com/736x/3e/76/25/3e76259289e33dbbbac6bab7ae291942.jpg',
        'Ronggeng Dukuh Paruk'                  => 'https://i.pinimg.com/1200x/c4/11/42/c41142d1d613f443540017c9f9edad93.jpg',
        'Negeri 5 Menara'                       => 'https://i.pinimg.com/736x/b6/44/84/b644848b5a8123603c55e9bab8d70902.jpg',
        'Cantik Itu Luka'                       => 'https://i.pinimg.com/736x/6f/85/28/6f85289ad7d47bae3bf293025c689587.jpg',
        'Hujan'                                 => 'https://i.pinimg.com/736x/6f/85/28/6f85289ad7d47bae3bf293025c689587.jpg',
        'Pulang'                                => 'https://i.pinimg.com/736x/48/f7/b3/48f7b33d86a02a56624bfc4e2b1d2ef9.jpg',
        'Percy Jackson: The Lightning Thief'    => 'https://i.pinimg.com/736x/3e/76/25/3e76259289e33dbbbac6bab7ae291942.jpg',
        'The Hunger Games'                      => 'https://i.pinimg.com/736x/88/c1/ee/88c1ee9fde0e4be693dca35831a5ce2f.jpg',
        'Animal Farm'                           => 'https://i.pinimg.com/736x/83/0d/61/830d61ae00947faf2c469ad4c531307a.jpg',
        'Dune'                                  => 'https://i.pinimg.com/736x/e8/85/b2/e885b2df3e904044bd77a4cdd40fdbf8.jpg',
        'The Old Man and the Sea'               => 'https://i.pinimg.com/1200x/e9/a8/42/e9a8429e4ab3c4f24c43ba6b670124b2.jpg',
        'Matilda'                               => 'https://i.pinimg.com/736x/48/f7/b3/48f7b33d86a02a56624bfc4e2b1d2ef9.jpg',
    ];

    // ===== MAPPING NAMA TAMPILAN =====
    // Format: 'Judul di Database' => 'Nama Tampilan Baru'
    // PENTING: Kunci harus sama dengan judul asli di database!
    $namaManual = [
        'Friend'                                => 'Friend',
        'Sapiens'                               => 'Sapiens',
        'Atomic Habits'                         => 'Atomic Habits',
        'Bumi Manusia'                          => 'Bumi Manusia',
        'Perahu Kertas'                         => 'Perahu Kertas',
        'Ronggeng Dukuh Paruk'                  => 'Ronggeng Dukuh Paruk',
        'Negeri 5 Menara'                       => 'Negeri 5 Menara',
        'Cantik Itu Luka'                       => 'Cantik Itu Luka',
        'Hujan'                                 => 'Hujan',
        'Pulang'                                => 'Pulang',
        'Percy Jackson: The Lightning Thief'    => 'Percy Jackson: The Lightning Thief',
        'Friend'                      => 'Friend',
        'Animal Farm'                           => 'Animal Farm',
        'Dune'                                  => 'Dune',
        'The Old Man and the Sea'               => 'The Old Man and the Sea',
        'Matilda'                               => 'Matilda',
    ];

    // ===== NORMALISASI (case-insensitive & anti-spasi) =====
    $gambarManualLower = [];
    foreach ($gambarManual as $k => $v) {
        $gambarManualLower[strtolower(trim($k))] = $v;
    }
    $namaManualLower = [];
    foreach ($namaManual as $k => $v) {
        $namaManualLower[strtolower(trim($k))] = $v;
    }
    
    $currentStatus = request('status', 'all');
    $currentSort = request('sort', 'latest');
@endphp

<div class="katalog-page">

    <!-- Header Katalog -->
    <section class="katalog-header">
        <div class="container">
            <div class="katalog-header-inner">
                <div>
                    <span class="katalog-tag">Katalog</span>
                    <h1 class="katalog-title">
                        Jelajahi <em>semua</em> koleksi buku kami.
                    </h1>
                    <p class="katalog-desc">
                        Temukan buku favoritmu dari {{ $totalBooks ?? $books->total() }} koleksi yang tersedia.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter & Sort -->
    <section class="katalog-filter">
        <div class="container">
            <div class="katalog-filter-inner">
                
                <div class="katalog-filter-tabs">
                    <a href="{{ route('katalog') }}" 
                       class="katalog-tab {{ $currentStatus == 'all' ? 'is-active' : '' }}">
                        <i class="fas fa-th-large"></i> Semua
                    </a>
                    <a href="{{ route('katalog') }}?status=tersedia" 
                       class="katalog-tab {{ $currentStatus == 'tersedia' ? 'is-active' : '' }}">
                        <i class="fas fa-check-circle"></i> Tersedia
                    </a>
                    <a href="{{ route('katalog') }}?status=dipinjam" 
                       class="katalog-tab {{ $currentStatus == 'dipinjam' ? 'is-active' : '' }}">
                        <i class="fas fa-clock"></i> Dipinjam
                    </a>
                </div>
                
                <div class="katalog-sort">
                    <i class="fas fa-sort"></i>
                    <select id="katalogSort" onchange="window.location.href=this.value">
                        <option value="{{ route('katalog') }}?sort=latest{{ $currentStatus != 'all' ? '&status='.$currentStatus : '' }}" {{ $currentSort == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="{{ route('katalog') }}?sort=judul_asc{{ $currentStatus != 'all' ? '&status='.$currentStatus : '' }}" {{ $currentSort == 'judul_asc' ? 'selected' : '' }}>Judul A-Z</option>
                        <option value="{{ route('katalog') }}?sort=judul_desc{{ $currentStatus != 'all' ? '&status='.$currentStatus : '' }}" {{ $currentSort == 'judul_desc' ? 'selected' : '' }}>Judul Z-A</option>
                        <option value="{{ route('katalog') }}?sort=stok{{ $currentStatus != 'all' ? '&status='.$currentStatus : '' }}" {{ $currentSort == 'stok' ? 'selected' : '' }}>Stok Terbanyak</option>
                    </select>
                </div>
                
            </div>
        </div>
    </section>

    <!-- Grid Buku -->
    <section class="katalog-grid-section">
        <div class="container">
            @if($books->count() > 0)
                <div class="katalog-grid" id="katalogGrid">
                    @foreach($books as $book)
                        @php
                            $judulKey = strtolower(trim($book->judul));

                            // Prioritas: mapping manual → kolom foto database
                            $fotoUrl = null;
                            if (isset($gambarManualLower[$judulKey])) {
                                $fotoUrl = $gambarManualLower[$judulKey];
                            } elseif ($book->foto) {
                                if (\Illuminate\Support\Str::startsWith($book->foto, ['http://', 'https://'])) {
                                    $fotoUrl = $book->foto;
                                } elseif (file_exists(public_path($book->foto))) {
                                    $fotoUrl = asset($book->foto);
                                }
                            }

                            // Judul dan keterangan harus selalu berasal dari buku yang sama.
                            $namaTampilan = $book->judul;
                            $keteranganTampilan = 'Buku "' . $book->judul . '" karya ' . ($book->penulis ?: 'Penulis') . '.';

                            // Status peminjaman
                            if ($currentStatus == 'dipinjam') {
                                $sedangDipinjam = true;
                            } elseif ($currentStatus == 'tersedia') {
                                $sedangDipinjam = false;
                            } else {
                                $sedangDipinjam = $book->peminjamen()
                                    ->where('approval_status', 'approved')
                                    ->where('status', 'dipinjam')
                                    ->exists();
                            }
                        @endphp
                        <div class="katalog-item" data-judul="{{ $book->judul }}" data-stok="{{ $book->stok }}">
                            <button type="button" 
                                    class="book-link-btn" 
                                    aria-label="Lihat detail buku {{ $namaTampilan }}"
                                    onclick="openBookDetailKatalogById({{ $book->id }})" 
                                    data-book-id="{{ $book->id }}"
                                    data-dipinjam="{{ $sedangDipinjam ? '1' : '0' }}">
                                <div class="book-c">
                                    <div class="book-c-img">
                                        @if($fotoUrl)
                                            <img src="{{ $fotoUrl }}" 
                                                 alt="{{ $namaTampilan }}" 
                                                 loading="lazy"
                                                 onerror="this.parentElement.innerHTML='<div class=\'book-ph\'><i class=\'fas fa-book\'></i></div>'">
                                        @else
                                            <div class="book-ph"><i class="fas fa-book"></i></div>
                                        @endif
                                        <div class="book-c-badge" style="{{ $sedangDipinjam ? 'color: #dc2626;' : '' }}">
                                            {{ $sedangDipinjam ? 'Dipinjam' : 'Tersedia' }}
                                        </div>
                                        <div class="book-c-hover">
                                            <span><i class="fas fa-eye"></i> Lihat Detail</span>
                                        </div>
                                    </div>
                                    <div class="book-c-info">
                                        <h6>{{ $namaTampilan }}</h6>
                                        <p>{{ $book->penulis }}</p>
                                        <div class="book-c-footer">
                                            <span class="book-c-stok"><i class="fas fa-layer-group"></i> Stok {{ $book->stok }}</span>
                                            <i class="fas fa-arrow-right book-c-arrow"></i>
                                        </div>
                                    </div>
                                </div>
                            </button>
                        </div>
                    @endforeach
                </div>
                
                @if(method_exists($books, 'links'))
                    <div class="katalog-pagination">
                        {{ $books->links() }}
                    </div>
                @endif
            @else
                <div class="katalog-empty">
                    <i class="fas fa-book-open"></i>
                    <h3>
                        @if($currentStatus == 'dipinjam')
                            Belum ada buku yang dipinjam
                        @elseif($currentStatus == 'tersedia')
                            Belum ada buku yang tersedia
                        @else
                            Belum ada koleksi buku
                        @endif
                    </h3>
                    <p>Silakan cek kembali nanti.</p>
                    <a href="{{ route('katalog') }}" class="btn-back-home">
                        <i class="fas fa-arrow-left"></i> Lihat Semua Buku
                    </a>
                </div>
            @endif
        </div>
    </section>

</div>

{{-- ==================== MODAL DETAIL BUKU ==================== --}}
<div class="book-modal" id="bookModal" onclick="closeBookDetailKatalog(event)">
    <div class="book-modal-inner" onclick="event.stopPropagation();">
        <button type="button" class="book-modal-close" onclick="closeBookDetailKatalog(event)">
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
                    <span class="book-modal-cat" id="modalKategori">Katalog</span>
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
                        <a href="{{ Auth::check() && Auth::user()->isSiswa() ? route('siswa.portal') : route('login') }}" class="btn-modal-primary">
                            <i class="fas fa-hand-holding-heart"></i> Pinjam Sekarang
                        </a>
                        <button type="button" class="btn-modal-ghost" onclick="closeBookDetailKatalog(event)">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ==================== FONTS ==================== */
@import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700;9..144,800;9..144,900&family=Inter:wght@400;500;600;700&display=swap');

/* ==================== VARIABLES ==================== */
:root {
    --ink: #1e2a3a;
    --ink-2: #3a4a5e;
    --muted: #7a8899;
    --muted-2: #aab5c2;
    --line: #e0e8f0;
    --line-2: #d0dbe8;
    --bg: #fdfbf6;
    --bg-2: #fdf5f7;
    --primary: #4a7ba8;
    --primary-2: #3a6291;
    --accent: #e8a8b8;
    --accent-2: #c97a92;
    --pink-bright: #f4a8c0;
    --pink-soft: #fbe4eb;
    --gold: #e5b543;
}

body { 
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background-color: var(--bg);
    color: var(--ink);
    -webkit-font-smoothing: antialiased;
}

/* ==================== KATALOG PAGE ==================== */
.katalog-page {
    background: var(--bg);
    padding-top: 90px;
    min-height: 100vh;
}

.katalog-header {
    padding: 30px 0 25px;
    background: linear-gradient(180deg, #fdfbf6 0%, #fdf5f7 100%);
}

/* Header di tengah */
.katalog-header-inner { 
    max-width: 720px; 
    margin: 0 auto;
    text-align: center;
}

.katalog-tag {
    display: inline-block;
    color: var(--accent-2);
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 16px;
    font-style: italic;
    font-family: 'Fraunces', Georgia, serif;
}

.katalog-title {
    font-family: 'Fraunces', Georgia, serif;
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 700;
    line-height: 1.15;
    letter-spacing: -1.5px;
    color: var(--ink);
    margin-bottom: 16px;
}

.katalog-title em {
    color: var(--primary);
    font-style: italic;
    font-weight: 500;
}

.katalog-desc {
    font-size: 1.05rem;
    color: var(--ink-2);
    line-height: 1.7;
    margin: 0 auto;
    font-weight: 400;
    max-width: 600px;
}

/* ==================== FILTER BAR ==================== */
.katalog-filter {
    padding: 20px 0;
    background: #fff;
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
    position: sticky;
    top: 72px;
    z-index: 100;
    backdrop-filter: blur(10px);
    box-shadow: 0 4px 12px rgba(30, 42, 58, 0.04);
}

.katalog-filter-inner {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.katalog-filter-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.katalog-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    border: 1.5px solid var(--line);
    color: var(--ink-2);
    padding: 10px 20px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.88rem;
    font-family: inherit;
    cursor: pointer;
    transition: all 0.25s;
    text-decoration: none;
}

.katalog-tab i { font-size: 13px; }

.katalog-tab:hover {
    border-color: var(--primary);
    color: var(--primary);
}

.katalog-tab.is-active {
    background: var(--primary);
    border-color: var(--primary);
    color: #fff;
    box-shadow: 0 8px 20px -5px rgba(74, 123, 168, 0.35);
}

.katalog-tab.is-active:hover {
    background: var(--primary-2);
    border-color: var(--primary-2);
    color: #fff;
}

.katalog-sort {
    position: relative;
    display: flex;
    align-items: center;
    gap: 8px;
    background: var(--bg-2);
    border: 1.5px solid var(--line);
    border-radius: 50px;
    padding: 0 20px 0 18px;
    height: 42px;
    transition: all 0.2s;
}

.katalog-sort:hover { border-color: var(--primary); }
.katalog-sort i { color: var(--primary); font-size: 13px; }

.katalog-sort select {
    border: none;
    background: transparent;
    font-family: inherit;
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--ink);
    padding: 10px 4px;
    cursor: pointer;
    outline: none;
    min-width: 130px;
    appearance: none;
    -webkit-appearance: none;
}

/* ==================== GRID BUKU ==================== */
.katalog-grid-section { padding: 30px 0 60px; }

.katalog-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-bottom: 40px;
}

.katalog-item { transition: opacity 0.3s, transform 0.3s; }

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
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--line);
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
}

.book-link-btn:hover .book-c {
    transform: translateY(-8px);
    box-shadow: 0 30px 60px -15px rgba(74, 123, 168, 0.35);
    border-color: var(--primary);
}

.book-c-img {
    aspect-ratio: 2 / 3;
    background: linear-gradient(135deg, #f0f6fb 0%, #fdf5f7 100%);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.book-c-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.book-link-btn:hover .book-c-img img { transform: scale(1.06); }

.book-ph {
    font-size: 60px;
    color: var(--muted-2);
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.book-c-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(255, 255, 255, 0.95);
    color: #16a34a;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    display: inline-flex;
    align-items: center;
    gap: 4px;
    backdrop-filter: blur(6px);
    border: 1.5px solid rgba(255,255,255,0.9);
}

.book-c-badge::before {
    content: '●';
    font-size: 10px;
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
    backdrop-filter: blur(2px);
}

.book-link-btn:hover .book-c-hover { opacity: 1; }

.book-c-hover span {
    background: #fff;
    color: var(--primary);
    padding: 10px 22px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transform: translateY(10px);
    transition: transform 0.3s;
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2);
}

.book-link-btn:hover .book-c-hover span { transform: translateY(0); }

.book-c-info {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.book-c-info h6 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 6px;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    min-height: 2.6em;
}

.book-c-info p {
    font-size: 0.85rem;
    color: var(--muted);
    margin: 0 0 16px;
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
    padding-top: 14px;
    border-top: 1px solid var(--line);
}

.book-c-stok {
    color: var(--primary);
    font-size: 11px;
    font-weight: 700;
    background: rgba(74, 123, 168, 0.08);
    padding: 4px 10px;
    border-radius: 6px;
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

/* ==================== PAGINATION ==================== */
.katalog-pagination {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}

.katalog-pagination nav { display: flex; gap: 6px; }

.katalog-pagination .page-link,
.katalog-pagination span,
.katalog-pagination a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    height: 42px;
    padding: 0 12px;
    border: 1.5px solid var(--line);
    border-radius: 10px;
    color: var(--ink-2);
    font-weight: 600;
    font-size: 0.88rem;
    text-decoration: none;
    background: #fff;
    transition: all 0.2s;
}

.katalog-pagination .page-link:hover,
.katalog-pagination a:hover {
    border-color: var(--primary);
    color: var(--primary);
    transform: translateY(-2px);
}

.katalog-pagination .active .page-link,
.katalog-pagination .active span {
    background: var(--primary);
    border-color: var(--primary);
    color: #fff;
    box-shadow: 0 8px 20px -5px rgba(74, 123, 168, 0.35);
}

/* ==================== EMPTY STATE ==================== */
.katalog-empty { text-align: center; padding: 80px 20px; }
.katalog-empty i { font-size: 64px; color: var(--muted-2); margin-bottom: 20px; }
.katalog-empty h3 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 10px;
}
.katalog-empty p { color: var(--muted); margin-bottom: 24px; }

.btn-back-home {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary);
    color: #fff;
    padding: 12px 24px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.92rem;
    transition: all 0.25s;
}

.btn-back-home:hover {
    background: var(--primary-2);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(74, 123, 168, 0.3);
}

/* ==================== MODAL ==================== */
.book-modal {
    position: fixed;
    inset: 0;
    background: rgba(30, 42, 58, 0.75);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s, visibility 0.3s;
}

.book-modal.is-open { opacity: 1; visibility: visible; }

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

.book-modal.is-open .book-modal-inner { transform: scale(1) translateY(0); }

.book-modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(74, 123, 168, 0.1);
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
    background: rgba(74, 123, 168, 0.1);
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
    background: rgba(74, 123, 168, 0.1);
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
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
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

.book-modal-btns {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-modal-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary);
    color: #fff;
    padding: 13px 24px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.25s;
    font-family: inherit;
}

.btn-modal-primary:hover {
    color: #fff;
    background: var(--primary-2);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(74, 123, 168, 0.35);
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
    font-family: inherit;
}

.btn-modal-ghost:hover { background: var(--primary); color: #fff; }

/* ==================== RESPONSIVE ==================== */
@media (max-width: 1200px) {
    .katalog-grid { grid-template-columns: repeat(3, 1fr); }
}

@media (max-width: 991px) {
    .katalog-page { padding-top: 80px; }
    .katalog-title { letter-spacing: -1px; }
    .katalog-header { padding: 25px 0 20px; }
    .katalog-filter { top: 60px; }
    .katalog-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
}

@media (max-width: 768px) {
    .katalog-page { padding-top: 75px; }
    .katalog-title { font-size: 1.8rem; }
    .katalog-desc { font-size: 0.95rem; }
    
    .katalog-filter-inner { 
        flex-direction: column; 
        align-items: stretch; 
        gap: 12px;
    }
    .katalog-filter-tabs { 
        justify-content: center; 
        width: 100%;
    }
    .katalog-tab { padding: 8px 16px; font-size: 0.82rem; }
    .katalog-sort { 
        justify-content: center; 
        width: 100%;
    }
    .katalog-sort select {
        width: 100%;
        text-align: center;
    }
    
    .katalog-grid-section { padding: 20px 0 50px; }
    
    .book-modal-inner { padding: 24px; max-height: 92vh; }
    .book-modal-cover { max-width: 200px; margin: 0 auto; }
    .book-modal-info { padding: 10px 0; text-align: center; }
    .book-modal-title { font-size: 1.4rem; }
    .book-modal-meta { grid-template-columns: 1fr; gap: 14px; }
    .book-modal-meta-item { justify-content: center; }
    .book-modal-btns { justify-content: center; }
    .btn-modal-primary, .btn-modal-ghost { width: 100%; justify-content: center; }
}

@media (max-width: 576px) {
    .katalog-grid { grid-template-columns: 1fr; }
    .katalog-tab { font-size: 0.78rem; padding: 8px 14px; }
    .katalog-tab i { display: none; }
}
</style>

<script>
// ===== DATA BUKU =====
var bukuKatalog = @json($books->items() ?? $books);

// Normalisasi key (case-insensitive & anti-spasi) untuk pencarian di JS
var gambarManualJS = {};
var gmRaw = @json($gambarManual);
for (var k in gmRaw) {
    gambarManualJS[k.toLowerCase().trim()] = gmRaw[k];
}

var namaManualJS = {};
var nmRaw = @json($namaManual);
for (var k in nmRaw) {
    namaManualJS[k.toLowerCase().trim()] = nmRaw[k];
}

// ===== MODAL DETAIL (ID-BASED, ANTI TERTUKAR) =====
function openBookDetailKatalogById(bookId) {
    var book = bukuKatalog.find(function(b) {
        return String(b.id) === String(bookId);
    });
    if (!book) return;
    
    var modal = document.getElementById('bookModal');
    
    var btn = document.querySelector('button[data-book-id="' + bookId + '"]');
    var sedangDipinjam = btn ? btn.getAttribute('data-dipinjam') === '1' : false;
    
    var judulKey = (book.judul || '').toLowerCase().trim();

    var fotoUrl = '';
    if (gambarManualJS[judulKey]) {
        fotoUrl = gambarManualJS[judulKey];
    } else if (book.foto) {
        if (book.foto.startsWith('http')) {
            fotoUrl = book.foto;
        } else {
            fotoUrl = '/' + book.foto;
        }
    }

    var namaTampilan = book.judul || 'Judul Buku';
    var keteranganTampilan = 'Buku "' + namaTampilan + '" karya ' + (book.penulis || 'Penulis') + '.';
    
    document.getElementById('modalCover').src = fotoUrl || 'https://via.placeholder.com/400x600/f0f6fb/4a7ba8?text=No+Cover';
    document.getElementById('modalCover').alt = namaTampilan;
    document.getElementById('modalKategori').textContent = book.kategori || 'Katalog';
    document.getElementById('modalTitle').textContent = namaTampilan;
    document.getElementById('modalAuthor').textContent = 'oleh ' + (book.penulis || 'Penulis');
    document.getElementById('modalIsbn').textContent = book.isbn || '-';
    document.getElementById('modalStok').textContent = (book.stok || 0) + ' buku';
    document.getElementById('modalStatus').textContent = sedangDipinjam ? 'Dipinjam' : 'Tersedia';
    document.getElementById('modalDesc').textContent = book.deskripsi || keteranganTampilan;
    
    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
}

function closeBookDetailKatalog(e) {
    if (e) e.stopPropagation();
    var modal = document.getElementById('bookModal');
    modal.classList.remove('is-open');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeBookDetailKatalog();
});
</script>
@endsection