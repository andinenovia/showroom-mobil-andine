
@extends('layouts.app')

@section('title', 'Tentang Kami | Andine Showroom')

@section('content')

<!-- HEADER -->
<section class="page-header">
    <div class="container">
        <span class="eyebrow">KENALI KAMI LEBIH DEKAT</span>
        <h1>Tentang Andine Showroom</h1>
        <p>
            Membantu Anda menemukan mobil yang sesuai dengan
            kebutuhan dan impian Anda.
        </p>
    </div>
</section>

<!-- TENTANG KAMI -->
<section class="section">
    <div class="container">
        <div class="detail-grid">

            <div class="detail-image">
                <img
                    src="{{ asset('images/mazda_cx5.jpg') }}"
                    alt="Pilihan mobil Andine Showroom"
                >
            </div>

            <div class="detail-panel">
                <span class="eyebrow">WELCOME TO ANDINE SHOWROOM</span>

                <h1>Perjalanan Anda, Dimulai dari Sini.</h1>

                <p>
                    Andine Showroom merupakan website company profile
                    showroom mobil yang membantu pengunjung mengenal
                    koleksi kendaraan yang tersedia dengan mudah.
                </p>

                <p>
                    Kami menghadirkan informasi kendaraan yang meliputi
                    merek, tahun, harga, warna, transmisi, bahan bakar,
                    dan jarak tempuh sehingga Anda dapat mengenal setiap
                    pilihan mobil dengan lebih jelas.
                </p>

                <a href="{{ route('mobil.index') }}" class="btn">
                    Jelajahi Koleksi Mobil →
                </a>
            </div>

        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section class="section section-soft">
    <div class="container">

        <div class="section-heading">
            <span class="eyebrow">MENGAPA KAMI?</span>
            <h2>Pengalaman Menjelajahi Mobil dengan Mudah</h2>
            <p>
                Dirancang untuk membantu Anda menemukan informasi
                mobil secara praktis dan nyaman.
            </p>
        </div>

        <div class="feature-grid">

            <div class="feature-card">
                <div class="feature-icon">🚘</div>
                <h3>Pilihan Beragam</h3>
                <p>
                    Jelajahi berbagai pilihan merek dan model mobil
                    sesuai kebutuhan Anda.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">♡</div>
                <h3>Informasi Lengkap</h3>
                <p>
                    Lihat harga dan spesifikasi kendaraan sebelum
                    menentukan pilihan.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">✦</div>
                <h3>Tampilan Nyaman</h3>
                <p>
                    Nikmati website yang rapi dengan navigasi sederhana
                    dan desain pink yang elegan.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- AJAKAN -->
<section class="section">
    <div class="container">
        <div class="content-panel" style="text-align: center;">
            <span class="eyebrow">TEMUKAN PILIHANMU</span>
            <h2>Mobil Impianmu Menantimu</h2>

            <p>
                Lihat koleksi kami dan temukan kendaraan yang paling
                sesuai dengan kebutuhan Anda.
            </p>

            <a href="{{ route('mobil.index') }}" class="btn">
                Lihat Daftar Mobil →
            </a>
        </div>
    </div>
</section>

@endsection
