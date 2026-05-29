@extends('layouts.app')
@section('title', 'Periode')
@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div><h4 class="mb-0">Data Periode</h4></div>
    <a href="{{ route('periode.create') }}" class="btn btn-uhnp btn-sm"><i class="bi bi-plus-lg"></i> Tambah</a>
</div>
<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>No</th><th>Nama</th><th>Tahun</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($periodes as $i => $p)
                <tr>
                    <td>{{ $periodes->firstItem() + $i }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->tahun }}</td>
                    <td><span class="badge {{ $p->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        <a href="{{ route('periode.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('periode.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus periode ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($periodes->hasPages())<div class="card-footer">{{ $periodes->links() }}</div>@endif
</div>
@endsection
