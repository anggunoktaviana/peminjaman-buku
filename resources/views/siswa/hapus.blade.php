@extends('layouts.app')

@section('title', 'Hapus Siswa')

@section('content')

{{-- ============================================================
     HEADER
============================================================ --}}
<div class="dh" data-aos="fade-down">
    <div class="dh-left">
        <span class="dh-tag">
            <i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus
        </span>
        <h1 class="dh-title">
            Hapus <em>Data Siswa</em>
        </h1>
        <p class="dh-sub">
            Tindakan ini tidak dapat dibatalkan
        </p>
    </div>
    <div class="dh-right">
        <a href="{{ route('siswa.index') }}" class="dh-btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- ============================================================
     KARTU KONFIRMASI
============================================================ --}}
<div class="row justify-content-center">
    <div class="col-lg-7" data-aos="fade-up">
        <div class="confirm-card">
            {{-- Ikon Peringatan --}}
            <div class="confirm-icon-wrap">
                <div class="confirm-icon">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <div class="confirm-icon-ring"></div>
            </div>

            {{-- Judul --}}
            <h2 class="confirm-title">
                Yakin ingin <em>menghapus</em> siswa ini?
            </h2>
            <p class="confirm-sub">
                Data yang sudah dihapus <strong>tidak dapat dikembalikan</strong>.
                Pastikan Anda memilih siswa yang benar.
            </p>

            {{-- Kartu Siswa --}}
            <div class="siswa-preview">
                <div class="siswa-avatar">
                    @if($siswa->foto)
                        <img src="{{ asset($siswa->foto) }}" alt="{{ $siswa->nama }}">
                    @else
                        {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                    @endif
                </div>
                <div class="siswa-info">
                    <h5 class="siswa-name">{{ $siswa->nama }}</h5>
                    <p class="siswa-nis">
                        <i class="fas fa-id-card"></i> {{ $siswa->nis ?? '-' }}
                    </p>
                    <div class="siswa-meta">
                        <span class="siswa-meta-item">
                            <i class="fas fa-school"></i>
                            {{ $siswa->kelas ?? '-' }}
                        </span>
                        <span class="siswa-meta-item">
                            <i class="fas fa-graduation-cap"></i>
                            {{ $siswa->jurusan ?? '-' }}
                        </span>
                        <span class="siswa-meta-item meta-status-{{ $siswa->status }}">
                            <i class="fas fa-circle"></i>
                            {{ ucfirst($siswa->status) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Peringatan --}}
            <div class="confirm-warning">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>Perhatian:</strong>
                    Semua data peminjaman terkait siswa ini akan tetap tersimpan sebagai riwayat.
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="confirm-actions">
                <a href="{{ route('siswa.index') }}" class="confirm-btn confirm-btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>

                <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="confirm-btn confirm-btn-delete">
                        <i class="fas fa-trash-alt"></i> Ya, Hapus
                    </button>
                </form>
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
    /* ============================================
       HEADER
    ============================================ */
    .dh {
        background: #fff !important;
        padding: 28px 32px !important;
        border-radius: 18px !important;
        box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06) !important;
        margin-bottom: 24px !important;
        border: 1px solid #f0dde3 !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 16px !important;
    }

    .dh-left { flex: 1; min-width: 200px; }

    .dh-tag {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        color: #dc2626 !important;
        font-family: 'Fraunces', Georgia, serif !important;
        font-style: italic !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 2.5px !important;
        margin-bottom: 8px !important;
    }

    .dh-tag i { font-style: normal !important; font-size: 14px !important; }

    .dh-title {
        font-family: 'Fraunces', Georgia, serif !important;
        font-weight: 700 !important;
        font-size: 1.9rem !important;
        color: #1e2a3a !important;
        margin: 0 0 6px 0 !important;
        letter-spacing: -0.8px !important;
        line-height: 1.15 !important;
    }

    .dh-title em {
        color: #dc2626 !important;
        font-style: italic !important;
        font-weight: 500 !important;
    }

    .dh-sub {
        color: #3a4a5e !important;
        font-size: 0.92rem !important;
        margin: 0 !important;
    }

    .dh-btn-back {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        background: #fff !important;
        color: #3a4a5e !important;
        border: 1.5px solid #f0dde3 !important;
        padding: 12px 22px !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        text-decoration: none !important;
        transition: all 0.25s !important;
        font-size: 0.88rem !important;
    }

    .dh-btn-back:hover {
        border-color: #4a7ba8 !important;
        color: #4a7ba8 !important;
        background: #fbe4eb !important;
        transform: translateY(-2px) !important;
    }

    /* ============================================
       CONFIRM CARD
    ============================================ */
    .confirm-card {
        background: #fff !important;
        border-radius: 24px !important;
        border: 1px solid #f0dde3 !important;
        box-shadow: 0 20px 60px -15px rgba(74, 123, 168, 0.15) !important;
        padding: 40px 32px !important;
        text-align: center !important;
        position: relative !important;
        overflow: hidden !important;
    }

    /* ============================================
       ICON
    ============================================ */
    .confirm-icon-wrap {
        position: relative !important;
        width: 90px !important;
        height: 90px !important;
        margin: 0 auto 24px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .confirm-icon {
        width: 76px !important;
        height: 76px !important;
        border-radius: 50% !important;
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%) !important;
        color: #fff !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 30px !important;
        box-shadow: 0 12px 30px rgba(220, 38, 38, 0.35) !important;
        position: relative !important;
        z-index: 2 !important;
    }

    .confirm-icon-ring {
        position: absolute !important;
        inset: 0 !important;
        border-radius: 50% !important;
        background: #fee2e2 !important;
        animation: pulseRing 2s ease-out infinite !important;
    }

    @keyframes pulseRing {
        0% { transform: scale(0.9); opacity: 0.8; }
        100% { transform: scale(1.5); opacity: 0; }
    }

    /* ============================================
       TEXT
    ============================================ */
    .confirm-title {
        font-family: 'Fraunces', Georgia, serif !important;
        font-weight: 700 !important;
        font-size: 1.5rem !important;
        color: #1e2a3a !important;
        margin: 0 0 10px 0 !important;
        letter-spacing: -0.5px !important;
    }

    .confirm-title em {
        color: #dc2626 !important;
        font-style: italic !important;
        font-weight: 500 !important;
    }

    .confirm-sub {
        color: #7a8899 !important;
        font-size: 0.92rem !important;
        margin: 0 0 28px 0 !important;
        line-height: 1.6 !important;
        max-width: 420px !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }

    .confirm-sub strong {
        color: #dc2626 !important;
        font-weight: 700 !important;
    }

    /* ============================================
       SISWA PREVIEW
    ============================================ */
    .siswa-preview {
        display: flex !important;
        align-items: center !important;
        gap: 16px !important;
        background: #fdf5f7 !important;
        border: 1px solid #f0dde3 !important;
        border-radius: 16px !important;
        padding: 18px !important;
        margin-bottom: 24px !important;
        text-align: left !important;
    }

    .siswa-avatar {
        width: 68px !important;
        height: 68px !important;
        border-radius: 50% !important;
        background: linear-gradient(135deg, #c97a92 0%, #f4a8c0 100%) !important;
        color: #fff !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-family: 'Fraunces', Georgia, serif !important;
        font-weight: 700 !important;
        font-size: 26px !important;
        border: 3px solid #fff !important;
        box-shadow: 0 6px 18px rgba(201, 122, 146, 0.3) !important;
        flex-shrink: 0 !important;
        overflow: hidden !important;
    }

    .siswa-avatar img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
    }

    .siswa-info { flex: 1 !important; min-width: 0 !important; }

    .siswa-name {
        font-family: 'Fraunces', Georgia, serif !important;
        font-weight: 700 !important;
        color: #1e2a3a !important;
        font-size: 1.15rem !important;
        margin: 0 0 4px 0 !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }

    .siswa-nis {
        color: #7a8899 !important;
        font-size: 0.8rem !important;
        font-style: italic !important;
        font-weight: 500 !important;
        margin: 0 0 10px 0 !important;
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
    }

    .siswa-nis i { color: #4a7ba8 !important; }

    .siswa-meta {
        display: flex !important;
        gap: 6px !important;
        flex-wrap: wrap !important;
    }

    .siswa-meta-item {
        background: #fff !important;
        color: #3a4a5e !important;
        padding: 4px 10px !important;
        border-radius: 50px !important;
        font-size: 0.72rem !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        border: 1px solid #f0dde3 !important;
    }

    .siswa-meta-item i { color: #4a7ba8 !important; font-size: 10px !important; }

    .meta-status-aktif {
        background: #d4edda !important;
        color: #155724 !important;
        border-color: #b7e4c7 !important;
    }
    .meta-status-aktif i { color: #155724 !important; }

    .meta-status-nonaktif {
        background: #f8d7da !important;
        color: #721c24 !important;
        border-color: #f5c6cb !important;
    }
    .meta-status-nonaktif i { color: #721c24 !important; }

    /* ============================================
       WARNING BOX
    ============================================ */
    .confirm-warning {
        display: flex !important;
        align-items: flex-start !important;
        gap: 12px !important;
        background: #fef3c7 !important;
        border: 1px solid #fde68a !important;
        border-radius: 14px !important;
        padding: 14px 18px !important;
        margin-bottom: 28px !important;
        text-align: left !important;
        color: #78350f !important;
        font-size: 0.85rem !important;
        line-height: 1.55 !important;
    }

    .confirm-warning i {
        color: #f59e0b !important;
        font-size: 18px !important;
        flex-shrink: 0 !important;
        margin-top: 2px !important;
    }

    .confirm-warning strong {
        font-weight: 800 !important;
    }

    /* ============================================
       ACTIONS
    ============================================ */
    .confirm-actions {
        display: flex !important;
        gap: 12px !important;
        justify-content: center !important;
        flex-wrap: wrap !important;
    }

    .confirm-btn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        padding: 14px 32px !important;
        border-radius: 12px !important;
        font-weight: 700 !important;
        font-size: 0.95rem !important;
        text-decoration: none !important;
        border: none !important;
        cursor: pointer !important;
        transition: all 0.25s !important;
        font-family: 'Inter', sans-serif !important;
    }

    .confirm-btn-cancel {
        background: #fdf5f7 !important;
        color: #3a4a5e !important;
        border: 1.5px solid #f0dde3 !important;
    }

    .confirm-btn-cancel:hover {
        background: #fbe4eb !important;
        color: #4a7ba8 !important;
        border-color: #4a7ba8 !important;
        transform: translateY(-2px) !important;
    }

    .confirm-btn-delete {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%) !important;
        color: #fff !important;
        box-shadow: 0 8px 22px rgba(220, 38, 38, 0.35) !important;
    }

    .confirm-btn-delete:hover {
        transform: translateY(-3px) !important;
        box-shadow: 0 12px 30px rgba(220, 38, 38, 0.5) !important;
        color: #fff !important;
    }

    /* ============================================
       RESPONSIVE
    ============================================ */
    @media (max-width: 768px) {
        .dh { padding: 20px !important; }
        .dh-title { font-size: 1.4rem !important; }
        .confirm-card { padding: 28px 20px !important; }
        .confirm-title { font-size: 1.25rem !important; }
        .siswa-preview { flex-direction: column !important; text-align: center !important; }
        .siswa-meta { justify-content: center !important; }
        .confirm-actions { flex-direction: column !important; }
        .confirm-btn { width: 100% !important; justify-content: center !important; }
    }
</style>
@endpush