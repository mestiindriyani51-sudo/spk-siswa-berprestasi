@extends('layouts.app')

@section('title','Tambah Ekskul')

@section('content')

<div class="card p-4">
<form method="POST" action="/ekskul">
@csrf

<input type="text" name="nama" class="form-control mb-3" placeholder="Nama ekskul">

<button class="btn btn-primary">Simpan</button>

</form>
</div>

@endsection