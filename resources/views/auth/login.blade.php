<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SPK BEM UHNP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --uhnp-blue: #008fd5;
            --uhnp-blue-dark: #005c8a;
            --uhnp-gold: #ffd800;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--uhnp-blue) 0%, var(--uhnp-blue-dark) 50%, #002d45 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            max-width: 420px; width: 100%;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.45);
            border: none;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .login-header {
            background: linear-gradient(135deg, var(--uhnp-blue) 0%, var(--uhnp-blue-dark) 100%);
            color: #fff;
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 3px solid var(--uhnp-gold);
        }
        .login-header h4 { font-weight: 700; margin-bottom: .25rem; font-size: 1.5rem; letter-spacing: 0.5px; }
        .login-header .gold { color: var(--uhnp-gold); font-size: .85rem; font-weight: 600; text-transform: uppercase; }
        .form-control:focus {
            border-color: var(--uhnp-blue);
            box-shadow: 0 0 0 0.25rem rgba(0, 143, 213, 0.25);
        }
        .btn-uhnp {
            background: var(--uhnp-blue);
            color: #fff;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
        }
        .btn-uhnp:hover {
            background: var(--uhnp-blue-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 92, 138, 0.3);
        }
    </style>
</head>
<body>
    <div class="login-card mx-3">
        <div class="login-header">
            <img src="{{ asset('logo.png') }}" alt="Logo UHN" class="mb-3" style="height: 90px; width: auto; object-fit: contain;">
            <h4>SPK BEM</h4>
            <div class="gold">Daftar Mahasiswa (UHNP)</div>
            <div class="small mt-2 opacity-75 text-white-50">Sistem Pemilihan Ketua BEM Langsung</div>
        </div>
        <div class="p-4">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small py-2" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.6rem;"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-muted"></i></span>
                        <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Masukkan password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-uhnp w-100 py-2.5 rounded-pill mb-3">Masuk</button>
            </form>

            <div class="text-center mt-3">
                <span class="text-muted small">Belum punya akun pemilih?</span>
                <a href="{{ route('register') }}" class="text-decoration-none small fw-bold ms-1" style="color: var(--uhnp-blue)">Daftar Sekarang</a>
            </div>

            <div class="mt-4 p-3 bg-light rounded small text-muted border-start border-3" style="border-color: var(--uhnp-gold) !important;">
                <div class="fw-bold mb-1"><i class="bi bi-info-circle-fill text-primary me-1"></i> Demo Login:</div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Admin: <code class="text-dark">admin</code></span>
                    <span>Pass: <code class="text-dark">password</code></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Mahasiswa: <code class="text-dark">michael</code></span>
                    <span>Pass: <code class="text-dark">password</code></span>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
