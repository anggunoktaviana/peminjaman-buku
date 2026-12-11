@extends('layouts.app')

@section('title', 'Koleksi Buku')

@section('content')
<!-- Header -->
<div class="bk-header" data-aos="fade-down">
    <div class="bk-header-content">
        <span class="bk-header-badge">
            <i class="fas fa-book"></i> Koleksi Digital
        </span>
        <h1 class="bk-header-title">Jelajahi Koleksi Buku</h1>
        <p class="bk-header-sub">Temukan buku favoritmu dan mulai petualangan baru. Maksimal 2 buku dapat dipinjam sekaligus.</p>
        
        <!-- Search -->
        <div class="bk-search-wrap">
            <i class="fas fa-search"></i>
            <input type="text" id="searchBook" placeholder="Cari judul atau penulis...">
        </div>
    </div>
</div>

<!-- Result Info -->
<div class="bk-result" id="resultInfo" style="display: none;">
    <i class="fas fa-search"></i>
    Menampilkan <strong id="resultCount">0</strong> buku untuk: <strong id="resultTerm"></strong>
    <button onclick="clearSearch()" class="bk-result-clear">
        <i class="fas fa-times"></i> Hapus
    </button>
</div>

<!-- Books Grid -->
<div class="row g-4" id="booksContainer">
    @forelse($books as $book)
    <div class="col-xl-3 col-lg-4 col-md-6 book-item" 
         data-search="{{ strtolower($book->judul . ' ' . $book->penulis) }}"
         data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 30 }}">
        
        <div class="bk-card">
            <!-- Cover -->
            <div class="bk-card-img">
                @if($book->foto)
                    @php
                        $fotoUrl = Str::startsWith($book->foto, ['http://', 'https://']) 
                            ? $book->foto 
                            : asset($book->foto);
                    @endphp
                    <img src="{{ $fotoUrl }}" alt="{{ $book->judul }}"
                         onerror="this.parentElement.innerHTML='<div class=\'bk-card-ph\'><i class=\'fas fa-book\'></i></div>'">
                @else
                    <div class="bk-card-ph"><i class="fas fa-book"></i></div>
                @endif
                
                <span class="bk-card-badge {{ $book->status == 'tersedia' ? 'badge-tersedia' : 'badge-dipinjam' }}">
                    <i class="fas fa-circle"></i> {{ ucfirst($book->status) }}
                </span>
                
                <span class="bk-card-stock">
                    <i class="fas fa-layer-group"></i> {{ $book->stok }}
                </span>
                
                <!-- Hover Overlay -->
                <div class="bk-card-overlay">
                    <a href="{{ route('katalog.show', $book) }}" class="bk-card-btn" title="Lihat Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    @if($book->stok > 0)
                        <form action="{{ route('siswa.pinjam', $book) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="button" class="bk-card-btn bk-card-btn-primary" title="Pinjam Buku"
        onclick="showConfirm('Yakin ingin meminjam buku ini?', function() { this.closest('form').submit(); }.bind(this), 'Pinjam Buku')">
                                <i class="fas fa-hand-holding-heart"></i>
                            </button>
                        </form>
                    @else
                        <button class="bk-card-btn" disabled style="opacity:0.5;cursor:not-allowed;" title="Stok Habis">
                            <i class="fas fa-times"></i>
                        </button>
                    @endif
                </div>
            </div>
            
            <!-- Info -->
            <div class="bk-card-info">
                <h6 class="bk-card-title" title="{{ $book->judul }}">{{ $book->judul }}</h6>
                <p class="bk-card-author">
                    <i class="fas fa-pen-nib"></i> {{ $book->penulis }}
                </p>
                <div class="bk-card-rating">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                    <span>({{ rand(50, 500) }})</span>
                </div>
                <div class="bk-card-footer">
                    <span class="bk-card-isbn">
                        <i class="fas fa-barcode"></i> {{ Str::limit($book->isbn, 15) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="bk-empty">
            <div class="bk-empty-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <h4>Belum Ada Buku</h4>
            <p>Koleksi buku belum tersedia saat ini</p>
        </div>
    </div>
    @endforelse
</div>

<!-- No Result -->
<div class="bk-empty" id="noResult" style="display: none;">
    <div class="bk-empty-icon">
        <i class="fas fa-search"></i>
    </div>
    <h4>Tidak Ditemukan</h4>
    <p>Tidak ada buku yang cocok dengan pencarian Anda</p>
    <button onclick="clearSearch()" class="bk-btn-primary">
        <i class="fas fa-redo"></i> Lihat Semua Buku
    </button>
</div>

<!-- Pagination -->
@if($books->hasPages())
<div class="mt-5 d-flex justify-content-center">
    {{ $books->links('pagination::bootstrap-5') }}
</div>
@endif

<style>
/* ==================== VARIABEL WARNA ==================== */
:root {
    --primary: #2563eb;
    --primary-soft: #eff6ff;
    --success: #059669;
    --success-soft: #ecfdf5;
    --warning: #d97706;
    --warning-soft: #fffbeb;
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
.bk-header {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 14px;
    padding: 30px 26px;
    margin-bottom: 24px;
    text-align: center;
}
.bk-header-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary-soft);
    color: var(--primary);
    padding: 6px 16px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 12px;
}
.bk-header-title {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--gray-900);
    letter-spacing: -0.5px;
    margin-bottom: 8px;
}
.bk-header-sub {
    color: var(--gray-500);
    font-size: 0.95rem;
    margin-bottom: 24px;
}
.bk-search-wrap {
    max-width: 560px;
    margin: 0 auto;
    position: relative;
}
.bk-search-wrap i {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gray-400);
    font-size: 14px;
}
.bk-search-wrap input {
    width: 100%;
    padding: 12px 20px 12px 46px;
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
.bk-search-wrap input::placeholder {
    color: var(--gray-400);
    font-weight: 400;
}
.bk-search-wrap input:focus {
    border-color: var(--primary);
    background: white;
    box-shadow: 0 0 0 4px var(--primary-soft);
}

/* ==================== RESULT INFO ==================== */
.bk-result {
    background: var(--primary-soft);
    border: 1px solid #bfdbfe;
    border-radius: 8px;
    padding: 12px 18px;
    color: var(--primary);
    font-weight: 500;
    font-size: 0.85rem;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}
.bk-result strong {
    font-weight: 700;
}
.bk-result-clear {
    margin-left: auto;
    background: #ef4444;
    color: white;
    border: none;
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
}
.bk-result-clear:hover {
    background: #dc2626;
}

/* ==================== BOOK CARD ==================== */
.bk-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--gray-200);
    transition: all 0.3s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}
.bk-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -8px rgba(0,0,0,0.1);
    border-color: var(--gray-300);
}
.bk-card-img {
    height: 260px;
    background: var(--gray-100);
    position: relative;
    overflow: hidden;
}
.bk-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
.bk-card:hover .bk-card-img img {
    transform: scale(1.05);
}
.bk-card-ph {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100%;
    color: var(--gray-300);
    font-size: 50px;
}
.bk-card-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.bk-card-badge i {
    font-size: 6px;
}
.badge-tersedia {
    background: var(--success-soft);
    color: var(--success);
    border: 1px solid var(--success);
}
.badge-dipinjam {
    background: var(--warning-soft);
    color: var(--warning);
    border: 1px solid var(--warning);
}
.bk-card-stock {
    position: absolute;
    bottom: 12px;
    left: 12px;
    background: #fff;
    color: var(--gray-700);
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    display: inline-flex;
    align-items: center;
    gap: 5px;
}
.bk-card-stock i {
    color: var(--primary);
}
.bk-card-overlay {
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
.bk-card:hover .bk-card-overlay {
    opacity: 1;
}
.bk-card-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #fff;
    border: none;
    color: var(--primary);
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transform: translateY(15px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.bk-card:hover .bk-card-btn {
    transform: translateY(0);
}
.bk-card-btn:hover {
    background: var(--primary);
    color: white;
    transform: translateY(0) scale(1.1);
}
.bk-card-btn-primary:hover {
    background: var(--success);
}
.bk-card-info {
    padding: 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
}
.bk-card-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 6px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.bk-card-author {
    font-size: 0.8rem;
    color: var(--gray-500);
    margin: 0 0 10px;
    display: flex;
    align-items: center;
    gap: 6px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.bk-card-author i {
    color: var(--primary);
    font-size: 11px;
}
.bk-card-rating {
    display: flex;
    align-items: center;
    gap: 2px;
    margin-bottom: 12px;
    font-size: 11px;
    color: #fbbf24;
}
.bk-card-rating span {
    margin-left: 6px;
    color: var(--gray-500);
    font-size: 10px;
}
.bk-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px solid var(--gray-100);
}
.bk-card-isbn {
    font-size: 0.7rem;
    color: var(--gray-400);
    font-family: monospace;
}
.bk-card-isbn i {
    color: var(--primary);
    margin-right: 4px;
}

/* ==================== EMPTY ==================== */
.bk-empty {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 12px;
    border: 1px solid var(--gray-200);
}
.bk-empty-icon {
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
.bk-empty h4 {
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 8px;
    font-size: 1.1rem;
}
.bk-empty p {
    color: var(--gray-500);
    margin-bottom: 20px;
    font-size: 0.9rem;
}
.bk-btn-primary {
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
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    font-size: 0.85rem;
}
.bk-btn-primary:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .bk-header { padding: 24px 20px; }
    .bk-header-title { font-size: 1.4rem; }
    .bk-header-sub { font-size: 0.85rem; }
    .bk-search-wrap input { padding: 10px 16px 10px 42px; }
    .bk-card-img { height: 240px; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.getElementById('searchBook');
    var bookItems = document.querySelectorAll('.book-item');
    var resultInfo = document.getElementById('resultInfo');
    var resultCount = document.getElementById('resultCount');
    var resultTerm = document.getElementById('resultTerm');
    var noResult = document.getElementById('noResult');
    var pagination = document.querySelector('.pagination');

    if (!searchInput) return;

    searchInput.addEventListener('input', function () {
        var term = this.value.toLowerCase().trim();
        var visible = 0;

        bookItems.forEach(function (item) {
            var searchData = (item.getAttribute('data-search') || '').toLowerCase();
            
            if (searchData.indexOf(term) > -1) {
                item.style.display = '';
                visible++;
            } else {
                item.style.display = 'none';
            }
        });

        if (term.length > 0) {
            resultInfo.style.display = 'flex';
            resultCount.textContent = visible;
            resultTerm.textContent = '"' + this.value + '"';
        } else {
            resultInfo.style.display = 'none';
        }

        if (visible === 0 && term.length > 0) {
            noResult.style.display = 'block';
            if (pagination) pagination.style.display = 'none';
        } else {
            noResult.style.display = 'none';
            if (pagination) pagination.style.display = '';
        }
    });
});

function clearSearch() {
    document.getElementById('searchBook').value = '';
    document.querySelectorAll('.book-item').forEach(function (item) {
        item.style.display = '';
    });
    document.getElementById('resultInfo').style.display = 'none';
    document.getElementById('noResult').style.display = 'none';
    var pagination = document.querySelector('.pagination');
    if (pagination) pagination.style.display = '';
}
</script>
@endsection