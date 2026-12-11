@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
<!-- Header -->
<div class="form-header" data-aos="fade-down">
    <div class="form-header-bg">
        <div class="form-blob form-blob-1"></div>
        <div class="form-blob form-blob-2"></div>
    </div>
    <div class="form-header-content">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="form-header-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div>
                    <span class="form-header-badge">Manajemen Peminjaman</span>
                    <h2 class="form-header-title">Edit Peminjaman</h2>
                    <p class="form-header-subtitle">Perbarui data peminjaman</p>
                </div>
            </div>
            <a href="{{ route('peminjamen.index') }}" class="form-btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<!-- Form -->
<div class="premium-form-card" data-aos="fade-up">
    <div class="premium-form-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-clipboard-list"></i>
            <span>Formulir Peminjaman</span>
        </div>
        <span class="form-required-note">
            <i class="fas fa-asterisk"></i> Wajib diisi
        </span>
    </div>
    
    <div class="premium-form-body">
        <form action="{{ route('peminjamen.update', $peminjaman) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Section 1: Info Peminjaman -->
            <div class="form-section">
                <div class="form-section-title">
                    <div class="section-number">1</div>
                    <div>
                        <h6>Data Peminjaman</h6>
                        <p>Informasi buku dan peminjam</p>
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="book_id" class="form-label-premium">
                            Buku <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-book input-icon"></i>
                            <select class="form-control form-premium @error('book_id') is-invalid @enderror" 
                                    id="book_id" name="book_id" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}" 
                                            {{ old('book_id', $peminjaman->book_id) == $book->id ? 'selected' : '' }}>
                                        {{ $book->judul }} - {{ $book->penulis }} (Stok: {{ $book->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('book_id')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="nama_peminjam" class="form-label-premium">
                            Nama Peminjam <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" 
                                   class="form-control form-premium @error('nama_peminjam') is-invalid @enderror" 
                                   id="nama_peminjam" name="nama_peminjam" 
                                   value="{{ old('nama_peminjam', $peminjaman->nama_peminjam ?? '') }}" 
                                   placeholder="Masukkan nama peminjam" required>
                        </div>
                        @error('nama_peminjam')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="email_peminjam" class="form-label-premium">
                            Email Peminjam <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" 
                                   class="form-control form-premium @error('email_peminjam') is-invalid @enderror" 
                                   id="email_peminjam" name="email_peminjam" 
                                   value="{{ old('email_peminjam', $peminjaman->email_peminjam ?? '') }}" 
                                   placeholder="email@example.com" required>
                        </div>
                        @error('email_peminjam')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="status" class="form-label-premium">
                            Status <span class="required-mark">*</span>
                        </label>
                        @if($peminjaman->approval_status === 'approved')
                            <div class="input-group-premium">
                                <i class="fas fa-info-circle input-icon"></i>
                                <select class="form-control form-premium @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="dipinjam" {{ old('status', $peminjaman->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="dikembalikan" {{ old('status', $peminjaman->status) == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="status" value="{{ $peminjaman->status }}">
                            <div class="form-control form-premium">
                                {{ $peminjaman->approval_status === 'pending' ? 'Menunggu persetujuan' : 'Tidak disetujui' }}
                            </div>
                        @endif
                        @error('status')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Tanggal -->
            <div class="form-section">
                <div class="form-section-title">
                    <div class="section-number">2</div>
                    <div>
                        <h6>Tanggal Peminjaman</h6>
                        <p>Atur tanggal pinjam dan kembali</p>
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="tanggal_pinjam" class="form-label-premium">
                            Tanggal Pinjam <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-calendar-plus input-icon"></i>
                            <input type="date" 
                                   class="form-control form-premium @error('tanggal_pinjam') is-invalid @enderror" 
                                   id="tanggal_pinjam" name="tanggal_pinjam" 
                                   value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam->format('Y-m-d')) }}" required>
                        </div>
                        @error('tanggal_pinjam')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="tanggal_kembali" class="form-label-premium">
                            Tanggal Kembali <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-calendar-check input-icon"></i>
                            <input type="date" 
                                   class="form-control form-premium @error('tanggal_kembali') is-invalid @enderror" 
                                   id="tanggal_kembali" name="tanggal_kembali" 
                                   value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali->format('Y-m-d')) }}" required>
                        </div>
                        @error('tanggal_kembali')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('peminjamen.index') }}" class="btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* ===== HEADER ===== */
.form-header {
    background: linear-gradient(135deg, #0c0c1d 0%, #1a1a3e 50%, #2d1b69 100%);
    border-radius: 24px;
    padding: 32px;
    color: white;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(26, 26, 62, 0.3);
    margin-bottom: 24px;
}
.form-header-bg { position: absolute; inset: 0; overflow: hidden; }
.form-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(60px);
    opacity: 0.4;
}
.form-blob-1 {
    width: 300px; height: 300px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    top: -100px; right: -50px;
    animation: float 8s ease-in-out infinite;
}
.form-blob-2 {
    width: 250px; height: 250px;
    background: linear-gradient(135deg, #ffc107, #ff6b6b);
    bottom: -100px; left: -50px;
    animation: float 10s ease-in-out infinite reverse;
}
@keyframes float {
    0%, 100% { transform: translate(0, 0); }
    50% { transform: translate(20px, -20px); }
}
.form-header-content { position: relative; z-index: 2; }
.form-header-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #ffc107, #ff6b6b);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    color: #1a1a3e;
    box-shadow: 0 10px 25px rgba(255, 193, 7, 0.4);
    flex-shrink: 0;
}
.form-header-badge {
    display: inline-block;
    background: rgba(255, 193, 7, 0.15);
    border: 1px solid rgba(255, 193, 7, 0.3);
    color: #ffc107;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
}
.form-header-title {
    font-size: 1.6rem;
    font-weight: 900;
    margin: 0 0 4px;
    letter-spacing: -0.5px;
}
.form-header-subtitle {
    opacity: 0.85;
    margin: 0;
    font-size: 0.9rem;
}
.form-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.2);
    color: white;
    padding: 12px 22px;
    border-radius: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s;
    font-size: 0.9rem;
}
.form-btn-back:hover {
    background: white;
    color: #1a1a3e;
    transform: translateX(-3px);
}

/* ===== FORM CARD ===== */
.premium-form-card {
    background: white;
    border-radius: 24px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.04);
    border: 1px solid #f0f4f8;
    overflow: hidden;
}
.premium-form-header {
    padding: 20px 28px;
    border-bottom: 2px solid #f0f4f8;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 800;
    color: #1a1a3e;
    font-size: 1rem;
}
.premium-form-header i {
    color: #ffc107;
    font-size: 1.2rem;
    margin-right: 8px;
}
.form-required-note {
    font-size: 12px;
    color: #6c757d;
    font-weight: 600;
}
.form-required-note i {
    color: #dc3545;
    font-size: 8px;
    margin-right: 4px;
}
.premium-form-body {
    padding: 32px;
}

/* ===== FORM SECTION ===== */
.form-section {
    padding: 24px;
    background: #f8f9fb;
    border-radius: 18px;
    margin-bottom: 24px;
    border: 1px solid #f0f4f8;
}
.form-section-title {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 20px;
}
.section-number {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #ffc107, #ff6b6b);
    color: #1a1a3e;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    font-size: 16px;
    flex-shrink: 0;
    box-shadow: 0 6px 15px rgba(255, 193, 7, 0.3);
}
.form-section-title h6 {
    font-weight: 800;
    color: #1a1a3e;
    margin: 0;
    font-size: 1rem;
}
.form-section-title p {
    color: #6c757d;
    margin: 2px 0 0;
    font-size: 0.8rem;
}

/* ===== INPUT ===== */
.form-label-premium {
    font-weight: 700;
    color: #1a1a3e;
    margin-bottom: 8px;
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: block;
}
.required-mark {
    color: #dc3545;
    font-weight: 900;
}
.input-group-premium {
    position: relative;
    display: flex;
    align-items: center;
}
.input-group-premium .input-icon {
    position: absolute;
    left: 16px;
    color: #adb5bd;
    font-size: 14px;
    z-index: 2;
    pointer-events: none;
}
.form-premium {
    width: 100%;
    border-radius: 12px;
    border: 2px solid #e9ecef;
    padding: 12px 16px 12px 42px;
    transition: all 0.3s;
    background: white;
    font-size: 0.9rem;
    color: #1a1a3e;
    font-weight: 500;
}
.form-premium:focus {
    outline: none;
    border-color: #ffc107;
    box-shadow: 0 0 0 4px rgba(255, 193, 7, 0.1);
    background: white;
}
.form-premium::placeholder {
    color: #adb5bd;
    font-weight: 400;
}
.form-premium.is-invalid {
    border-color: #dc3545;
}
select.form-premium {
    appearance: none;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236c757d' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-size: 14px;
    padding-right: 40px;
}
.error-message {
    color: #dc3545;
    font-size: 12px;
    margin-top: 6px;
    font-weight: 600;
}
.error-message i {
    margin-right: 4px;
}

/* ===== ACTIONS ===== */
.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 20px;
    border-top: 2px solid #f0f4f8;
    margin-top: 8px;
}
.btn-cancel {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 26px;
    border-radius: 12px;
    font-weight: 700;
    text-decoration: none;
    background: #f0f4f8;
    color: #495057;
    transition: all 0.3s;
    border: none;
    font-size: 0.9rem;
}
.btn-cancel:hover {
    background: #e9ecef;
    color: #495057;
    transform: translateY(-2px);
}
.btn-submit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 30px;
    border-radius: 12px;
    font-weight: 800;
    text-decoration: none;
    background: linear-gradient(135deg, #ffc107, #ff6b6b);
    color: #1a1a3e;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.9rem;
    box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
}
.btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(255, 193, 7, 0.5);
}

/* Responsive */
@media (max-width: 768px) {
    .form-header { padding: 20px; border-radius: 20px; }
    .form-header-title { font-size: 1.2rem; }
    .form-header-icon { width: 50px; height: 50px; font-size: 22px; }
    .premium-form-body { padding: 16px; }
    .form-section { padding: 16px; }
    .form-actions { flex-direction: column; }
    .btn-submit, .btn-cancel { width: 100%; justify-content: center; }
}
</style>
@endsection