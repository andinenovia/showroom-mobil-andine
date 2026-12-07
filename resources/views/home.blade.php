@extends('layouts.app')

@section('title', 'Beranda | Andine Showroom Mobil')

@section('content')

<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="eyebrow">WELCOME TO ANDINE SHOWROOM</span>

            <h1>
                Temukan Mobil <span>Impianmu</span> di Sini
            </h1>

            <p>
                Berbagai pilihan mobil berkualitas untuk menemani
                perjalananmu. Temukan mobil favorit dengan informasi
                lengkap dan tampilan yang mudah dijelajahi.
            </p>

            <div class="hero-actions">
                <a href="{{ route('mobil.index') }}" class="btn">
                    Jelajahi Koleksi →
                </a>

                <a href="{{ route('tentang') }}" class="btn btn-outline">
                    Tentang Kami
                </a>
            </div>
        </div>

        <div class="hero-visual">
            <img
                src="{{ asset('images/avanza.jpg') }}"
                alt="Mobil pilihan Andine Showroom"
            >
            <div class="hero-note">
                ♡ Temukan mobil favoritmu
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-top">
            <div>
                <span class="eyebrow">KOLEKSI PILIHAN</span>
                <h2>Mobil Unggulan</h2>
            </div>

            <a href="{{ route('mobil.index') }}" class="btn btn-outline">
                Lihat Semua →
            </a>
        </div>

        @if ($mobils->isNotEmpty())
            <div class="car-grid">
                @foreach ($mobils as $mobil)
                    <article class="car-card">
                        <div class="car-image">
                            <img
                                src="{{ (str_starts_with($mobil->gambar, 'mobils/') ? asset('storage/'.$mobil->gambar) : asset($mobil->gambar)) }}"
                                alt="{{ $mobil->nama_mobil }}"
                                loading="lazy"
                            >

                            <span class="status-badge">
                                {{ $mobil->status }}
                            </span>
                        </div>

                        <div class="car-info">
                            <div class="car-brand">{{ $mobil->merk }}</div>
                            <h3>{{ $mobil->nama_mobil }}</h3>

                            <div class="car-price">
                                Rp {{ number_format($mobil->harga, 0, ',', '.') }}
                            </div>

                            <div class="car-specs">
                                <span>{{ $mobil->tahun }}</span>
                                <span>{{ $mobil->transmisi }}</span>
                                <span>{{ number_format($mobil->kilometer, 0, ',', '.') }} km</span>
                            </div>

                            <a href="{{ route('mobil.show', $mobil) }}"
                               class="btn card-action">
                                Lihat Detail →
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                Belum ada mobil yang tersedia.
            </div>
        @endif
    </div>
</section>

<section class="section section-soft">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">ANDINE SHOWROOM</span>
            <h2>Temukan Mobil yang Tepat untukmu</h2>
            <p>
                Lihat koleksi, bandingkan informasi, dan pilih
                kendaraan yang sesuai dengan kebutuhanmu.
            </p>
        </div>

        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">🚘</div>
                <h3>Pilihan Beragam</h3>
                <p>Berbagai merek dan model mobil dalam satu tempat.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">♡</div>
                <h3>Tampilan Informatif</h3>
                <p>Informasi harga dan spesifikasi mobil mudah dilihat.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">✓</div>
                <h3>Mudah Dijelajahi</h3>
                <p>Gunakan daftar mobil untuk menemukan pilihanmu.</p>
            </div>
        </div>
    </div>
</section>

@endsection
