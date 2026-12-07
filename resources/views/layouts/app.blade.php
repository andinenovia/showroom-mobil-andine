
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Andine Showroom Mobil')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="site-header">
        <div class="container navbar">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-icon">A</span>
                <span>ANDINE <strong>SHOWROOM</strong></span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('mobil.index') }}">Daftar Mobil</a>
                <a href="{{ route('tentang') }}">Tentang Kami</a>
                <a href="{{ route('kontak') }}">Kontak</a>
                <a class="nav-admin" href="{{ route('admin.login') }}">Admin</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <div>
                <h3>Andine Showroom Mobil</h3>
                <p>Temukan mobil impianmu bersama kami.</p>
            </div>

            <p>&copy; {{ date('Y') }} Andine Showroom. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
