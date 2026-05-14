@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="fw-bold">Periode Penilaian</h4>
        <a href="{{ route('periode.create') }}" class="btn btn-primary">+ Tambah Periode</a>
    </div>

    <table class="table table-bordered">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Tahun Ajaran</th>
                <th>Semester</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($periodes as $periode)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $periode->tahun_ajaran }}</td>
                <td>{{ $periode->semester }}</td>
                <td>
                    @if($periode->status)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('periode.edit', $periode->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('periode.destroy', $periode->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus periode?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection