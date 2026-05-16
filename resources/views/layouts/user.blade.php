<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User - TopUp Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar-user {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s;
        }
        .sidebar-user .nav-link {
            border-radius: 10px;
            margin: 5px 0;
            transition: all 0.3s;
        }
        .sidebar-user .nav-link:hover {
            background: rgba(255,255,255,0.2);
            transform: translateX(5px);
        }
        .game-card {
            border-radius: 15px;
            transition: all 0.3s;
            cursor: pointer;
        }
        .game-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- SIDEBAR USER -->
        <div class="sidebar-user text-white p-3" style="width: 280px; min-height: 100vh;">
            <div class="text-center mb-4">
                <i class="fas fa-gamepad fa-2x mb-2"></i>
                <h4>TopUp Store</h4>
                <small>Top Up Game Termurah</small>
                <hr>
                <div class="small">
                    <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                    <br>
                    <span class="badge bg-warning text-dark mt-1">Pelanggan</span>
                </div>
            </div>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('user.dashboard') }}" class="nav-link text-white">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.topup') }}" class="nav-link text-white">
                        <i class="fas fa-diamond me-2"></i> Top Up Game
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.riwayat') }}" class="nav-link text-white">
                        <i class="fas fa-history me-2"></i> Riwayat Transaksi
                    </a>
                </li>
            </ul>
            
            <hr>
            
            <div class="mt-auto">
                <div class="mb-3">
                    <div class="small text-white-50">Game Populer</div>
                    <div class="mt-2">
                        <span class="badge bg-light text-dark m-1">🎮 ML</span>
                        <span class="badge bg-light text-dark m-1">🔥 FF</span>
                        <span class="badge bg-light text-dark m-1">🪂 PUBG</span>
                        <span class="badge bg-light text-dark m-1">⚔️ GI</span>
                        <span class="badge bg-light text-dark m-1">🔫 COD</span>
                    </div>
                </div>
                <hr>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="p-4" style="width: 100%; background: #f0f2f5;">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>