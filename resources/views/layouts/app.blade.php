<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPK Siswa Berprestasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body{
            background:#f4f7fb;
            font-family:'Segoe UI', Arial, sans-serif;
        }

        .sidebar{
            min-height:100vh;
            background:linear-gradient(180deg,#111827,#020617);
            color:white;
            padding:28px 22px;
            position:sticky;
            top:0;
            display:flex;
            flex-direction:column;
            box-shadow:6px 0 30px rgba(15,23,42,.22);
        }

        .logo-sekolah{
            width:86px;
            height:86px;
            object-fit:contain;
            background:white;
            padding:9px;
            border-radius:50%;
            box-shadow:0 10px 25px rgba(255,255,255,.16);
        }

        .brand{
            font-size:30px;
            font-weight:900;
            margin-top:14px;
            letter-spacing:.5px;
        }

        .school{
            font-size:14px;
            opacity:.85;
        }

        .sidebar hr{
            border-color:rgba(255,255,255,.15);
        }

        .sidebar a{
            display:flex;
            align-items:center;
            gap:12px;
            color:#e5e7eb;
            text-decoration:none;
            padding:13px 16px;
            border-radius:15px;
            margin-bottom:10px;
            font-weight:700;
            transition:.25s;
        }

        .sidebar a i{
            width:22px;
            height:22px;
            font-size:18px;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }

        .sidebar a:hover{
            background:rgba(59,130,246,.20);
            color:#ffffff;
            transform:translateX(5px);
        }

        .sidebar a.active-menu{
            background:linear-gradient(135deg,#3b82f6,#2563eb);
            color:#ffffff !important;
            box-shadow:0 8px 18px rgba(37,99,235,.35);
        }

        .main{
            padding:34px;
        }

        .card{
            border:none;
            border-radius:24px;
            box-shadow:0 8px 24px rgba(15,23,42,.06);
        }

        .btn{
            border-radius:14px;
            font-weight:700;
        }

        nav[role="navigation"] svg{
            width:18px !important;
            height:18px !important;
        }

        nav[role="navigation"] a,
        nav[role="navigation"] span{
            font-size:14px !important;
            padding:6px 10px !important;
            line-height:1.2 !important;
        }

        nav[role="navigation"] .hidden{
            display:none !important;
        }

        .pagination{
            gap:6px;
        }

        .page-link{
            padding:6px 12px !important;
            font-size:14px !important;
            border-radius:10px !important;
        }

        svg{
            max-width:20px;
            max-height:20px;
        }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">

        <div class="col-md-3 col-lg-2 sidebar">

            <div>
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo-sekolah.png') }}"
                         alt="Logo Sekolah"
                         class="logo-sekolah">

                    <div class="brand">SPK SAW</div>
                    <div class="school">SMPN 2 Jawilan</div>
                </div>

                <hr>

                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active-menu' : '' }}">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('spk.index') }}"
                   class="{{ request()->routeIs('spk.*') ? 'active-menu' : '' }}">
                    <i class="bi bi-trophy-fill"></i>
                    <span>Hasil Ranking</span>
                </a>

                <a href="{{ route('siswa.index') }}"
                   class="{{ request()->routeIs('siswa.*') ? 'active-menu' : '' }}">
                    <i class="bi bi-mortarboard-fill"></i>
                    <span>Data Siswa</span>
                </a>

                <a href="{{ route('nilai.index') }}"
                   class="{{ request()->routeIs('nilai.*') ? 'active-menu' : '' }}">
                    <i class="bi bi-bar-chart-fill"></i>
                    <span>Data Nilai</span>
                </a>

                <a href="{{ route('kriteria.index') }}"
                   class="{{ request()->routeIs('kriteria.*') ? 'active-menu' : '' }}">
                    <i class="bi bi-gear-fill"></i>
                    <span>Kriteria</span>
                </a>

                <a href="{{ route('ekskul.index') }}"
                   class="{{ request()->routeIs('ekskul.*') ? 'active-menu' : '' }}">
                    <i class="bi bi-dribbble"></i>
                    <span>Ekstrakurikuler</span>
                </a>
            </div>

            <div class="mt-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="btn btn-danger w-100 mt-4 py-2"
                            onclick="return confirm('Yakin mau logout?')">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Logout
                    </button>
                </form>
            </div>

        </div>

        <div class="col-md-9 col-lg-10 main">
            @yield('content')
        </div>

    </div>
</div>
</body>
</html>