@extends('layouts.app')

@section('title', 'Detail Mobil | Andine Showroom')

@section('content')

{{-- HEADER --}}
<section class="page-header">
    <div class="container">
        <span class="eyebrow">KOLEKSI KAMI</span>
        <h1>Detail Mobil</h1>
        <p>Temukan mobil impianmu di Andine Showroom.</p>
    </div>
</section>

{{-- DETAIL MOBIL --}}
<section class="section">
    <div class="container">

        <div class="detail-back">
            <a href="{{ route('mobil.index') }}" class="btn">
                &larr; Kembali ke Daftar Mobil
            </a>
        </div>

        <article class="car-detail">

            {{-- FOTO LANDSCAPE FULL WIDTH --}}
            <div class="car-detail-photo">
                <img
                    src="{{ (str_starts_with($mobil->gambar, 'mobils/') ? asset('storage/'.$mobil->gambar) : asset($mobil->gambar)) }}"
                    alt="{{ $mobil->nama_mobil }}"
                    onerror="this.onerror=null;this.src='{{ asset('images/avanza.jpg') }}';"
                >

                <span class="status-badge
                    {{ strtolower($mobil->status) === 'terjual' ? 'status-sold' : '' }}">
                    {{ ucfirst($mobil->status) }}
                </span>
            </div>

            {{-- INFORMASI MOBIL --}}
            <div class="car-detail-content">

                <span class="eyebrow">{{ $mobil->merk }}</span>

                <h2>{{ $mobil->nama_mobil }}</h2>

                <div class="car-detail-price">
                    Rp {{ number_format($mobil->harga, 0, ',', '.') }}
                </div>

                <p class="car-detail-description">
                    Informasi lengkap mengenai
                    {{ $mobil->nama_mobil }} pilihan Andine Showroom.
                </p>

                <h3 class="detail-heading">Spesifikasi Kendaraan</h3>

                <div class="detail-spec-grid">
                    <div class="detail-spec">
                        <span>Tahun</span>
                        <strong>{{ $mobil->tahun }}</strong>
                    </div>

                    <div class="detail-spec">
                        <span>Warna</span>
                        <strong>{{ $mobil->warna }}</strong>
                    </div>

                    <div class="detail-spec">
                        <span>Transmisi</span>
                        <strong>{{ $mobil->transmisi }}</strong>
                    </div>

                    <div class="detail-spec">
                        <span>Bahan Bakar</span>
                        <strong>{{ $mobil->bahan_bakar }}</strong>
                    </div>

                    <div class="detail-spec">
                        <span>Kilometer</span>
                        <strong>
                            {{ number_format($mobil->kilometer, 0, ',', '.') }} km
                        </strong>
                    </div>

                    <div class="detail-spec">
                        <span>Status</span>
                        <strong>{{ ucfirst($mobil->status) }}</strong>
                    </div>
                </div>

                <a href="{{ route('mobil.index') }}"
                   class="btn detail-back-button">
                    &larr; Lihat Mobil Lainnya
                </a>

            </div>
        </article>

    </div>
</section>

@endsection