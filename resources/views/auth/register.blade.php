<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Pemilih — SPK BEM UHNP</title>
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
            padding: 2rem 0;
        }
        .register-card {
            max-width: 460px; width: 100%;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.45);
            border: none;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .register-header {
            background: linear-gradient(135deg, var(--uhnp-blue) 0%, var(--uhnp-blue-dark) 100%);
            color: #fff;
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 3px solid var(--uhnp-gold);
        }
        .register-header h4 { font-weight: 700; margin-bottom: .25rem; font-size: 1.5rem; letter-spacing: 0.5px; }
        .register-header .gold { color: var(--uhnp-gold); font-size: .85rem; font-weight: 600; text-transform: uppercase; }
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
    <div class="register-card mx-3">
        <div class="register-header">
            <img src="{{ asset('logo.png') }}" alt="Logo UHN" class="mb-3" style="height: 90px; width: auto; object-fit: contain;">
            <h4>SPK BEM</h4>
            <div class="gold">Daftar Mahasiswa (UHNP)</div>
            <div class="small mt-2 opacity-75 text-white-50">Silakan isi formulir untuk mendaftar sebagai pemilih</div>
        </div>
        <div class="p-4">
            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-person-badge text-muted"></i></span>
                        <input type="text" name="username" class="form-control border-start-0 ps-0" placeholder="Contoh: esther" value="{{ old('username') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-person text-muted"></i></span>
                        <input type="text" name="name" class="form-control border-start-0 ps-0" placeholder="Contoh: Esther Simanjuntak" value="{{ old('name') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">NIM</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-hash text-muted"></i></span>
                        <input type="text" name="nim" class="form-control border-start-0 ps-0" placeholder="Contoh: 220701001" value="{{ old('nim') }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary small fw-bold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 ps-0" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-secondary small fw-bold">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-shield-check text-muted"></i></span>
                        <input type="password" name="password_confirmation" class="form-control border-start-0 ps-0" placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-uhnp w-100 py-2.5 rounded-pill mb-3">Daftar</button>
            </form>

            <div class="text-center mt-2">
                <span class="text-muted small">Sudah memiliki akun?</span>
                <a href="{{ route('login') }}" class="text-decoration-none small fw-bold ms-1" style="color: var(--uhnp-blue)">Masuk</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
