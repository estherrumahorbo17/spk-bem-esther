@extends('layouts.app')
@section('title', 'Tambah Periode')
@section('content')
<div class="page-header"><h4 class="mb-0">Tambah Periode</h4></div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('periode.store') }}" method="POST">
            @csrf
            @include('periode._form')
            <button type="submit" class="btn btn-uhnp">Simpan</button>
            <a href="{{ route('periode.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
