@extends('layouts.app')

@section('title', 'Data Nilai')

@section('content')
<div class="card p-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold">Daftar Nilai Siswa</h5>
        <a href="{{ route('nilai.create') }}" class="btn btn-primary">+ Tambah Nilai</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Akademik</th>
                    <th>Absensi</th>
                    <th>Sikap</th>
                    <th>Ekskul</th>
                    <th>Nilai Ekskul</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($nilais as $nilai)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td>
                        {{ $nilai->siswa->nama ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ $nilai->siswa->kelas ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ $nilai->akademik }}
                    </td>

                    <td class="text-center">
                        {{ $nilai->absensi }}
                    </td>

                    <td class="text-center">
                        {{ $nilai->sikap }}
                    </td>

                    {{-- NAMA EKSKUL --}}
                    <td>
                        {{ $nilai->ekstrakurikulerData->nama ?? '-' }}
                    </td>

                    {{-- NILAI EKSKUL --}}
                    <td class="text-center">
                        {{ $nilai->ekstrakurikuler }}
                    </td>

                    <td class="text-center">
                        <a href="{{ route('nilai.edit', $nilai->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('nilai.destroy', $nilai->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">
                        Data nilai belum ada.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection