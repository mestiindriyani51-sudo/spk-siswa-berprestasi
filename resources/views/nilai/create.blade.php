@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h4 class="fw-bold mb-3">Tambah Nilai</h4>

    <form action="{{ route('nilai.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Periode</label>
            <select name="periode_id" class="form-control" required>
                <option value="">-- Pilih Periode --</option>
                @foreach($periodes as $periode)
                    <option value="{{ $periode->id }}">
                        {{ $periode->tahun_ajaran }} - {{ $periode->semester }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nama Siswa</label>
            <select name="siswa_id" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($siswas as $siswa)
                    <option value="{{ $siswa->id }}">
                        {{ $siswa->nis }} - {{ $siswa->nama }} - {{ $siswa->kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nilai Akademik</label>
            <input type="number" name="akademik" class="form-control" min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Nilai Absensi</label>
            <input type="number" name="absensi" class="form-control" min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Nilai Sikap</label>
            <input type="number" name="sikap" class="form-control" min="0" max="100" required>
        </div>

        <div class="mb-3">
            <label>Ekstrakurikuler <small class="text-muted">(Opsional)</small></label>
            <select name="ekstrakurikuler_id" class="form-control">
                <option value="">-- Tidak Ikut Ekskul --</option>
                @foreach($ekskuls as $e)
                    <option value="{{ $e->id }}">{{ $e->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Nilai Ekstrakurikuler <small class="text-muted">(Opsional)</small></label>
            <input
                type="number"
                name="ekstrakurikuler"
                class="form-control"
                min="0"
                max="100"
                placeholder="Kosongkan jika tidak ikut ekskul">
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('nilai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection