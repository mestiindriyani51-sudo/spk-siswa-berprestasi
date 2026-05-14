<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Ranking Siswa</title>

    <style>

        @page{
            margin: 15px;
        }

        body{
            font-family: Arial, sans-serif;
            color: #111827;
            font-size: 12px;
            margin: 20px;
        }

        .no-print{
            text-align: right;
            margin-bottom: 20px;
        }

        .btn{
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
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
            margin-bottom: 30px;
        }

        .logo{
            width: 80px;
            margin-bottom: 8px;
        }

        .header h2{
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .header h3{
            margin: 6px 0;
            font-size: 18px;
        }

        .header p{
            margin: 2px 0;
        }

        .judul{
            text-align: center;
            margin-bottom: 20px;
        }

        .judul h3{
            margin-bottom: 10px;
            font-size: 20px;
        }

        .info{
            font-size: 13px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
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
            padding: 9px;
        }

        tbody tr:nth-child(even){
            background: #f8fafc;
        }

        .center{
            text-align: center;
        }

        .top-rank{
            background: #dcfce7 !important;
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

        @media print {

            .no-print{
                display: none;
            }

            body{
                margin: 0;
            }

        }

    </style>
</head>

<body>

<!-- BUTTON -->

<div class="no-print">

    <button onclick="window.print()"
        class="btn btn-print">

        🖨️ Print

    </button>

    <a href="{{ route('spk.pdf', [
            'kelas' => request('kelas'),
            'mode' => 'download'
        ]) }}"
        class="btn btn-download">

        📄 Download PDF

    </a>

</div>

<!-- HEADER -->

<div class="header">

    <img src="{{ asset('images/logo-sekolah.png') }}"
        class="logo">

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

        {{ request('kelas') ?: 'Semua Kelas' }}

        |

        <strong>Tanggal Cetak:</strong>

        {{ date('d-m-Y') }}

    </div>

</div>

<!-- TABLE -->

<table>

    <thead>

        <tr>
            <th width="60">Rank</th>
            <th width="130">NIS</th>
            <th>Nama Siswa</th>
            <th width="100">Kelas</th>
            <th width="130">Keterangan</th>
        </tr>

    </thead>

    <tbody>

        @foreach($siswas as $siswa)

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
                {{ $siswa->nis }}
            </td>

            <td>
                {{ $siswa->nama }}
            </td>

            <td class="center">
                {{ $siswa->kelas }}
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

        @endforeach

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