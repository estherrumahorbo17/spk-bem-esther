@extends('layouts.app')

@section('title', 'Partisipasi Mahasiswa')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Partisipasi Mahasiswa & Voting</h4>
        <p class="text-muted mb-0 small">Monitoring status pemilihan mahasiswa dan mengunduh laporan rekapitulasi.</p>
    </div>
    <div>
        <a href="{{ route('admin.ekspor') }}" class="btn btn-success d-flex align-items-center gap-2">
            <i class="bi bi-file-earmark-excel-fill"></i> Ekspor Laporan BEM
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-primary bg-opacity-10 text-primary" style="width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;"><i class="bi bi-people-fill"></i></div>
                <div>
                    <div class="text-muted small">Total Mahasiswa</div>
                    <h3 class="mb-0 fw-bold">{{ $totalMahasiswa }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-success">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-success bg-opacity-10 text-success" style="width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;"><i class="bi bi-check-circle-fill"></i></div>
                <div>
                    <div class="text-muted small">Sudah Memilih</div>
                    <h3 class="mb-0 fw-bold">{{ $sudahMemilih }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-danger">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="icon bg-danger bg-opacity-10 text-danger" style="width:48px;height:48px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;"><i class="bi bi-exclamation-circle-fill"></i></div>
                <div>
                    <div class="text-muted small">Belum Memilih</div>
                    <h3 class="mb-0 fw-bold">{{ $belumMemilih }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-table me-2 text-secondary"></i> Daftar Mahasiswa & Status Voting</h5>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th width="60" class="text-center">No</th>
                    <th>Nama Mahasiswa</th>
                    <th>Username</th>
                    <th>NIM</th>
                    <th>Surel (Email)</th>
                    <th class="text-center">Status Voting</th>
                    <th class="text-center">Kandidat Pilihan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mahasiswa as $index => $mhs)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $mhs->name }}</strong></td>
                    <td><code>{{ $mhs->username }}</code></td>
                    <td>{{ $mhs->nim ?? '-' }}</td>
                    <td>{{ $mhs->email ?? '-' }}</td>
                    <td class="text-center">
                        @php
                            $vote = \App\Models\Vote::where('user_id', $mhs->id)->with('alternatif')->first();
                        @endphp
                        @if($vote)
                            <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Sudah Memilih</span>
                        @else
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="bi bi-exclamation-circle-fill me-1"></i> Belum Memilih</span>
                        @endif
                    </td>
                    <td class="text-center fw-medium text-dark">
                        {{ $vote ? $vote->alternatif->nama : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">Belum ada data mahasiswa terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
