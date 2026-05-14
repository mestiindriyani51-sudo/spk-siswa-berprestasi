@extends('layouts.app')

@section('title','Edit Kriteria')

@section('content')

<div class="card p-4">
<form method="POST" action="/kriteria/{{ $kriteria->id }}">
@csrf
@method('PUT')

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" value="{{ $kriteria->nama }}" class="form-control">
</div>

<div class="mb-3">
<label>Bobot</label>
<input type="number" step="0.1" name="bobot" value="{{ $kriteria->bobot }}" class="form-control">
</div>

<div class="mb-3">
<label>Jenis</label>
<select name="jenis" class="form-control">
<option value="benefit">Benefit</option>
<option value="cost">Cost</option>
</select>
</div>

<button class="btn btn-primary">Update</button>
</form>
</div>

@endsection