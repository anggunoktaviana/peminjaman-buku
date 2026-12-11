@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
{{-- ============================================================
     HEADER
============================================================ --}}
<div class="sw-head" data-aos="fade-down">
    <div class="sw-head-left">
        <span class="sw-head-tag">
            <i class="fas fa-user-plus"></i> Form Pendaftaran
        </span>
        <h1 class="sw-head-title">
            Tambah Siswa Baru
        </h1>
        <p class="sw-head-sub">
            Isi data siswa dengan lengkap dan benar
        </p>
    </div>
    <div class="sw-head-right">
        <a href="{{ route('siswa.index') }}" class="sw-btn-back">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

{{-- ============================================================
     ALERT ERROR
============================================================ --}}
@if ($errors->any())
    <div class="sw-alert sw-alert-danger" data-aos="fade-up">
        <div class="sw-alert-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="sw-alert-body">
            <strong>Ada kesalahan pada form:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

{{-- ============================================================
     FORM
============================================================ --}}
<form action="{{ route('siswa.store') }}" method="POST" enctype="multipart/form-data" data-aos="fade-up">
    @csrf

    <div class="row g-4">
        {{-- ===== KOLOM KIRI: FOTO ===== --}}
        <div class="col-lg-4">
            <div class="sw-form-card">
                <h3 class="sw-form-title">
                    <i class="fas fa-camera"></i> Foto Siswa
                </h3>

                <div class="sw-upload-wrap">
                    <div class="sw-upload-preview" id="fotoPreview">
                        <i class="fas fa-user"></i>
                    </div>
                    <label for="foto" class="sw-upload-btn">
                        <i class="fas fa-cloud-upload-alt"></i> Pilih Foto
                    </label>
                    <input type="file" name="foto" id="foto" accept="image/*" hidden>
                    <p class="sw-upload-hint">JPG, JPEG, PNG. Maks 2 MB</p>
                </div>
            </div>
        </div>

        {{-- ===== KOLOM KANAN: FORM DATA ===== --}}
        <div class="col-lg-8">
            <div class="sw-form-card">
                <h3 class="sw-form-title">
                    <i class="fas fa-user-edit"></i> Data Siswa
                </h3>

                <div class="row g-3">
                    {{-- NIS --}}
                    <div class="col-md-6">
                        <label class="sw-label" for="nis">
                            <i class="fas fa-id-card"></i> NIS <span class="sw-required">*</span>
                        </label>
                        <input type="text"
                               id="nis"
                               name="nis"
                               class="sw-input @error('nis') is-error @enderror"
                               value="{{ old('nis') }}"
                               placeholder="Contoh: 2024001"
                               required>
                        @error('nis')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nama --}}
                    <div class="col-md-6">
                        <label class="sw-label" for="nama">
                            <i class="fas fa-user"></i> Nama Lengkap <span class="sw-required">*</span>
                        </label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               class="sw-input @error('nama') is-error @enderror"
                               value="{{ old('nama') }}"
                               placeholder="Nama siswa"
                               required>
                        @error('nama')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Kelas --}}
                    <div class="col-md-6">
                        <label class="sw-label" for="kelas">
                            <i class="fas fa-school"></i> Kelas <span class="sw-required">*</span>
                        </label>
                        <input type="text"
                               id="kelas"
                               name="kelas"
                               class="sw-input @error('kelas') is-error @enderror"
                               value="{{ old('kelas') }}"
                               placeholder="Contoh: XII"
                               required>
                        @error('kelas')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Jurusan --}}
                    <div class="col-md-6">
                        <label class="sw-label" for="jurusan">
                            <i class="fas fa-graduation-cap"></i> Jurusan
                        </label>
                        <input type="text"
                               id="jurusan"
                               name="jurusan"
                               class="sw-input @error('jurusan') is-error @enderror"
                               value="{{ old('jurusan') }}"
                               placeholder="Contoh: IPA / IPS">
                        @error('jurusan')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="col-md-6">
                        <label class="sw-label" for="jenis_kelamin">
                            <i class="fas fa-venus-mars"></i> Jenis Kelamin <span class="sw-required">*</span>
                        </label>
                        <select id="jenis_kelamin"
                                name="jenis_kelamin"
                                class="sw-input @error('jenis_kelamin') is-error @enderror"
                                required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6">
                        <label class="sw-label" for="status">
                            <i class="fas fa-toggle-on"></i> Status <span class="sw-required">*</span>
                        </label>
                        <select id="status"
                                name="status"
                                class="sw-input @error('status') is-error @enderror"
                                required>
                            <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">
                        <label class="sw-label" for="email">
                            <i class="fas fa-envelope"></i> Email
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="sw-input @error('email') is-error @enderror"
                               value="{{ old('email') }}"
                               placeholder="email@contoh.com">
                        @error('email')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- No Telepon --}}
                    <div class="col-md-6">
                        <label class="sw-label" for="no_telepon">
                            <i class="fas fa-phone"></i> No Telepon
                        </label>
                        <input type="text"
                               id="no_telepon"
                               name="no_telepon"
                               class="sw-input @error('no_telepon') is-error @enderror"
                               value="{{ old('no_telepon') }}"
                               placeholder="08xxxxxxxxxx">
                        @error('no_telepon')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tanggal Lahir --}}
                    <div class="col-md-6">
                        <label class="sw-label" for="tanggal_lahir">
                            <i class="fas fa-calendar"></i> Tanggal Lahir
                        </label>
                        <input type="date"
                               id="tanggal_lahir"
                               name="tanggal_lahir"
                               class="sw-input @error('tanggal_lahir') is-error @enderror"
                               value="{{ old('tanggal_lahir') }}">
                        @error('tanggal_lahir')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="col-12">
                        <label class="sw-label" for="alamat">
                            <i class="fas fa-map-marker-alt"></i> Alamat
                        </label>
                        <textarea id="alamat"
                                  name="alamat"
                                  class="sw-input sw-textarea @error('alamat') is-error @enderror"
                                  rows="3"
                                  placeholder="Alamat lengkap siswa">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <span class="sw-error-msg">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ===== TOMBOL AKSI ===== --}}
            <div class="sw-form-actions">
                <a href="{{ route('siswa.index') }}" class="sw-btn-cancel">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="sw-btn-save">
                    <i class="fas fa-save"></i> Simpan Data Siswa
                </button>
            </div>
        </div>
    </div>
</form>

@endsection

{{-- ============================================================
     STYLES
============================================================ --}}
@push('styles')
<style>
    /* HEADER */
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
    .sw-head-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--primary);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 8px;
    }
    .sw-head-title {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 1.6rem;
        color: var(--ink);
        margin: 0 0 6px 0;
        letter-spacing: -0.6px;
        line-height: 1.2;
    }
    .sw-head-sub { color: var(--ink-2); font-size: 0.9rem; margin: 0; }

    .sw-btn-back {
        background: #fff;
        color: var(--ink-2) !important;
        padding: 12px 22px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid var(--line);
        transition: all 0.25s;
    }
    .sw-btn-back:hover {
        background: var(--bg-2);
        color: var(--primary) !important;
        border-color: var(--primary);
    }

    /* ALERT */
    .sw-alert {
        padding: 18px 22px;
        border-radius: 14px;
        margin-bottom: 24px;
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }
    .sw-alert-danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }
    .sw-alert-icon { font-size: 20px; color: #dc2626; flex-shrink: 0; }
    .sw-alert-body { flex: 1; }
    .sw-alert-body strong { display: block; margin-bottom: 6px; }
    .sw-alert-body ul { margin: 0; padding-left: 20px; font-size: 0.9rem; }

    /* FORM CARD */
    .sw-form-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px 26px;
        border: 1px solid var(--line);
        box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
        margin-bottom: 20px;
    }
    .sw-form-title {
        font-family: 'Inter', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        color: var(--ink);
        margin: 0 0 20px 0;
        padding-bottom: 14px;
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .sw-form-title i { color: var(--primary); }

    /* LABEL & INPUT */
    .sw-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 6px;
        letter-spacing: 0.2px;
    }
    .sw-label i { color: var(--primary); font-size: 12px; margin-right: 2px; }
    .sw-required { color: #ef4444; }

    .sw-input {
        width: 100%;
        padding: 11px 16px;
        border: 1.5px solid var(--line);
        border-radius: 10px;
        font-size: 0.9rem;
        font-family: inherit;
        color: var(--ink);
        background: #fff;
        transition: all 0.2s;
        outline: none;
    }
    .sw-input::placeholder { color: #94a3b8; }
    .sw-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(74, 123, 168, 0.1);
    }
    .sw-input.is-error {
        border-color: #ef4444;
        background: #fef2f2;
    }
    .sw-textarea { resize: vertical; min-height: 80px; }

    .sw-error-msg {
        display: block;
        color: #dc2626;
        font-size: 0.78rem;
        margin-top: 4px;
        font-weight: 500;
    }

    /* UPLOAD FOTO */
    .sw-upload-wrap { text-align: center; }
    .sw-upload-preview {
        width: 160px;
        height: 160px;
        margin: 0 auto 18px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--accent-2) 0%, var(--pink-bright) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 62px;
        border: 4px solid #fff;
        box-shadow: 0 12px 32px rgba(201, 122, 146, 0.3);
        overflow: hidden;
        transition: all 0.3s;
    }
    .sw-upload-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .sw-upload-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--bg-2);
        color: var(--ink-2);
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.85rem;
        cursor: pointer;
        transition: all 0.2s;
        border: 1px solid var(--line);
    }
    .sw-upload-btn:hover {
        background: var(--pink-soft);
        color: var(--primary);
        border-color: var(--primary);
    }
    .sw-upload-hint {
        font-size: 0.75rem;
        color: var(--muted);
        margin: 10px 0 0;
    }

    /* ACTIONS */
    .sw-form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }
    .sw-btn-cancel,
    .sw-btn-save {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 26px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        cursor: pointer;
        border: none;
        transition: all 0.25s;
    }
    .sw-btn-cancel {
        background: #fff;
        color: var(--ink-2);
        border: 1px solid var(--line);
    }
    .sw-btn-cancel:hover {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fecaca;
    }
    .sw-btn-save {
        background: var(--primary);
        color: #fff !important;
        box-shadow: 0 6px 16px rgba(74, 123, 168, 0.3);
    }
    .sw-btn-save:hover {
        background: var(--primary-2);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(74, 123, 168, 0.4);
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .sw-head { padding: 20px; }
        .sw-head-title { font-size: 1.3rem; }
        .sw-form-card { padding: 18px 18px; }
        .sw-form-actions { justify-content: stretch; }
        .sw-btn-cancel, .sw-btn-save { flex: 1; justify-content: center; }
    }
</style>
@endpush

@push('scripts')
<script>
    // Preview foto saat dipilih
    document.getElementById('foto')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function(ev) {
            const preview = document.getElementById('fotoPreview');
            preview.innerHTML = `<img src="${ev.target.result}" alt="Preview">`;
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush