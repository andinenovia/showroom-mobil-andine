<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Andine Showroom</title>

    <style>
        :root {
            --pink: #e91e78;
            --pink-dark: #a81750;
            --pink-light: #fff4f9;
            --pink-border: #f8d1e2;
            --text: #333333;
            --muted: #777777;
            --surface: #ffffff;
            --background: #fff8fb;
            --danger: #c62828;
            --success: #247a45;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            color: var(--text);
            background: var(--background);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px;
        }

        a { color: var(--pink-dark); }

        .topbar {
            min-height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 12px 5%;
            color: #ffffff;
            background: linear-gradient(110deg, var(--pink-dark), var(--pink));
        }

        .topbar-brand {
            color: #ffffff;
            font-size: 17px;
            font-weight: 700;
            text-decoration: none;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-user form { margin: 0; }

        .page-wrap {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        .sidebar {
            flex: 0 0 245px;
            padding: 25px 16px;
            background: #fff0f6;
            border-right: 1px solid var(--pink-border);
        }

        .sidebar-title {
            margin: 0 12px 14px;
            color: var(--pink-dark);
            font-size: 12px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: block;
            margin: 5px 0;
            padding: 12px 14px;
            color: #63334a;
            border-radius: 9px;
            text-decoration: none;
            transition: background .2s, color .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            color: #ffffff;
            background: linear-gradient(110deg, var(--pink-dark), var(--pink));
        }

        .main-content {
            width: 100%;
            min-width: 0;
            max-width: 1500px;
            padding: 30px;
        }

        h1 {
            margin: 0 0 20px;
            color: var(--pink-dark);
            font-size: 28px;
        }

        h2, h3 { color: var(--pink-dark); }

        .panel,
        .stat-card {
            margin-bottom: 20px;
            padding: 22px;
            background: var(--surface);
            border: 1px solid var(--pink-border);
            border-radius: 14px;
            box-shadow: 0 5px 18px rgba(168, 23, 80, .06);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 16px;
            margin: 22px 0;
        }

        .stat-card { margin: 0; }
        .stat-card strong {
            display: block;
            margin-top: 10px;
            color: var(--pink);
            font-size: 30px;
        }

        .muted { color: var(--muted); }

        label {
            display: block;
            margin: 14px 0 7px;
            color: #553044;
            font-weight: 700;
        }

        input, textarea, select {
            width: 100%;
            margin: 0 0 12px;
            padding: 12px 13px;
            color: var(--text);
            background: #ffffff;
            border: 1px solid #e7c4d4;
            border-radius: 8px;
            font: inherit;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(233, 30, 120, .12);
        }

        textarea { min-height: 130px; resize: vertical; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 16px;
            color: #ffffff;
            background: linear-gradient(110deg, var(--pink-dark), var(--pink));
            border: 0;
            border-radius: 8px;
            cursor: pointer;
            font: inherit;
            text-decoration: none;
            transition: transform .2s, opacity .2s;
        }

        .btn:hover { color: #ffffff; opacity: .92; transform: translateY(-1px); }
        .btn-secondary { background: #8b6477; }
        .btn-danger { background: var(--danger); }
        .btn-light { color: var(--pink-dark); background: #fde5ef; }
        .btn-light:hover { color: var(--pink-dark); }

        .table-wrap { overflow-x: auto; }
        .table { width: 100%; border-collapse: collapse; background: #ffffff; }
        .table th, .table td {
            padding: 12px;
            border-bottom: 1px solid #f2dce6;
            text-align: left;
            vertical-align: middle;
        }
        .table th { color: var(--pink-dark); background: #fff0f6; }
        .table tr:last-child td { border-bottom: 0; }

        .actions { display: flex; align-items: center; gap: 7px; }
        .actions form { margin: 0; }

        .alert {
            margin-bottom: 18px;
            padding: 13px 15px;
            color: var(--success);
            background: #e9f8ef;
            border: 1px solid #c8ead5;
            border-radius: 9px;
        }
        .alert-error { color: #9b2222; background: #fff0f0; border-color: #f3cccc; }
        .alert ul { margin-bottom: 0; }

        .form-actions { display: flex; flex-wrap: wrap; gap: 9px; margin-top: 12px; }
        .pagination { margin-top: 18px; }

        @media (max-width: 760px) {
            .topbar { align-items: flex-start; padding: 14px 18px; }
            .topbar-user { align-items: flex-end; flex-direction: column; gap: 8px; }
            .page-wrap { display: block; }
            .sidebar { padding: 14px; border-right: 0; border-bottom: 1px solid var(--pink-border); }
            .sidebar a { display: inline-block; margin: 3px; }
            .main-content { padding: 20px 15px; }
            h1 { font-size: 24px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="topbar-brand" href="{{ route('admin.dashboard') }}">ANDINE SHOWROOM | ADMIN</a>

        <div class="topbar-user">
            <span>{{ session('admin_name', 'Administrator') }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn btn-light" type="submit">Logout</button>
            </form>
        </div>
    </header>

    <div class="page-wrap">
        <aside class="sidebar">
            <p class="sidebar-title">Menu Administrator</p>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.mobils.index') }}">Data Mobil</a>
            <a href="{{ route('admin.artikels.index') }}">Artikel / Berita</a>
            <a href="{{ route('admin.profil.edit') }}">Profil Perusahaan</a>
            <a href="{{ route('admin.reports.mobil') }}">Cetak Laporan PDF</a>
            <a href="{{ route('admin.password.edit') }}">Ganti Password</a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener">Lihat Website</a>
        </aside>

        <main class="main-content">
            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa kembali input:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
