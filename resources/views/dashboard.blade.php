@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Dashboard Administrator</h4>
        <p class="text-muted mb-0 small">Sistem Pendukung Keputusan Pemilihan Pengurus BEM — Universitas HKBP Nommensen Pematangsiantar</p>
    </div>
    @if($periodeAktif)
        <span class="badge bg-success">Periode Aktif: {{ $periodeAktif->nama }}</span>
    @endif
</div>

<!-- Stats Counter Rows -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card card-stat h-100 border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="text-primary fs-3 mb-1"><i class="bi bi-calendar-event"></i></div>
                <div class="text-muted small" style="font-size:0.75rem;">Total Periode</div>
                <h4 class="mb-0 fw-bold">{{ $stats['periode'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card card-stat h-100 border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="text-warning fs-3 mb-1"><i class="bi bi-list-check"></i></div>
                <div class="text-muted small" style="font-size:0.75rem;">Total Kriteria</div>
                <h4 class="mb-0 fw-bold">{{ $stats['kriteria'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card card-stat h-100 border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="text-success fs-3 mb-1"><i class="bi bi-people"></i></div>
                <div class="text-muted small" style="font-size:0.75rem;">Total Kandidat</div>
                <h4 class="mb-0 fw-bold">{{ $stats['alternatif'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card card-stat h-100 border-0 shadow-sm">
            <div class="card-body text-center p-3">
                <div class="text-info fs-3 mb-1"><i class="bi bi-person-lines-fill"></i></div>
                <div class="text-muted small" style="font-size:0.75rem;">Total Pemilih</div>
                <h4 class="mb-0 fw-bold">{{ $stats['pemilih'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card card-stat h-100 border-0 shadow-sm">
            <div class="card-body text-center p-3 text-success">
                <div class="fs-3 mb-1"><i class="bi bi-envelope-check"></i></div>
                <div class="text-muted small" style="font-size:0.75rem;">Sudah Memilih</div>
                <h4 class="mb-0 fw-bold">{{ $stats['sudah_memilih'] }}</h4>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <div class="card card-stat h-100 border-0 shadow-sm">
            <div class="card-body text-center p-3 text-danger">
                <div class="fs-3 mb-1"><i class="bi bi-envelope-exclamation"></i></div>
                <div class="text-muted small" style="font-size:0.75rem;">Belum Memilih</div>
                <h4 class="mb-0 fw-bold">{{ $stats['belum_memilih'] }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <!-- Suara Pie Chart -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title fw-bold text-dark mb-0"><i class="bi bi-pie-chart-fill text-warning me-2"></i> Perolehan Suara Calon (Live)</h5>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                @if($stats['sudah_memilih'] > 0)
                    <div style="position: relative; width: 100%; max-width: 320px;">
                        <canvas id="suaraChart"></canvas>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bar-chart fs-1 mb-2"></i>
                        <p class="mb-0">Belum ada suara masuk dari pemilih.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- SAW Bar Chart -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="card-title fw-bold text-dark mb-0"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i> Peringkat Sementara (Skor SAW)</h5>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                @if($hasil && $hasil['lengkap'])
                    <div style="position: relative; width: 100%; height: 260px;">
                        <canvas id="sawChart"></canvas>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-exclamation-triangle fs-1 mb-2"></i>
                        <p class="mb-0">Skor SAW belum tersedia. Lengkapi data voting mahasiswa terlebih dahulu.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Table Rank BEM -->
@if($hasil && $hasil['lengkap'])
<!-- Highlight Pemenang SAW Card -->
<div class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, var(--uhnp-blue) 0%, var(--uhnp-blue-dark) 100%); color: white; border-radius: 12px;">
    <div class="card-body p-4 d-flex align-items-center flex-wrap gap-4">
        <div class="bg-white bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 2.5rem; flex-shrink: 0;">
            <i class="bi bi-trophy-fill text-warning"></i>
        </div>
        <div class="flex-grow-1">
            <span class="badge bg-warning text-dark fw-bold mb-2 px-3 py-1.5" style="font-size: 0.75rem; border-radius: 6px;">REKOMENDASI UTAMA (PERINGKAT 1 SAW)</span>
            <h3 class="fw-bold mb-1">{{ $hasil['ranking'][0]['alternatif']->nama }}</h3>
            <p class="mb-0 small text-white-50">NIM: {{ $hasil['ranking'][0]['alternatif']->nim }} | Prodi: {{ $hasil['ranking'][0]['alternatif']->prodi }} | Nilai Kelayakan SAW (Vi): <strong class="text-white">{{ number_format($hasil['ranking'][0]['nilai'], 6) }}</strong></p>
        </div>
        <div class="text-md-end">
            <a href="{{ route('perhitungan.index') }}" class="btn btn-light text-primary fw-bold px-4 py-2" style="border-radius: 8px;">
                Lihat Analisis Detail <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center border-0 py-3">
        <h5 class="mb-0 fw-bold"><i class="bi bi-list-stars me-2 text-warning"></i> Rincian Peringkat Hasil Perhitungan SAW</h5>
        <a href="{{ route('perhitungan.index') }}" class="btn btn-sm btn-uhnp">Detail Perhitungan</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60" class="text-center">Rank</th>
                    <th>Nama Calon</th>
                    <th>NIM</th>
                    <th>Prodi</th>
                    <th>Fakultas</th>
                    <th class="text-center">Nilai Preferensi (Vi)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil['ranking'] as $row)
                <tr>
                    <td class="text-center">
                        <span class="rank-badge rank-{{ min($row['rank'], 3) }}">{{ $row['rank'] }}</span>
                    </td>
                    <td><strong>{{ $row['alternatif']->nama }}</strong></td>
                    <td>{{ $row['alternatif']->nim }}</td>
                    <td>{{ $row['alternatif']->prodi }}</td>
                    <td>{{ $row['alternatif']->fakultas ?? '-' }}</td>
                    <td class="text-center"><span class="badge bg-primary px-3 py-2 rounded">{{ number_format($row['nilai'], 4) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@elseif($periodeAktif)
<div class="alert alert-warning border-0 rounded-3">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    {{ $hasil['pesan'] ?? 'Lengkapi penilaian mahasiswa untuk melihat hasil perhitungan SAW.' }}
</div>
@else
<div class="alert alert-info border-0 rounded-3">
    <i class="bi bi-info-circle-fill me-2"></i>
    Belum ada periode aktif. Buat periode di menu Periode terlebih dahulu.
</div>
@endif
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if($stats['sudah_memilih'] > 0)
        // Suara Pie Chart
        const suaraCtx = document.getElementById('suaraChart').getContext('2d');
        new Chart(suaraCtx, {
            type: 'pie',
            data: {
                labels: {!! json_encode($chartSuara['labels']) !!},
                datasets: [{
                    data: {!! json_encode($chartSuara['data']) !!},
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
        @endif

        @if($hasil && $hasil['lengkap'])
        // SAW Bar Chart
        const sawCtx = document.getElementById('sawChart').getContext('2d');
        new Chart(sawCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartSaw['labels']) !!},
                datasets: [{
                    label: 'Skor Preferensi (Vi)',
                    data: {!! json_encode($chartSaw['data']) !!},
                    backgroundColor: '#008fd5',
                    borderColor: '#005c8a',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        @endif
    });
</script>
@endpush
