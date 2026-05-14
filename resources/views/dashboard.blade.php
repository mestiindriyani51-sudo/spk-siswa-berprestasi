@extends('layouts.app')

@section('content')

<style>

    /* =========================
       HERO
    ========================== */

    .hero{
        background:linear-gradient(135deg,#2563eb,#1d4ed8);
        border-radius:28px;
        padding:42px;
        color:white;
        position:relative;
        overflow:hidden;
        box-shadow:0 18px 40px rgba(37,99,235,.30);
    }

    .hero::before{
        content:'';
        position:absolute;
        width:320px;
        height:320px;
        background:rgba(255,255,255,.08);
        border-radius:50%;
        top:-140px;
        right:-90px;
    }

    .hero::after{
        content:'';
        position:absolute;
        width:220px;
        height:220px;
        background:rgba(255,255,255,.06);
        border-radius:50%;
        bottom:-90px;
        left:-50px;
    }

    .hero-content{
        position:relative;
        z-index:2;
    }

    .hero-badge{
        display:inline-block;
        background:rgba(255,255,255,.15);
        border:1px solid rgba(255,255,255,.18);
        padding:8px 18px;
        border-radius:30px;
        font-size:13px;
        font-weight:700;
        margin-bottom:18px;
        backdrop-filter:blur(6px);
    }

    .hero-title{
        font-size:44px;
        font-weight:900;
        line-height:1.2;
        margin-bottom:14px;
        color:#ffffff;
    }

    .hero-desc{
        font-size:16px;
        color:rgba(255,255,255,.90);
        max-width:720px;
        line-height:1.7;
    }

    .hero-school{
        position:absolute;
        right:70px;
        bottom:10px;
        font-size:120px;
        opacity:.08;
        z-index:1;
    }

    /* =========================
       KPI
    ========================== */

    .kpi-card{
        border:none;
        border-radius:24px;
        padding:20px;
        min-height:132px;
        box-shadow:0 14px 30px rgba(15,23,42,.20);
        position:relative;
        overflow:hidden;
        transition:.25s;
        background:linear-gradient(135deg,#1e293b,#020617);
        color:#ffffff;
    }

    .kpi-card:hover{
        transform:translateY(-4px);
    }

    .kpi-card::after{
        content:"";
        position:absolute;
        right:-38px;
        bottom:-38px;
        width:120px;
        height:120px;
        border-radius:50%;
        background:rgba(59,130,246,.22);
    }

    .kpi-icon{
        width:62px;
        height:62px;
        background:rgba(255,255,255,.12);
        border:1px solid rgba(255,255,255,.18);
        backdrop-filter:blur(8px);
        color:#ffffff;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:28px;
        box-shadow:0 8px 18px rgba(15,23,42,.12);
    }

    .kpi-number{
        font-size:32px;
        font-weight:900;
        line-height:1;
        color:#ffffff;
    }

    .kpi-label{
        font-size:16px;
        font-weight:900;
        color:#ffffff;
    }

    .kpi-sub{
        color:rgba(255,255,255,.72);
        font-size:13px;
        font-weight:600;
    }

    /* =========================
       CARD
    ========================== */

    .card-pro{
        border:none;
        border-radius:24px;
        box-shadow:0 10px 26px rgba(15,23,42,.08);
        background:#ffffff;
    }

    .chart-card{
        min-height:430px;
    }

    .chart-box{
        position:relative;
        height:290px;
        width:100%;
    }

    .badge-soft{
        background:#eff6ff;
        color:#1d4ed8;
        border:1px solid #bfdbfe;
        border-radius:12px;
        padding:7px 13px;
        font-weight:800;
        font-size:13px;
    }

    /* =========================
       RANKING
    ========================== */

    .ranking-list{
        margin-top:18px;
        display:grid;
        gap:10px;
    }

    .ranking-item{
        display:flex;
        justify-content:space-between;
        align-items:center;
        background:#f8fafc;
        border:1px solid #e2e8f0;
        border-radius:14px;
        padding:10px 14px;
        font-size:14px;
    }

    .ranking-name{
        font-weight:800;
        color:#334155;
    }

    .ranking-score{
        font-weight:900;
        color:#1d4ed8;
    }

    /* =========================
       QUICK MENU
    ========================== */

    .quick-link{
        display:flex;
        align-items:center;
        justify-content:space-between;
        text-decoration:none;
        background:#f8fafc;
        color:#334155;
        border:1px solid #e2e8f0;
        border-radius:17px;
        padding:15px 16px;
        font-weight:900;
        transition:.25s;
        font-size:15px;
    }

    .quick-link:hover{
        background:#e2e8f0;
        color:#1e293b;
        transform:translateX(3px);
    }

    .quick-icon{
        width:38px;
        height:38px;
        border-radius:13px;
        background:#ffffff;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        margin-right:10px;
        box-shadow:0 5px 12px rgba(15,23,42,.08);
    }

</style>

<!-- HERO -->

<div class="hero mb-4">

    <div class="hero-school">🏫</div>

    <div class="hero-content">

        <span class="hero-badge">
            ✨ Sistem Pendukung Keputusan
        </span>

        <h1 class="hero-title">
            Dashboard SPK Siswa<br>
            Berprestasi
        </h1>

        <p class="hero-desc">
            Sistem Pendukung Keputusan berbasis website menggunakan metode SAW
            untuk menentukan siswa berprestasi di SMPN 2 Jawilan.
        </p>

    </div>

</div>

<!-- KPI -->

<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="kpi-card">

            <div class="d-flex justify-content-between align-items-center">

                <div class="kpi-icon">👥</div>

                <div class="text-end">
                    <div class="kpi-label">Total Siswa</div>
                    <div class="kpi-number">{{ $totalSiswa }}</div>
                    <div class="kpi-sub">Siswa terdaftar</div>
                </div>

            </div>

        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-card">

            <div class="d-flex justify-content-between align-items-center">

                <div class="kpi-icon">📊</div>

                <div class="text-end">
                    <div class="kpi-label">Data Nilai</div>
                    <div class="kpi-number">{{ $totalNilai }}</div>
                    <div class="kpi-sub">Data nilai masuk</div>
                </div>

            </div>

        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-card">

            <div class="d-flex justify-content-between align-items-center">

                <div class="kpi-icon">⚙️</div>

                <div class="text-end">
                    <div class="kpi-label">Kriteria</div>
                    <div class="kpi-number">{{ $totalKriteria }}</div>
                    <div class="kpi-sub">Kriteria penilaian</div>
                </div>

            </div>

        </div>
    </div>

    <div class="col-md-3">
        <div class="kpi-card">

            <div class="d-flex justify-content-between align-items-center">

                <div class="kpi-icon">🏫</div>

                <div class="text-end">
                    <div class="kpi-label">Jumlah Kelas</div>
                    <div class="kpi-number">{{ $kelas }}</div>
                    <div class="kpi-sub">Kelas dari file upload</div>
                </div>

            </div>

        </div>
    </div>

</div>

<!-- CONTENT -->

<div class="row g-4">

    <!-- GRAFIK -->

    <div class="col-md-8">

        <div class="card card-pro chart-card p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>

                    <h4 class="fw-bold mb-1" style="color:#1e293b;">
                        Grafik Ranking Siswa
                    </h4>

                    <small class="text-muted">
                        Top 5 siswa dengan nilai tertinggi
                    </small>

                </div>

                <span class="badge-soft">
                    Metode SAW
                </span>

            </div>

            @if(empty($namaRanking) || count($namaRanking) == 0)

                <div class="text-center text-muted py-5">
                    Grafik belum muncul karena data nilai siswa belum ada.
                </div>

            @else

                <div class="chart-box">
                    <canvas id="chartRanking"></canvas>
                </div>

                <div class="ranking-list">

                    @foreach(array_slice($namaRanking,0,5) as $index => $nama)

                    <div class="ranking-item">

                        <span class="ranking-name">
                            {{ $index + 1 }}. {{ $nama }}
                        </span>

                        <span class="ranking-score">
                            {{ $skorRanking[$index] ?? 0 }}
                        </span>

                    </div>

                    @endforeach

                </div>

            @endif

        </div>

    </div>

    <!-- MENU -->

    <div class="col-md-4">

        <div class="card card-pro p-4">

            <h4 class="fw-bold mb-3" style="color:#1e293b;">
                Menu Cepat
            </h4>

            <div class="d-grid gap-3">

                <a href="{{ route('siswa.create') }}" class="quick-link">

                    <span>
                        <span class="quick-icon">👨‍🎓</span>
                        Tambah Siswa
                    </span>

                    <span>›</span>

                </a>

                <a href="{{ route('nilai.create') }}" class="quick-link">

                    <span>
                        <span class="quick-icon">📋</span>
                        Tambah Nilai
                    </span>

                    <span>›</span>

                </a>

                <a href="{{ route('spk.index') }}" class="quick-link">

                    <span>
                        <span class="quick-icon">🏆</span>
                        Lihat Ranking
                    </span>

                    <span>›</span>

                </a>

                @if(Route::has('spk.pdf'))

                <a href="{{ route('spk.pdf') }}" class="quick-link">

                    <span>
                        <span class="quick-icon">📄</span>
                        Download PDF
                    </span>

                    <span>›</span>

                </a>

                @endif

            </div>

        </div>

    </div>

</div>

@if(!empty($namaRanking) && count($namaRanking) > 0)

<script>

const ctx = document.getElementById('chartRanking');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: @json(array_slice($namaRanking,0,5)),

        datasets: [{

            label: 'Skor Ranking',

            data: @json(array_slice($skorRanking,0,5)),

            backgroundColor: '#3b82f6',
            hoverBackgroundColor: '#2563eb',
            borderColor: '#1d4ed8',
            borderWidth: 1,

            borderRadius: 14,
            borderSkipped: false,
            maxBarThickness: 48

        }]
    },

    options: {

        responsive: true,
        maintainAspectRatio: false,

        plugins: {

            legend: {
                display: false
            },

            tooltip: {

                backgroundColor: '#1e293b',
                titleColor: '#ffffff',
                bodyColor: '#ffffff',
                padding: 12

            }

        },

        scales: {

            x: {

                grid: {
                    display: false
                },

                ticks: {

                    color: '#475569',

                    font: {
                        size: 11,
                        weight: '600'
                    },

                    callback: function(value) {

                        let label = this.getLabelForValue(value);

                        return label.length > 10
                            ? label.substring(0,10) + '...'
                            : label;
                    }
                }
            },

            y: {

                beginAtZero: true,

                suggestedMax: 100,

                grid: {
                    color: '#eef2f7'
                },

                ticks: {

                    color: '#64748b',

                    font: {
                        size: 11
                    }

                }
            }
        }
    }
});

</script>

@endif

@endsection