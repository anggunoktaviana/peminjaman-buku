@extends('layouts.landing')

@section('title', 'Masuk - Perpustakaan Digital')

@section('content')
<div class="login-page">
    <div class="container">
        <div class="row align-items-center justify-content-center min-vh-100 py-5">
            
            <!-- Sisi Kiri - Info -->
            <div class="col-lg-6 d-none d-lg-block">
                <div class="login-hero">
                    <a href="{{ route('landing') }}" class="login-brand">
                        <span class="brand-icon"><i class="fas fa-book-open"></i></span>
                        <span class="brand-text">Perpustakaan <span class="brand-light">Digital</span></span>
                    </a>
                    
                    <h1 class="login-title">
                        Selamat datang<br>
                        kembali di<br>
                        <span class="login-title-accent">perpustakaan digital.</span>
                    </h1>
                    
                    <p class="login-desc">
                        Masuk untuk mengakses ribuan koleksi buku, pinjam, dan kelola riwayat peminjaman Anda.
                    </p>
                    
                    <div class="login-features">
                        <div class="login-feature">
                            <div class="login-feature-icn icn-blue">
                                <i class="fas fa-book"></i>
                            </div>
                            <div>
                                <h5>Ribuan koleksi</h5>
                                <p>Buku dari berbagai genre</p>
                            </div>
                        </div>
                        
                        <div class="login-feature">
                            <div class="login-feature-icn icn-pink">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <div>
                                <h5>Pinjam instan</h5>
                                <p>Hanya dalam beberapa klik</p>
                            </div>
                        </div>
                        
                        <div class="login-feature">
                            <div class="login-feature-icn icn-blue">
                                <i class="fas fa-shield-halved"></i>
                            </div>
                            <div>
                                <h5>Aman terenkripsi</h5>
                                <p>Data Anda terlindungi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sisi Kanan - Form -->
            <div class="col-lg-5 col-md-8">
                <div class="login-card">
                    <div class="login-card-head">
                        <div class="login-card-icn">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <h2 class="login-card-title">Masuk ke Akun</h2>
                        <p class="login-card-sub">Silakan isi email dan password Anda</p>
                    </div>
                    
                    {{-- Error Messages --}}
                    @if($errors->any())
                        <div class="login-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    @if(session('status'))
                        <div class="login-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('status') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="login-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="login-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif
                    
                    <form method="POST" action="{{ route('login') }}" class="login-form">
                        @csrf
                        
                        <div class="login-field">
                            <label for="email" class="login-label">
                                <i class="fas fa-envelope"></i> EMAIL
                            </label>
                            <input 
                                type="text" 
                                id="email" 
                                name="email" 
                                class="login-input @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                required 
                                autofocus>
                        </div>
                        
                        <div class="login-field">
                            <label for="password" class="login-label">
                                <i class="fas fa-lock"></i> PASSWORD
                            </label>
                            <div class="login-password-wrap">
                                <input 
                                    type="password" 
                                    id="password" 
                                    name="password" 
                                    class="login-input @error('password') is-invalid @enderror"
                                    placeholder="••••••••"
                                    required>
                                <button type="button" class="login-password-toggle" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="login-options">
                            <label class="login-checkbox">
                                <input type="checkbox" name="remember" id="remember">
                                <span>Ingat saya</span>
                            </label>
                            
                            @if(Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="login-forgot">
                                    Lupa password?
                                </a>
                            @endif
                        </div>
                        
                        <button type="submit" class="login-btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Masuk Sekarang
                        </button>
                    </form>

                    <details class="login-reapply">
                        <summary>Permohonan akun ditolak? Ajukan ulang</summary>
                        <p>Masukkan email dan password akun yang ditolak untuk mengirim ulang permohonan.</p>
                        <form method="POST" action="{{ route('approval.resubmit') }}" class="login-form">
                            @csrf
                            <div class="login-field">
                                <label for="resubmit-email" class="login-label">
                                    <i class="fas fa-envelope"></i> EMAIL AKUN
                                </label>
                                <input
                                    type="email"
                                    id="resubmit-email"
                                    name="email"
                                    class="login-input @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}"
                                    placeholder="nama@email.com"
                                    required>
                            </div>
                            <div class="login-field">
                                <label for="resubmit-password" class="login-label">
                                    <i class="fas fa-lock"></i> PASSWORD AKUN
                                </label>
                                <input
                                    type="password"
                                    id="resubmit-password"
                                    name="password"
                                    class="login-input @error('password') is-invalid @enderror"
                                    placeholder="••••••••"
                                    required>
                            </div>
                            <button type="submit" class="login-btn-primary">
                                <i class="fas fa-paper-plane"></i> Kirim Ulang Permohonan
                            </button>
                        </form>
                    </details>
                    
                    <div class="login-divider">
                        <span>atau</span>
                    </div>
                    
                    <div class="login-footer">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="login-register-link">
                            Daftar <i class="fas fa-arrow-right"></i>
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

/* ==================== LOGIN PAGE ==================== */
.login-page {
    background: linear-gradient(180deg, #fdfbf6 0%, #fdf5f7 100%);
    min-height: 100vh;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    color: var(--ink);
    position: relative;
    overflow: hidden;
}

/* Subtle background decoration */
.login-page::before {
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
.login-page::after {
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
.login-hero {
    position: relative;
    z-index: 2;
    padding: 20px 30px 20px 0;
}

.login-brand {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    margin-bottom: 50px;
}

.login-brand .brand-icon {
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

.login-brand .brand-text {
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 700;
    font-size: 1.4rem;
    color: var(--ink);
    letter-spacing: -0.3px;
}

.login-brand .brand-light {
    color: var(--accent-2);
    font-weight: 400;
    font-style: italic;
}

.login-title {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 3.2rem;
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -1.5px;
    color: var(--ink);
    margin-bottom: 24px;
}

.login-title-accent {
    color: var(--accent-2);
    font-style: italic;
    font-weight: 500;
}

.login-desc {
    font-size: 1.05rem;
    color: var(--ink-2);
    line-height: 1.7;
    max-width: 480px;
    margin-bottom: 40px;
}

/* ==================== FEATURES ==================== */
.login-features {
    display: flex;
    flex-direction: column;
    gap: 14px;
    max-width: 480px;
}

.login-feature {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px 20px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    transition: all 0.3s;
}

.login-feature:hover {
    border-color: var(--primary);
    transform: translateX(6px);
    box-shadow: 0 10px 30px -10px rgba(74, 123, 168, 0.2);
}

.login-feature-icn {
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

.login-feature-icn.icn-blue {
    background: linear-gradient(135deg, var(--primary) 0%, #6b95b8 100%);
    box-shadow: 0 6px 16px rgba(74, 123, 168, 0.25);
}

.login-feature-icn.icn-pink {
    background: linear-gradient(135deg, var(--accent-2) 0%, var(--pink-bright) 100%);
    box-shadow: 0 6px 16px rgba(201, 122, 146, 0.25);
}

.login-feature h5 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 2px;
}

.login-feature p {
    font-size: 0.85rem;
    color: var(--muted);
    margin: 0;
    font-weight: 500;
}

/* ==================== SISI KANAN (FORM) ==================== */
.login-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 24px;
    padding: 40px 36px;
    box-shadow: 0 25px 60px -15px rgba(74, 123, 168, 0.15);
    position: relative;
    z-index: 2;
}

.login-card-head {
    text-align: center;
    margin-bottom: 32px;
}

.login-card-icn {
    width: 64px;
    height: 64px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-2) 100%);
    color: #fff;
    border-radius: 16px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 20px;
    box-shadow: 0 10px 25px -5px rgba(74, 123, 168, 0.4);
}

.login-card-title {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.5px;
    margin-bottom: 8px;
}

.login-card-sub {
    font-size: 0.92rem;
    color: var(--muted);
    margin: 0;
    font-weight: 500;
}

/* ==================== ERROR / SUCCESS ==================== */
.login-error {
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
.login-error i {
    color: #dc2626;
    font-size: 18px;
    flex-shrink: 0;
    margin-top: 2px;
}

.login-success {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    background: #f0f9ff;
    border: 1px solid #bae6fd;
    border-radius: 10px;
    color: #075985;
    font-size: 0.88rem;
    margin-bottom: 20px;
    font-weight: 500;
}
.login-success i { color: var(--primary); font-size: 18px; }

/* ==================== FORM ==================== */
.login-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.login-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.login-label {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--ink-2);
    text-transform: uppercase;
    letter-spacing: 1px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.login-label i {
    color: var(--primary);
    font-size: 12px;
}

.login-input {
    width: 100%;
    padding: 14px 18px;
    border: 1.5px solid var(--line);
    border-radius: 10px;
    font-size: 0.95rem;
    font-family: 'Inter', sans-serif;
    color: var(--ink);
    background: #fafbfc;
    transition: all 0.2s;
}

.login-input:focus {
    outline: none;
    border-color: var(--primary);
    background: #fff;
    box-shadow: 0 0 0 4px rgba(74, 123, 168, 0.1);
}

.login-input.is-invalid {
    border-color: #dc2626;
    background: #fef2f2;
}

.login-input::placeholder {
    color: var(--muted-2);
}

/* Password toggle */
.login-password-wrap {
    position: relative;
}

.login-password-toggle {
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

.login-password-toggle:hover {
    color: var(--primary);
}

/* ==================== OPTIONS ==================== */
.login-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 4px;
}

.login-checkbox {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-size: 0.88rem;
    color: var(--ink-2);
    font-weight: 500;
    user-select: none;
}

.login-checkbox input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: var(--primary);
    cursor: pointer;
    margin: 0;
}

.login-forgot {
    font-size: 0.88rem;
    color: var(--primary);
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s;
}

.login-forgot:hover {
    color: var(--primary-2);
    text-decoration: underline;
}

/* ==================== BUTTON PRIMARY ==================== */
.login-btn-primary {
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
    margin-top: 8px;
    box-shadow: 0 8px 20px -5px rgba(74, 123, 168, 0.4);
}

.login-btn-primary:hover {
    background: var(--primary-2);
    transform: translateY(-2px);
    box-shadow: 0 14px 30px -5px rgba(74, 123, 168, 0.5);
}

.login-btn-primary:active {
    transform: translateY(0);
}

/* ==================== DIVIDER ==================== */
.login-divider {
    position: relative;
    text-align: center;
    margin: 24px 0 20px;
}

.login-divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: var(--line);
}

.login-divider span {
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
.login-footer {
    text-align: center;
    font-size: 0.92rem;
    color: var(--muted);
    font-weight: 500;
}

.login-register-link {
    color: var(--accent-2);
    font-weight: 700;
    text-decoration: none;
    transition: color 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.login-register-link:hover {
    color: var(--primary);
}

.login-register-link i {
    font-size: 12px;
    transition: transform 0.2s;
}

.login-register-link:hover i {
    transform: translateX(4px);
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 991px) {
    .login-title {
        font-size: 2.4rem;
    }
}

@media (max-width: 768px) {
    .login-card {
        padding: 32px 24px;
        border-radius: 20px;
    }
    
    .login-card-icn {
        width: 56px;
        height: 56px;
        font-size: 22px;
    }
    
    .login-card-title {
        font-size: 1.5rem;
    }
    
    .login-options {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
    }
    
    .login-btn-primary {
        width: 100%;
    }
}

@media (max-width: 576px) {
    .login-card {
        padding: 28px 20px;
    }
    
    .login-input {
        padding: 13px 16px;
        font-size: 0.92rem;
    }
}
</style>

<script>
// ===== TOGGLE PASSWORD VISIBILITY =====
function togglePassword() {
    var passwordInput = document.getElementById('password');
    var toggleIcon = document.getElementById('toggleIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}
</script>
@endsection