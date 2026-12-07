
@extends('layouts.app')

@section('title', 'Kontak | Andine Showroom')

@section('content')

<!-- HEADER -->
<section class="page-header">
    <div class="container">
        <span class="eyebrow">KAMI SIAP MEMBANTU</span>
        <h1>Hubungi Kami</h1>
        <p>
            Ada pertanyaan tentang koleksi mobil kami?
            Silakan hubungi Andine Showroom.
        </p>
    </div>
</section>

<!-- INFORMASI KONTAK -->
<section class="section">
    <div class="container">

        <div class="section-heading">
            <span class="eyebrow">GET IN TOUCH</span>
            <h2>Mari Terhubung dengan Kami</h2>
            <p>
                Pilih salah satu cara di bawah untuk menghubungi kami.
            </p>
        </div>

        <div class="contact-grid">

            <div class="contact-item">
                <div class="feature-icon">✉</div>
                <h3>Email</h3>
                <p>
                    Punya pertanyaan mengenai kendaraan atau informasi
                    showroom? Kirimkan pesan melalui email.
                </p>
                <p>
                    <strong>Alamat email:</strong><br>
                    <span>andinenovia12@gmail.com</span>
                </p>
            </div>

            <div class="contact-item">
                <div class="feature-icon">☎</div>
                <h3>Telepon / WhatsApp</h3>
                <p>
                    Hubungi kami untuk bertanya mengenai harga,
                    spesifikasi, dan ketersediaan mobil.
                </p>
                <p>
                    <strong>Nomor kontak:</strong><br>
                    <span>081234567890</span>
                </p>
            </div>

            <div class="contact-item">
                <div class="feature-icon">⌖</div>
                <h3>Alamat Showroom</h3>
                <p>
                    Kunjungi showroom kami untuk memperoleh informasi
                    lebih lanjut mengenai kendaraan.
                </p>
                <p>
                    <strong>Lokasi:</strong><br>
                    <span>Jl. Citra Raya</span>
                </p>
            </div>

            <div class="contact-item">
                <div class="feature-icon">◷</div>
                <h3>Jam Operasional</h3>
                <p>
                    Informasi jam operasional dapat digunakan agar
                    pengunjung mengetahui waktu pelayanan.
                </p>
                <p>
                    <strong>Jam pelayanan:</strong><br>
                    <span>09:00 - 17:00 WIB</span>
                </p>
            </div>

        </div>
    </div>
</section>

<!-- PENUTUP -->
<section class="section section-soft">
    <div class="container">
        <div class="content-panel" style="text-align: center;">
            <span class="eyebrow">ANDINE SHOWROOM</span>
            <h2>Sudah Menemukan Mobil Favoritmu?</h2>

            <p>
                Jelajahi koleksi kendaraan kami untuk melihat harga
                dan spesifikasi mobil yang tersedia.
            </p>

            <a href="{{ route('mobil.index') }}" class="btn">
                Jelajahi Daftar Mobil →
            </a>
        </div>
    </div>
</section>

@endsection
