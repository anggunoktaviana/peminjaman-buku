@extends('layouts.landing')

@section('title', $book->judul . ' - Perpustakaan Digital')

@section('content')
<div class="dt-page">
    <div class="container">
        <!-- Back Link -->
        <a href="{{ route('katalog') }}" class="dt-back" data-aos="fade-down">
            <i class="fas fa-arrow-left"></i> Kembali ke Katalog
        </a>
        
        <div class="row g-4 mt-2">
            <!-- Book Cover -->
            <div class="col-lg-4" data-aos="fade-right">
                <div class="dt-cover">
                    @if($book->foto)
                        @php
                            $fotoUrl = Str::startsWith($book->foto, ['http://', 'https://']) 
                                ? $book->foto 
                                : asset($book->foto);
                        @endphp
                        <img src="{{ $fotoUrl }}" alt="{{ $book->judul }}"
                             onerror="this.parentElement.innerHTML='<div class=\'dt-cover-ph\'><i class=\'fas fa-book\'></i></div>'">
                    @else
                        <div class="dt-cover-ph">
                            <i class="fas fa-book"></i>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Book Info -->
            <div class="col-lg-8" data-aos="fade-left">
                <!-- Status -->
                <div class="dt-status-wrap">
                    <span class="dt-status {{ $book->status == 'tersedia' ? 'status-tersedia' : 'status-dipinjam' }}">
                        <i class="fas fa-circle"></i> {{ ucfirst($book->status) }}
                    </span>
                </div>
                
                <!-- Title -->
                <h1 class="dt-title">{{ $book->judul }}</h1>
                
                <!-- Author -->
                <p class="dt-author">
                    <i class="fas fa-pen-nib"></i> {{ $book->penulis }}
                </p>
                
                <!-- Info Grid -->
                <div class="dt-info-grid">
                    <div class="dt-info-item">
                        <div class="dt-info-label"><i class="fas fa-barcode"></i> ISBN</div>
                        <div class="dt-info-value">{{ $book->isbn }}</div>
                    </div>
                    <div class="dt-info-item">
                        <div class="dt-info-label"><i class="fas fa-layer-group"></i> Stok Tersedia</div>
                        <div class="dt-info-value">{{ $book->stok }} eksemplar</div>
                    </div>
                    <div class="dt-info-item">
                        <div class="dt-info-label"><i class="fas fa-info-circle"></i> Status</div>
                        <div class="dt-info-value">{{ ucfirst($book->status) }}</div>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="dt-actions">
                    @auth
                        @if(Auth::user()->isSiswa())
                            @if($activeLoanCount >= 2)
                                <div class="alert alert-warning" role="alert">
                                    <i class="fas fa-exclamation-circle me-1"></i>
                                    Batas maksimal 2 permintaan atau pinjaman sekaligus sudah tercapai. Selesaikan pinjaman atau tunggu keputusan admin atas permintaan yang masih diproses.
                                </div>
                            @elseif($book->stok > 0)
                                <form action="{{ route('siswa.pinjam', $book) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="dt-btn dt-btn-primary"
                                            onclick="return confirm('Yakin ingin meminjam buku ini?')">
                                        <i class="fas fa-hand-holding-heart"></i> Pinjam Buku
                                    </button>
                                </form>
                            @else
                                <button class="dt-btn dt-btn-disabled" disabled>
                                    <i class="fas fa-times-circle"></i> Stok Habis
                                </button>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="dt-btn dt-btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Login untuk Pinjam
                        </a>
                    @endauth
                    
                    <a href="{{ route('katalog') }}" class="dt-btn dt-btn-outline">
                        <i class="fas fa-search"></i> Cari Buku Lain
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Buku Terkait -->
        @if($relatedBooks->count() > 0)
        <div class="dt-related" data-aos="fade-up">
            <div class="dt-related-header">
                <h3>Buku Terkait</h3>
                <a href="{{ route('katalog') }}" class="dt-related-link">
                    Lihat semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            
            <div class="row g-4">
                @foreach($relatedBooks as $related)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <a href="{{ route('katalog.show', $related) }}" class="dt-related-book">
                        <div class="dt-related-img">
                            @if($related->foto)
                                @php
                                    $relFoto = Str::startsWith($related->foto, ['http://', 'https://']) 
                                        ? $related->foto 
                                        : asset($related->foto);
                                @endphp
                                <img src="{{ $relFoto }}" alt="{{ $related->judul }}"
                                     onerror="this.parentElement.innerHTML='<div class=\'dt-related-ph\'><i class=\'fas fa-book\'></i></div>'">
                            @else
                                <div class="dt-related-ph"><i class="fas fa-book"></i></div>
                            @endif
                        </div>
                        <div class="dt-related-info">
                            <h6>{{ $related->judul }}</h6>
                            <p>{{ $related->penulis }}</p>
                            <div class="dt-related-stock">
                                <i class="fas fa-layer-group"></i> {{ $related->stok }} tersedia
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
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
    --gray-50: #f9fafb;
    --gray-100: #f3f4f6;
    --gray-200: #e5e7eb;
    --gray-300: #d1d5db;
    --gray-400: #9ca3af;
    --gray-500: #6b7280;
    --gray-700: #374151;
    --gray-900: #111827;
}

.dt-page {
    padding: 120px 0 80px;
    background: var(--gray-50);
    min-height: 100vh;
}

/* ==================== BACK LINK ==================== */
.dt-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--gray-500);
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    padding: 8px 16px 8px 0;
    transition: all 0.2s;
}
.dt-back:hover {
    color: var(--primary);
    gap: 12px;
}
.dt-back i { font-size: 13px; }

/* ==================== COVER ==================== */
.dt-cover {
    width: 100%;
    aspect-ratio: 3/4;
    border-radius: 16px;
    overflow: hidden;
    background: var(--gray-100);
    border: 1px solid var(--gray-200);
    box-shadow: 0 10px 30px -10px rgba(0,0,0,0.1);
}
.dt-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.dt-cover-ph {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-300);
    font-size: 80px;
}

/* ==================== STATUS ==================== */
.dt-status-wrap { margin-bottom: 16px; }
.dt-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.dt-status i { font-size: 6px; }
.status-tersedia {
    background: var(--success-soft);
    color: var(--success);
    border: 1px solid var(--success);
}
.status-dipinjam {
    background: var(--warning-soft);
    color: var(--warning);
    border: 1px solid var(--warning);
}

/* ==================== TITLE ==================== */
.dt-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--gray-900);
    letter-spacing: -0.8px;
    line-height: 1.1;
    margin-bottom: 12px;
}
.dt-author {
    font-size: 1.1rem;
    color: var(--gray-500);
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.dt-author i { color: var(--primary); font-size: 16px; }

/* ==================== INFO GRID ==================== */
.dt-info-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 28px;
}
.dt-info-item {
    background: #fff;
    border: 1px solid var(--gray-200);
    border-radius: 10px;
    padding: 16px 18px;
    transition: all 0.25s;
}
.dt-info-item:hover {
    border-color: var(--gray-300);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px -8px rgba(0,0,0,0.1);
}
.dt-info-label {
    font-size: 10px;
    color: var(--gray-500);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.dt-info-label i { color: var(--primary); font-size: 11px; }
.dt-info-value {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--gray-900);
    line-height: 1.3;
    word-break: break-word;
}

/* ==================== ACTIONS ==================== */
.dt-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}
.dt-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.25s;
    font-family: inherit;
    white-space: nowrap;
}
.dt-btn-primary {
    background: var(--primary);
    color: white;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
}
.dt-btn-primary:hover {
    color: white;
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
}
.dt-btn-outline {
    background: white;
    color: var(--gray-700);
    border: 1px solid var(--gray-200);
}
.dt-btn-outline:hover {
    background: var(--gray-50);
    color: var(--gray-900);
    border-color: var(--gray-300);
    transform: translateY(-2px);
}
.dt-btn-disabled {
    background: var(--gray-100);
    color: var(--gray-400);
    cursor: not-allowed;
}

/* ==================== RELATED ==================== */
.dt-related {
    margin-top: 60px;
    padding-top: 40px;
    border-top: 1px solid var(--gray-200);
}
.dt-related-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    gap: 20px;
    flex-wrap: wrap;
}
.dt-related-header h3 {
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--gray-900);
    margin: 0;
}
.dt-related-link {
    color: var(--primary);
    font-weight: 600;
    font-size: 0.85rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.dt-related-link:hover { color: #1d4ed8; }
.dt-related-link i {
    font-size: 12px;
    transition: transform 0.2s;
}
.dt-related-link:hover i { transform: translateX(3px); }

.dt-related-book {
    display: block;
    text-decoration: none;
    background: white;
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s;
    height: 100%;
}
.dt-related-book:hover {
    border-color: var(--gray-300);
    transform: translateY(-4px);
    box-shadow: 0 12px 24px -8px rgba(0,0,0,0.1);
}
.dt-related-img {
    width: 100%;
    aspect-ratio: 3/4;
    background: var(--gray-100);
    overflow: hidden;
}
.dt-related-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}
.dt-related-book:hover .dt-related-img img { transform: scale(1.05); }
.dt-related-ph {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--gray-300);
    font-size: 40px;
}
.dt-related-info { padding: 14px; }
.dt-related-info h6 {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--gray-900);
    margin-bottom: 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.dt-related-info p {
    font-size: 0.8rem;
    color: var(--gray-500);
    margin: 0 0 10px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.dt-related-stock {
    font-size: 0.75rem;
    color: var(--primary);
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding-top: 10px;
    border-top: 1px solid var(--gray-100);
    width: 100%;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 991px) {
    .dt-title { font-size: 2rem; }
    .dt-info-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 768px) {
    .dt-page { padding: 100px 0 60px; }
    .dt-title { font-size: 1.6rem; }
    .dt-author { font-size: 0.95rem; }
    .dt-info-grid { grid-template-columns: 1fr; }
    .dt-info-value { font-size: 1rem; }
    .dt-actions { flex-direction: column; }
    .dt-btn { width: 100%; justify-content: center; }
    .dt-related { margin-top: 40px; padding-top: 30px; }
    .dt-related-header h3 { font-size: 1.2rem; }
}
</style>
@endsection