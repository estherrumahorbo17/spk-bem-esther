@extends('layouts.app')
@section('title', 'Kriteria')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4 class="mb-0">Data Kriteria</h4>
        @if($periodeAktif)
            <small class="text-muted">Periode: {{ $periodeAktif->nama }} — Total Bobot: <strong>{{ number_format($totalBobot, 2) }}</strong>
            @if(abs($totalBobot - 1) > 0.001)<span class="text-danger">(seharusnya 1.00)</span>@endif
            </small>
        @endif
    </div>
    <div class="d-flex gap-2">
        <form method="GET" class="d-flex gap-2">
            <select name="periode_id" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach($periodes as $p)
                    <option value="{{ $p->id }}" {{ $periodeAktif && $periodeAktif->id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('kriteria.create') }}" class="btn btn-uhnp btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Kode</th><th>Nama</th><th>Bobot</th><th>Jenis</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($kriterias as $k)
                <tr>
                    <td><span class="badge bg-dark">{{ $k->kode }}</span></td>
                    <td>{{ $k->nama }}</td>
                    <td>{{ number_format($k->bobot, 4) }}</td>
                    <td><span class="badge {{ $k->jenis === 'benefit' ? 'bg-success' : 'bg-danger' }}">{{ ucfirst($k->jenis) }}</span></td>
                    <td>
                        <a href="{{ route('kriteria.edit', $k) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('kriteria.destroy', $k) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kriteria</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kriterias->hasPages())<div class="card-footer">{{ $kriterias->links() }}</div>@endif
</div>
@endsection
