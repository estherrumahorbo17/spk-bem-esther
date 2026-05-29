@extends('layouts.app')
@section('title', 'Edit Kriteria')
@section('content')
<div class="page-header"><h4 class="mb-0">Edit Kriteria</h4></div>
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('kriteria.update', $kriteria) }}" method="POST">@csrf @method('PUT')
        @include('kriteria._form', ['kriteria' => $kriteria])
        <button type="submit" class="btn btn-uhnp">Update</button>
        <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div></div>
@endsection
