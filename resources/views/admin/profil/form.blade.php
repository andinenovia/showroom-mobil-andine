@extends('admin.layout')

@section('title', 'Profil Perusahaan')

@section('content')
    <h1>Profil Perusahaan</h1>

    <section class="panel">
        <form method="POST" action="{{ route('admin.profil.update') }}">
            @csrf
            @method('PUT')

            <label for="nama_perusahaan">Nama Perusahaan</label>
            <input
                id="nama_perusahaan"
                name="nama_perusahaan"
                value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}"
                required
            >

            <label for="tentang">Tentang Perusahaan</label>
            <textarea id="tentang" name="tentang">{{ old('tentang', $profil->tentang) }}</textarea>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat">{{ old('alamat', $profil->alamat) }}</textarea>

            <label for="telepon">Telepon</label>
            <input id="telepon" name="telepon" value="{{ old('telepon', $profil->telepon) }}">

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $profil->email) }}">

            <div class="form-actions">
                <button class="btn" type="submit">Simpan Profil</button>
            </div>
        </form>
    </section>
@endsection
