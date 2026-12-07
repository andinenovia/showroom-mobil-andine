@extends('admin.layout')

@section('title', 'Data Mobil')

@section('content')
    <h1>Data Mobil</h1>

    <div class="form-actions" style="margin-bottom: 18px;">
        <a class="btn" href="{{ route('admin.mobils.create') }}">+ Tambah Mobil</a>
        <a class="btn btn-secondary" href="{{ route('admin.reports.mobil') }}">Cetak PDF</a>
    </div>

    <section class="panel">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Mobil</th>
                        <th>Merek</th>
                        <th>Tahun</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mobils as $mobil)
                        <tr>
                            <td>{{ $mobil->nama_mobil }}</td>
                            <td>{{ $mobil->merk }}</td>
                            <td>{{ $mobil->tahun }}</td>
                            <td>Rp {{ number_format($mobil->harga, 0, ',', '.') }}</td>
                            <td>{{ ucfirst($mobil->status) }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn btn-secondary" href="{{ route('admin.mobils.edit', $mobil) }}">Edit</a>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.mobils.destroy', $mobil) }}"
                                        onsubmit="return confirm('Hapus data mobil ini?')"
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
                            <td colspan="6">Belum ada data mobil.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">{{ $mobils->links() }}</div>
    </section>
@endsection
