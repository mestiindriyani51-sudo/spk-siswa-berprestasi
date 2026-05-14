@extends('layouts.app')

@section('title','Data Ekstrakurikuler')

@section('content')

<div class="card p-4">
<a href="/ekskul/create" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-bordered">
<tr>
<th>No</th>
<th>Nama</th>
<th>Aksi</th>
</tr>

@foreach($data as $d)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $d->nama }}</td>
<td>
<a href="/ekskul/{{ $d->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
<form action="/ekskul/{{ $d->id }}" method="POST" style="display:inline">
@csrf @method('DELETE')
<button class="btn btn-danger btn-sm">Hapus</button>
</form>
</td>
</tr>
@endforeach

</table>
</div>

@endsection