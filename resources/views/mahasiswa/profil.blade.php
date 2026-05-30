@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Profil Pemilih</h4>
        <p class="text-muted mb-0 small">Detail informasi akun mahasiswa dan status keikutsertaan voting Pemilihan BEM.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 12px;">
            <div class="bg-uhnp p-4 text-center text-white position-relative" style="background: linear-gradient(135deg, var(--uhnp-blue) 0%, var(--uhnp-blue-dark) 100%); border-bottom: 3px solid var(--uhnp-gold);">
                <div class="mx-auto rounded-circle overflow-hidden mb-3 border border-3 border-light shadow-sm" style="width: 100px; height: 100px;">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=ffd800&color=333&size=100" class="w-100 h-100 object-fit-cover" alt="{{ $user->name }}">
                </div>
                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <p class="mb-0 opacity-75 small">NIM: {{ $user->nim ?? '-' }}</p>
            </div>
            
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show small py-2 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.6rem;"></button>
                    </div>
                @endif

                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-person-lines-fill me-2 text-secondary"></i> Data Mahasiswa</h6>
                
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-0">Username</label>
                        <div class="fw-bold text-dark">{{ $user->username }}</div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-0">Surel (Email)</label>
                        <div class="fw-bold text-dark">{{ $user->email ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-0">Tanggal Terdaftar</label>
                        <div class="fw-bold text-dark">{{ $user->created_at->translatedFormat('d F Y, H:i') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label text-muted small mb-0">Tingkat Hak Akses</label>
                        <div class="fw-bold text-dark"><span class="badge bg-secondary rounded-pill">Mahasiswa (Pemilih)</span></div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-envelope-open-fill me-2 text-secondary"></i> Status Partisipasi Voting</h6>
                
                <div class="d-flex align-items-center gap-3 bg-light p-3 rounded-3 flex-wrap">
                    @if($myVote)
                        <div class="icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem; flex-shrink: 0;">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-bold text-success">Sudah Memilih</div>
                            <div class="text-muted small">Anda telah memilih kandidat: <strong class="text-dark">{{ $myVote->alternatif->nama }}</strong> pada {{ $myVote->created_at->translatedFormat('d F Y, H:i') }}</div>
                        </div>
                        <div class="text-end">
                            <form action="{{ route('mahasiswa.reset-vote') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pilihan suara Anda?')">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger fw-bold rounded-3">
                                    <i class="bi bi-trash3-fill me-1"></i> Batal Memilih
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="icon bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 1.5rem;">
                            <i class="bi bi-exclamation-circle-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-warning">Belum Memilih</div>
                            <div class="text-muted small">Anda belum memberikan hak suara Anda. Silakan kunjungi menu <a href="{{ route('mahasiswa.kandidat') }}" class="fw-bold text-decoration-none" style="color: var(--uhnp-blue);">Daftar Kandidat</a> untuk memilih.</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
