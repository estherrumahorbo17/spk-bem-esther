@extends('layouts.app')
@section('title', 'Penilaian')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4 class="mb-0">Penilaian Alternatif</h4>
        <small class="text-muted">Matriks keputusan — isi skor setiap calon per kriteria</small>
    </div>
    <form method="GET">
        <select name="periode_id" class="form-select form-select-sm" onchange="this.form.submit()">
            @foreach($periodes as $p)
                <option value="{{ $p->id }}" {{ $periodeAktif && $periodeAktif->id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
            @endforeach
        </select>
    </form>
</div>

@if(!$periodeAktif || $kriterias->isEmpty() || $alternatifs->isEmpty())
<div class="alert alert-warning">Lengkapi data periode, kriteria, dan alternatif terlebih dahulu.</div>
@else
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('nilai.store') }}" method="POST">
            @csrf
            <input type="hidden" name="periode_id" value="{{ $periodeAktif->id }}">
            <div class="table-responsive">
                <table class="table table-bordered table-saw">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            @foreach($kriterias as $k)
                                <th class="text-center" title="{{ $k->nama }}">
                                    {{ $k->kode }}<br>
                                    <small>({{ $k->jenis }})</small>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($alternatifs as $alt)
                        <tr>
                            <td>
                                <strong>{{ $alt->nama }}</strong><br>
                                <small class="text-muted">{{ $alt->nim }}</small>
                            </td>
                            @foreach($kriterias as $k)
                            <td>
                                <input type="number" step="0.01" min="0"
                                    name="nilai[{{ $alt->id }}][{{ $k->id }}]"
                                    class="form-control form-control-sm text-center"
                                    value="{{ $matriks[$alt->id][$k->id] ?? '' }}"
                                    placeholder="0">
                            </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <button type="submit" class="btn btn-uhnp mt-3"><i class="bi bi-save me-1"></i> Simpan Penilaian</button>
            <a href="{{ route('perhitungan.index', ['periode_id' => $periodeAktif->id]) }}" class="btn btn-outline-primary mt-3">Lihat Perhitungan SAW</a>
        </form>
    </div>
</div>
@endif
@endsection
