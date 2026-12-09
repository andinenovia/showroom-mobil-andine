
@extends('layouts.app')

@section('title', 'Daftar Mobil | Andine Showroom')

@section('content')

<!-- HEADER HALAMAN -->
<section class="page-header">
    <div class="container">
        <span class="eyebrow">KOLEKSI KAMI</span>
        <h1>Koleksi Mobil Kami</h1>
        <p>
            Temukan mobil impian Anda dengan pilihan terbaik
            dari Andine Showroom.
        </p>
    </div>
</section>

<!-- DAFTAR MOBIL -->
<section class="section">
    <div class="container">

        <div class="section-top">
            <div>
                <span class="eyebrow">PILIHAN TERBAIK UNTUKMU</span>
                <h2>Temukan Mobil Favoritmu</h2>
            </div>
        </div>

        <!-- PENCARIAN MOBIL -->
        <form action="{{ route('mobil.index') }}"
              method="GET"
              class="search-panel">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari nama atau merek mobil..."
                value="{{ request('search') }}"
            >

            <select name="merk" class="form-control">
                <option value="">Semua Merek</option>

                @foreach ($merks as $merk)
                    <option
                        value="{{ $merk }}"
                        {{ request('merk') == $merk ? 'selected' : '' }}
                    >
                        {{ $merk }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn">
                Cari Mobil
            </button>
        </form>

        <p class="results-count">
            Menampilkan {{ $mobils->count() }}
            mobil pada halaman ini.
        </p>

        <!-- GRID KARTU MOBIL -->
        @if ($mobils->count())
            <div class="car-grid">

                @foreach ($mobils as $mobil)
                    <article class="car-card">

                        <div class="car-image">
                            <img
                                src="{{ str_starts_with($mobil->gambar, 'mobils/')
                                    ? asset('storage/'.$mobil->gambar)
                                    : asset($mobil->gambar) }}"
                                alt="{{ $mobil->nama_mobil }}"
                                loading="lazy"
                                data-fallback="{{ asset('images/avanza.jpg') }}"
                                onerror="this.onerror=null; this.src=this.dataset.fallback;"
                            >

    <span class="status-badge {{ strtolower($mobil->status) === 'terjual' ? 'status-sold' : '' }}">
        {{ $mobil->status }}
    </span>
</div>

                        <div class="car-info">

                            <div class="car-brand">
                                {{ $mobil->merk }}
                            </div>

                            <h3>{{ $mobil->nama_mobil }}</h3>

                            <div class="car-price">
                                Rp {{ number_format($mobil->harga, 0, ',', '.') }}
                            </div>

                            <div class="car-specs">
                                <span>{{ $mobil->tahun }}</span>
                                <span>{{ $mobil->warna }}</span>
                                <span>{{ $mobil->transmisi }}</span>
                            </div>

                            <div class="car-specs">
                                <span>{{ $mobil->bahan_bakar }}</span>
                                <span>
                                    {{ number_format($mobil->kilometer, 0, ',', '.') }} km
                                </span>
                            </div>

                            <a
                                href="{{ route('mobil.show', $mobil) }}"
                                class="btn card-action"
                            >
                                Lihat Detail →
                            </a>

                        </div>
                    </article>
                @endforeach

            </div>

            <!-- PAGINATION -->
            @if (method_exists($mobils, 'links'))
                <div class="pagination-wrap">
                    {{ $mobils->links() }}
                </div>
            @endif

        @else
            <div class="empty-state">
                <h3>Mobil tidak ditemukan</h3>

                <p>
                    Coba gunakan kata kunci atau merek mobil lainnya.
                </p>

                <a href="{{ route('mobil.index') }}" class="btn">
                    Lihat Semua Mobil
                </a>
            </div>
        @endif

    </div>
</section>

@endsection
