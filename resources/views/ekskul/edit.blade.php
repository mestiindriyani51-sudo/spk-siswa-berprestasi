@extends('layouts.app')

@section('title','Edit Ekskul')

@section('content')

<div class="card p-4">
<form method="POST" action="/ekskul/{{ $ekskul->id }}">
@csrf
@method('PUT')

<input type="text" name="nama" value="{{ $ekskul->nama }}" class="form-control mb-3">

<button class="btn btn-primary">Update</button>

</form>
</div>

@endsection