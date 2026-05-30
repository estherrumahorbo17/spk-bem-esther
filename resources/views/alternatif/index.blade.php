@extends('layouts.app')
@section('title', 'Alternatif')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h4 class="mb-0">Alternatif Calon BEM</h4>
    <div class="d-flex gap-2">
        <form method="GET">
            <select name="periode_id" class="form-select form-select-sm" onchange="this.form.submit()">
                @foreach($periodes as $p)
                    <option value="{{ $p->id }}" {{ $periodeAktif && $periodeAktif->id == $p->id ? 'selected' : '' }}>{{ $p->nama }}</option>
                @endforeach
            </select>
        </form>
        <a href="{{ route('alternatif.create') }}" class="btn btn-uhnp btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>No</th><th>Foto</th><th>Nama</th><th>NIM</th><th>Prodi</th><th>Fakultas</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($alternatifs as $i => $a)
                <tr>
                    <td>{{ $alternatifs->firstItem() + $i }}</td>
                    <td>
                        @if($a->foto)
                            <img src="{{ asset($a->foto) }}" alt="{{ $a->nama }}" class="rounded-circle border" style="width: 40px; height: 40px; object-fit: cover;">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($a->nama) }}&background=008fd5&color=fff&size=40" class="rounded-circle" style="width: 40px; height: 40px;" alt="{{ $a->nama }}">
                        @endif
                    </td>
                    <td><strong>{{ $a->nama }}</strong></td>
                    <td>{{ $a->nim }}</td>
                    <td>{{ $a->prodi }}</td>
                    <td>{{ $a->fakultas ?? '-' }}</td>
                    <td>
                        <a href="{{ route('alternatif.edit', $a) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('alternatif.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada alternatif</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($alternatifs->hasPages())<div class="card-footer">{{ $alternatifs->links() }}</div>@endif
</div>
@endsection
