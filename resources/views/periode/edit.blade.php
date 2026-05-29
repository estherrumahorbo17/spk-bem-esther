@extends('layouts.app')
@section('title', 'Edit Periode')
@section('content')
<div class="page-header"><h4 class="mb-0">Edit Periode</h4></div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('periode.update', $periode) }}" method="POST">
            @csrf @method('PUT')
            @include('periode._form', ['periode' => $periode])
            <button type="submit" class="btn btn-uhnp">Update</button>
            <a href="{{ route('periode.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
