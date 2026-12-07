@extends('admin.layout') 
@section('title','Form Artikel') 
@section('content')
    <h1>{{ $artikel->exists?'Ubah':'Tambah' }} Artikel</h1>
        <div class="panel">
            <form method="POST" enctype="multipart/form-data" action="{{ $artikel->exists?route('admin.artikels.update',$artikel):route('admin.artikels.store') }}">
                @csrf @if($artikel->exists)
                @method('PUT')@endif<label>Judul Artikel</label>
                    <input name="judul" value="{{ old('judul',$artikel->judul) }}" required>
                        <label>Isi Artikel</label>
                            <textarea name="isi" required>{{ old('isi',$artikel->isi) }}</textarea>
                                <label>Status</label><select name="status">
                                    <option value="draft" @selected(old('status',$artikel->status)=='draft')>Draft</option>
                                    <option value="publikasi" @selected(old('status',$artikel->status)=='publikasi')>Publikasi</option>
                                </select><label>Gambar</label><input type="file" name="gambar" accept="image/*">
                                
                        <button class="btn">Simpan</button> 
                            <a class="btn gray" href="{{ route('admin.artikels.index') }}">Kembali</a>
            </form>
        </div>@endsection
 