@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h4 class="fw-bold mb-3">Edit Periode</h4>

    <form method="POST" action="{{ route('periode.update', $periode->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tahun Ajaran</label>
            <input type="text" name="tahun_ajaran" value="{{ $periode->tahun_ajaran }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Semester</label>
            <select name="semester" class="form-control" required>
                <option value="Ganjil" {{ $periode->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ $periode->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
            </select>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="status" value="1" class="form-check-input" {{ $periode->status ? 'checked' : '' }}>
            <label class="form-check-label">Jadikan periode aktif</label>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('periode.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection