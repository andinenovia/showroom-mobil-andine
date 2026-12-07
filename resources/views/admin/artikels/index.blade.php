@extends('admin.layout')

@section('title', 'Artikel / Berita')

@section('content')
    <h1>Artikel / Berita</h1>

    <p><a class="btn" href="{{ route('admin.artikels.create') }}">+ Tambah Artikel</a></p>

    <section class="panel">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($artikels as $artikel)
                        <tr>
                            <td>{{ $artikel->judul }}</td>
                            <td>{{ ucfirst($artikel->status) }}</td>
                            <td>{{ $artikel->created_at->format('d-m-Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary" href="{{ route('admin.artikels.edit', $artikel) }}">Edit</a>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.artikels.destroy', $artikel) }}"
                                        onsubmit="return confirm('Hapus artikel ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $artikels->links() }}</div>
    </section>
@endsection
