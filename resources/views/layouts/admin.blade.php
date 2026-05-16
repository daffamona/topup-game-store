<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - TopUp Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
        }
        
        .sidebar {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            transition: all 0.3s;
            box-shadow: 5px 0 15px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            border-radius: 10px;
            margin: 8px 0;
            transition: all 0.3s;
            padding: 12px 15px;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(102, 126, 234, 0.3);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
        }
        
        .card-stats {
            border-radius: 15px;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        
        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .navbar-top {
            background: white;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .btn-action {
            border-radius: 10px;
            padding: 8px 20px;
            transition: all 0.3s;
        }
        
        .btn-action:hover {
            transform: scale(1.05);
        }
        
        .table-custom {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .badge-pending {
            background: #ffc107;
            color: #856404;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .badge-sukses {
            background: #28a745;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .badge-gagal {
            background: #dc3545;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- SIDEBAR ADMIN (TANPA TAMBAH TOP UP) -->
        <div class="sidebar text-white p-3" style="width: 280px; min-height: 100vh;">
            <div class="text-center mb-4">
                <div class="mb-3">
                    <i class="fas fa-crown fa-3x" style="color: #ffd700;"></i>
                </div>
                <h4 class="fw-bold">TopUp Store</h4>
                <small class="text-white-50">Admin Panel</small>
                <hr class="my-3">
                <div class="small">
                    <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                    <br>
                    <span class="badge bg-gradient" style="background: linear-gradient(135deg, #667eea, #764ba2); margin-top: 5px;">
                        <i class="fas fa-shield-alt me-1"></i> Administrator
                    </span>
                </div>
            </div>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white">
                        <i class="fas fa-chart-line me-3"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.index') }}" class="nav-link text-white">
                        <i class="fas fa-database me-3"></i> Data Transaksi
                    </a>
                </li>
                <!-- MENU TAMBAH TOP UP DIHAPUS UNTUK ADMIN -->
                <li class="nav-item">
                    <a href="{{ route('admin.laporan') }}" class="nav-link text-white">
                        <i class="fas fa-file-alt me-3"></i> Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.export') }}" class="nav-link text-white">
                        <i class="fas fa-file-excel me-3"></i> Export Excel
                    </a>
                </li>
            </ul>
            
            <hr class="my-3">
            
            <div class="mt-auto">
                <div class="mb-3">
                    <div class="small text-white-50 mb-2">Game Populer</div>
                    <div class="d-flex flex-wrap gap-1">
                        <span class="badge bg-secondary p-2">🎮 ML</span>
                        <span class="badge bg-secondary p-2">🔥 FF</span>
                        <span class="badge bg-secondary p-2">🪂 PUBG</span>
                        <span class="badge bg-secondary p-2">⚔️ GI</span>
                        <span class="badge bg-secondary p-2">🔫 COD</span>
                    </div>
                </div>
                <hr>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100 btn-action">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-grow-1 p-4" style="background: #f0f2f5;">
            <!-- Top Navbar -->
            <div class="navbar-top d-flex justify-content-between align-items-center p-3 mb-4">
                <div>
                    <h5 class="mb-0 fw-bold">Dashboard Admin</h5>
                    <small class="text-muted">Selamat datang, {{ Auth::user()->name }}!</small>
                </div>
                <div class="d-flex align-items-center">
                    <div class="me-3 text-end">
                        <small class="text-muted d-block">{{ date('l, d F Y') }}</small>
                        <small class="text-muted">{{ date('H:i') }} WIB</small>
                    </div>
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>