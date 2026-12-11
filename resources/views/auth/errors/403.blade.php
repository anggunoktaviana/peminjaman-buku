<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { font-family: 'Inter', sans-serif; }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }
        
        .error-card {
            background: white;
            border-radius: 30px;
            padding: 60px 40px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
            text-align: center;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .error-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: pulse 2s ease-in-out infinite;
            box-shadow: 0 15px 40px rgba(255, 107, 107, 0.4);
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .error-icon i {
            font-size: 55px;
            color: white;
        }
        
        .error-code {
            font-size: 90px;
            font-weight: 900;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 15px;
            letter-spacing: -3px;
        }
        
        .error-title {
            font-size: 28px;
            font-weight: 800;
            color: #1a1a3e;
            margin-bottom: 15px;
        }
        
        .error-message {
            color: #6c757d;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 35px;
            max-width: 450px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .info-box {
            background: #f8f9ff;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
            border-left: 4px solid #667eea;
        }
        
        .info-box p {
            margin: 0;
            color: #495057;
            font-size: 14px;
        }
        
        .info-box strong {
            color: #667eea;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 5px;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.35);
        }
        
        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
            color: white;
        }
        
        .btn-outline {
            background: white;
            border: 2px solid #e9ecef;
            color: #495057;
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin: 5px;
        }
        
        .btn-outline:hover {
            border-color: #667eea;
            color: #667eea;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        
        <div class="error-code">403</div>
        
        <h1 class="error-title">Akses Ditolak</h1>
        
        <p class="error-message">
            Maaf, Anda tidak memiliki izin untuk mengakses halaman ini. 
            Halaman ini hanya dapat diakses oleh Administrator.
        </p>

        <div class="info-box">
            <p>
                <i class="fas fa-info-circle me-2" style="color: #667eea;"></i>
                <strong>Anda login sebagai:</strong> {{ Auth::check() ? Auth::user()->name : 'Guest' }}
            </p>
            @auth
            <p class="mt-2">
                <i class="fas fa-user-tag me-2" style="color: #667eea;"></i>
                <strong>Role:</strong> {{ Auth::user()->role ?? 'Unknown' }}
            </p>
            @endauth
        </div>

        <div>
            @auth
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('books.index') }}" class="btn-gradient">
                        <i class="fas fa-home"></i> Ke Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('siswa.portal') }}" class="btn-gradient">
                        <i class="fas fa-home"></i> Ke Portal Siswa
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn-outline">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('landing') }}" class="btn-gradient">
                    <i class="fas fa-home"></i> Ke Beranda
                </a>
                <a href="{{ route('login') }}" class="btn-outline">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
            @endauth
        </div>
    </div>
</body>
</html>