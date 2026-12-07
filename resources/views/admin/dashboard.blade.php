@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard Admin</h1>

    <p class="muted">
        Selamat datang, {{ session('admin_name', 'Administrator') }}.
        Kelola informasi Andine Showroom melalui menu berikut.
    </p>

    <div class="stats-grid">
        <section class="stat-card">
            Total Data Mobil
            <strong>{{ $jumlahMobil }}</strong>
        </section>

        <section class="stat-card">
            Mobil Tersedia
            <strong>{{ $mobilTersedia }}</strong>
        </section>

        <section class="stat-card">
            Total Artikel
            <strong>{{ $jumlahArtikel }}</strong>
        </section>
    </div>

    <section class="panel">
        <h2>Pengelolaan Website</h2>
        <p>
            Gunakan menu di sebelah kiri untuk mengelola data mobil,
            artikel atau berita, profil perusahaan, dan mencetak laporan PDF.
        </p>
    </section>
@endsection
