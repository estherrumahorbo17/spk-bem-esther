@extends('layouts.app')

@section('title', 'Daftar Kandidat')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4 class="mb-1">Daftar Lengkap Kandidat BEM</h4>
        <p class="text-muted mb-0 small">Berikut adalah profil lengkap beserta visi, misi, dan formulir pemilihan suara Ketua BEM.</p>
    </div>
</div>

@if($periodeAktif)
    <div class="row g-4">
        @foreach($alternatifs as $alt)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100 overflow-hidden" style="border-radius: 12px;">
                    <!-- Candidate Header Info -->
                    <div class="p-4 text-center bg-white border-bottom position-relative">
                        <!-- IPK Badge -->
                        @php
                            $ipkKriteria = $periodeAktif->kriterias()->where('kode', 'C1')->first();
                            $ipkNilai = $alt->nilais()->where('user_id', null)->where('kriteria_id', $ipkKriteria?->id)->value('nilai');
                        @endphp
                        <span class="badge bg-success position-absolute rounded-pill" style="top: 15px; right: 15px; font-size: 0.8rem;">
                            IPK: {{ number_format($ipkNilai ?? 0, 2) }}
                        </span>

                        <div class="mx-auto rounded-circle overflow-hidden mb-3 border border-3 border-light shadow-sm" style="width: 100px; height: 100px;">
                            @if($alt->foto)
                                <img src="{{ asset($alt->foto) }}" class="w-100 h-100 object-fit-cover" alt="{{ $alt->nama }}">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($alt->nama) }}&background=008fd5&color=fff&size=100" class="w-100 h-100 object-fit-cover" alt="{{ $alt->nama }}">
                            @endif
                        </div>
                        <h5 class="fw-bold text-dark mb-1">{{ $alt->nama }}</h5>
                        <p class="text-muted small mb-0">{{ $alt->prodi }} ({{ $alt->nim }})</p>
                        <span class="badge bg-light text-secondary mt-2 px-3 py-1 rounded-pill" style="font-size: 0.75rem;">{{ $alt->jabatan ?? 'Kandidat Ketua BEM' }}</span>
                    </div>

                    <!-- Visi Misi Summary -->
                    <div class="card-body bg-light bg-opacity-50">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary small mb-1">Fakultas</label>
                            <div class="text-dark fw-medium small">{{ $alt->fakultas ?? '-' }}</div>
                        </div>

                        <div>
                            <label class="form-label fw-bold text-secondary small mb-1">Pernyataan Visi & Misi</label>
                            <div class="text-dark small text-truncate-3" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.5;">
                                Menjadikan organisasi mahasiswa sebagai wadah yang aktif, inovatif, dan berintegritas demi kemajuan Universitas HKBP Nommensen Pematangsiantar.
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card-footer bg-white border-0 p-3 d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm flex-fill py-2" data-bs-toggle="modal" data-bs-target="#modal-{{ $alt->id }}" style="border-radius: 8px;">
                            <i class="bi bi-info-circle me-1"></i> Detail Profil
                        </button>

                        @if(!$myVote)
                            <button type="button" class="btn btn-uhnp btn-sm flex-fill py-2" data-bs-toggle="collapse" data-bs-target="#voteForm-{{ $alt->id }}" aria-expanded="false" style="border-radius: 8px;">
                                <i class="bi bi-envelope-check me-1"></i> Pilih & Nilai
                            </button>
                        @else
                            @if($myVote->alternatif_id == $alt->id)
                                <button type="button" class="btn btn-success btn-sm flex-fill py-2 disabled" style="border-radius: 8px;">
                                    <i class="bi bi-check-circle-fill me-1"></i> Pilihan Anda
                                </button>
                            @else
                                <button type="button" class="btn btn-outline-light text-secondary btn-sm flex-fill py-2 disabled" style="border-radius: 8px;">
                                    <i class="bi bi-lock-fill me-1"></i> Terkunci
                                </button>
                            @endif
                        @endif
                    </div>

                    <!-- Collapse Vote Form (ratings) -->
                    @if(!$myVote)
                        <div class="collapse" id="voteForm-{{ $alt->id }}">
                            <div class="p-4 bg-white border-top">
                                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-star-fill text-warning me-1"></i> Beri Nilai untuk {{ $alt->nama }}</h6>
                                <form action="{{ route('mahasiswa.vote', $alt->id) }}" method="POST">
                                    @csrf
                                    @foreach($kriterias as $krit)
                                        @if($krit->kode !== 'C1') {{-- C1 IPK is auto loaded, let student rate other criteria 1-100 --}}
                                            <div class="mb-3">
                                                <label class="form-label text-secondary small fw-bold mb-1">{{ $krit->nama }} ({{ $krit->kode }})</label>
                                                <input type="number" name="kriteria_{{ $krit->id }}" class="form-control form-control-sm" min="1" max="100" placeholder="Skor 1-100" required>
                                                <div class="form-text small" style="font-size:0.7rem;">{{ $krit->deskripsi }}</div>
                                            </div>
                                        @else
                                            {{-- If it's IPK, auto inject the candidates actual IPK scaled to 100 --}}
                                            <input type="hidden" name="kriteria_{{ $krit->id }}" value="{{ round($ipkNilai * 25) }}">
                                        @endif
                                    @endforeach

                                    <button type="submit" class="btn btn-uhnp w-100 mt-2 py-2 fw-bold" style="border-radius: 8px;">
                                        <i class="bi bi-send-fill me-1"></i> Kirim Suara
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Modal Detail Profile -->
                <div class="modal fade" id="modal-{{ $alt->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content" style="border-radius: 12px;">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="fw-bold text-dark mb-0">Profil Lengkap Kandidat</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center p-4">
                                <div class="mx-auto rounded-circle overflow-hidden mb-3 border border-3 border-light shadow-sm" style="width: 120px; height: 120px;">
                                    @if($alt->foto)
                                        <img src="{{ asset($alt->foto) }}" class="w-100 h-100 object-fit-cover" alt="{{ $alt->nama }}">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($alt->nama) }}&background=008fd5&color=fff&size=120" class="w-100 h-100 object-fit-cover" alt="{{ $alt->nama }}">
                                    @endif
                                </div>
                                <h4 class="fw-bold text-dark mb-1">{{ $alt->nama }}</h4>
                                <p class="text-secondary small mb-3">{{ $alt->nim }} | {{ $alt->prodi }}</p>

                                <hr class="my-3 opacity-25">

                                <div class="row text-start g-3">
                                    <div class="col-6">
                                        <label class="form-label text-muted small mb-0">Fakultas</label>
                                        <div class="fw-bold text-dark">{{ $alt->fakultas ?? '-' }}</div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label text-muted small mb-0">Jabatan Saat Ini</label>
                                        <div class="fw-bold text-dark">{{ $alt->jabatan ?? 'Kandidat BEM' }}</div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-muted small mb-1">Visi</label>
                                        <p class="text-dark small mb-2 bg-light p-2 rounded" style="line-height: 1.5;">
                                            Menjadi organisasi kemahasiswaan BEM yang proaktif, kritis, inovatif, serta harmonis dalam pelayanan demi terwujudnya mahasiswa UHNP yang unggul dan berkarakter.
                                        </p>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-muted small mb-1">Misi</label>
                                        <ol class="text-dark small mb-0 ps-3 bg-light p-2 rounded" style="line-height: 1.5;">
                                            <li>Meningkatkan sinergitas dan keharmonisan internal seluruh ormawa kampus.</li>
                                            <li>Mewadahi pengembangan minat, bakat, serta kapasitas kepemimpinan mahasiswa.</li>
                                            <li>Menjadi penyalur aspirasi mahasiswa secara solutif, komunikatif, dan transparan.</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i> Belum ada periode pemilihan aktif saat ini.
    </div>
@endif
@endsection
