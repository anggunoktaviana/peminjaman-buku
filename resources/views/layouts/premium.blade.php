<nav class="gradient-bg shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <a href="{{ route('landing') }}" class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur">
                    <i class="fas fa-book-open text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-white font-bold text-xl">Perpustakaan Premium</h1>
                    <p class="text-white/70 text-xs">Sistem Peminjaman Buku Digital</p>
                </div>
            </a>
            
            <div class="hidden md:flex items-center space-x-6">
                @auth
                    <!-- Menu untuk yang sudah login -->
                    <a href="{{ route('dashboard') }}" class="text-white/80 hover:text-white transition">
                        <i class="fas fa-chart-line mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('books.index') }}" class="text-white/80 hover:text-white transition">
                        <i class="fas fa-book mr-2"></i>Buku
                    </a>
                    <a href="{{ route('peminjamen.index') }}" class="text-white/80 hover:text-white transition">
                        <i class="fas fa-hand-holding-heart mr-2"></i>Peminjaman
                    </a>
                    <div class="w-px h-8 bg-white/20"></div>
                    <div class="flex items-center space-x-3">
                        <span class="text-white/80 text-sm">
                            <i class="fas fa-user-circle mr-1"></i> {{ Auth::user()->name }}
                            @if(Auth::user()->isAdmin())
                                <span class="bg-yellow-400 text-black text-xs px-2 py-1 rounded-full">Admin</span>
                            @endif
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-white/80 hover:text-white transition text-sm">
                                <i class="fas fa-sign-out-alt mr-1"></i>Logout
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Menu untuk belum login -->
                    <a href="{{ route('landing') }}" class="text-white/80 hover:text-white transition">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="{{ route('login') }}" class="text-white/80 hover:text-white transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-light text-dark px-4 py-2 rounded-lg">
                        <i class="fas fa-user-plus mr-2"></i>Register
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>