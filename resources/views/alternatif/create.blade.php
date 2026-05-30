@extends('layouts.app')
@section('title', 'Tambah Alternatif')
@section('content')
<div class="page-header"><h4 class="mb-0">Tambah Alternatif Calon</h4></div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('alternatif.store') }}" method="POST" enctype="multipart/form-data">@csrf
        @include('alternatif._form')
        <button type="submit" class="btn btn-uhnp">Simpan</button>
        <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
