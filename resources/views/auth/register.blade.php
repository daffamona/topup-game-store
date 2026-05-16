<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TopUp Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card-register {
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .register-header {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            padding: 30px;
            text-align: center;
        }
        .btn-register {
            background: linear-gradient(135deg, #11998e, #38ef7d);
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-weight: bold;
        }
        .role-option {
            cursor: pointer;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s;
        }
        .role-option:hover {
            border-color: #11998e;
            background: #f0fdf4;
        }
        .role-option.selected {
            border-color: #11998e;
            background: #e8f5e9;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-register">
                    <div class="register-header text-white">
                        <i class="fas fa-user-plus fa-3x mb-3"></i>
                        <h3>Register Akun</h3>
                        <p>Pilih role untuk mendaftar</p>
                    </div>
                    <div class="card-body p-4">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                            </div>
                        @endif
                        <form method="POST" action="/register" id="registerForm">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Daftar Sebagai</label>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="role-option" onclick="selectRole('user')" id="role-user">
                                            <i class="fas fa-user fa-2x mb-2"></i>
                                            <h5>Pelanggan</h5>
                                            <small>Bisa top up game</small>
                                            <input type="radio" name="role" value="user" class="d-none" id="roleUser">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="role-option" onclick="selectRole('admin')" id="role-admin">
                                            <i class="fas fa-crown fa-2x mb-2"></i>
                                            <h5>Admin</h5>
                                            <small>Kelola semua data</small>
                                            <input type="radio" name="role" value="admin" class="d-none" id="roleAdmin">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-register text-white w-100">
                                <i class="fas fa-user-plus me-2"></i> Register
                            </button>
                        </form>
                        <hr>
                        <p class="text-center mb-0">
                            Sudah punya akun? <a href="/login" class="text-decoration-none">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectRole(role) {
            // Reset semua
            document.getElementById('role-user').classList.remove('selected');
            document.getElementById('role-admin').classList.remove('selected');
            
            if (role === 'user') {
                document.getElementById('role-user').classList.add('selected');
                document.getElementById('roleUser').checked = true;
            } else {
                document.getElementById('role-admin').classList.add('selected');
                document.getElementById('roleAdmin').checked = true;
            }
        }
    </script>
</body>
</html>