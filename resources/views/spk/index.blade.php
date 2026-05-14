@extends('layouts.app')

@section('content')

<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">

    <form action="{{ route('spk.index') }}" method="GET">

        <div class="row align-items-end g-3">

            <!-- FILTER KELAS -->

            <div class="col-md-5">

                <label class="form-label fw-bold">
                    Pilih Kelas
                </label>

                <select name="kelas" class="form-select rounded-3">

                    <option value="">
                        -- Semua Kelas --
                    </option>

                    @foreach($daftarKelas as $item)

                        <option value="{{ $item }}"
                            {{ request('kelas') == $item ? 'selected' : '' }}>

                            {{ $item }}

                        </option>

                    @endforeach

                </select>

            </div>

            <!-- BUTTON -->

            <div class="col-md-7">

                <div class="d-flex flex-wrap gap-2">

                    <!-- FILTER -->

                    <button type="submit"
                        class="btn btn-primary rounded-3 px-4 fw-bold">

                        🔍 Filter

                    </button>

                    <!-- CETAK -->

                    <a href="{{ route('spk.pdf', [
                            'kelas' => request('kelas'),
                            'mode' => 'print'
                        ]) }}"

                        target="_blank"

                        class="btn btn-dark rounded-3 px-4 fw-bold">

                        🖨️ Cetak Laporan

                    </a>

                    <!-- DOWNLOAD PDF -->

                    <a href="{{ route('spk.pdf', [
                            'kelas' => request('kelas'),
                            'mode' => 'download'
                        ]) }}"

                        class="btn btn-danger rounded-3 px-4 fw-bold">

                        📄 Download PDF

                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

<!-- TABLE -->

<div class="card border-0 shadow-sm rounded-4 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                🏆 Ranking Siswa

                @if(request('kelas'))

                    <span class="text-primary">
                        Kelas {{ request('kelas') }}
                    </span>

                @endif

            </h3>

            <small class="text-muted">
                Hasil perhitungan metode SAW
            </small>

        </div>

        <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill">
            Total:
            {{ count($hasil) }}
            Siswa
        </span>

    </div>

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-primary text-center">

                <tr>
                    <th width="80">Rank</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th width="100">Kelas</th>
                    <th width="130">Skor</th>
                    <th width="180">Keterangan</th>
                </tr>

            </thead>

            <tbody>

                @forelse($hasil as $row)

                    <tr class="{{ $loop->iteration == 1 ? 'table-success fw-bold' : '' }}">

                        <!-- RANK -->

                        <td class="text-center">

                            @if($loop->iteration == 1)

                                🥇

                            @elseif($loop->iteration == 2)

                                🥈

                            @elseif($loop->iteration == 3)

                                🥉

                            @else

                                {{ $loop->iteration }}

                            @endif

                        </td>

                        <!-- NIS -->

                        <td>
                            {{ $row['siswa']->nis }}
                        </td>

                        <!-- NAMA -->

                        <td>
                            {{ $row['siswa']->nama }}
                        </td>

                        <!-- KELAS -->

                        <td class="text-center">

                            <span class="badge bg-info text-dark px-3 py-2 rounded-pill">

                                {{ $row['siswa']->kelas }}

                            </span>

                        </td>

                        <!-- SKOR -->

                        <td class="text-center fw-bold text-primary">

                            {{ number_format($row['skor'], 4) }}

                        </td>

                        <!-- KETERANGAN -->

                        <td>

                            @if($loop->iteration == 1)

                                <span class="badge bg-success px-3 py-2">
                                    Siswa Berprestasi
                                </span>

                            @else

                                <span class="badge bg-secondary px-3 py-2">
                                    Alternatif
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center text-muted py-5">

                            Data ranking belum tersedia.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection