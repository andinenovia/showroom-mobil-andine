@extends('admin.layout')

@section('title', 'Ganti Password')

@section('content')
    <h1>Ganti Password Admin</h1>

    <p class="muted">
        Silakan masukkan password lama dan password baru.
    </p>

    <section class="panel">
        <form action="{{ route('admin.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <label>Password Lama</label>
            <input type="password" name="password_lama" required>

            <label>Password Baru</label>
            <input type="password" name="password_baru" required>

            <label>Konfirmasi Password Baru</label>
            <input type="password"
                   name="password_baru_confirmation"
                   required>

            <div class="form-actions">
                <button type="submit" class="btn">
                    Simpan Password
                </button>

                <a href="{{ route('admin.dashboard') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </section>
@endsection
