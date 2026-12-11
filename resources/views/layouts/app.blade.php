<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Perpustakaan')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700;9..144,800&family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* ===== VARIABEL GLOBAL (konsisten dengan landing) ===== */
        :root {
            --ink: #1e2a3a;
            --ink-2: #3a4a5e;
            --muted: #7a8899;
            --line: #f0dde3;
            --line-2: #e6c8d2;
            --bg: #fdfbf6;
            --bg-2: #fdf5f7;
            --primary: #4a7ba8;
            --primary-2: #3a6291;
            --accent: #e8a8b8;
            --accent-2: #c97a92;
            --pink-bright: #f4a8c0;
            --pink-soft: #fbe4eb;
            --gold: #e5b543;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        html,
        body {
            min-height: 100vh;
        }

        body {
            background: var(--bg);
            padding-left: 285px;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent-2) 100%);
            border-radius: 10px;
        }

        /* =====================================================
           SIDEBAR / NAVBAR
        ===================================================== */

        .navbar-cerah {
            background: var(--bg);
            width: 285px;
            height: 100vh;

            position: fixed;
            left: 0;
            top: 0;

            padding: 0 16px;

            box-shadow: 4px 0 20px rgba(74, 123, 168, 0.06);
            border-right: 1px solid var(--line);

            z-index: 1050;

            overflow-y: auto;
            overflow-x: hidden;
        }

        .navbar-cerah .container {
            width: 100%;
            max-width: 100%;

            padding: 0;
            margin: 0;

            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* =====================================================
           LOGO
        ===================================================== */

        .navbar-cerah .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;

            text-decoration: none;

            padding: 22px 8px;

            margin: 0 0 18px 0;

            border-bottom: 1px solid var(--line);
        }

        .navbar-cerah .brand-icon {
            width: 40px;
            height: 40px;

            background: var(--primary);

            color: white;

            border-radius: 10px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            font-size: 16px;

            box-shadow: 0 6px 14px rgba(74, 123, 168, 0.3);

            flex-shrink: 0;
        }

        .navbar-cerah .brand-text {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 700;
            font-size: 1.15rem;

            color: var(--ink);

            letter-spacing: -0.3px;

            white-space: nowrap;
        }

        .navbar-cerah .brand-light {
            color: var(--accent-2);
            font-style: italic;
            font-weight: 500;
        }

        /* =====================================================
           MENU
        ===================================================== */

        .navbar-cerah .navbar-collapse {
            width: 100%;
            display: flex !important;
            flex-direction: column;
            flex: 1;
        }

        .menu-kiri {
            display: flex;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 5px;
            width: 100%;
        }

        .navbar-cerah .nav-item {
            width: 100%;
        }

        .navbar-cerah .nav-link {
            color: var(--ink-2) !important;

            font-weight: 600;
            font-size: 0.88rem;

            padding: 12px 14px !important;

            border-radius: 10px;

            transition: all 0.2s;

            display: flex;
            align-items: center;

            gap: 11px;

            white-space: nowrap;
        }

        .navbar-cerah .nav-link:hover {
            color: var(--primary) !important;
            background: var(--pink-soft);
        }

        .navbar-cerah .nav-link.active {
            color: var(--primary) !important;
            background: var(--pink-soft);
            font-weight: 700;
        }

        .navbar-cerah .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 14px;
        }

        /* =====================================================
           USER BAGIAN BAWAH
        ===================================================== */

        .user-kanan {
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100%;
            margin-top: auto;
            padding-top: 15px;
            padding-bottom: 20px;
            border-top: 1px solid var(--line);
        }

        .user-toggle {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 9px 11px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--line);
            color: var(--ink);
            transition: all 0.2s;
            text-decoration: none;
            width: 100%;
        }

        .user-toggle:hover {
            background: white;
            border-color: var(--primary);
            color: var(--primary);
        }

        .user-avatar-cerah {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            color: white;
            box-shadow: 0 4px 10px rgba(74, 123, 168, 0.3);
            flex-shrink: 0;
        }

        .user-name {
            font-weight: 700;
            font-size: 0.82rem;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 9px;
            font-weight: 800;
            padding: 3px 7px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-left: auto;
        }

        .role-admin {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            color: #78350f;
        }

        .role-siswa {
            background: linear-gradient(135deg, #67e8f9, #22d3ee);
            color: #075985;
        }

        /* =====================================================
           DROPDOWN
        ===================================================== */

        .dropdown-cerah {
            background: white;
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: 0 20px 50px -12px rgba(30, 42, 58, 0.15);
            padding: 6px;
            min-width: 180px;
            margin-top: 8px;
        }

        .dropdown-cerah .dropdown-item {
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            border-radius: 10px;
            padding: 10px 16px;
            transition: all 0.2s;
            font-weight: 600;
            color: #334155;
            font-size: 0.88rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dropdown-cerah .dropdown-item:hover {
            background: #fef2f2;
            color: #dc2626;
        }

        .dropdown-cerah .dropdown-item i {
            color: #dc2626;
            font-size: 14px;
            width: 16px;
        }

        /* =====================================================
           HAMBURGER
        ===================================================== */

        .navbar-cerah .navbar-toggler {
            display: none;
            color: var(--ink);
            font-size: 20px;
            padding: 4px 8px;
        }

        .navbar-cerah .navbar-toggler:focus {
            box-shadow: none;
        }

        /* =====================================================
           CONTENT
        ===================================================== */

        body > .container {
            max-width: none;
            width: 100%;
            padding-left: 30px !important;
            padding-right: 30px !important;
        }

        /* ==================== BREADCRUMB ==================== */

        .breadcrumb-custom {
            background: white;
            padding: 20px 28px;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
            margin-bottom: 24px;
            border: 1px solid var(--line);
        }

        .breadcrumb-custom .page-title {
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--ink);
            margin: 0;
            letter-spacing: -0.5px;
        }

        .breadcrumb-custom .page-title i {
            color: var(--primary);
            margin-right: 12px;
        }

        .breadcrumb-custom .page-subtitle {
            color: var(--muted);
            font-size: 0.9rem;
            margin: 4px 0 0 0;
        }

        /* ==================== CARDS ==================== */

        .card-premium {
            background: white;
            border: 1px solid var(--line);
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card-premium:hover {
            box-shadow: 0 8px 40px rgba(74, 123, 168, 0.1);
        }

        .card-premium .card-header {
            background: white;
            padding: 20px 28px;
            border-bottom: 1px solid var(--line);
            font-family: 'Fraunces', Georgia, serif;
            font-weight: 600;
            font-size: 1rem;
            color: var(--ink);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-premium .card-header i {
            color: var(--primary);
            margin-right: 10px;
        }

        .card-premium .card-body {
            padding: 28px;
        }

        /* ==================== BUTTONS ==================== */

        .btn-gradient {
            background: var(--primary);
            border: none;
            color: white;
            padding: 11px 26px;
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(74, 123, 168, 0.3);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
        }

        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(74, 123, 168, 0.4);
            color: white;
            background: var(--primary-2);
        }

        .btn-warning-gradient {
            background: linear-gradient(135deg, var(--accent-2) 0%, var(--pink-bright) 100%);
            border: none;
            color: white;
            padding: 7px 14px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-warning-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(201, 122, 146, 0.4);
            color: white;
        }

        .btn-danger-gradient {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            border: none;
            color: var(--ink);
            padding: 7px 14px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-danger-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(250, 112, 154, 0.4);
        }

        .btn-info-gradient {
            background: var(--primary);
            border: none;
            color: white;
            padding: 7px 14px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-info-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(74, 123, 168, 0.4);
            color: white;
        }

        .btn-secondary-custom {
            background: #e9ecef;
            border: none;
            color: #495057;
            padding: 11px 26px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
        }

        .btn-secondary-custom:hover {
            background: #dee2e6;
            color: #495057;
            transform: translateY(-2px);
        }

        /* ==================== TABLE ==================== */

        .table-premium {
            border-radius: 16px;
            overflow: hidden;
        }

        .table-premium thead {
            background: var(--bg-2);
            border-bottom: 1px solid var(--line);
        }

        .table-premium thead th {
            padding: 16px 20px;
            font-weight: 800;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--ink-2);
            border: none;
        }

        .table-premium tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border-bottom: 1px solid var(--line);
        }

        .table-premium tbody tr {
            transition: all 0.3s ease;
        }

        .table-premium tbody tr:hover {
            background: var(--bg-2);
        }

        .table-premium tbody tr:last-child td {
            border-bottom: none;
        }

        /* ==================== BADGES ==================== */

        .badge-premium {
            padding: 6px 14px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.72rem;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-aktif,
        .badge-tersedia {
            background: linear-gradient(135deg, #d4edda, #b7e4c7);
            color: #155724;
        }

        .badge-nonaktif,
        .badge-perempuan {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
        }

        .badge-dipinjam {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            color: #856404;
        }

        .badge-laki {
            background: linear-gradient(135deg, #cfe2ff, #b6d4fe);
            color: #084298;
        }

        /* ==================== AVATAR ==================== */

        .avatar-premium {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 18px;
            color: white;
            background: var(--primary);
            flex-shrink: 0;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(74, 123, 168, 0.3);
        }

        .avatar-premium img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-sm {
            width: 38px;
            height: 38px;
            font-size: 14px;
        }

        /* ==================== STATS ==================== */

        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary);
            height: 100%;
            border-top: 1px solid var(--line);
            border-right: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(74, 123, 168, 0.14);
        }

        .stat-card .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 14px;
        }

        .stat-card .stat-number {
            font-family: 'Fraunces', Georgia, serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--ink);
            margin: 0;
            line-height: 1;
        }

        .stat-card .stat-label {
            color: var(--muted);
            font-size: 0.85rem;
            font-weight: 600;
            margin: 6px 0 0;
        }

        /* ==================== FORM ==================== */

        .form-premium {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            padding: 12px 16px;
            transition: all 0.3s ease;
            background: white;
            font-size: 0.95rem;
        }

        .form-premium:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(74, 123, 168, 0.1);
            outline: none;
        }

        .form-label-premium {
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 8px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* ==================== ALERT ==================== */

        .alert-premium {
            border: none;
            border-radius: 16px;
            padding: 16px 24px;
            box-shadow: 0 4px 20px rgba(74, 123, 168, 0.06);
            font-weight: 500;
        }

        .alert-premium-success {
            background: linear-gradient(135deg, #d4edda, #b7e4c7);
            color: #155724;
        }

        .alert-premium-danger {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            color: #721c24;
        }

        /* ==================== EMPTY STATE ==================== */

        .empty-state-premium {
            padding: 80px 20px;
            text-align: center;
        }

        .empty-state-premium .empty-icon {
            font-size: 80px;
            color: var(--line-2);
            margin-bottom: 24px;
            opacity: 0.5;
        }

        .empty-state-premium h5 {
            color: var(--ink);
            font-weight: 800;
            margin-bottom: 8px;
        }

        .empty-state-premium p {
            color: var(--muted);
            max-width: 400px;
            margin: 0 auto 20px;
        }

        /* ==================== FOOTER ==================== */

        .footer-premium {
            background: white;
            padding: 24px 0;
            border-top: 1px solid var(--line);
            margin-top: 40px;
        }

        .footer-premium .footer-text {
            color: var(--muted);
            font-size: 0.85rem;
            margin: 0;
        }

        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 991px) {
            body {
                padding-left: 0;
            }

            .navbar-cerah {
                position: fixed;
                left: 0;
                top: 0;
                width: 100%;
                height: auto;
                max-height: 100vh;
                padding: 0 15px;
                border-right: none;
                border-bottom: 1px solid var(--line);
                overflow-y: auto;
            }

            .navbar-cerah .container {
                min-height: auto;
                display: block;
            }

            .navbar-cerah .navbar-brand {
                padding: 14px 0;
                margin: 0;
                border-bottom: none;
            }

            .navbar-cerah .navbar-toggler {
                display: block;
                position: absolute;
                right: 18px;
                top: 17px;
            }

            .navbar-cerah .navbar-collapse {
                display: none !important;
                background: white;
                border-radius: 16px;
                padding: 12px;
                margin-bottom: 12px;
                border: 1px solid var(--line);
                box-shadow: 0 10px 30px rgba(30, 42, 58, 0.08);
            }

            .navbar-cerah .navbar-collapse.show {
                display: flex !important;
            }

            .menu-kiri {
                margin-bottom: 8px;
                padding-bottom: 8px;
                border-bottom: 1px solid var(--line);
            }

            .navbar-cerah .nav-link {
                padding: 12px 16px !important;
            }

            .user-kanan {
                margin-top: 0;
                padding-top: 8px;
                border-top: none;
            }

            .footer-premium {
                margin-left: 0;
            }

            body > .container {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
        }

        @media (max-width: 768px) {
            .breadcrumb-custom .page-title {
                font-size: 1.2rem;
            }

            .stat-card .stat-number {
                font-size: 1.5rem;
            }

            .table-premium {
                font-size: 0.85rem;
            }

            .table-premium thead th,
            .table-premium tbody td {
                padding: 10px 12px;
            }

            .card-premium .card-body {
                padding: 16px;
            }
        }
    </style>

    {{-- ✅ STACK STYLES UNTUK CSS KUSTOM PER-HALAMAN --}}
    @stack('styles')
</head>


<body>

    <!-- =====================================================
         SIDEBAR NAVBAR
    ====================================================== -->

    <nav class="navbar navbar-cerah">

        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand"
               href="{{ Auth::check() && Auth::user()->isAdmin() ? route('dashboard') : (Auth::check() && Auth::user()->isSiswa() ? route('siswa.portal') : route('landing')) }}">

                <span class="brand-icon">
                    <i class="fas fa-book-open"></i>
                </span>

                <span class="brand-text">
                    Perpustakaan<span class="brand-light">Digital</span>
                </span>

            </a>


            <!-- MOBILE BUTTON -->
            <button class="navbar-toggler border-0"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarNav">

                <i class="fas fa-bars"></i>

            </button>


            <div class="collapse navbar-collapse" id="navbarNav">

                <!-- MENU UTAMA -->
                <ul class="navbar-nav menu-kiri">

                    @auth

                        @if(Auth::user()->isAdmin())

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                   href="{{ route('dashboard') }}">
                                    <i class="fas fa-chart-line"></i>
                                    Dashboard
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}"
                                   href="{{ route('siswa.index') }}">
                                    <i class="fas fa-users"></i>
                                    Siswa
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}"
                                   href="{{ route('admin.registrations.index') }}">
                                    <i class="fas fa-user-check"></i>
                                    Persetujuan Akun
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
                                   href="{{ route('books.index') }}">
                                    <i class="fas fa-book"></i>
                                    Buku
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('peminjamen.*') ? 'active' : '' }}"
                                   href="{{ route('peminjamen.index') }}">
                                    <i class="fas fa-hand-holding-heart"></i>
                                    Peminjaman
                                </a>
                            </li>

                            {{-- ✅ MENU LOG AKTIVITAS — AKTIF --}}
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('logs.*') ? 'active' : '' }}"
                                   href="{{ route('logs.index') }}">
                                    <i class="fas fa-history"></i>
                                    Log Aktivitas
                                </a>
                            </li>

                        @else

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('siswa.portal') ? 'active' : '' }}"
                                   href="{{ route('siswa.portal') }}">
                                    <i class="fas fa-home"></i>
                                    Beranda
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('siswa.books') ? 'active' : '' }}"
                                   href="{{ route('siswa.books') }}">
                                    <i class="fas fa-book"></i>
                                    Koleksi Buku
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('siswa.peminjaman') ? 'active' : '' }}"
                                   href="{{ route('siswa.peminjaman') }}">
                                    <i class="fas fa-hand-holding-heart"></i>
                                    Peminjaman
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('siswa.riwayat') ? 'active' : '' }}"
                                   href="{{ route('siswa.riwayat') }}">
                                    <i class="fas fa-history"></i>
                                    Riwayat
                                </a>
                            </li>

                        @endif

                    @endauth

                </ul>


                <!-- USER -->
                <ul class="navbar-nav ms-auto user-kanan">

                    @auth

                        <li class="nav-item dropdown">

                            <a class="dropdown-toggle user-toggle"
                               href="#"
                               role="button"
                               data-bs-toggle="dropdown">

                                <div class="user-avatar-cerah">
                                    {{ Str::substr(Auth::user()->name, 0, 1) }}
                                </div>

                                <span class="user-name">
                                    {{ Auth::user()->name }}
                                </span>

                                <span class="user-role {{ Auth::user()->isAdmin() ? 'role-admin' : 'role-siswa' }}">
                                    {{ Auth::user()->isAdmin() ? 'Admin' : 'Siswa' }}
                                </span>

                            </a>

                            <ul class="dropdown-menu dropdown-cerah dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i>
                                            Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>

                        </li>

                    @else

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt"></i>
                                Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus"></i>
                                Register
                            </a>
                        </li>

                    @endauth

                </ul>

            </div>

        </div>

    </nav>


    <!-- =====================================================
         CONTENT
    ====================================================== -->

    <div class="container py-4">

        @if(session('success'))
            <div class="alert alert-premium alert-premium-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-premium alert-premium-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')

    </div>


    <!-- =====================================================
         FOOTER
    ====================================================== -->

    <footer class="footer-premium">
        <div class="container text-center">
            <p class="footer-text">
                &copy; {{ date('Y') }} Perpustakaan Digital
            </p>
        </div>
    </footer>


    <!-- JAVASCRIPT -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 600,
            once: true,
            offset: 50
        });
    </script>

    @yield('scripts')

    {{-- ✅ STACK SCRIPTS UNTUK JS KUSTOM PER-HALAMAN --}}
    @stack('scripts')

    @include('components.confirm-modal')

</body>
</html>