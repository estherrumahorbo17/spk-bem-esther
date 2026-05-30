@extends('layouts.app')
@section('title', 'Perhitungan SAW')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4 class="mb-0">Perhitungan Metode SAW</h4>
        <small class="text-muted">Simple Additive Weighting — Normalisasi &amp; Pembobotan</small>
    </div>
    <div class="d-flex align-items-center gap-2">
        @if($hasil && !isset($hasil['pesan']))
            <a href="{{ route('perhitungan.cetak', ['periode_id' => $periodeAktif->id]) }}" target="_blank" class="btn btn-sm btn-uhnp fw-bold">
                <i class="bi bi-printer-fill me-1"></i> Cetak Laporan Resmi
            </a>
        @endif
        <form method="GET">
            <select name="periode_id" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach($periodes as $p)
                    <option value="{{ $p->id }}" {{ $periodeAktif && $periodeAktif->id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </form>
    </div>
</div>

@if(!$hasil)
<div class="alert alert-info">Pilih periode untuk melihat perhitungan.</div>
@elseif(isset($hasil['pesan']))
<div class="alert alert-warning"><i class="bi bi-exclamation-triangle me-2"></i>{{ $hasil['pesan'] }}</div>
@else

{{-- Ranking --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0 text-dark fw-bold"><i class="bi bi-trophy-fill me-2 text-warning"></i> Hasil Peringkat Kelayakan Akhir (SAW)</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-saw text-white">
                <tr><th>Rank</th><th>Nama Calon</th><th>NIM</th><th>Prodi</th><th>Nilai Preferensi (Vi)</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
                @foreach($hasil['ranking'] as $row)
                <tr class="{{ $row['rank'] === 1 ? 'table-primary border-start border-3 border-primary' : '' }}" style="{{ $row['rank'] === 1 ? 'background-color: rgba(0, 143, 213, 0.05);' : '' }}">
                    <td><span class="rank-badge rank-{{ min($row['rank'], 3) }}">{{ $row['rank'] }}</span></td>
                    <td><strong>{{ $row['alternatif']->nama }}</strong></td>
                    <td>{{ $row['alternatif']->nim }}</td>
                    <td>{{ $row['alternatif']->prodi }}</td>
                    <td><strong>{{ number_format($row['nilai'], 6) }}</strong></td>
                    <td>
                        @if($row['rank'] === 1)
                            <span class="badge bg-success">Rekomendasi Terbaik</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Langkah SAW --}}
<div class="accordion" id="sawSteps">
    <div class="accordion-item border-0 shadow-sm mb-3">
        <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#step1">
                1. Matriks Keputusan (X)
            </button>
        </h2>
        <div id="step1" class="accordion-collapse collapse show" data-bs-parent="#sawSteps">
            <div class="accordion-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 table-saw">
                        <thead><tr><th>Alternatif</th>@foreach($hasil['kriterias'] as $k)<th>{{ $k->kode }} — {{ $k->nama }}</th>@endforeach</tr></thead>
                        <tbody>
                            @foreach($hasil['alternatifs'] as $alt)
                            <tr>
                                <td>{{ $alt->nama }}</td>
                                @foreach($hasil['kriterias'] as $k)
                                    <td class="text-center">{{ number_format($hasil['matriks'][$alt->id][$k->id] ?? 0, 2) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="accordion-item border-0 shadow-sm mb-3">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step2">
                2. Matriks Normalisasi (R) — Benefit: X/max, Cost: min/X
            </button>
        </h2>
        <div id="step2" class="accordion-collapse collapse" data-bs-parent="#sawSteps">
            <div class="accordion-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 table-saw">
                        <thead><tr><th>Alternatif</th>@foreach($hasil['kriterias'] as $k)<th>{{ $k->kode }} ({{ $k->jenis }})</th>@endforeach</tr></thead>
                        <tbody>
                            @foreach($hasil['alternatifs'] as $alt)
                            <tr>
                                <td>{{ $alt->nama }}</td>
                                @foreach($hasil['kriterias'] as $k)
                                    <td class="text-center">{{ number_format($hasil['normalisasi'][$alt->id][$k->id] ?? 0, 4) }}</td>
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="accordion-item border-0 shadow-sm mb-3">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step3">
                3. Matriks Terbobot (V = W × R) — Total Bobot: {{ number_format($hasil['total_bobot'], 4) }}
            </button>
        </h2>
        <div id="step3" class="accordion-collapse collapse" data-bs-parent="#sawSteps">
            <div class="accordion-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 table-saw">
                        <thead>
                            <tr>
                                <th>Alternatif</th>
                                @foreach($hasil['kriterias'] as $k)
                                    <th>{{ $k->kode }} (w={{ number_format($k->bobot, 2) }})</th>
                                @endforeach
                                <th>Vi = ΣV</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hasil['alternatifs'] as $alt)
                            <tr>
                                <td>{{ $alt->nama }}</td>
                                @foreach($hasil['kriterias'] as $k)
                                    <td class="text-center">{{ number_format($hasil['terbobot'][$alt->id][$k->id] ?? 0, 4) }}</td>
                                @endforeach
                                <td class="text-center fw-bold bg-light">{{ number_format($hasil['preferensi'][$alt->id] ?? 0, 6) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mt-3">
    <div class="card-body small text-muted">
        <strong>Rumus SAW:</strong>
        Kriteria benefit: r<sub>ij</sub> = x<sub>ij</sub> / max(x<sub>j</sub>);
        Kriteria cost: r<sub>ij</sub> = min(x<sub>j</sub>) / x<sub>ij</sub>;
        Nilai terbobot: v<sub>ij</sub> = w<sub>j</sub> × r<sub>ij</sub>;
        Nilai preferensi: V<sub>i</sub> = Σ v<sub>ij</sub> (semakin besar semakin baik).
    </div>
</div>
@endif
@endsection
