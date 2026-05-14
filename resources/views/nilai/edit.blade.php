@extends('layouts.app')

@section('title', 'Edit Nilai')

@section('content')
<div class="card p-4">
    <form action="{{ route('nilai.update', $nilai->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Siswa</label>
            <input type="text" value="{{ $nilai->siswa->nama }}" class="form-control" disabled>
        </div>

        <div class="mb-3">
            <label>Nilai Akademik</label>
            <input type="number" name="akademik" value="{{ $nilai->akademik }}" class="form-control" min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Nilai Absensi</label>
            <input type="number" name="absensi" value="{{ $nilai->absensi }}" class="form-control" min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Nilai Sikap</label>
            <input type="number" name="sikap" value="{{ $nilai->sikap }}" class="form-control" min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Nilai Ekstrakurikuler</label>
            <input type="number" name="ekstrakurikuler" value="{{ $nilai->ekstrakurikuler }}" class="form-control" min="0" max="100" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection