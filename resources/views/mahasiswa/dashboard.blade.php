@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Selamat Datang, {{ auth()->user()->name }}!</h4>
        <p class="text-muted mb-0 small">Sistem Pendukung Keputusan Pemilihan Pengurus BEM Universitas HKBP Nommensen Pematangsiantar</p>
    </div>
    @if($periodeAktif)
        <span class="badge bg-success py-2 px-3 rounded-pill">Periode Aktif: {{ $periodeAktif->nama }}</span>
    @endif
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-stat border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-primary bg-opacity-10 text-primary" style="width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="text-muted small">Kandidat BEM</div>
                    <h3 class="mb-0 fw-bold">{{ $stats['kandidat'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-info bg-opacity-10 text-info" style="width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;"><i class="bi bi-person-check-fill"></i></div>
                <div>
                    <div class="text-muted small">Total Pemilih</div>
                    <h3 class="mb-0 fw-bold">{{ $stats['pemilih'] }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-success bg-opacity-10 text-success" style="width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;"><i class="bi bi-envelope-check-fill"></i></div>
                <div>
                    <div class="text-muted small">Suara Masuk</div>
                    <h3 class="mb-0 fw-bold">{{ $stats['sudah_memilih'] }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left column: Welcome text and guidance -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title fw-bold text-dark mb-3"><i class="bi bi-info-circle-fill me-2 text-uhnp" style="color: #008fd5;"></i> Panduan Pemilih</h5>
                
                <div class="d-flex align-items-start gap-3 mb-3 border-bottom pb-3">
                    <span class="badge bg-uhnp text-white fs-6 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #008fd5;">1</span>
                    <div>
                        <h6 class="fw-bold mb-1">Pelajari Kandidat</h6>
                        <p class="text-muted small mb-0">Buka menu <strong>Daftar Kandidat</strong> untuk melihat profil lengkap, IPK, serta visi dan misi dari masing-masing calon ketua BEM.</p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 mb-3 border-bottom pb-3">
                    <span class="badge bg-uhnp text-white fs-6 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #008fd5;">2</span>
                    <div>
                        <h6 class="fw-bold mb-1">Berikan Penilaian & Pilih</h6>
                        <p class="text-muted small mb-0">Klik tombol <strong>Pilih & Nilai</strong> pada kandidat pilihan Anda. Berikan penilaian skor (skala 1-100) untuk kriteria-kriteria kepemimpinan yang ditampilkan.</p>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3">
                    <span class="badge bg-uhnp text-white fs-6 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background-color: #008fd5;">3</span>
                    <div>
                        <h6 class="fw-bold mb-1">Kirim Suara</h6>
                        <p class="text-muted small mb-0">Setelah semua nilai kriteria terisi, klik tombol <strong>Kirim Suara</strong>. Suara Anda akan dicatat dan dihitung secara otomatis dalam sistem.</p>
                    </div>
                </div>
                
                @if(!$myVote)
                    <div class="alert alert-warning mt-4 mb-0 border-0 rounded-3">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Anda belum memberikan suara. Silakan buka menu <a href="{{ route('mahasiswa.kandidat') }}" class="alert-link">Daftar Kandidat</a> untuk memilih sekarang!
                    </div>
                @else
                    <div class="alert alert-success mt-4 mb-0 border-0 rounded-3">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Anda telah sukses berpartisipasi dan memberikan suara Anda dalam pemilihan ini!
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right column: Temporary Vote Pie Chart -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title fw-bold text-dark mb-0"><i class="bi bi-pie-chart-fill me-2 text-warning"></i> Perolehan Suara Sementara</h5>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                @if($stats['sudah_memilih'] > 0)
                    <div style="position: relative; width: 100%; max-width: 320px;">
                        <canvas id="suaraChart"></canvas>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bar-chart fs-1 mb-2"></i>
                        <p class="mb-0">Belum ada suara masuk. Berikan suara Anda pertama kali!</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($stats['sudah_memilih'] > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const ctx = document.getElementById('suaraChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: {!! json_encode($chartData['labels']) !!},
                datasets: [{
                    data: {!! json_encode($chartData['data']) !!},
                    backgroundColor: {!! json_encode($chartData['colors']) !!},
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    });
</script>
@endif
@endpush
