<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Mobil - Andine Showroom</title>
    <style>
        body { color: #333; font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h2 { margin-bottom: 5px; color: #a81750; text-align: center; }
        .subtitle { margin-top: 0; text-align: center; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #b86a8b; text-align: left; }
        th { color: #70203f; background: #fce5ef; }
        .date { margin-top: 22px; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA MOBIL</h2>
    <p class="subtitle">ANDINE SHOWROOM</p>
    <p class="date">Tanggal cetak: {{ date('d-m-Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Mobil</th>
                <th>Merek</th>
                <th>Tahun</th>
                <th>Harga</th>
                <th>Warna</th>
                <th>Bahan Bakar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mobils as $index => $mobil)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $mobil->nama_mobil }}</td>
                    <td>{{ $mobil->merk }}</td>
                    <td>{{ $mobil->tahun }}</td>
                    <td>Rp {{ number_format($mobil->harga, 0, ',', '.') }}</td>
                    <td>{{ $mobil->warna }}</td>
                    <td>{{ $mobil->bahan_bakar }}</td>
                    <td>{{ ucfirst($mobil->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data mobil.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
