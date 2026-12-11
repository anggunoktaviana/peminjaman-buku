@extends('layouts.app')

@section('title', 'Tambah Siswa')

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
                    <i class="fas fa-user-plus"></i>
                </div>
                <div>
                    <span class="form-header-badge">Manajemen Siswa</span>
                    <h2 class="form-header-title">Tambah Siswa Baru</h2>
                    <p class="form-header-subtitle">Lengkapi data siswa dengan benar</p>
                </div>
            </div>
            <a href="{{ route('siswa.index') }}" class="form-btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>

<!-- Form -->
<div class="premium-form-card" data-aos="fade-up">
    <div class="premium-form-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-user-circle"></i>
            <span>Formulir Siswa</span>
        </div>
        <span class="form-required-note">
            <i class="fas fa-asterisk"></i> Wajib diisi
        </span>
    </div>
    
    <div class="premium-form-body">
        <form action="{{ route('siswa.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <!-- Section 1: Identitas -->
            <div class="form-section">
                <div class="form-section-title">
                    <div class="section-number">1</div>
                    <div>
                        <h6>Identitas Siswa</h6>
                        <p>Data pribadi siswa</p>
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nis" class="form-label-premium">
                            NIS <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-id-badge input-icon"></i>
                            <input type="text" 
                                   class="form-control form-premium @error('nis') is-invalid @enderror" 
                                   id="nis" name="nis" 
                                   value="{{ old('nis') }}" 
                                   placeholder="Masukkan NIS" required>
                        </div>
                        @error('nis')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="nama" class="form-label-premium">
                            Nama Lengkap <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" 
                                   class="form-control form-premium @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" 
                                   value="{{ old('nama') }}" 
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        @error('nama')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="kelas" class="form-label-premium">
                            Kelas <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-graduation-cap input-icon"></i>
                            <input type="text" 
                                   class="form-control form-premium @error('kelas') is-invalid @enderror" 
                                   id="kelas" name="kelas" 
                                   value="{{ old('kelas') }}" 
                                   placeholder="Contoh: XII IPA 1" required>
                        </div>
                        @error('kelas')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="jurusan" class="form-label-premium">
                            Jurusan
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-bookmark input-icon"></i>
                            <input type="text" 
                                   class="form-control form-premium @error('jurusan') is-invalid @enderror" 
                                   id="jurusan" name="jurusan" 
                                   value="{{ old('jurusan') }}" 
                                   placeholder="Contoh: IPA / IPS">
                        </div>
                        @error('jurusan')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="jenis_kelamin" class="form-label-premium">
                            Jenis Kelamin <span class="required-mark">*</span>
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-venus-mars input-icon"></i>
                            <select class="form-control form-premium @error('jenis_kelamin') is-invalid @enderror" 
                                    id="jenis_kelamin" name="jenis_kelamin" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        @error('jenis_kelamin')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="form-label-premium">
                            Tanggal Lahir
                        </label>
                        <div class="input-group-premium">
                            <i class="fas fa-calendar input-icon"></i>
                            <input type="date" 
                                   class="form-control form-premium @error('tanggal_lahir') is-invalid @enderror" 
                                   id="tanggal_lahir" name="tanggal_lahir" 
                                   value="{{ old('tanggal_lahir') }}">
                        </div>
                        @error('tanggal_lahir')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 2: Kontak -->
            <div class="form-section">
                <div class="form-section-title">
                    <div class="section-number">2</div>
                    <div>
                        <h6>Kontak & Alamat</h6>
                        <p>Informasi kontak siswa</p>
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label-premium">Email</label>
                        <div class="input-group-premium">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" 
                                   class="form-control form-premium @error('email') is-invalid @enderror" 
                                   id="email" name="email" 
                                   value="{{ old('email') }}" 
                                   placeholder="email@example.com">
                        </div>
                        @error('email')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="no_telepon" class="form-label-premium">No. Telepon</label>
                        <div class="input-group-premium">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="text" 
                                   class="form-control form-premium @error('no_telepon') is-invalid @enderror" 
                                   id="no_telepon" name="no_telepon" 
                                   value="{{ old('no_telepon') }}" 
                                   placeholder="0812-3456-7890">
                        </div>
                        @error('no_telepon')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-12">
                        <label for="alamat" class="form-label-premium">Alamat</label>
                        <div class="input-group-premium textarea-group">
                            <i class="fas fa-map-marker-alt input-icon"></i>
                            <textarea class="form-control form-premium @error('alamat') is-invalid @enderror" 
                                      id="alamat" name="alamat" 
                                      rows="3" 
                                      placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                        </div>
                        @error('alamat')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section 3: Upload & Status -->
            <div class="form-section">
                <div class="form-section-title">
                    <div class="section-number">3</div>
                    <div>
                        <h6>Foto & Status</h6>
                        <p>Upload foto dan atur status siswa</p>
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="foto" class="form-label-premium">Foto Siswa</label>
                        <div class="upload-area" onclick="document.getElementById('foto').click()">
                            <input type="file" 
                                   id="foto" name="foto" 
                                   accept="image/*" 
                                   style="display: none;"
                                   onchange="previewFoto(this)">
                            <div class="upload-content" id="uploadContent">
                                <div class="upload-icon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </div>
                                <div class="upload-text">
                                    <strong>Klik untuk upload</strong>
                                    <span>JPG, PNG (Max 2MB)</span>
                                </div>
                            </div>
                            <div class="upload-preview" id="uploadPreview" style="display: none;">
                                <img id="previewImage" src="#" alt="Preview">
                                <button type="button" class="remove-preview" onclick="removePreview(event)">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        @error('foto')
                            <div class="error-message"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="status" class="form-label-premium">
                            Status Siswa <span class="required-mark">*</span>
                        </label>
                        <div class="status-options">
                            <label class="status-option {{ old('status', 'aktif') == 'aktif' ? 'checked' : '' }}">
                                <input type="radio" name="status" value="aktif" 
                                       {{ old('status', 'aktif') == 'aktif' ? 'checked' : '' }}>
                                <div class="status-option-content">
                                    <div class="status-option-icon" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div>
                                        <div class="status-option-title">Aktif</div>
                                        <div class="status-option-desc">Siswa dapat meminjam buku</div>
                                    </div>
                                </div>
                            </label>
                            
                            <label class="status-option {{ old('status') == 'nonaktif' ? 'checked' : '' }}">
                                <input type="radio" name="status" value="nonaktif"
                                       {{ old('status') == 'nonaktif' ? 'checked' : '' }}>
                                <div class="status-option-content">
                                    <div class="status-option-icon" style="background: linear-gradient(135deg, #fa709a, #fee140);">
                                        <i class="fas fa-times"></i>
                                    </div>
                                    <div>
                                        <div class="status-option-title">Nonaktif</div>
                                        <div class="status-option-desc">Siswa tidak dapat meminjam</div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="form-actions">
                <a href="{{ route('siswa.index') }}" class="btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Simpan Siswa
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
    background: linear-gradient(135deg, #43e97b, #38f9d7);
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
    background: linear-gradient(135deg, #43e97b, #38f9d7);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    color: #0c0c1d;
    box-shadow: 0 10px 25px rgba(67, 233, 123, 0.4);
    flex-shrink: 0;
}
.form-header-badge {
    display: inline-block;
    background: rgba(67, 233, 123, 0.15);
    border: 1px solid rgba(67, 233, 123, 0.3);
    color: #7bf5af;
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
    color: #667eea;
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
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    font-size: 16px;
    flex-shrink: 0;
    box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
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
.textarea-group .input-icon {
    top: 16px;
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
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    background: white;
}
.form-premium::placeholder {
    color: #adb5bd;
    font-weight: 400;
}
.form-premium.is-invalid {
    border-color: #dc3545;
}
textarea.form-premium {
    padding-left: 42px;
    resize: vertical;
    min-height: 80px;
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

/* ===== UPLOAD ===== */
.upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 16px;
    padding: 24px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    background: #fafbfc;
    position: relative;
    overflow: hidden;
    min-height: 180px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.upload-area:hover {
    border-color: #667eea;
    background: #f0f4ff;
}
.upload-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin: 0 auto 12px;
    box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
}
.upload-text strong {
    display: block;
    color: #1a1a3e;
    font-weight: 800;
    font-size: 0.95rem;
    margin-bottom: 4px;
}
.upload-text span {
    color: #6c757d;
    font-size: 0.8rem;
}
.upload-preview {
    width: 100%;
    height: 100%;
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f0f4ff;
}
.upload-preview img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    border-radius: 12px;
}
.remove-preview {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #dc3545;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
    transition: all 0.3s;
}
.remove-preview:hover {
    transform: scale(1.1);
}

/* ===== STATUS OPTIONS ===== */
.status-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.status-option {
    cursor: pointer;
    display: block;
}
.status-option input {
    display: none;
}
.status-option-content {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 18px;
    border: 2px solid #e9ecef;
    border-radius: 14px;
    background: white;
    transition: all 0.3s;
}
.status-option:hover .status-option-content {
    border-color: #667eea;
}
.status-option input:checked + .status-option-content {
    border-color: #667eea;
    background: linear-gradient(135deg, rgba(102,126,234,0.05), rgba(118,75,162,0.05));
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);
}
.status-option-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
    flex-shrink: 0;
}
.status-option-title {
    font-weight: 800;
    color: #1a1a3e;
    font-size: 0.9rem;
}
.status-option-desc {
    color: #6c757d;
    font-size: 0.78rem;
    margin-top: 2px;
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
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.9rem;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}
.btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(102, 126, 234, 0.5);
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

<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('uploadContent').style.display = 'none';
            document.getElementById('uploadPreview').style.display = 'flex';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removePreview(event) {
    event.stopPropagation();
    document.getElementById('foto').value = '';
    document.getElementById('uploadContent').style.display = 'block';
    document.getElementById('uploadPreview').style.display = 'none';
}
</script>
@endsection