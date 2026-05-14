@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="card p-4">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Daftar Siswa</h5>

        <div class="d-flex flex-wrap gap-2">

            <form action="{{ route('siswa.import') }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center gap-2">
                @csrf

                <input 
                    type="file" 
                    name="file" 
                    accept=".xls,.xlsx,.csv"
                    class="form-control form-control-sm"
                    required
                >

                <button type="submit" class="btn btn-success btn-sm">
                    Import Excel
                </button>
            </form>

            <a href="{{ route('siswa.create') }}" class="btn btn-primary btn-sm">
                + Tambah
            </a>

        </div>
    </div>

    <small class="text-muted mb-3 d-block">
        Format import Excel wajib memiliki kolom: <b>nis</b>, <b>nama</b>, <b>kelas</b>
    </small>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($siswas as $siswa)
                <tr>
                    <td class="text-center">
                        {{ $loop->iteration + ($siswas->currentPage() - 1) * $siswas->perPage() }}
                    </td>
                    <td>{{ $siswa->nis }}</td>
                    <td>{{ $siswa->nama }}</td>
                    <td class="text-center">{{ $siswa->kelas }}</td>
                    <td class="text-center">
                        <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Data siswa belum ada.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $siswas->links() }}
    </div>

</div>
@endsection