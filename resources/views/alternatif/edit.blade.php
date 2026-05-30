@extends('layouts.app')
@section('title', 'Edit Alternatif')
@section('content')
<div class="page-header"><h4 class="mb-0">Edit Alternatif Calon</h4></div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('alternatif.update', $alternatif) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT')
        @include('alternatif._form', ['alternatif' => $alternatif])
        <button type="submit" class="btn btn-uhnp">Update</button>
        <a href="{{ route('alternatif.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
