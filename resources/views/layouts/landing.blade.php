<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#6b7f5e">
    
    {{-- SEO Meta Tags --}}
    <meta name="description" content="Perpustakaan Digital - Pinjam buku online gratis untuk siswa. Ribuan koleksi dari berbagai genre, akses kapan saja dan di mana saja.">
    <meta name="keywords" content="perpustakaan digital, pinjam buku online, buku digital, perpustakaan sekolah, ebook gratis">
    <meta name="author" content="Perpustakaan Digital">
    <meta name="robots" content="index, follow">
    
    {{-- Open Graph (WhatsApp, Facebook, LinkedIn) --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Perpustakaan Digital">
    <meta property="og:title" content="@yield('title', 'Perpustakaan Digital - Setiap Buku Adalah Pintu ke Dunia Baru')">
    <meta property="og:description" content="Akses ribuan koleksi buku digital. Pinjam gratis untuk siswa.">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="id_ID">
    
    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Perpustakaan Digital')">
    <meta name="twitter:description" content="Akses ribuan koleksi buku digital. Pinjam gratis untuk siswa.">
    <meta name="twitter:image" content="{{ asset('images/og-image.jpg') }}">
    
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    
    <title>@yield('title', 'Perpustakaan Digital')</title>
    
    {{-- Preconnect untuk performa --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    
    {{-- Google Fonts: Fraunces + Inter --}}
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700;9..144,800;9..144,900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- CSS Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- CSS lainnya --}}
    @stack('styles')
</head>
<body>
    @if(session('error') || session('success'))
        <div class="container pt-3">
            <div class="alert {{ session('error') ? 'alert-warning' : 'alert-success' }} alert-dismissible fade show" role="alert">
                {{ session('error') ?? session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        </div>
    @endif

    @yield('content')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>