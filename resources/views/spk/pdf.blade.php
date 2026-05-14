<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan Ranking Siswa</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #111827;
            margin: 25px;
        }

        .action-bar{
            text-align: right;
            margin-bottom: 20px;
        }

        .btn{
            padding: 10px 16px;
            border-radius: 8px;
            border: none;
            color: white;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-print{
            background: #111827;
        }

        .btn-download{
            background: #dc2626;
        }

        .header{
            text-align: center;
            border-bottom: 3px solid #111827;
            padding-bottom: 15px;
            margin-bottom: 28px;
        }

        .header h2{
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .header h3{
            margin: 5px 0;
            font-size: 18px;
        }

        .header p{
            margin: 2px 0;
            font-size: 12px;
        }

        .judul{
            text-align: center;
            margin-bottom: 20px;
        }

        .judul h3{
            margin-bottom: 8px;
            font-size: 20px;
        }

        .info{
            font-size: 13px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        th{
            background: #2563eb;
            color: white;
            padding: 10px;
            border: 1px solid #cbd5e1;
            text-align: center;
        }

        td{
            border: 1px solid #cbd5e1;
            padding: 8px;
        }

        tbody tr:nth-child(even){
            background: #f8fafc;
        }

        .center{
            text-align: center;
        }

        .top-rank{
            background: #dcfce7;
            font-weight: bold;
        }

        .badge-success{
            background: #16a34a;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .badge-secondary{
            background: #64748b;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
        }

        .ttd{
            margin-top: 60px;
            width: 250px;
            float: right;
            text-align: center;
        }

        .space{
            height: 70px;
        }

        @media print{

            .action-bar{
                display: none;
            }

            body{
                margin: 10px;
            }

        }

    </style>
</head>

<body>

@if(!$download)

<div class="action-bar">

    <button onclick="window.print()"
        class="btn btn-print">

        Print

    </button>

    <a href="{{ route('spk.pdf', [
            'kelas' => $kelas,
            'mode' => 'download'
        ]) }}"
        class="btn btn-download">

        Download PDF

    </a>

</div>

@endif

<!-- HEADER -->

<div class="header">

    <h2>SMP NEGERI 2 JAWILAN</h2>

    <h3>
        SISTEM PENDUKUNG KEPUTUSAN SISWA BERPRESTASI
    </h3>

    <p>
        Junti, Kecamatan Jawilan, Kabupaten Serang - Banten
    </p>

    <p>
        Website SPK Metode SAW
    </p>

</div>

<!-- JUDUL -->

<div class="judul">

    <h3>
        LAPORAN HASIL RANKING SISWA BERPRESTASI
    </h3>

    <div class="info">

        <strong>Kelas:</strong>

        {{ $kelas ?: 'Semua Kelas' }}

        |

        <strong>Tanggal Cetak:</strong>

        {{ date('d-m-Y') }}

    </div>

</div>

<!-- TABEL -->

<table>

    <thead>

        <tr>
            <th width="50">Rank</th>
            <th width="120">NIS</th>
            <th>Nama Siswa</th>
            <th width="90">Kelas</th>
            <th width="120">Skor Akhir</th>
            <th width="150">Keterangan</th>
        </tr>

    </thead>

    <tbody>

        @forelse($hasil as $row)

        <tr class="{{ $loop->iteration == 1 ? 'top-rank' : '' }}">

            <td class="center">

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

            <td>
                {{ $row['siswa']->nis }}
            </td>

            <td>
                {{ $row['siswa']->nama }}
            </td>

            <td class="center">
                {{ $row['siswa']->kelas }}
            </td>

            <td class="center">
                {{ number_format($row['skor'], 4) }}
            </td>

            <td class="center">

                @if($loop->iteration == 1)

                    <span class="badge-success">
                        Siswa Berprestasi
                    </span>

                @else

                    <span class="badge-secondary">
                        Alternatif
                    </span>

                @endif

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="6" class="center">

                Data ranking tidak tersedia.

            </td>

        </tr>

        @endforelse

    </tbody>

</table>

<!-- TTD -->

<div class="ttd">

    Serang, {{ date('d-m-Y') }}

    <br><br>

    Kepala Sekolah

    <div class="space"></div>

    ______________________

</div>

</body>
</html>