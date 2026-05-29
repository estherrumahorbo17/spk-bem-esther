<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — SPK BEM UHNP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --uhnp-blue: #008fd5;
            --uhnp-blue-dark: #005c8a;
            --uhnp-gold: #ffd800;
            --sidebar-width: 260px;
        }
        body { background: #f4f6f9; min-height: 100vh; }
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--uhnp-blue) 0%, var(--uhnp-blue-dark) 100%);
            color: #fff;
            position: fixed;
            left: 0; top: 0; z-index: 1000;
        }
        .sidebar .brand {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }
        .sidebar .brand h5 { font-size: .95rem; margin: 0; font-weight: 700; }
        .sidebar .brand small { color: var(--uhnp-gold); font-size: .7rem; }
        .sidebar .nav-link {
            color: rgba(255,255,255,.85);
            padding: .65rem 1rem;
            border-radius: .5rem;
            margin: .15rem .5rem;
            font-size: .9rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,.12);
            color: #fff;
        }
        .sidebar .nav-link i { width: 1.25rem; }
        .main-content { margin-left: var(--sidebar-width); padding: 1.5rem; }
        .page-header {
            background: #fff;
            border-radius: .75rem;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }
        .card-stat {
            border: none;
            border-radius: .75rem;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }
        .card-stat .icon {
            width: 48px; height: 48px;
            border-radius: .5rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
        }
        .btn-uhnp { background: var(--uhnp-blue); color: #fff; border: none; }
        .btn-uhnp:hover { background: var(--uhnp-blue-dark); color: #fff; }
        .table-saw th { background: var(--uhnp-blue); color: #fff; font-size: .85rem; }
        .rank-badge {
            width: 32px; height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .85rem;
        }
        .rank-1 { background: #ffd700; color: #333; }
        .rank-2 { background: #c0c0c0; color: #333; }
        .rank-3 { background: #cd7f32; color: #fff; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar d-flex flex-column">
        <div class="brand text-center py-3">
            <img src="{{ asset('logo.png') }}" alt="Logo UHN" class="mb-2" style="height: 60px; width: auto; object-fit: contain;">
            <h5>SPK Pemilihan BEM</h5>
            <small>Universitas HKBP Nommensen Pematangsiantar</small>
            <div class="mt-1" style="font-size:.65rem;opacity:.8">Metode SAW</div>
        </div>
        <nav class="nav flex-column flex-grow-1 py-2">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a href="{{ route('periode.index') }}" class="nav-link {{ request()->routeIs('periode.*') ? 'active' : '' }}">
                    <i class="bi bi-calendar-event me-2"></i> Periode
                </a>
                <a href="{{ route('kriteria.index') }}" class="nav-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}">
                    <i class="bi bi-list-check me-2"></i> Kriteria
                </a>
                <a href="{{ route('alternatif.index') }}" class="nav-link {{ request()->routeIs('alternatif.*') ? 'active' : '' }}">
                    <i class="bi bi-people me-2"></i> Alternatif Calon
                </a>
                <a href="{{ route('nilai.index') }}" class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}">
                    <i class="bi bi-table me-2"></i> Penilaian
                </a>
                <a href="{{ route('perhitungan.index') }}" class="nav-link {{ request()->routeIs('perhitungan.*') ? 'active' : '' }}">
                    <i class="bi bi-calculator me-2"></i> Perhitungan SAW
                </a>
                <a href="{{ route('admin.mahasiswa') }}" class="nav-link {{ request()->routeIs('admin.mahasiswa') ? 'active' : '' }}">
                    <i class="bi bi-person-check me-2"></i> Partisipasi Mahasiswa
                </a>
            @else
                <a href="{{ route('mahasiswa.dashboard') }}" class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-house-door-fill me-2"></i> Beranda
                </a>
                <a href="{{ route('mahasiswa.kandidat') }}" class="nav-link {{ request()->routeIs('mahasiswa.kandidat') ? 'active' : '' }}">
                    <i class="bi bi-people-fill me-2"></i> Daftar Kandidat
                </a>
                <a href="{{ route('mahasiswa.profil') }}" class="nav-link {{ request()->routeIs('mahasiswa.profil') ? 'active' : '' }}">
                    <i class="bi bi-person-fill me-2"></i> Profil Saya
                </a>
            @endif
        </nav>
        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="small mb-2 opacity-75">{{ auth()->user()->name }}</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
