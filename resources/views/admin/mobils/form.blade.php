@extends('admin.layout')

@section('title', $mobil->exists ? 'Ubah Mobil' : 'Tambah Mobil')

@section('content')
    <h1>{{ $mobil->exists ? 'Ubah Data Mobil' : 'Tambah Data Mobil' }}</h1>

    <section class="panel">
        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $mobil->exists ? route('admin.mobils.update', $mobil) : route('admin.mobils.store') }}"
        >
            @csrf

            @if ($mobil->exists)
                @method('PUT')
            @endif

            <label for="nama_mobil">Nama Mobil</label>
            <input id="nama_mobil" name="nama_mobil" value="{{ old('nama_mobil', $mobil->nama_mobil) }}" required>

            <label for="merk">Merek</label>
            <input id="merk" name="merk" value="{{ old('merk', $mobil->merk) }}" required>

            <label for="tahun">Tahun</label>
            <input id="tahun" type="number" name="tahun" value="{{ old('tahun', $mobil->tahun) }}" min="1900" required>

            <label for="harga">Harga (Rp)</label>
            <input id="harga" type="number" name="harga" value="{{ old('harga', $mobil->harga) }}" min="0" required>

            <label for="warna">Warna</label>
            <input id="warna" name="warna" value="{{ old('warna', $mobil->warna) }}" required>

            <label for="transmisi">Transmisi</label>
            <select id="transmisi" name="transmisi" required>
                @foreach (['Manual', 'Automatic'] as $transmisi)
                    <option value="{{ $transmisi }}" @selected(old('transmisi', $mobil->transmisi) === $transmisi)>
                        {{ $transmisi }}
                    </option>
                @endforeach
            </select>

            <label for="bahan_bakar">Bahan Bakar</label>
            <select id="bahan_bakar" name="bahan_bakar" required>
                @foreach (['Bensin', 'Diesel', 'Hybrid', 'Listrik'] as $bahanBakar)
                    <option value="{{ $bahanBakar }}" @selected(old('bahan_bakar', $mobil->bahan_bakar) === $bahanBakar)>
                        {{ $bahanBakar }}
                    </option>
                @endforeach
            </select>

            <label for="kilometer">Kilometer</label>
            <input id="kilometer" type="number" name="kilometer" value="{{ old('kilometer', $mobil->kilometer) }}" min="0" required>

            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="tersedia" @selected(old('status', $mobil->status) === 'tersedia')>Tersedia</option>
                <option value="terjual" @selected(old('status', $mobil->status) === 'terjual')>Terjual</option>
            </select>

            <label for="gambar">Foto Mobil (JPG, PNG, atau WEBP; maksimal 2 MB)</label>
            <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

            @if ($mobil->gambar)
                <p class="muted">Gambar saat ini: {{ $mobil->gambar }}</p>
            @endif

            <div class="form-actions">
                <button class="btn" type="submit">Simpan Data</button>
                <a class="btn btn-secondary" href="{{ route('admin.mobils.index') }}">Kembali</a>
            </div>
        </form>
    </section>
@endsection
