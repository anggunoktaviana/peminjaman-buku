@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('content')

{{-- ============================================================
     HEADER
============================================================ --}}
<div class="sh" data-aos="fade-down">
    <div class="sh-left">
        <span class="sh-tag">
            <i class="fas fa-user-edit"></i> Manajemen Siswa
        </span>
        <h1 class="sh-title">
            Edit <em>Data Siswa</em>
        </h1>
        <p class="sh-sub">
            Perbarui data siswa dengan benar
        </p>
    </div>
    <div class="sh-right">
        <a href="{{ route('siswa.index') }}" class="sh-btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- ============================================================
     FORM CARD
============================================================ --}}
<div class="sc-card-main" data-aos="fade-up">
    <div class="sc-card-head">
        <div class="sc-card-head-left">
            <i class="fas fa-user-circle"></i>
            <span>Formulir Edit Siswa</span>
        </div>
        <span class="sc-req-note">
            <i class="fas fa-asterisk"></i> Wajib diisi
        </span>
    </div>

    <div class="sc-card-body">
        <form action="{{ route('siswa.update', $siswa) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- ============================================
                 SECTION 1: IDENTITAS
            ============================================ --}}
            <div class="sc-section">
                <div class="sc-section-head">
                    <div class="sc-section-num">1</div>
                    <div>
                        <h6>Identitas Siswa</h6>
                        <p>Data pribadi siswa</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nis" class="sc-label">
                            NIS <span class="sc-req">*</span>
                        </label>
                        <div class="sc-input-wrap">
                            <i class="fas fa-id-badge sc-input-icon"></i>
                            <input type="text"
                                   class="sc-input @error('nis') is-invalid @enderror"
                                   id="nis" name="nis"
                                   value="{{ old('nis', $siswa->nis) }}"
                                   placeholder="Masukkan NIS" required>
                        </div>
                        @error('nis')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="nama" class="sc-label">
                            Nama Lengkap <span class="sc-req">*</span>
                        </label>
                        <div class="sc-input-wrap">
                            <i class="fas fa-user sc-input-icon"></i>
                            <input type="text"
                                   class="sc-input @error('nama') is-invalid @enderror"
                                   id="nama" name="nama"
                                   value="{{ old('nama', $siswa->nama) }}"
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        @error('nama')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="kelas" class="sc-label">
                            Kelas <span class="sc-req">*</span>
                        </label>
                        <div class="sc-input-wrap">
                            <i class="fas fa-graduation-cap sc-input-icon"></i>
                            <input type="text"
                                   class="sc-input @error('kelas') is-invalid @enderror"
                                   id="kelas" name="kelas"
                                   value="{{ old('kelas', $siswa->kelas) }}"
                                   placeholder="Contoh: XII IPA 1" required>
                        </div>
                        @error('kelas')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jurusan" class="sc-label">Jurusan</label>
                        <div class="sc-input-wrap">
                            <i class="fas fa-bookmark sc-input-icon"></i>
                            <input type="text"
                                   class="sc-input @error('jurusan') is-invalid @enderror"
                                   id="jurusan" name="jurusan"
                                   value="{{ old('jurusan', $siswa->jurusan) }}"
                                   placeholder="Contoh: IPA / IPS">
                        </div>
                        @error('jurusan')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jenis_kelamin" class="sc-label">
                            Jenis Kelamin <span class="sc-req">*</span>
                        </label>
                        <div class="sc-input-wrap">
                            <i class="fas fa-venus-mars sc-input-icon"></i>
                            <select class="sc-input sc-select @error('jenis_kelamin') is-invalid @enderror"
                                    id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        @error('jenis_kelamin')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="sc-label">Tanggal Lahir</label>
                        <div class="sc-input-wrap">
                            <i class="fas fa-calendar sc-input-icon"></i>
                            <input type="date"
                                   class="sc-input @error('tanggal_lahir') is-invalid @enderror"
                                   id="tanggal_lahir" name="tanggal_lahir"
                                   value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}">
                        </div>
                        @error('tanggal_lahir')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ============================================
                 SECTION 2: KONTAK
            ============================================ --}}
            <div class="sc-section">
                <div class="sc-section-head">
                    <div class="sc-section-num">2</div>
                    <div>
                        <h6>Kontak & Alamat</h6>
                        <p>Informasi kontak siswa</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="email" class="sc-label">Email</label>
                        <div class="sc-input-wrap">
                            <i class="fas fa-envelope sc-input-icon"></i>
                            <input type="email"
                                   class="sc-input @error('email') is-invalid @enderror"
                                   id="email" name="email"
                                   value="{{ old('email', $siswa->email) }}"
                                   placeholder="email@example.com">
                        </div>
                        @error('email')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="no_telepon" class="sc-label">No. Telepon</label>
                        <div class="sc-input-wrap">
                            <i class="fas fa-phone sc-input-icon"></i>
                            <input type="text"
                                   class="sc-input @error('no_telepon') is-invalid @enderror"
                                   id="no_telepon" name="no_telepon"
                                   value="{{ old('no_telepon', $siswa->no_telepon) }}"
                                   placeholder="0812-3456-7890">
                        </div>
                        @error('no_telepon')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="alamat" class="sc-label">Alamat</label>
                        <div class="sc-input-wrap sc-textarea-wrap">
                            <i class="fas fa-map-marker-alt sc-input-icon"></i>
                            <textarea class="sc-input sc-textarea @error('alamat') is-invalid @enderror"
                                      id="alamat" name="alamat"
                                      rows="3"
                                      placeholder="Masukkan alamat lengkap">{{ old('alamat', $siswa->alamat) }}</textarea>
                        </div>
                        @error('alamat')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ============================================
                 SECTION 3: FOTO & STATUS
            ============================================ --}}
            <div class="sc-section">
                <div class="sc-section-head">
                    <div class="sc-section-num">3</div>
                    <div>
                        <h6>Foto & Status</h6>
                        <p>Upload foto dan atur status siswa</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="foto" class="sc-label">Foto Siswa</label>

                        @if($siswa->foto)
                            <div class="sc-current-photo">
                                <img src="{{ asset($siswa->foto) }}" alt="{{ $siswa->nama }}">
                                <div class="sc-current-photo-info">
                                    <div class="sc-current-photo-title">Foto saat ini</div>
                                    <div class="sc-current-photo-sub">Klik area di bawah untuk ganti</div>
                                </div>
                            </div>
                        @endif

                        <div class="sc-upload" onclick="document.getElementById('foto').click()">
                            <input type="file"
                                   id="foto" name="foto"
                                   accept="image/*"
                                   style="display: none;"
                                   onchange="previewFoto(this)">
                            <div class="sc-upload-content" id="scUploadContent">
                                <div class="sc-upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="sc-upload-text">
                                    <strong>Klik untuk upload foto baru</strong>
                                    <span>JPG, PNG (Max 2MB)</span>
                                </div>
                            </div>
                            <div class="sc-upload-preview" id="scUploadPreview" style="display: none;">
                                <img id="scPreviewImage" src="#" alt="Preview">
                                <button type="button" class="sc-remove-preview" onclick="removePreview(event)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        @error('foto')
                            <div class="sc-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="sc-label">
                            Status Siswa <span class="sc-req">*</span>
                        </label>
                        <div class="sc-status-options">
                            <label class="sc-status-option">
                                <input type="radio" name="status" value="aktif"
                                       {{ old('status', $siswa->status) == 'aktif' ? 'checked' : '' }}>
                                <div class="sc-status-content">
                                    <div class="sc-status-icon status-icon-aktif">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>
                                        <div class="sc-status-title">Aktif</div>
                                        <div class="sc-status-desc">Siswa dapat meminjam buku</div>
                                    </div>
                                </div>
                            </label>

                            <label class="sc-status-option">
                                <input type="radio" name="status" value="nonaktif"
                                       {{ old('status', $siswa->status) == 'nonaktif' ? 'checked' : '' }}>
                                <div class="sc-status-content">
                                    <div class="sc-status-icon status-icon-nonaktif">
                                        <i class="fas fa-times"></i>
                                    </div>
                                    <div>
                                        <div class="sc-status-title">Nonaktif</div>
                                        <div class="sc-status-desc">Siswa tidak dapat meminjam</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ============================================
                 ACTIONS
            ============================================ --}}
            <div class="sc-actions">
                <a href="{{ route('siswa.index') }}" class="sc-btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="sc-btn-submit">
                    <i class="fas fa-save"></i> Update Siswa
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

{{-- ============================================================
     STYLES — TEMA BIRU + PINK (SAMA SEPERTI DATA SISWA)
============================================================ --}}
@push('styles')
<style>
    /* ============================================
       HEADER
    ============================================ */
    .sh {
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

    .sh-left { flex: 1; min-width: 200px; }

    .sh-tag {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        color: #c97a92 !important;
        font-family: 'Fraunces', Georgia, serif !important;
        font-style: italic !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        text-transform: uppercase !important;
        letter-spacing: 2.5px !important;
        margin-bottom: 8px !important;
    }

    .sh-tag i { font-style: normal !important; font-size: 14px !important; }

    .sh-title {
        font-family: 'Fraunces', Georgia, serif !important;
        font-weight: 700 !important;
        font-size: 1.9rem !important;
        color: #1e2a3a !important;
        margin: 0 0 6px 0 !important;
        letter-spacing: -0.8px !important;
        line-height: 1.15 !important;
    }

    .sh-title em {
        color: #c97a92 !important;
        font-style: italic !important;
        font-weight: 500 !important;
    }

    .sh-sub {
        color: #3a4a5e !important;
        font-size: 0.92rem !important;
        margin: 0 !important;
    }

    .sh-btn-back {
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

    .sh-btn-back:hover {
        border-color: #4a7ba8 !important;
        color: #4a7ba8 !important;
        background: #fbe4eb !important;
        transform: translateY(-2px) !important;
    }

    /* ============================================
       FORM CARD
    ============================================ */
    .sc-card-main {
        background: #fff !important;
        border-radius: 18px !important;
        border: 1px solid #f0dde3 !important;
        box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06) !important;
        overflow: hidden !important;
    }

    .sc-card-head {
        padding: 18px 28px !important;
        border-bottom: 1px solid #f0dde3 !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        background: #fdf5f7 !important;
    }

    .sc-card-head-left {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        font-family: 'Fraunces', Georgia, serif !important;
        font-weight: 600 !important;
        color: #1e2a3a !important;
        font-size: 1rem !important;
    }

    .sc-card-head-left i {
        color: #4a7ba8 !important;
        font-size: 18px !important;
    }

    .sc-req-note {
        font-size: 11px !important;
        color: #c97a92 !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        background: #fbe4eb !important;
        padding: 5px 12px !important;
        border-radius: 20px !important;
    }

    .sc-req-note i {
        color: #c97a92 !important;
        font-size: 8px !important;
        margin-right: 4px !important;
    }

    .sc-card-body { padding: 28px !important; }

    /* ============================================
       SECTION
    ============================================ */
    .sc-section {
        padding: 24px !important;
        background: #fdf5f7 !important;
        border-radius: 18px !important;
        margin-bottom: 20px !important;
        border: 1px solid #f0dde3 !important;
    }

    .sc-section:last-of-type { margin-bottom: 0 !important; }

    .sc-section-head {
        display: flex !important;
        align-items: center !important;
        gap: 14px !important;
        margin-bottom: 20px !important;
    }

    .sc-section-num {
        width: 40px !important;
        height: 40px !important;
        background: linear-gradient(135deg, #4a7ba8 0%, #3a6291 100%) !important;
        color: #fff !important;
        border-radius: 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-family: 'Fraunces', Georgia, serif !important;
        font-weight: 700 !important;
        font-size: 16px !important;
        flex-shrink: 0 !important;
        box-shadow: 0 6px 16px rgba(74, 123, 168, 0.3) !important;
    }

    .sc-section-head h6 {
        font-family: 'Fraunces', Georgia, serif !important;
        font-weight: 600 !important;
        color: #1e2a3a !important;
        margin: 0 !important;
        font-size: 1rem !important;
    }

    .sc-section-head p {
        color: #7a8899 !important;
        margin: 2px 0 0 !important;
        font-size: 0.8rem !important;
    }

    /* ============================================
       FORM FIELDS
    ============================================ */
    .sc-label {
        font-weight: 700 !important;
        color: #1e2a3a !important;
        margin-bottom: 8px !important;
        font-size: 0.78rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        display: block !important;
        font-family: 'Inter', sans-serif !important;
    }

    .sc-req {
        color: #c97a92 !important;
        font-weight: 900 !important;
    }

    .sc-input-wrap {
        position: relative !important;
        display: flex !important;
        align-items: center !important;
    }

    .sc-input-wrap .sc-input-icon {
        position: absolute !important;
        left: 16px !important;
        color: #7a8899 !important;
        font-size: 14px !important;
        z-index: 2 !important;
        pointer-events: none !important;
    }

    .sc-textarea-wrap .sc-input-icon {
        top: 16px !important;
    }

    .sc-input {
        width: 100% !important;
        border-radius: 12px !important;
        border: 1.5px solid #f0dde3 !important;
        padding: 12px 16px 12px 42px !important;
        transition: all 0.25s !important;
        background: #fff !important;
        font-size: 0.9rem !important;
        color: #1e2a3a !important;
        font-weight: 500 !important;
        font-family: 'Inter', sans-serif !important;
    }

    .sc-input:focus {
        outline: none !important;
        border-color: #4a7ba8 !important;
        box-shadow: 0 0 0 4px rgba(74, 123, 168, 0.1) !important;
    }

    .sc-input::placeholder {
        color: #aab5c2 !important;
        font-weight: 400 !important;
    }

    .sc-input.is-invalid {
        border-color: #ef4444 !important;
        background: #fef2f2 !important;
    }

    .sc-textarea {
        padding-left: 42px !important;
        resize: vertical !important;
        min-height: 80px !important;
    }

    .sc-select {
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%237a8899' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: right 16px center !important;
        background-size: 14px !important;
        padding-right: 40px !important;
        cursor: pointer !important;
    }

    .sc-error {
        color: #dc2626 !important;
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        margin-top: 6px !important;
        display: flex !important;
        align-items: center !important;
        gap: 5px !important;
    }

    .sc-error i { font-size: 11px !important; }

    /* ============================================
       CURRENT PHOTO
    ============================================ */
    .sc-current-photo {
        display: flex !important;
        align-items: center !important;
        gap: 14px !important;
        padding: 12px !important;
        background: #fff !important;
        border-radius: 14px !important;
        border: 1px solid #f0dde3 !important;
        margin-bottom: 12px !important;
    }

    .sc-current-photo img {
        width: 60px !important;
        height: 60px !important;
        border-radius: 50% !important;
        object-fit: cover !important;
        border: 3px solid #fbe4eb !important;
    }

    .sc-current-photo-title {
        font-weight: 700 !important;
        color: #1e2a3a !important;
        font-size: 0.88rem !important;
    }

    .sc-current-photo-sub {
        font-size: 0.78rem !important;
        color: #7a8899 !important;
        margin-top: 2px !important;
    }

    /* ============================================
       UPLOAD
    ============================================ */
    .sc-upload {
        border: 2px dashed #e6c8d2 !important;
        border-radius: 14px !important;
        padding: 24px !important;
        text-align: center !important;
        cursor: pointer !important;
        transition: all 0.25s !important;
        background: #fff !important;
        min-height: 160px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        position: relative !important;
        overflow: hidden !important;
    }

    .sc-upload:hover {
        border-color: #4a7ba8 !important;
        background: #fbe4eb !important;
    }

    .sc-upload-icon {
        width: 54px !important;
        height: 54px !important;
        background: linear-gradient(135deg, #4a7ba8 0%, #6b95b8 100%) !important;
        color: #fff !important;
        border-radius: 16px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 22px !important;
        margin: 0 auto 12px !important;
        box-shadow: 0 6px 16px rgba(74, 123, 168, 0.3) !important;
    }

    .sc-upload-text strong {
        display: block !important;
        color: #1e2a3a !important;
        font-weight: 800 !important;
        font-size: 0.88rem !important;
        margin-bottom: 4px !important;
    }

    .sc-upload-text span {
        color: #7a8899 !important;
        font-size: 0.78rem !important;
    }

    .sc-upload-preview {
        width: 100% !important;
        height: 100% !important;
        position: absolute !important;
        inset: 0 !important;
        background: #fdf5f7 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .sc-upload-preview img {
        max-width: 100% !important;
        max-height: 100% !important;
        object-fit: contain !important;
    }

    .sc-remove-preview {
        position: absolute !important;
        top: 8px !important;
        right: 8px !important;
        width: 30px !important;
        height: 30px !important;
        border-radius: 50% !important;
        background: #ef4444 !important;
        color: #fff !important;
        border: none !important;
        cursor: pointer !important;
        font-size: 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4) !important;
        transition: all 0.2s !important;
    }

    .sc-remove-preview:hover { transform: scale(1.1) !important; }

    /* ============================================
       STATUS OPTIONS
    ============================================ */
    .sc-status-options {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
    }

    .sc-status-option {
        cursor: pointer !important;
        display: block !important;
    }

    .sc-status-option input { display: none !important; }

    .sc-status-content {
        display: flex !important;
        align-items: center !important;
        gap: 14px !important;
        padding: 14px 18px !important;
        border: 1.5px solid #f0dde3 !important;
        border-radius: 14px !important;
        background: #fff !important;
        transition: all 0.25s !important;
    }

    .sc-status-option:hover .sc-status-content {
        border-color: #4a7ba8 !important;
    }

    .sc-status-option input:checked + .sc-status-content {
        border-color: #4a7ba8 !important;
        background: linear-gradient(135deg, #fbe4eb, #fdf5f7) !important;
        box-shadow: 0 6px 16px rgba(74, 123, 168, 0.15) !important;
    }

    .sc-status-icon {
        width: 40px !important;
        height: 40px !important;
        border-radius: 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #fff !important;
        font-size: 16px !important;
        flex-shrink: 0 !important;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1) !important;
    }

    .status-icon-aktif {
        background: linear-gradient(135deg, #10b981, #059669) !important;
    }

    .status-icon-nonaktif {
        background: linear-gradient(135deg, #c97a92, #f4a8c0) !important;
    }

    .sc-status-title {
        font-weight: 800 !important;
        color: #1e2a3a !important;
        font-size: 0.9rem !important;
        font-family: 'Fraunces', Georgia, serif !important;
    }

    .sc-status-desc {
        color: #7a8899 !important;
        font-size: 0.78rem !important;
        margin-top: 2px !important;
    }

    /* ============================================
       ACTIONS
    ============================================ */
    .sc-actions {
        display: flex !important;
        gap: 12px !important;
        justify-content: flex-end !important;
        padding-top: 20px !important;
        border-top: 1px solid #f0dde3 !important;
        margin-top: 20px !important;
    }

    .sc-btn-cancel {
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        background: #fdf5f7 !important;
        color: #3a4a5e !important;
        padding: 13px 28px !important;
        border-radius: 12px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
        transition: all 0.25s !important;
        font-size: 0.9rem !important;
        border: 1.5px solid #f0dde3 !important;
        cursor: pointer !important;
    }

    .sc-btn-cancel:hover {
        background: #fbe4eb !important;
        color: #4a7ba8 !important;
        border-color: #4a7ba8 !important;
        transform: translateY(-2px) !important;
    }

    .sc-btn-submit {
        display: inline-flex !important;
        align-items: center !important;
        gap: 10px !important;
        background: #4a7ba8 !important;
        color: #fff !important;
        padding: 13px 30px !important;
        border-radius: 12px !important;
        font-weight: 700 !important;
        border: none !important;
        cursor: pointer !important;
        transition: all 0.25s !important;
        font-size: 0.9rem !important;
        font-family: 'Inter', sans-serif !important;
        box-shadow: 0 8px 22px rgba(74, 123, 168, 0.3) !important;
    }

    .sc-btn-submit:hover {
        background: #3a6291 !important;
        transform: translateY(-3px) !important;
        box-shadow: 0 12px 30px rgba(74, 123, 168, 0.45) !important;
        color: #fff !important;
    }

    /* ============================================
       RESPONSIVE
    ============================================ */
    @media (max-width: 768px) {
        .sh { padding: 20px !important; }
        .sh-title { font-size: 1.4rem !important; }
        .sc-card-body { padding: 16px !important; }
        .sc-section { padding: 18px !important; }
        .sc-actions { flex-direction: column !important; }
        .sc-btn-submit, .sc-btn-cancel { width: 100% !important; justify-content: center !important; }
    }
</style>
@endpush

@push('scripts')
<script>
    function previewFoto(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('scPreviewImage').src = e.target.result;
                document.getElementById('scUploadContent').style.display = 'none';
                document.getElementById('scUploadPreview').style.display = 'flex';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function removePreview(event) {
        event.stopPropagation();
        document.getElementById('foto').value = '';
        document.getElementById('scUploadContent').style.display = 'block';
        document.getElementById('scUploadPreview').style.display = 'none';
    }
</script>
@endpush