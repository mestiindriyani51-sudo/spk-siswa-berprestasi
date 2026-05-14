@extends('layouts.app')

@section('title','Kriteria & Bobot')

@section('content')

<div class="card p-4">
<table class="table table-bordered">
<thead>
<tr>
<th>Kode</th>
<th>Nama</th>
<th>Bobot</th>
<th>Jenis</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($kriterias as $k)
<tr>
<td>{{ $k->kode }}</td>
<td>{{ $k->nama }}</td>
<td>{{ $k->bobot }}</td>
<td>{{ $k->jenis }}</td>
<td>
<a href="/kriteria/{{ $k->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
</td>
</tr>
@endforeach
</tbody>

</table>
</div>

@endsection