@extends('layouts.landing')

@section('title', 'Daftar Akun Siswa - Perpustakaan Digital')

@section('content')
<div class="register-page">
    <div class="container">
        <div class="row align-items-center justify-content-center min-vh-100 py-5">
            
            <!-- Sisi Kiri - Info -->
            <div class="col-lg-6 d-none d-lg-block">
                <div class="register-hero">
                    <a href="{{ route('landing') }}" class="register-brand">
                        <span class="brand-icon"><i class="fas fa-book-open"></i></span>
                        <span class="brand-text">Perpustakaan <span class="brand-light">Digital</span></span>
                    </a>
                    
                    <h1 class="register-title">
                        Mulai perjalanan<br>
                        <span class="register-title-accent">membaca</span> Anda di sini.
                    </h1>
                    
                    <p class="register-desc">
                        Daftar sekarang dan nikmati akses ke ribuan koleksi buku digital. 
                        Gratis untuk siswa!
                    </p>
                    
                    <div class="register-features">
                        <div class="register-feature">
                            <div class="register-feature-icn icn-blue">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>
                                <h5>Daftar gratis</h5>
                                <p>Hanya butuh 1 menit</p>
                            </div>
                        </div>
                        
                        <div class="register-feature">
                            <div class="register-feature-icn icn-pink">
                                <i class="fas fa-lock-open"></i>
                            </div>
                            <div>
                                <h5>Akses penuh</h5>
                                <p>Ribuan koleksi buku</p>
                            </div>
                        </div>
                        
                        <div class="register-feature">
                            <div class="register-feature-icn icn-blue">
                                <i class="fas fa-gift"></i>
                            </div>
                            <div>
                                <h5>Tanpa biaya</h5>
                                <p>Gratis selamanya untuk siswa</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sisi Kanan - Form -->
            <div class="col-lg-6 col-md-8">
                <div class="register-card">
                    <div class="register-card-head">
                        <h2 class="register-card-title">Daftar Akun Siswa</h2>
                        <p class="register-card-sub">Lengkapi data untuk mendaftar</p>
                    </div>
                    
                    {{-- Error Messages --}}
                    @if($errors->any())
                        <div class="register-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('register') }}" class="register-form">
                        @csrf
                        
                        <!-- Nama Lengkap -->
                        <div class="register-field">
                            <label for="name" class="register-label">
                                <i class="fas fa-user"></i> NAMA LENGKAP
                            </label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                class="register-input @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                required 
                                autofocus>
                        </div>
                        
                        <!-- NIS & Kelas (2 kolom) -->
                        <div class="register-row">
                            <div class="register-field">
                                <label for="nis" class="register-label">
                                    <i class="fas fa-id-card"></i> NIS
                                </label>
                                <input 
                                    type="text" 
                                    id="nis" 
                                    name="nis" 
                                    class="register-input @error('nis') is-invalid @enderror"
                                    value="{{ old('nis') }}"
                                    placeholder="2024001"
                                    required>
                            </div>
                            
                            <div class="register-field">
                                <label for="kelas" class="register-label">
                                    <i class="fas fa-graduation-cap"></i> KELAS
                                </label>
                                <input 
                                    type="text" 
                                    id="kelas" 
                                    name="kelas" 
                                    class="register-input @error('kelas') is-invalid @enderror"
                                    value="{{ old('kelas') }}"
                                    placeholder="XII IPA 1"
                                    required>
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div class="register-field">
                            <label for="email" class="register-label">
                                <i class="fas fa-envelope"></i> EMAIL
                            </label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="register-input @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="email@example.com"
                                required>
                        </div>
                        
                        <!-- Password -->
                        <div class="register-field">
                            <label for="password" class="register-label">
                                <i class="fas fa-lock"></i> PASSWORD
                            </label>
                            <div class="register-password-wrap">
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="register-input @error('password') is-invalid @enderror"
                                    placeholder="Minimal 8 karakter"
                                    required>
                                <button type="button" class="register-password-toggle" onclick="togglePassword('password', 'toggleIcon1')">
                                    <i class="fas fa-eye" id="toggleIcon1"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Konfirmasi Password -->
                        <div class="register-field">
                            <label for="password_confirmation" class="register-label">
                                <i class="fas fa-lock"></i> KONFIRMASI PASSWORD
                            </label>
                            <div class="register-password-wrap">
                                <input 
                                    type="password" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    class="register-input"
                                    placeholder="Ulangi password"
                                    required>
                                <button type="button" class="register-password-toggle" onclick="togglePassword('password_confirmation', 'toggleIcon2')">
                                    <i class="fas fa-eye" id="toggleIcon2"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="register-btn-primary">
                            <i class="fas fa-user-plus"></i> Daftar Sekarang
                        </button>
                    </form>
                    
                    <div class="register-divider">
                        <span>atau</span>
                    </div>
                    
                    <div class="register-footer">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="register-login-link">
                            Masuk <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<style>
/* ==================== FONTS ==================== */
@import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700;9..144,800;9..144,900&family=Inter:wght@400;500;600;700&display=swap');

/* ==================== VARIABLES (KONSISTEN DENGAN LANDING PAGE) ==================== */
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
}

/* ==================== REGISTER PAGE ==================== */
.register-page {
    background: linear-gradient(180deg, #fdfbf6 0%, #fdf5f7 100%);
    min-height: 100vh;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    color: var(--ink);
    position: relative;
    overflow: hidden;
}

/* Subtle background decoration */
.register-page::before {
    content: '';
    position: absolute;
    top: -200px;
    right: -200px;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(74, 123, 168, 0.08) 0%, transparent 70%);
    pointer-events: none;
}
.register-page::after {
    content: '';
    position: absolute;
    bottom: -200px;
    left: -200px;
    width: 500px;
    height: 500px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(201, 122, 146, 0.08) 0%, transparent 70%);
    pointer-events: none;
}

/* ==================== SISI KIRI (INFO) ==================== */
.register-hero {
    position: relative;
    z-index: 2;
    padding: 20px 30px 20px 0;
}

.register-brand {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    margin-bottom: 50px;
}

.register-brand .brand-icon {
    width: 42px;
    height: 42px;
    background: var(--primary);
    color: #fff;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 6px 16px rgba(74, 123, 168, 0.25);
}

.register-brand .brand-text {
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 700;
    font-size: 1.4rem;
    color: var(--ink);
    letter-spacing: -0.3px;
}

.register-brand .brand-light {
    color: var(--accent-2);
    font-weight: 400;
    font-style: italic;
}

.register-title {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 3.2rem;
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -1.5px;
    color: var(--ink);
    margin-bottom: 24px;
}

.register-title-accent {
    color: var(--accent-2);
    font-style: italic;
    font-weight: 500;
}

.register-desc {
    font-size: 1.05rem;
    color: var(--ink-2);
    line-height: 1.7;
    max-width: 480px;
    margin-bottom: 40px;
}

/* ==================== FEATURES ==================== */
.register-features {
    display: flex;
    flex-direction: column;
    gap: 14px;
    max-width: 480px;
}

.register-feature {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 20px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    transition: all 0.3s;
}

.register-feature:hover {
    border-color: var(--primary);
    transform: translateX(6px);
    box-shadow: 0 10px 30px -10px rgba(74, 123, 168, 0.2);
}

.register-feature-icn {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 18px;
    flex-shrink: 0;
}

.register-feature-icn.icn-blue {
    background: linear-gradient(135deg, var(--primary) 0%, #6b95b8 100%);
    box-shadow: 0 6px 16px rgba(74, 123, 168, 0.25);
}

.register-feature-icn.icn-pink {
    background: linear-gradient(135deg, var(--accent-2) 0%, var(--pink-bright) 100%);
    box-shadow: 0 6px 16px rgba(201, 122, 146, 0.25);
}

.register-feature h5 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 2px;
}

.register-feature p {
    font-size: 0.85rem;
    color: var(--muted);
    margin: 0;
    font-weight: 500;
}

/* ==================== SISI KANAN (FORM) ==================== */
.register-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 24px;
    padding: 40px 36px;
    box-shadow: 0 25px 60px -15px rgba(74, 123, 168, 0.15);
    position: relative;
    z-index: 2;
}

.register-card-head {
    text-align: center;
    margin-bottom: 28px;
}

.register-card-title {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.5px;
    margin-bottom: 8px;
}

.register-card-sub {
    font-size: 0.92rem;
    color: var(--muted);
    margin: 0;
    font-weight: 500;
}

/* ==================== ERROR ==================== */
.register-error {
    display: flex;
    gap: 12px;
    padding: 14px 18px;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 10px;
    color: #991b1b;
    font-size: 0.88rem;
    margin-bottom: 20px;
    font-weight: 500;
}
.register-error i {
    color: #dc2626;
    font-size: 18px;
    flex-shrink: 0;
    margin-top: 2px;
}

/* ==================== FORM ==================== */
.register-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.register-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.register-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.register-label {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--ink-2);
    text-transform: uppercase;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.register-label i {
    color: var(--primary);
    font-size: 12px;
}

.register-input {
    width: 100%;
    padding: 13px 16px;
    border: 1.5px solid var(--line);
    border-radius: 10px;
    font-size: 0.95rem;
    font-family: 'Inter', sans-serif;
    color: var(--ink);
    background: #fafbfc;
    transition: all 0.2s;
}

.register-input:focus {
    outline: none;
    border-color: var(--primary);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(74, 123, 168, 0.1);
}

.register-input.is-invalid {
    border-color: #dc2626;
    background: #fef2f2;
}

.register-input::placeholder {
    color: var(--muted-2);
}

/* Password toggle */
.register-password-wrap {
    position: relative;
}

.register-password-toggle {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: var(--muted);
    cursor: pointer;
    padding: 4px;
    font-size: 14px;
    transition: color 0.2s;
}

.register-password-toggle:hover {
    color: var(--primary);
}

/* ==================== BUTTON PRIMARY ==================== */
.register-btn-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    background: var(--primary);
    color: #fff;
    padding: 15px 24px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.95rem;
    border: none;
    cursor: pointer;
    transition: all 0.25s;
    font-family: inherit;
    margin-top: 12px;
    box-shadow: 0 8px 20px -5px rgba(74, 123, 168, 0.4);
}

.register-btn-primary:hover {
    background: var(--primary-2);
    transform: translateY(-2px);
    box-shadow: 0 14px 30px -5px rgba(74, 123, 168, 0.5);
}

.register-btn-primary:active {
    transform: translateY(0);
}

/* ==================== DIVIDER ==================== */
.register-divider {
    position: relative;
    text-align: center;
    margin: 24px 0 20px;
}

.register-divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: var(--line);
}

.register-divider span {
    position: relative;
    background: #fff;
    padding: 0 16px;
    font-size: 0.82rem;
    color: var(--muted);
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* ==================== FOOTER ==================== */
.register-footer {
    text-align: center;
    font-size: 0.92rem;
    color: var(--muted);
    font-weight: 500;
}

.register-login-link {
    color: var(--accent-2);
    font-weight: 700;
    text-decoration: none;
    transition: color 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.register-login-link:hover {
    color: var(--primary);
}

.register-login-link i {
    font-size: 12px;
    transition: transform 0.2s;
}

.register-login-link:hover i {
    transform: translateX(4px);
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 991px) {
    .register-title {
        font-size: 2.4rem;
    }
    
    .register-card {
        padding: 32px 24px;
    }
}

@media (max-width: 768px) {
    .register-card {
        padding: 28px 22px;
        border-radius: 20px;
    }
    
    .register-card-title {
        font-size: 1.5rem;
    }
    
    .register-row {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .register-btn-primary {
        width: 100%;
    }
}

@media (max-width: 576px) {
    .register-card {
        padding: 24px 18px;
    }
    
    .register-input {
        padding: 12px 14px;
        font-size: 0.92rem;
    }
}
</style>

<script>
// ===== TOGGLE PASSWORD VISIBILITY =====
function togglePassword(inputId, iconId) {
    var input = document.getElementById(inputId);
    var icon = document.getElementById(iconId);
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
@endsection