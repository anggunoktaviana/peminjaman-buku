@extends('layouts.landing')

@section('title', 'Perpustakaan Digital - Setiap Buku Adalah Pintu ke Dunia Baru')

@section('content')

{{-- ============================================================
     ARRAY BUKU MANUAL - EDIT DI SINI UNTUK GANTI BUKU
============================================================ --}}
@php
    $bukuManual = [
        [
            'judul' => 'Friend',
            'penulis' => 'Andrea Hirata',
            'foto' => 'https://i.pinimg.com/736x/88/c1/ee/88c1ee9fde0e4be693dca35831a5ce2f.jpg',
            'stok' => 5,
            'status' => 'tersedia',
            'kategori' => 'Fiksi',
            'isbn' => '9789793062795',
            'deskripsi' => 'Kisah persahabatan yang mengharukan antara dua sahabat yang tumbuh dewasa bersama. Sebuah cerita tentang kesetiaan, mimpi, dan arti sahabat sejati yang akan bertahan selamanya.',
        ],
        [
            'judul' => 'When we collide',
            'penulis' => 'Pramoedya Ananta Toer',
            'foto' => 'https://i.pinimg.com/736x/83/0d/61/830d61ae00947faf2c469ad4c531307a.jpg',
            'stok' => 3,
            'status' => 'tersedia',
            'kategori' => 'Fiksi',
            'isbn' => '9789799731234',
            'deskripsi' => 'Ketika dua dunia yang berbeda bertabrakan, sebuah kisah cinta yang rumit pun dimulai. Novel ini mengisahkan tentang takdir, pilihan, dan keberanian untuk mengikuti kata hati.',
        ],
        [
            'judul' => 'Dia Semesta',
            'penulis' => 'James Clear',
            'foto' => 'https://i.pinimg.com/736x/e8/85/b2/e885b2df3e904044bd77a4cdd40fdbf8.jpg',
            'stok' => 4,
            'status' => 'tersedia',
            'kategori' => 'Pengembangan Diri',
            'isbn' => '9786020633176',
            'deskripsi' => 'Buku ini mengajak pembaca untuk menemukan makna hidup melalui kebiasaan kecil yang konsisten. Sebuah panduan praktis untuk menjadi versi terbaik dari diri sendiri setiap hari.',
        ],
        [
            'judul' => 'Jika kita pernah',
            'penulis' => 'Yuval Noah Harari',
            'foto' => 'https://i.pinimg.com/1200x/e9/a8/42/e9a8429e4ab3c4f24c43ba6b670124b2.jpg',
            'stok' => 2,
            'status' => 'tersedia',
            'kategori' => 'Sejarah',
            'isbn' => '9786024246945',
            'deskripsi' => 'Perjalanan panjang manusia dari zaman purba hingga era modern. Buku ini membahas bagaimana Homo sapiens menjadi spesies dominan di bumi dan apa artinya bagi masa depan kita.',
        ],
        [
            'judul' => 'Kita dan waktu',
            'penulis' => 'LiyeTere ',
            'foto' => 'https://i.pinimg.com/736x/48/f7/b3/48f7b33d86a02a56624bfc4e2b1d2ef9.jpg',
            'stok' => 4,
            'status' => 'tersedia',
            'kategori' => 'Fiksi',
            'isbn' => '9786020822228',
            'deskripsi' => 'Sebuah novel reflektif tentang waktu yang terus berjalan dan kenangan yang tak pernah pudar. Kisah tentang kehilangan, penerimaan, dan cinta yang melampaui waktu.',
        ],
        [
            'judul' => 'Kawan atau lawan',
            'penulis' => 'Dee Lestari',
            'foto' => 'https://i.pinimg.com/1200x/c4/11/42/c41142d1d613f443540017c9f9edad93.jpg',
            'stok' => 4,
            'status' => 'tersedia',
            'kategori' => 'Fiksi',
            'isbn' => '9789797807891',
            'deskripsi' => 'Persaingan, ambisi, dan persahabatan yang diuji. Novel ini mengisahkan tentang pilihan sulit antara mempertahankan persahabatan atau mengejar mimpi pribadi.',
        ],
        [
            'judul' => 'Tuan seorang putri',
            'penulis' => 'Tere Liye',
            'foto' => 'https://i.pinimg.com/736x/b6/44/84/b644848b5a8123603c55e9bab8d70902.jpg',
            'stok' => 3,
            'status' => 'tersedia',
            'kategori' => 'Romansa',
            'isbn' => '9786020333787',
            'deskripsi' => 'Kisah cinta seorang pangeran dan putri yang harus melewati berbagai rintangan. Sebuah dongeng modern tentang keberanian, pengorbanan, dan cinta sejati.',
        ],
        [
            'judul' => 'Bukan tercipta untukmu',
            'penulis' => 'Suzanne Collins',
            'foto' => 'https://i.pinimg.com/736x/af/be/48/afbe489a5d33d11dd9452cf36bd6da2c.jpg',
            'stok' => 3,
            'status' => 'tersedia',
            'kategori' => 'Fiksi',
            'isbn' => '9780439023481',
            'deskripsi' => 'Dalam dunia yang penuh persaingan, seorang gadis harus bertarung untuk bertahan hidup. Kisah tentang keberanian, pengorbanan, dan harapan di tengah kekejaman.',
        ],
        [
            'judul' => 'My dear',
            'penulis' => 'Ahmad Fuadi',
            'foto' => 'https://i.pinimg.com/1200x/c2/60/b7/c260b7d964ef81b6b522ee5742cde640.jpg',
            'stok' => 6,
            'status' => 'tersedia',
            'kategori' => 'Romansa',
            'isbn' => '9786020333189',
            'deskripsi' => 'Surat-surat cinta yang tak pernah terkirim, kenangan yang tak pernah pudar. Sebuah kisah tentang cinta yang tak terucap dan harapan yang tetap hidup.',
        ],
        [
            'judul' => 'Path: Noah Inara',
            'penulis' => 'Ahmad Tohari',
            'foto' => 'https://i.pinimg.com/1200x/2c/68/8a/2c688a5c3d5cece5faed493b07b132e3.jpg',
            'stok' => 2,
            'status' => 'tersedia',
            'kategori' => 'Romansa',
            'isbn' => '9789792266778',
            'deskripsi' => 'Dua jiwa yang terpisah oleh keadaan, namun takdir terus mempertemukan mereka. Perjalanan cinta yang penuh liku antara Noah dan Inara.',
        ],
        [
            'judul' => 'You are my forever',
            'penulis' => 'Eka Kurniawan',
            'foto' => 'https://i.pinimg.com/736x/6f/85/28/6f85289ad7d47bae3bf293025c689587.jpg',
            'stok' => 3,
            'status' => 'tersedia',
            'kategori' => 'Romansa',
            'isbn' => '9786020318838',
            'deskripsi' => 'Janji seumur hidup yang diikrarkan di bawah langit senja. Kisah tentang cinta yang tak lekang oleh waktu dan komitmen yang abadi.',
        ],
        [
            'judul' => 'Cerita kita',
            'penulis' => 'Rick Riordan',
            'foto' => 'https://i.pinimg.com/736x/3e/76/25/3e76259289e33dbbbac6bab7ae291942.jpg',
            'stok' => 6,
            'status' => 'tersedia',
            'kategori' => 'Fiksi',
            'isbn' => '9781423103349',
            'deskripsi' => 'Petualangan seru seorang remaja yang menemukan bahwa dirinya adalah anak dewa. Dunia mitologi Yunani yang penuh kejutan dan persahabatan.',
        ],
    ];
@endphp

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('landing') }}">
            <span class="brand-icon"><i class="fas fa-book-open"></i></span>
            <span class="brand-text">Perpustakaan <span class="brand-light">Digital</span></span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="#features">Fitur</a></li>
                <li class="nav-item"><a class="nav-link" href="#howto">Cara Kerja</a></li>
                <li class="nav-item"><a class="nav-link" href="#categories">Kategori</a></li>
                <li class="nav-item"><a class="nav-link" href="#books">Koleksi</a></li>
                <li class="nav-item"><a class="nav-link" href="#new-arrivals">Terbaru</a></li>
                <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
            </ul>
            <div class="nav-actions">
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('books.index') }}" class="btn-nav-primary">
                            <i class="fas fa-th-large"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('siswa.portal') }}" class="btn-nav-primary">
                            <i class="fas fa-home"></i> Portal Saya
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-nav-ghost">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-nav-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-nav-primary">
                        Daftar <i class="fas fa-arrow-right"></i>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center" style="min-height: 88vh; padding: 120px 0 60px;">

            {{-- KOLOM KIRI --}}
            <div class="col-lg-5">
                <div class="hero-pill">
                    <span class="pill-dot"></span>
                    <span>Platform perpustakaan digital</span>
                </div>

                <h1 class="hero-h1">
                    Setiap buku adalah<br>
                    <span class="h1-highlight" id="typed-text"></span><span class="typed-cursor">|</span>
                </h1>

                <p class="hero-p">
                    Akses ribuan koleksi buku digital dari berbagai genre.
                    Pinjam, baca, dan kembalikan dengan sistem yang praktis dan aman.
                </p>

                <div class="hero-btns">
                    <a href="{{ Auth::check() && Auth::user()->isSiswa() ? route('siswa.portal') : route('login') }}" class="btn-primary">
                        <i class="fas fa-book-open"></i> Mulai Pinjam
                    </a>
                    <a href="{{ route('katalog') }}" class="btn-secondary">
                        Lihat Katalog <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="hero-trust">
                    <div class="trust-text">
                        Dipercaya <strong>{{ number_format(\App\Models\Siswa::where('status', 'aktif')->count(), 0, ',', '.') }}+</strong> pembaca aktif
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN — CAROUSEL --}}
            <div class="col-lg-7 mt-5 mt-lg-0">
                @php
                    $carouselBooks = collect($bukuManual)->take(5);
                    $mid = floor($carouselBooks->count() / 2);
                @endphp

                <div class="book-carousel">
                    <div class="carousel-stage">
                        <div class="carousel-track" id="carouselTrack">
                            @foreach($carouselBooks as $index => $book)
                                <div class="carousel-slide {{ $index == $mid ? 'is-active' : '' }}"
                                     data-judul="{{ $book['judul'] }}"
                                     data-penulis="{{ $book['penulis'] }}">
                                    <img src="{{ $book['foto'] }}"
                                         alt="{{ $book['judul'] }}"
                                         loading="lazy"
                                         onerror="this.src='https://via.placeholder.com/200x300/c97a92/ffffff?text='+encodeURIComponent('{{ $book['judul'] }}')">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                @php
                    $activeBook = $carouselBooks->values()->get($mid);
                @endphp
                <div class="carousel-info" id="carouselInfo">
                    <h4 id="carouselTitle">{{ $activeBook['judul'] ?? 'Koleksi Buku' }}</h4>
                    <p id="carouselAuthor">{{ $activeBook['penulis'] ?? 'Penulis' }}</p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Stats Strip -->
<section class="stats-strip">
    <div class="container">
        <div class="stats-strip-grid">
            <div class="stats-strip-item">
                <div class="stats-strip-icon"><i class="fas fa-book"></i></div>
                <div>
                    <div class="stats-strip-val"><span class="count" data-target="{{ count($bukuManual) }}">0</span>+</div>
                    <div class="stats-strip-lbl">Koleksi Buku</div>
                </div>
            </div>
            <div class="stats-strip-item">
                <div class="stats-strip-icon"><i class="fas fa-hand-holding-heart"></i></div>
                <div>
                    <div class="stats-strip-val"><span class="count" data-target="{{ \App\Models\Peminjaman::count() }}">0</span>+</div>
                    <div class="stats-strip-lbl">Transaksi Selesai</div>
                </div>
            </div>
            <div class="stats-strip-item">
                <div class="stats-strip-icon"><i class="fas fa-star"></i></div>
                <div>
                    @php
                        use App\Models\Rating;
                        $avgRating = Rating::rataRata();
                        $avgRating = $avgRating > 0 ? round($avgRating, 1) : 0;
                    @endphp

                    <div class="stats-strip-val">
                        {{ number_format($avgRating, 1) }}
                    </div>
                    <div class="stats-strip-lbl">Rating Pengguna</div>
                </div>
            </div>
            <div class="stats-strip-item">
                <div class="stats-strip-icon"><i class="fas fa-clock"></i></div>
                <div>
                    <div class="stats-strip-val">24/7</div>
                    <div class="stats-strip-lbl">Akses Nonstop</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section id="features" class="sect">
    <div class="container">
        <div class="sect-head">
            <span class="sect-tag">Fitur</span>
            <h2 class="sect-h2">
                Semua yang kamu butuhkan<br>untuk <em>pengalaman membaca</em> terbaik.
            </h2>
            <p class="sect-p">
                Fitur lengkap untuk mengelola koleksi dan peminjaman buku — mudah, cepat, dan menyenangkan.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feat-card">
                    <div class="feat-icn"><i class="fas fa-search"></i></div>
                    <h5>Pencarian Cepat</h5>
                    <p>Temukan buku berdasarkan judul, penulis, atau ISBN dalam hitungan detik.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feat-card">
                    <div class="feat-icn"><i class="fas fa-hand-holding-heart"></i></div>
                    <h5>Pinjam Praktis</h5>
                    <p>Proses peminjaman hanya dengan beberapa klik, tanpa perlu antre.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feat-card">
                    <div class="feat-icn"><i class="fas fa-chart-line"></i></div>
                    <h5>Riwayat Lengkap</h5>
                    <p>Pantau semua peminjaman dan pengembalian Anda secara real-time.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feat-card">
                    <div class="feat-icn"><i class="fas fa-bell"></i></div>
                    <h5>Pengingat Otomatis</h5>
                    <p>Dapatkan notifikasi sebelum tenggat waktu pengembalian buku.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feat-card">
                    <div class="feat-icn"><i class="fas fa-shield-halved"></i></div>
                    <h5>Aman Terenkripsi</h5>
                    <p>Data Anda dilindungi dengan enkripsi standar industri perbankan.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feat-card">
                    <div class="feat-icn"><i class="fas fa-mobile-screen"></i></div>
                    <h5>Multi-Device</h5>
                    <p>Akses dari desktop, tablet, atau smartphone kapan saja dan di mana saja.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CARA KERJA -->
<section id="howto" class="sect sect-alt">
    <div class="container">
        <div class="sect-head">
            <span class="sect-tag">Cara Kerja</span>
            <h2 class="sect-h2">
                Pinjam buku <em>hanya</em> dalam 4 langkah.
            </h2>
            <p class="sect-p">
                Tidak perlu antre, tidak perlu ribet. Semua bisa dilakukan online dalam hitungan menit.
            </p>
        </div>

        <div class="steps-wrap">
            <div class="steps-line" aria-hidden="true"></div>

            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-num">01</div>
                        <div class="step-icn step-icn-blue">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h5 class="step-title">Daftar Akun</h5>
                        <p class="step-desc">
                            Cukup dengan NIS dan email sekolah. Gratis, cepat, tanpa biaya.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-num">02</div>
                        <div class="step-icn step-icn-pink">
                            <i class="fas fa-search"></i>
                        </div>
                        <h5 class="step-title">Cari Buku</h5>
                        <p class="step-desc">
                            Jelajahi ribuan koleksi berdasarkan judul, penulis, atau kategori.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-num">03</div>
                        <div class="step-icn step-icn-blue">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <h5 class="step-title">Pinjam Online</h5>
                        <p class="step-desc">
                            Klik tombol pinjam, dan buku langsung tercatat di akun Anda.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card">
                        <div class="step-num">04</div>
                        <div class="step-icn step-icn-pink">
                            <i class="fas fa-rotate-left"></i>
                        </div>
                        <h5 class="step-title">Kembalikan</h5>
                        <p class="step-desc">
                            Kembalikan sebelum tenggat waktu. Dapat notifikasi otomatis.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI -->
@php
    $kategoriMeta = [
        'Fiksi'             => ['ikon' => 'fa-feather-alt', 'warna' => 'blue'],
        'Non-Fiksi'         => ['ikon' => 'fa-book-open',   'warna' => 'pink'],
        'Sains'             => ['ikon' => 'fa-flask',       'warna' => 'blue'],
        'Sejarah'           => ['ikon' => 'fa-landmark',    'warna' => 'pink'],
        'Komik'             => ['ikon' => 'fa-mask',        'warna' => 'blue'],
        'Pengembangan Diri' => ['ikon' => 'fa-seedling',    'warna' => 'pink'],
        'Romansa'           => ['ikon' => 'fa-heart',       'warna' => 'pink'],
        'Misteri'           => ['ikon' => 'fa-search',      'warna' => 'blue'],
        'Fantasi'           => ['ikon' => 'fa-dragon',      'warna' => 'blue'],
        'Biografi'          => ['ikon' => 'fa-user-tie',    'warna' => 'pink'],
    ];

    $jumlahPerKategori = [];
    foreach ($bukuManual as $b) {
        $kat = $b['kategori'] ?? 'Fiksi';
        if (!isset($jumlahPerKategori[$kat])) $jumlahPerKategori[$kat] = 0;
        $jumlahPerKategori[$kat]++;
    }
    arsort($jumlahPerKategori);
@endphp

@if(count($jumlahPerKategori) > 0)
<section id="categories" class="sect">
    <div class="container">
        <div class="sect-head">
            <span class="sect-tag">Kategori</span>
            <h2 class="sect-h2">
                Jelajahi buku <em>sesuai</em> minatmu.
            </h2>
            <p class="sect-p">
                Dari fiksi hingga sains, temukan genre favoritmu dan mulai petualangan baru.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($jumlahPerKategori as $namaKategori => $jumlah)
                @php
                    $meta = $kategoriMeta[$namaKategori] ?? ['ikon' => 'fa-book', 'warna' => 'blue'];
                @endphp
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="cat-link" onclick="filterByCategory('{{ $namaKategori }}')" style="cursor: pointer;">
                        <div class="cat-card">
                            <div class="cat-icn cat-icn-{{ $meta['warna'] }}">
                                <i class="fas {{ $meta['ikon'] }}"></i>
                            </div>
                            <h5 class="cat-name">{{ $namaKategori }}</h5>
                            <p class="cat-count">{{ $jumlah }} buku</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Books Collection -->
<section id="books" class="sect sect-alt">
    <div class="container">
        <div class="sect-head-flex">
            <div>
                <span class="sect-tag">Koleksi</span>
                <h2 class="sect-h2-left">Semua <em>koleksi</em><br>yang tersedia hari ini.</h2>
            </div>
            <a href="{{ route('katalog') }}" class="btn-view-all">
                Lihat Semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($bukuManual as $index => $book)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <button type="button" class="book-link-btn" onclick="openBookDetail({{ $index }})">
                    <div class="book-c">
                        <div class="book-c-img">
                            <img src="{{ $book['foto'] }}"
                                 alt="{{ $book['judul'] }}"
                                 loading="lazy"
                                 onerror="this.src='https://via.placeholder.com/300x400/c97a92/ffffff?text='+encodeURIComponent('{{ $book['judul'] }}')">
                            <div class="book-c-badge">{{ $book['status'] == 'tersedia' ? 'Tersedia' : 'Dipinjam' }}</div>
                            <div class="book-c-hover">
                                <span><i class="fas fa-eye"></i> Lihat Detail</span>
                            </div>
                        </div>
                        <div class="book-c-info">
                            <h6>{{ $book['judul'] }}</h6>
                            <p>{{ $book['penulis'] }}</p>
                            <div class="book-c-footer">
                                <span class="book-c-stok"><i class="fas fa-layer-group"></i> Stok {{ $book['stok'] }}</span>
                                <i class="fas fa-arrow-right book-c-arrow"></i>
                            </div>
                        </div>
                    </div>
                </button>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- BUKU TERBARU -->
@php
    $newBooks = collect($bukuManual)->take(5);
    $featured = $newBooks->first();
    $others = $newBooks->skip(1);
@endphp

@if($featured)
<section id="new-arrivals" class="sect">
    <div class="container">
        <div class="sect-head-flex">
            <div>
                <span class="sect-tag">Terbaru</span>
                <h2 class="sect-h2-left">Buku paling <em>baru</em><br>yang baru ditambahkan.</h2>
            </div>
            <a href="{{ route('katalog') }}" class="btn-view-all">
                Lihat Semua <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <button type="button" class="book-link-btn" onclick="openBookDetail(0)">
                    <div class="pop-featured">
                        <div class="pop-featured-cover">
                            <img src="{{ $featured['foto'] }}"
                                 alt="{{ $featured['judul'] }}"
                                 loading="lazy"
                                 onerror="this.src='https://via.placeholder.com/400x500/c97a92/ffffff?text='+encodeURIComponent('{{ $featured['judul'] }}')">
                            <div class="pop-rank-badge">
                                <i class="fas fa-sparkles"></i> Baru Ditambahkan
                            </div>
                        </div>
                        <div class="pop-featured-body">
                            <h4 class="pop-featured-title">{{ $featured['judul'] }}</h4>
                            <p class="pop-featured-author">oleh {{ $featured['penulis'] }}</p>
                            <p class="pop-featured-desc">
                                Koleksi terbaru yang tersedia di perpustakaan digital kami.
                            </p>
                            <div class="pop-featured-meta">
                                <span class="pop-meta-item">
                                    <i class="fas fa-layer-group"></i> Stok {{ $featured['stok'] }}
                                </span>
                                <span class="pop-meta-item">
                                    <i class="fas fa-check-circle"></i> {{ $featured['status'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                </button>
            </div>

            <div class="col-lg-7">
                <div class="pop-list">
                    @foreach($others as $index => $book)
                    <button type="button" class="book-link-btn" onclick="openBookDetail({{ $index + 1 }})" style="width: 100%;">
                        <div class="pop-item">
                            <div class="pop-item-rank">{{ $index + 2 }}</div>
                            <div class="pop-item-cover">
                                <img src="{{ $book['foto'] }}"
                                     alt="{{ $book['judul'] }}"
                                     loading="lazy"
                                     onerror="this.src='https://via.placeholder.com/100x150/c97a92/ffffff?text=Book'">
                            </div>
                            <div class="pop-item-info">
                                <h6 class="pop-item-title">{{ $book['judul'] }}</h6>
                                <p class="pop-item-author">{{ $book['penulis'] }}</p>
                                <div class="pop-item-rating">
                                    <span>Stok {{ $book['stok'] }}</span>
                                </div>
                            </div>
                            <div class="pop-item-stats">
                                <div class="pop-item-count">
                                    <i class="fas fa-check-circle"></i> {{ $book['status'] }}
                                </div>
                                <i class="fas fa-arrow-right pop-item-arrow"></i>
                            </div>
                        </div>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- About -->
@php
    $sampleSiswa = \App\Models\Siswa::where('status', 'aktif')->inRandomOrder()->first();
@endphp

<section id="about" class="sect sect-alt">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="sect-tag">Tentang</span>
                <h2 class="sect-h2" style="text-align: left;">Membaca jadi <em>lebih mudah</em> dengan teknologi.</h2>
                <p class="sect-p" style="text-align: left; margin: 0 0 32px;">
                    Kami percaya setiap orang berhak mengakses buku dengan mudah. Karena itu kami membangun
                    platform yang praktis, cepat, dan menyenangkan untuk semua.
                </p>

                <div class="check-list">
                    <div class="check-item">
                        <span class="check-icn"><i class="fas fa-check"></i></span>
                        <div>
                            <h6>Tanpa Antre</h6>
                            <p>Pinjam buku kapan saja, dari mana saja</p>
                        </div>
                    </div>
                    <div class="check-item">
                        <span class="check-icn"><i class="fas fa-check"></i></span>
                        <div>
                            <h6>Riwayat Otomatis</h6>
                            <p>Setiap transaksi tercatat rapi dan aman</p>
                        </div>
                    </div>
                    <div class="check-item">
                        <span class="check-icn"><i class="fas fa-check"></i></span>
                        <div>
                            <h6>Gratis untuk Siswa</h6>
                            <p>Cukup daftar dengan NIS, langsung bisa akses</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="about-visual">
                    <div class="about-card">
                        <div class="about-card-top">
                            <div class="about-avatar">{{ strtoupper(substr($sampleSiswa->nama ?? 'D', 0, 1)) }}</div>
                            <div class="about-info">
                                <div class="about-name">{{ $sampleSiswa->nama ?? 'Siswa Contoh' }}</div>
                                <div class="about-role">{{ $sampleSiswa->kelas ?? 'XII IPA 1' }} • {{ $sampleSiswa->jurusan ?? 'Siswa' }}</div>
                            </div>
                            <span class="about-status"><span class="status-dot"></span> Aktif</span>
                        </div>
                        <div class="about-stats">
                            <div class="about-stat">
                                <div class="about-stat-val">3</div>
                                <div class="about-stat-lbl">Buku Dipinjam</div>
                            </div>
                            <div class="about-stat">
                                <div class="about-stat-val">12</div>
                                <div class="about-stat-lbl">Total Peminjaman</div>
                            </div>
                            <div class="about-stat">
                                <div class="about-stat-val about-stat-val-green">0</div>
                                <div class="about-stat-lbl">Terlambat</div>
                            </div>
                        </div>
                        <div class="about-books">
                            @foreach(collect($bukuManual)->take(2) as $bIndex => $b)
                            <div class="about-book">
                                <div class="about-book-cover" style="background: {{ $bIndex == 0 ? '#4a7ba8' : '#c97a92' }};"></div>
                                <div class="about-book-info">
                                    <div class="about-book-title">{{ $b['judul'] }}</div>
                                    <div class="about-book-sub">
                                        <i class="fas fa-clock"></i> Kembali dalam {{ rand(3, 7) }} hari
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section id="faq" class="sect sect-alt">
    <div class="container">
        <div class="faq-wrap">
            <div class="row g-5 align-items-start">
                <div class="col-lg-4">
                    <div class="faq-head">
                        <span class="sect-tag">FAQ</span>
                        <h2 class="sect-h2" style="text-align: left;">
                            Pertanyaan yang <em>sering</em> diajukan.
                        </h2>
                        <p class="sect-p" style="text-align: left; margin-bottom: 24px;">
                            Tidak menemukan jawaban yang kamu cari? Hubungi tim kami, kami siap membantu.
                        </p>
                        <a href="#" class="btn-contact">
                            <i class="fas fa-headset"></i> Hubungi Kami
                        </a>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="faq-list" id="faqList">

                        <div class="faq-item">
                            <button class="faq-question" type="button">
                                <span class="faq-icon"><i class="fas fa-plus"></i></span>
                                <span class="faq-text">Berapa lama masa pinjam buku?</span>
                            </button>
                            <div class="faq-answer">
                                <p>Masa pinjam standar adalah <strong>7 hari</strong> untuk siswa dan <strong>14 hari</strong> untuk guru. Anda bisa memperpanjang 1 kali jika buku belum dikembalikan.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-question" type="button">
                                <span class="faq-icon"><i class="fas fa-plus"></i></span>
                                <span class="faq-text">Apa yang terjadi jika saya terlambat mengembalikan?</span>
                            </button>
                            <div class="faq-answer">
                                <p>Anda akan mendapat <strong>notifikasi otomatis</strong> H-1 sebelum tenggat. Jika terlambat, akun akan dibekukan sementara sampai buku dikembalikan.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-question" type="button">
                                <span class="faq-icon"><i class="fas fa-plus"></i></span>
                                <span class="faq-text">Berapa banyak buku yang bisa saya pinjam sekaligus?</span>
                            </button>
                            <div class="faq-answer">
                                <p>Anda dapat meminjam <strong>maksimal 3 buku</strong> secara bersamaan. Setelah salah satu dikembalikan, Anda bisa meminjam lagi.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-question" type="button">
                                <span class="faq-icon"><i class="fas fa-plus"></i></span>
                                <span class="faq-text">Apakah ada biaya untuk menggunakan platform ini?</span>
                            </button>
                            <div class="faq-answer">
                                <p><strong>100% gratis</strong> untuk semua siswa yang terdaftar di sekolah mitra. Tidak ada biaya pendaftaran, biaya bulanan, atau biaya tersembunyi.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-question" type="button">
                                <span class="faq-icon"><i class="fas fa-plus"></i></span>
                                <span class="faq-text">Bagaimana cara reset password saya?</span>
                            </button>
                            <div class="faq-answer">
                                <p>Klik <strong>"Lupa Password"</strong> di halaman login, masukkan email terdaftar, dan kami akan mengirim link reset ke email Anda dalam 1-2 menit.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <button class="faq-question" type="button">
                                <span class="faq-icon"><i class="fas fa-plus"></i></span>
                                <span class="faq-text">Apakah saya bisa membaca buku secara offline?</span>
                            </button>
                            <div class="faq-answer">
                                <p>Saat ini akses buku memerlukan koneksi internet. Fitur baca offline sedang dalam pengembangan dan akan segera hadir.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="sect">
    <div class="container">
        <div class="cta">
            <div class="cta-decoration cta-deco-1"></div>
            <div class="cta-decoration cta-deco-2"></div>
            <div class="cta-inner">
                <span class="cta-tag">Mulai Gratis</span>
                <h2>Siap mulai membaca<br>hari ini?</h2>
                <p>Daftar sekarang dan nikmati akses ke ribuan koleksi buku digital.</p>
                <div class="cta-btns">
                    <a href="{{ Auth::check() && Auth::user()->isSiswa() ? route('siswa.portal') : route('register') }}" class="btn-white">
                        Daftar Sekarang <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="{{ route('katalog') }}" class="btn-ghost-white">
                        Jelajahi Katalog
                    </a>
                </div>
                <div class="cta-note">
                    <i class="fas fa-shield-halved"></i> Gratis selamanya untuk siswa
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="ft">
    <div class="container">
        <div class="row g-5 py-5">
            <div class="col-lg-4">
                <div class="ft-brand">
                    <span class="brand-icon"><i class="fas fa-book-open"></i></span>
                    <span class="brand-text">Perpustakaan <span class="brand-light">Digital</span></span>
                </div>
                <p class="ft-desc">Platform peminjaman buku digital terbaik untuk sekolah dan komunitas.</p>
                <div class="ft-social">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="ft-h">Produk</h6>
                <ul class="ft-ul">
                    <li><a href="#features">Fitur</a></li>
                    <li><a href="#howto">Cara Kerja</a></li>
                    <li><a href="#categories">Kategori</a></li>
                    <li><a href="#books">Koleksi</a></li>
                    <li><a href="{{ route('katalog') }}">Katalog</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="ft-h">Bantuan</h6>
                <ul class="ft-ul">
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="#">Panduan</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="ft-h">Legal</h6>
                <ul class="ft-ul">
                    <li><a href="#">Syarat</a></li>
                    <li><a href="#">Privasi</a></li>
                    <li><a href="#">Lisensi</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="ft-h">Hubungi</h6>
                <ul class="ft-ul">
                    <li><i class="fas fa-envelope"></i> admin@perpustakaan.id</li>
                    <li><i class="fas fa-phone"></i> 0812-3456-7890</li>
                </ul>
            </div>
        </div>
        <div class="ft-bottom">
            <div>&copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.</div>
            <div>Made with <i class="fas fa-heart" style="color: #c97a92;"></i> in Indonesia</div>
        </div>
    </div>
</footer>

<!-- ==================== MODAL DETAIL BUKU ==================== -->
<div class="book-modal" id="bookModal" onclick="closeBookDetail(event)">
    <div class="book-modal-inner" onclick="event.stopPropagation();">
        <button type="button" class="book-modal-close" onclick="closeBookDetail(event)">
            <i class="fas fa-times"></i>
        </button>

        <div class="row g-4 align-items-center">
            <div class="col-lg-5">
                <div class="book-modal-cover">
                    <img id="modalCover" src="" alt="Cover Buku">
                </div>
            </div>

            <div class="col-lg-7">
                <div class="book-modal-info">
                    <span class="book-modal-cat" id="modalKategori">Kategori</span>
                    <h3 class="book-modal-title" id="modalTitle">Judul Buku</h3>
                    <p class="book-modal-author" id="modalAuthor">oleh Penulis</p>

                    <div class="book-modal-meta">
                        <div class="book-modal-meta-item">
                            <i class="fas fa-barcode"></i>
                            <div>
                                <span class="meta-label">ISBN</span>
                                <span class="meta-val" id="modalIsbn">-</span>
                            </div>
                        </div>
                        <div class="book-modal-meta-item">
                            <i class="fas fa-layer-group"></i>
                            <div>
                                <span class="meta-label">Stok</span>
                                <span class="meta-val" id="modalStok">-</span>
                            </div>
                        </div>
                        <div class="book-modal-meta-item">
                            <i class="fas fa-circle-check"></i>
                            <div>
                                <span class="meta-label">Status</span>
                                <span class="meta-val" id="modalStatus">-</span>
                            </div>
                        </div>
                    </div>

                    <div class="book-modal-desc">
                        <h6>Deskripsi</h6>
                        <p id="modalDesc">Deskripsi buku akan tampil di sini...</p>
                    </div>

                    <div class="book-modal-btns">
                        <a href="{{ Auth::check() && Auth::user()->isSiswa() ? route('siswa.portal') : route('login') }}" class="btn-modal-primary">
                            <i class="fas fa-hand-holding-heart"></i> Pinjam Sekarang
                        </a>
                        <button type="button" class="btn-modal-ghost" onclick="closeBookDetail(event)">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ==================== FONTS ==================== */
@import url('https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700;9..144,800;9..144,900&family=Inter:wght@400;500;600;700&display=swap');

/* ==================== VARIABLES ==================== */
:root {
    --ink: #1e2a3a;
    --ink-2: #3a4a5e;
    --muted: #7a8899;
    --muted-2: #aab5c2;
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

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background-color: var(--bg);
    color: var(--ink);
    -webkit-font-smoothing: antialiased;
}

h1, h2, h3, h4, h5, h6,
.hero-h1, .sect-h2, .sect-h2-left, .cta h2 {
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 600;
}

.sect-h2 em,
.sect-h2-left em {
    color: var(--primary);
    font-style: italic;
    font-weight: 500;
}

/* ==================== NAVBAR ==================== */
#mainNavbar {
    background: rgba(253, 251, 246, 0.98);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-bottom: 1px solid transparent;
    padding: 18px 0;
    transition: all 0.3s ease;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    width: 100%;
    z-index: 1030;
}
#mainNavbar.scrolled {
    padding: 12px 0;
    border-bottom-color: var(--line);
    box-shadow: 0 4px 20px rgba(74, 123, 168, 0.08);
}
.navbar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}
.brand-icon {
    width: 36px;
    height: 36px;
    background: var(--primary);
    color: #fff;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}
.brand-text {
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 700;
    font-size: 1.15rem;
    color: var(--ink);
    letter-spacing: -0.3px;
}
.brand-light { color: var(--accent-2); font-weight: 400; font-style: italic; }
#mainNavbar .nav-link {
    color: var(--ink-2) !important;
    font-weight: 500;
    font-size: 0.88rem;
    padding: 8px 14px !important;
    border-radius: 6px;
    transition: all 0.2s;
}
#mainNavbar .nav-link:hover {
    color: var(--primary) !important;
    background: rgba(74, 123, 168, 0.08);
}
.nav-actions { display: flex; align-items: center; gap: 8px; }
.btn-nav-ghost {
    background: transparent;
    color: var(--ink-2);
    border: none;
    padding: 8px 16px;
    font-weight: 500;
    font-size: 0.9rem;
    text-decoration: none;
    border-radius: 6px;
    transition: all 0.2s;
    cursor: pointer;
}
.btn-nav-ghost:hover { background: rgba(74, 123, 168, 0.08); color: var(--primary); }
.btn-nav-primary {
    background: var(--primary);
    color: #fff;
    padding: 10px 22px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.88rem;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-nav-primary:hover {
    color: #fff;
    background: var(--primary-2);
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(74, 123, 168, 0.3);
}
.navbar-toggler { color: var(--ink); font-size: 20px; padding: 4px 8px; }
.navbar-toggler:focus { box-shadow: none; }

/* ==================== HERO ==================== */
.hero { position: relative; background: var(--bg); overflow: hidden; }
.hero-pill {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--pink-soft);
    border: 1px solid var(--line-2);
    padding: 8px 16px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 500;
    color: var(--accent-2);
    margin-bottom: 28px;
}
.pill-dot {
    width: 7px;
    height: 7px;
    background: var(--accent-2);
    border-radius: 50%;
    animation: pulse-pink 2s infinite;
}
@keyframes pulse-pink {
    0%, 100% { box-shadow: 0 0 0 0 rgba(201, 122, 146, 0.6); }
    50% { box-shadow: 0 0 0 6px rgba(201, 122, 146, 0); }
}
.hero-h1 {
    font-size: 3.4rem;
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -1.5px;
    color: var(--ink);
    margin-bottom: 24px;
    min-height: 130px;
}
.h1-highlight { color: var(--accent-2); font-style: italic; font-weight: 500; }
.typed-cursor {
    display: inline-block;
    color: var(--accent-2);
    font-weight: 300;
    animation: cursorBlink 0.9s infinite;
    margin-left: 2px;
}
@keyframes cursorBlink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
.hero-p {
    font-size: 1.05rem;
    color: var(--ink-2);
    line-height: 1.75;
    max-width: 520px;
    margin-bottom: 36px;
    font-weight: 400;
}
.hero-btns { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 40px; }
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: var(--primary);
    color: #fff;
    padding: 15px 28px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.25s;
    border: none;
}
.btn-primary:hover {
    color: #fff;
    background: var(--primary-2);
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(74, 123, 168, 0.35);
}
.btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: transparent;
    color: var(--accent-2);
    padding: 15px 28px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.25s;
    border: 1.5px solid var(--accent-2);
}
.btn-secondary:hover {
    background: var(--accent-2);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(201, 122, 146, 0.3);
}
.hero-trust { display: flex; align-items: center; gap: 16px; }
.trust-text { font-size: 13px; color: var(--ink-2); font-weight: 500; }
.trust-text strong { color: var(--ink); }

/* ==================== BOOK CAROUSEL ==================== */
.book-carousel { position: relative; width: 100%; padding: 20px 0; background: transparent; overflow: visible; }
.carousel-stage {
    position: relative;
    width: 100%;
    height: 380px;
    perspective: 1400px;
    perspective-origin: 50% 50%;
}
.carousel-track { position: relative; width: 100%; height: 100%; transform-style: preserve-3d; }
.carousel-slide {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 200px;
    height: 300px;
    margin-left: -100px;
    margin-top: -150px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 20px 40px -10px rgba(74, 123, 168, 0.35);
    transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0;
    pointer-events: none;
    transform: translateX(0) scale(0.7) rotateY(0deg);
    z-index: 1;
    background: var(--bg-2);
}
.carousel-slide img { width: 100%; height: 100%; object-fit: cover; display: block; }
.carousel-slide.is-active {
    opacity: 1;
    transform: translateX(0) scale(1) rotateY(0deg);
    z-index: 10;
    box-shadow: 0 30px 60px -15px rgba(74, 123, 168, 0.5);
}
.carousel-slide.is-left-1 {
    opacity: 1;
    transform: translateX(-130px) scale(0.9) rotateY(25deg);
    z-index: 9;
    box-shadow: 0 20px 40px -10px rgba(74, 123, 168, 0.3);
}
.carousel-slide.is-right-1 {
    opacity: 1;
    transform: translateX(130px) scale(0.9) rotateY(-25deg);
    z-index: 9;
    box-shadow: 0 20px 40px -10px rgba(74, 123, 168, 0.3);
}
.carousel-slide.is-left-2 {
    opacity: 0.7;
    transform: translateX(-230px) scale(0.75) rotateY(35deg);
    z-index: 8;
}
.carousel-slide.is-right-2 {
    opacity: 0.7;
    transform: translateX(230px) scale(0.75) rotateY(-35deg);
    z-index: 8;
}
.carousel-slide.is-hidden { opacity: 0; transform: translateX(0) scale(0.5); z-index: 1; }
.carousel-info { text-align: center; margin-top: 16px; transition: opacity 0.3s; }
.carousel-info h4 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.4rem;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 6px;
    letter-spacing: -0.5px;
}
.carousel-info p {
    font-size: 0.95rem;
    color: var(--primary);
    font-style: italic;
    margin: 0;
    font-weight: 500;
}

/* ==================== STATS STRIP ==================== */
.stats-strip {
    background: var(--bg-2);
    padding: 50px 0;
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
}
.stats-strip-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
.stats-strip-item { display: flex; align-items: center; gap: 16px; padding: 8px 12px; }
.stats-strip-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 20px;
    flex-shrink: 0;
    background: var(--primary);
}
.stats-strip-item:nth-child(2) .stats-strip-icon { background: var(--accent-2); }
.stats-strip-item:nth-child(3) .stats-strip-icon { background: var(--pink-bright); }
.stats-strip-item:nth-child(4) .stats-strip-icon { background: var(--primary-2); }
.stats-strip-val {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.5px;
    line-height: 1;
}
.stats-strip-lbl { font-size: 12px; color: var(--muted); margin-top: 4px; font-weight: 500; }

/* ==================== SECTIONS ==================== */
.sect { padding: 90px 0; }
.sect-alt { background: var(--bg-2); }
.sect-head { text-align: center; max-width: 640px; margin: 0 auto 60px; }
.sect-head-flex {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 50px;
    gap: 24px;
    flex-wrap: wrap;
}
.sect-tag {
    display: inline-block;
    background: transparent;
    color: var(--accent-2);
    padding: 0;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 16px;
    font-style: italic;
    font-family: 'Fraunces', Georgia, serif;
}
.sect-h2, .sect-h2-left {
    font-size: 2.6rem;
    font-weight: 600;
    color: var(--ink);
    letter-spacing: -1px;
    line-height: 1.2;
    margin-bottom: 16px;
}
.sect-h2-left { margin: 12px 0 0; }
.sect-p { font-size: 1.05rem; color: var(--ink-2); line-height: 1.7; margin: 0; font-weight: 400; }

.btn-view-all {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary);
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    padding: 12px 0;
    border-bottom: 1.5px solid var(--primary);
    transition: all 0.2s;
}
.btn-view-all:hover { color: var(--primary-2); border-bottom-color: var(--primary-2); transform: translateX(4px); }
.btn-view-all i { transition: transform 0.2s; }
.btn-view-all:hover i { transform: translateX(4px); }

/* ==================== FEATURE ==================== */
.feat-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 32px 28px;
    height: 100%;
    transition: all 0.3s;
}
.feat-card:hover {
    border-color: var(--primary);
    transform: translateY(-4px);
    box-shadow: 0 20px 40px -15px rgba(74, 123, 168, 0.3);
}
.feat-icn {
    width: 52px;
    height: 52px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 22px;
    margin-bottom: 20px;
    background: var(--primary);
}
.feat-card:nth-child(2) .feat-icn { background: var(--accent-2); }
.feat-card:nth-child(3) .feat-icn { background: var(--pink-bright); }
.feat-card:nth-child(4) .feat-icn { background: var(--primary-2); }
.feat-card:nth-child(5) .feat-icn { background: var(--accent-2); }
.feat-card:nth-child(6) .feat-icn { background: var(--primary); }
.feat-card h5 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.15rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 10px;
}
.feat-card p { font-size: 0.93rem; color: var(--ink-2); line-height: 1.65; margin: 0; font-weight: 400; }

/* ==================== CARA KERJA ==================== */
.steps-wrap { position: relative; padding: 20px 0; }
.steps-line {
    position: absolute;
    top: 90px;
    left: 12%;
    right: 12%;
    height: 2px;
    background-image: linear-gradient(90deg, var(--line-2) 50%, transparent 50%);
    background-size: 12px 2px;
    background-repeat: repeat-x;
    z-index: 0;
    pointer-events: none;
}
.step-card {
    position: relative;
    z-index: 1;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 40px 28px 32px;
    text-align: center;
    height: 100%;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    align-items: center;
}
.step-card:hover {
    transform: translateY(-6px);
    border-color: var(--primary);
    box-shadow: 0 25px 50px -15px rgba(74, 123, 168, 0.25);
}
.step-num {
    position: absolute;
    top: 18px;
    right: 22px;
    font-family: 'Fraunces', Georgia, serif;
    font-size: 2.4rem;
    font-weight: 700;
    color: var(--line);
    line-height: 1;
    letter-spacing: -2px;
    font-style: italic;
}
.step-icn {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 28px;
    margin-bottom: 22px;
    border: 4px solid #fff;
    box-shadow: 0 8px 24px rgba(74, 123, 168, 0.2);
}
.step-icn-blue { background: linear-gradient(135deg, var(--primary) 0%, #6b95b8 100%); }
.step-icn-pink {
    background: linear-gradient(135deg, var(--accent-2) 0%, var(--pink-bright) 100%);
    box-shadow: 0 8px 24px rgba(201, 122, 146, 0.3);
}
.step-title {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 12px;
}
.step-desc { font-size: 0.9rem; color: var(--ink-2); line-height: 1.65; margin: 0; font-weight: 400; }

/* ==================== KATEGORI ==================== */
.cat-link { text-decoration: none; display: block; height: 100%; }
.cat-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 16px;
    padding: 32px 20px 26px;
    text-align: center;
    height: 100%;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    overflow: hidden;
}
.cat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--primary) 0%, var(--accent-2) 100%);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s;
}
.cat-card:hover::before { transform: scaleX(1); }
.cat-card:hover {
    transform: translateY(-6px);
    border-color: var(--primary);
    box-shadow: 0 25px 50px -15px rgba(74, 123, 168, 0.25);
}
.cat-icn {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 26px;
    margin-bottom: 18px;
    transition: transform 0.35s;
}
.cat-card:hover .cat-icn { transform: scale(1.1) rotate(-5deg); }
.cat-icn-blue {
    background: linear-gradient(135deg, var(--primary) 0%, #6b95b8 100%);
    box-shadow: 0 8px 24px rgba(74, 123, 168, 0.25);
}
.cat-icn-pink {
    background: linear-gradient(135deg, var(--accent-2) 0%, var(--pink-bright) 100%);
    box-shadow: 0 8px 24px rgba(201, 122, 146, 0.3);
}
.cat-name {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 6px;
    line-height: 1.2;
}
.cat-count { font-size: 0.78rem; color: var(--muted); margin: 0; font-weight: 500; }

/* ==================== BOOK CARD (DIPER PANJANG) ==================== */
.book-link-btn {
    border: none;
    background: transparent;
    padding: 0;
    text-align: left;
    width: 100%;
    cursor: pointer;
    display: block;
}
.book-c {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    border: 1px solid var(--line);
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    height: 100%;
    display: flex;
    flex-direction: column;
}
.book-link-btn:hover .book-c {
    transform: translateY(-6px);
    box-shadow: 0 25px 50px -12px rgba(74, 123, 168, 0.35);
    border-color: var(--primary);
}
.book-c-img {
    width: 100%;
    height: 360px;
    background: var(--bg-2);
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
}
.book-c-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}
.book-link-btn:hover .book-c-img img { transform: scale(1.04); }
.book-c-badge {
    position: absolute;
    top: 12px;
    right: 12px;
    background: rgba(255, 255, 255, 0.95);
    color: var(--primary);
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid var(--primary);
    backdrop-filter: blur(6px);
}
.book-c-hover {
    position: absolute;
    inset: 0;
    background: rgba(74, 123, 168, 0.85);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s;
}
.book-link-btn:hover .book-c-hover { opacity: 1; }
.book-c-hover span {
    background: #fff;
    color: var(--primary);
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.book-c-info { padding: 20px 20px 18px; flex: 1; display: flex; flex-direction: column; }
.book-c-info h6 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 5px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.book-c-info p {
    font-size: 0.85rem;
    color: var(--muted);
    margin: 0 0 14px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-style: italic;
    font-weight: 500;
}
.book-c-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 14px;
    border-top: 1px solid var(--line);
}
.book-c-stok { color: var(--primary); font-size: 12px; font-weight: 600; }
.book-c-stok i { margin-right: 4px; }
.book-c-arrow { color: var(--muted-2); font-size: 13px; transition: all 0.3s; }
.book-link-btn:hover .book-c-arrow { color: var(--primary); transform: translateX(4px); }

/* ==================== BUKU TERBARU (DIPER PANJANG) ==================== */
.pop-featured {
    display: block;
    text-decoration: none;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 20px;
    overflow: hidden;
    height: 100%;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    width: 100%;
}
.book-link-btn:hover .pop-featured {
    transform: translateY(-6px);
    border-color: var(--primary);
    box-shadow: 0 30px 60px -15px rgba(74, 123, 168, 0.35);
}
.pop-featured-cover {
    position: relative;
    width: 100%;
    height: 480px;
    background: var(--bg-2);
    overflow: hidden;
    flex-shrink: 0;
}
.pop-featured-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}
.book-link-btn:hover .pop-featured-cover img { transform: scale(1.04); }
.pop-rank-badge {
    position: absolute;
    top: 18px;
    left: 18px;
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-2) 100%);
    color: #fff;
    padding: 8px 16px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    box-shadow: 0 8px 20px rgba(74, 123, 168, 0.4);
    letter-spacing: 0.3px;
}
.pop-rank-badge i {
    font-size: 13px;
    animation: sparkleSpin 1.5s ease-in-out infinite;
}
@keyframes sparkleSpin {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.15) rotate(20deg); }
}
.pop-featured-body { padding: 30px 28px; text-align: left; }
.pop-featured-title {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 6px;
    letter-spacing: -0.5px;
    line-height: 1.2;
}
.pop-featured-author {
    font-size: 0.92rem;
    color: var(--primary);
    font-style: italic;
    font-weight: 500;
    margin-bottom: 14px;
}
.pop-featured-desc {
    font-size: 0.92rem;
    color: var(--ink-2);
    line-height: 1.7;
    margin-bottom: 20px;
}
.pop-featured-meta {
    display: flex;
    gap: 18px;
    padding-top: 16px;
    border-top: 1px solid var(--line);
}
.pop-meta-item {
    font-size: 0.82rem;
    color: var(--muted);
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
}
.pop-meta-item i { color: var(--primary); font-size: 13px; }
.pop-list { display: flex; flex-direction: column; gap: 14px; height: 100%; }
.pop-item {
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 18px 22px;
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    flex: 1;
    text-align: left;
    width: 100%;
}
.book-link-btn:hover .pop-item {
    transform: translateX(6px);
    border-color: var(--primary);
    box-shadow: 0 15px 35px -12px rgba(74, 123, 168, 0.3);
}
.pop-item-rank {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 2.4rem;
    font-weight: 700;
    color: var(--line-2);
    font-style: italic;
    line-height: 1;
    letter-spacing: -2px;
    min-width: 48px;
    text-align: center;
    transition: color 0.3s;
}
.book-link-btn:hover .pop-item-rank { color: var(--primary); }
.pop-item-cover {
    width: 60px;
    height: 84px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(30, 42, 58, 0.15);
}
.pop-item-cover img { width: 100%; height: 100%; object-fit: cover; }
.pop-item-info { flex: 1; min-width: 0; }
.pop-item-title {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.08rem;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.pop-item-author {
    font-size: 0.85rem;
    color: var(--muted);
    font-style: italic;
    font-weight: 500;
    margin-bottom: 8px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.pop-item-rating {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    color: var(--muted);
    font-weight: 600;
}
.pop-item-stats {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 8px;
    flex-shrink: 0;
}
.pop-item-count {
    font-size: 0.78rem;
    color: var(--primary);
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 5px;
}
.pop-item-arrow { color: var(--muted-2); font-size: 13px; transition: all 0.3s; }
.book-link-btn:hover .pop-item-arrow { color: var(--primary); transform: translateX(4px); }

/* ==================== FAQ ==================== */
.faq-wrap { position: relative; }
.faq-head { position: sticky; top: 100px; }
.btn-contact {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary);
    color: #fff;
    padding: 12px 22px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    transition: all 0.25s;
    margin-top: 8px;
}
.btn-contact:hover {
    color: #fff;
    background: var(--primary-2);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(74, 123, 168, 0.3);
}
.btn-contact i { font-size: 14px; }
.faq-list { display: flex; flex-direction: column; gap: 12px; }
.faq-item {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s;
}
.faq-item:hover { border-color: var(--primary); box-shadow: 0 10px 30px -15px rgba(74, 123, 168, 0.25); }
.faq-item.is-open { border-color: var(--primary); box-shadow: 0 15px 40px -15px rgba(74, 123, 168, 0.3); }
.faq-question {
    width: 100%;
    background: transparent;
    border: none;
    padding: 22px 24px;
    display: flex;
    align-items: center;
    gap: 18px;
    cursor: pointer;
    text-align: left;
    font-family: inherit;
    transition: all 0.2s;
}
.faq-question:hover { background: rgba(74, 123, 168, 0.04); }
.faq-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: rgba(74, 123, 168, 0.1);
    color: var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}
.faq-icon i { transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1); }
.faq-item.is-open .faq-icon { background: var(--primary); color: #fff; }
.faq-item.is-open .faq-icon i { transform: rotate(135deg); }
.faq-text {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--ink);
    line-height: 1.4;
    flex: 1;
}
.faq-item.is-open .faq-text { color: var(--primary); }
.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1), padding 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    padding: 0 24px 0 78px;
}
.faq-item.is-open .faq-answer { max-height: 300px; padding: 0 24px 24px 78px; }
.faq-answer p {
    font-size: 0.93rem;
    color: var(--ink-2);
    line-height: 1.7;
    margin: 0;
    font-weight: 400;
}
.faq-answer p strong { color: var(--ink); font-weight: 600; }

/* ==================== ABOUT ==================== */
.check-list { display: flex; flex-direction: column; gap: 22px; }
.check-item { display: flex; gap: 16px; align-items: flex-start; }
.check-icn {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 11px;
    flex-shrink: 0;
    margin-top: 3px;
    background: var(--primary);
}
.check-item h6 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.05rem;
    font-weight: 600;
    color: var(--ink);
    margin: 0 0 4px;
}
.check-item p { font-size: 0.88rem; color: var(--ink-2); margin: 0; font-weight: 400; }
.about-visual { position: relative; padding: 20px; }
.about-card {
    position: relative;
    background: #fff;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 25px 50px -12px rgba(74, 123, 168, 0.2);
    border: 1px solid var(--line);
}
.about-card-top {
    display: flex;
    align-items: center;
    gap: 14px;
    padding-bottom: 20px;
    border-bottom: 1px solid var(--line);
}
.about-avatar {
    width: 52px;
    height: 52px;
    background: var(--primary);
    color: #fff;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Fraunces', Georgia, serif;
    font-weight: 700;
    font-size: 22px;
}
.about-name { font-weight: 700; color: var(--ink); font-size: 1rem; }
.about-role { font-size: 0.82rem; color: var(--muted); font-weight: 500; }
.about-status {
    margin-left: auto;
    background: rgba(74, 123, 168, 0.1);
    color: var(--primary);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.status-dot { width: 7px; height: 7px; background: var(--primary); border-radius: 50%; }
.about-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    padding: 22px 0;
    border-bottom: 1px solid var(--line);
}
.about-stat { text-align: center; }
.about-stat-val {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 1.7rem;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.5px;
}
.about-stat-val-green { color: var(--primary); }
.about-stat-lbl { font-size: 11px; color: var(--muted); margin-top: 3px; font-weight: 500; }
.about-books { padding-top: 22px; display: flex; flex-direction: column; gap: 12px; }
.about-book {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 10px;
    background: var(--bg-2);
    transition: all 0.2s;
}
.about-book:hover { background: var(--line); }
.about-book-cover { width: 40px; height: 52px; border-radius: 6px; flex-shrink: 0; }
.about-book-title { font-size: 0.88rem; font-weight: 600; color: var(--ink); }
.about-book-sub {
    font-size: 0.78rem;
    color: var(--muted);
    display: flex;
    align-items: center;
    gap: 5px;
    margin-top: 2px;
    font-weight: 500;
}
.about-book-sub i { color: var(--primary); }

/* ==================== CTA ==================== */
.cta {
    position: relative;
    background: linear-gradient(135deg, var(--primary-2) 0%, var(--primary) 50%, var(--accent-2) 100%);
    border-radius: 20px;
    padding: 70px 40px;
    text-align: center;
    color: #fff;
    overflow: hidden;
    box-shadow: 0 20px 50px -20px rgba(74, 123, 168, 0.5);
}
.cta-inner { position: relative; z-index: 2; }
.cta-decoration {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    opacity: 0.15;
    background: #fff;
}
.cta-deco-1 { width: 400px; height: 400px; top: -150px; right: -100px; }
.cta-deco-2 { width: 250px; height: 250px; bottom: -80px; left: -60px; opacity: 0.1; }
.cta-tag {
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    padding: 6px 14px;
    border-radius: 50px;
    font-family: 'Fraunces', Georgia, serif;
    font-style: italic;
    font-size: 13px;
    font-weight: 500;
    letter-spacing: 1px;
    margin-bottom: 18px;
}
.cta h2 {
    font-size: 2.6rem;
    font-weight: 600;
    letter-spacing: -1px;
    line-height: 1.15;
    margin-bottom: 16px;
    color: #fff;
}
.cta p {
    font-size: 1.05rem;
    color: rgba(255, 255, 255, 0.95);
    max-width: 500px;
    margin: 0 auto 36px;
}
.cta-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-bottom: 24px; }
.btn-white {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    color: var(--primary);
    padding: 15px 30px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.25s;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}
.btn-white:hover {
    transform: translateY(-2px);
    background: #fff;
    color: var(--primary-2);
    box-shadow: 0 14px 28px rgba(0, 0, 0, 0.2);
}
.btn-ghost-white {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: transparent;
    border: 1.5px solid rgba(255, 255, 255, 0.6);
    color: #fff;
    padding: 15px 30px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.25s;
}
.btn-ghost-white:hover { background: rgba(255, 255, 255, 0.2); border-color: #fff; color: #fff; }
.cta-note {
    color: rgba(255, 255, 255, 0.9);
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
}

/* ==================== FOOTER ==================== */
.ft { background: var(--bg-2); border-top: 1px solid var(--line); }
.ft-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
.ft-desc {
    font-size: 0.92rem;
    color: var(--ink-2);
    line-height: 1.7;
    margin-bottom: 20px;
    max-width: 320px;
    font-weight: 400;
}
.ft-social { display: flex; gap: 10px; }
.ft-social a {
    width: 38px;
    height: 38px;
    border-radius: 8px;
    background: #fff;
    color: var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.25s;
    font-size: 14px;
    border: 1px solid var(--line);
}
.ft-social a:hover {
    background: var(--primary);
    color: #fff;
    border-color: var(--primary);
    transform: translateY(-2px);
}
.ft-h {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--ink);
    text-transform: uppercase;
    letter-spacing: 1.2px;
    margin-bottom: 18px;
}
.ft-ul { list-style: none; padding: 0; margin: 0; }
.ft-ul li { margin-bottom: 12px; font-size: 0.9rem; color: var(--ink-2); font-weight: 500; }
.ft-ul a { color: var(--ink-2); text-decoration: none; transition: all 0.2s; }
.ft-ul a:hover { color: var(--primary); }
.ft-ul i { color: var(--primary); margin-right: 10px; width: 16px; font-size: 13px; }
.ft-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 24px 0;
    border-top: 1px solid var(--line);
    font-size: 0.86rem;
    color: var(--muted);
    flex-wrap: wrap;
    gap: 12px;
    font-weight: 500;
}

/* ==================== MODAL DETAIL BUKU ==================== */
.book-modal {
    position: fixed;
    inset: 0;
    background: rgba(30, 42, 58, 0.75);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s, visibility 0.3s;
}
.book-modal.is-open {
    opacity: 1;
    visibility: visible;
}
.book-modal-inner {
    background: var(--bg);
    border-radius: 24px;
    padding: 40px;
    max-width: 960px;
    width: 100%;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    transform: scale(0.92) translateY(20px);
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.5);
}
.book-modal.is-open .book-modal-inner {
    transform: scale(1) translateY(0);
}
.book-modal-close {
    position: absolute;
    top: 20px;
    right: 20px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(74, 123, 168, 0.1);
    color: var(--primary);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    transition: all 0.2s;
    z-index: 10;
}
.book-modal-close:hover {
    background: var(--primary);
    color: #fff;
    transform: rotate(90deg);
}
.book-modal-cover {
    width: 100%;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 20px 40px -10px rgba(74, 123, 168, 0.3);
    aspect-ratio: 2 / 3;
    background: var(--bg-2);
}
.book-modal-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.book-modal-info { padding: 10px 20px; }
.book-modal-cat {
    display: inline-block;
    background: rgba(74, 123, 168, 0.1);
    color: var(--primary);
    padding: 5px 14px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 16px;
}
.book-modal-title {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 2rem;
    font-weight: 700;
    color: var(--ink);
    line-height: 1.15;
    letter-spacing: -0.8px;
    margin-bottom: 8px;
}
.book-modal-author {
    font-size: 1rem;
    color: var(--primary);
    font-style: italic;
    font-weight: 500;
    margin-bottom: 24px;
}
.book-modal-meta {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    padding: 20px 0;
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
    margin-bottom: 20px;
}
.book-modal-meta-item {
    display: flex;
    align-items: center;
    gap: 10px;
}
.book-modal-meta-item i {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: rgba(74, 123, 168, 0.1);
    color: var(--primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}
.book-modal-meta-item > div {
    display: flex;
    flex-direction: column;
    min-width: 0;
}
.meta-label {
    font-size: 10px;
    color: var(--muted);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.meta-val {
    font-size: 0.88rem;
    color: var(--ink);
    font-weight: 700;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.book-modal-desc { margin-bottom: 24px; }
.book-modal-desc h6 {
    font-family: 'Fraunces', Georgia, serif;
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 8px;
}
.book-modal-desc p {
    font-size: 0.9rem;
    color: var(--ink-2);
    line-height: 1.7;
    margin: 0;
}
.book-modal-btns { display: flex; gap: 10px; flex-wrap: wrap; }
.btn-modal-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--primary);
    color: #fff;
    padding: 13px 24px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: all 0.25s;
}
.btn-modal-primary:hover {
    color: #fff;
    background: var(--primary-2);
    transform: translateY(-2px);
    box-shadow: 0 10px 22px rgba(74, 123, 168, 0.35);
}
.btn-modal-ghost {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    color: var(--primary);
    padding: 13px 24px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.9rem;
    border: 1.5px solid var(--primary);
    cursor: pointer;
    transition: all 0.25s;
    font-family: inherit;
}
.btn-modal-ghost:hover {
    background: var(--primary);
    color: #fff;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 991px) {
    .hero-h1 { font-size: 2.6rem; letter-spacing: -1px; min-height: 100px; }
    .sect-h2, .sect-h2-left { font-size: 2.05rem; }
    .cta h2 { font-size: 2.05rem; }
    .stats-strip-grid { grid-template-columns: repeat(2, 1fr); }
    .carousel-stage { height: 340px; }
    .carousel-slide { width: 170px; height: 260px; margin-left: -85px; margin-top: -130px; }
    .carousel-slide.is-left-1 { transform: translateX(-110px) scale(0.9) rotateY(25deg); }
    .carousel-slide.is-right-1 { transform: translateX(110px) scale(0.9) rotateY(-25deg); }
    .steps-line { display: none; }
    .step-card { padding: 32px 22px 26px; }
    .step-num { font-size: 2rem; }
    .step-icn { width: 64px; height: 64px; font-size: 24px; }
    .faq-head { position: static; margin-bottom: 40px; }
    .faq-answer { padding-left: 24px; }
    .faq-item.is-open .faq-answer { padding-left: 24px; }
    .pop-featured-cover { height: 400px; }
    .pop-featured-title { font-size: 1.35rem; }
    .book-c-img { height: 320px; }
}

@media (max-width: 768px) {
    .sect { padding: 60px 0; }
    .hero-h1 { font-size: 2.05rem; letter-spacing: -0.5px; min-height: 90px; }
    .hero-p { font-size: 1rem; }
    .btn-primary, .btn-secondary { padding: 14px 22px; font-size: 0.9rem; }
    .hero-trust { flex-direction: column; align-items: flex-start; gap: 12px; }
    .sect-h2, .sect-h2-left { font-size: 1.7rem; }
    .sect-head-flex { flex-direction: column; align-items: flex-start; }
    .cta { padding: 50px 24px; }
    .cta h2 { font-size: 1.7rem; }
    .cta p { font-size: 0.98rem; }
    .stats-strip-grid { grid-template-columns: 1fr; gap: 16px; }
    .ft-bottom { flex-direction: column; text-align: center; }

    .carousel-stage { height: 280px; }
    .carousel-slide { width: 130px; height: 200px; margin-left: -65px; margin-top: -100px; }
    .carousel-slide.is-left-1 { transform: translateX(-80px) scale(0.9) rotateY(20deg); }
    .carousel-slide.is-right-1 { transform: translateX(80px) scale(0.9) rotateY(-20deg); }
    .carousel-slide.is-left-2 { transform: translateX(-140px) scale(0.7) rotateY(30deg); }
    .carousel-slide.is-right-2 { transform: translateX(140px) scale(0.7) rotateY(-30deg); }
    .carousel-info h4 { font-size: 1.15rem; }

    .book-c-img { height: 300px; }
    .pop-featured-cover { height: 340px; }
    .pop-item { padding: 14px 16px; gap: 12px; }
    .pop-item-rank { font-size: 1.8rem; min-width: 34px; }
    .pop-item-cover { width: 48px; height: 68px; }
    .pop-item-title { font-size: 0.95rem; }

    .book-modal-inner { padding: 24px; max-height: 92vh; }
    .book-modal-cover { max-width: 200px; margin: 0 auto; }
    .book-modal-info { padding: 10px 0; text-align: center; }
    .book-modal-title { font-size: 1.4rem; }
    .book-modal-meta { grid-template-columns: 1fr; gap: 14px; }
    .book-modal-meta-item { justify-content: center; }
    .book-modal-btns { justify-content: center; }
    .btn-modal-primary, .btn-modal-ghost { width: 100%; justify-content: center; }
}

@media (max-width: 576px) {
    .hero-h1 { font-size: 1.75rem; min-height: 80px; }
    .hero-btns { flex-direction: column; }
    .btn-primary, .btn-secondary { width: 100%; justify-content: center; }
    .nav-actions { margin-top: 12px; }
    .hero-pill { font-size: 12px; padding: 6px 12px; }
    .step-card { padding: 28px 20px 22px; }
    .step-icn { width: 60px; height: 60px; font-size: 22px; margin-bottom: 16px; }
    .step-title { font-size: 1.1rem; }
    .step-desc { font-size: 0.85rem; }
    .faq-question { padding: 18px 18px; gap: 14px; }
    .faq-icon { width: 32px; height: 32px; font-size: 12px; }
    .faq-text { font-size: 0.95rem; }
    .faq-answer { padding: 0 18px 0 64px; }
    .faq-item.is-open .faq-answer { padding: 0 18px 20px 64px; }
    .faq-answer p { font-size: 0.88rem; }
    .pop-item-stats { display: none; }
    .pop-item-rank { font-size: 1.5rem; min-width: 28px; letter-spacing: -1px; }
    .pop-item-cover { width: 42px; height: 58px; }
    .pop-item-title { font-size: 0.9rem; }
    .pop-item-author { font-size: 0.78rem; }
    .pop-item-rating { font-size: 0.72rem; }
    .pop-featured-title { font-size: 1.2rem; }
    .pop-featured-body { padding: 20px 18px; }
    .pop-featured-cover { height: 280px; }
    .book-c-img { height: 380px; }
    .cat-card { padding: 24px 14px 20px; }
    .cat-icn { width: 56px; height: 56px; font-size: 22px; }
    .cat-name { font-size: 0.95rem; }
    .cat-count { font-size: 0.72rem; }
}
</style>

<script>
var bukuData = @json($bukuManual);

function openBookDetail(index) {
    var book = bukuData[index];
    if (!book) return;

    var modal = document.getElementById('bookModal');
    document.getElementById('modalCover').src = book.foto;
    document.getElementById('modalCover').alt = book.judul;
    document.getElementById('modalKategori').textContent = book.kategori || 'Fiksi';
    document.getElementById('modalTitle').textContent = book.judul;
    document.getElementById('modalAuthor').textContent = 'oleh ' + book.penulis;
    document.getElementById('modalIsbn').textContent = book.isbn || '-';
    document.getElementById('modalStok').textContent = book.stok + ' buku';
    document.getElementById('modalStatus').textContent = book.status === 'tersedia' ? 'Tersedia' : 'Dipinjam';
    document.getElementById('modalDesc').textContent = book.deskripsi || 'Buku "' + book.judul + '" karya ' + book.penulis + '. Koleksi terbaik dari perpustakaan digital kami.';

    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
}

function closeBookDetail(e) {
    if (e) e.stopPropagation();
    var modal = document.getElementById('bookModal');
    modal.classList.remove('is-open');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeBookDetail();
});

var typedTexts = [
    'pintu ke dunia baru.',
    'jendela untuk bermimpi.',
    'teman setia sepanjang waktu.',
    'perjalanan tanpa batas.'
];
var typedIndex = 0;
var charIndex = 0;
var isDeleting = false;
var typingSpeed = 150;
var deletingSpeed = 75;
var pauseAfterTyping = 2500;
var pauseAfterDeleting = 500;

function typeWriter() {
    var typedElement = document.getElementById('typed-text');
    if (!typedElement) return;

    var currentText = typedTexts[typedIndex];

    if (isDeleting) {
        typedElement.textContent = currentText.substring(0, charIndex - 1);
        charIndex--;
    } else {
        typedElement.textContent = currentText.substring(0, charIndex + 1);
        charIndex++;
    }

    var nextDelay = isDeleting ? deletingSpeed : typingSpeed;

    if (!isDeleting && charIndex === currentText.length) {
        nextDelay = pauseAfterTyping;
        isDeleting = true;
    } else if (isDeleting && charIndex === 0) {
        isDeleting = false;
        typedIndex = (typedIndex + 1) % typedTexts.length;
        nextDelay = pauseAfterDeleting;
    }

    setTimeout(typeWriter, nextDelay);
}

window.addEventListener('load', function() {
    setTimeout(typeWriter, 500);
});

window.addEventListener('scroll', function() {
    var nav = document.getElementById('mainNavbar');
    if (window.scrollY > 20) nav.classList.add('scrolled');
    else nav.classList.remove('scrolled');
});

document.querySelectorAll('a[href^="#"]').forEach(function(a) {
    a.addEventListener('click', function(e) {
        var href = this.getAttribute('href');
        if (href === '#') return;
        var target = document.querySelector(href);
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

var counters = document.querySelectorAll('.count');
var animateCounter = function(el) {
    var target = +el.getAttribute('data-target');
    var duration = 1500;
    var start = performance.now();
    var step = function(now) {
        var progress = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(eased * target);
        if (progress < 1) requestAnimationFrame(step);
        else el.textContent = target;
    };
    requestAnimationFrame(step);
};

var counterObserver = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
        if (entry.isIntersecting) {
            animateCounter(entry.target);
            counterObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

counters.forEach(function(c) { counterObserver.observe(c); });

(function() {
    var slides = document.querySelectorAll('.carousel-slide');
    var total = slides.length;

    if (total === 0) return;

    var bookInfo = [];
    slides.forEach(function(slide) {
        bookInfo.push({
            judul: slide.getAttribute('data-judul') || 'Koleksi Buku',
            penulis: slide.getAttribute('data-penulis') || 'Penulis'
        });
    });

    var currentIndex = Math.floor(total / 2);

    function render() {
        slides.forEach(function(slide, i) {
            slide.classList.remove('is-active', 'is-left-1', 'is-right-1', 'is-left-2', 'is-right-2', 'is-hidden');

            var diff = i - currentIndex;
            if (diff > total / 2) diff -= total;
            if (diff < -total / 2) diff += total;

            if (diff === 0) {
                slide.classList.add('is-active');
            } else if (diff === -1) {
                slide.classList.add('is-left-1');
            } else if (diff === 1) {
                slide.classList.add('is-right-1');
            } else if (diff === -2) {
                slide.classList.add('is-left-2');
            } else if (diff === 2) {
                slide.classList.add('is-right-2');
            } else {
                slide.classList.add('is-hidden');
            }
        });

        var info = bookInfo[currentIndex];
        if (info) {
            document.getElementById('carouselTitle').textContent = info.judul;
            document.getElementById('carouselAuthor').textContent = info.penulis;
        }
    }

    setInterval(function() {
        currentIndex = (currentIndex + 1) % total;
        render();
    }, 5000);

    render();
})();

(function() {
    var faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(function(item) {
        var question = item.querySelector('.faq-question');

        question.addEventListener('click', function() {
            var isOpen = item.classList.contains('is-open');

            faqItems.forEach(function(other) {
                other.classList.remove('is-open');
            });

            if (!isOpen) {
                item.classList.add('is-open');
            }
        });
    });
})();
</script>
@endsection