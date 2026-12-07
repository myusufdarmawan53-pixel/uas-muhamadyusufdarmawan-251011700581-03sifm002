<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Artikel - Darma Store</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        h2 {
            text-align: center;
            margin-bottom: 5px;
        }
        .subtitle {
            text-align: center;
            margin-bottom: 20px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>LAPORAN DATA ARTIKEL - DARMA STORE</h2>
    <div class="subtitle">Tanggal Cetak: {{ date('d-m-Y') }}</div>
    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 85px;">Gambar</th>
                <th>Judul Artikel</th>
                <th>Kategori</th>
                <th>Penulis</th>
                <th>Isi Artikel</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftarArtikel as $index => $artikel)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if ($artikel->gambar && file_exists(public_path('assets/images/' . $artikel->gambar)))
                            <img src="{{ public_path('assets/images/' . $artikel->gambar) }}" alt="Foto Artikel" width="75">
                        @else
                            <span>Tidak ada gambar</span>
                        @endif
                    </td>
                    <td>{{ $artikel->judul }}</td>
                    <td>{{ $artikel->kategori }}</td>
                    <td>{{ $artikel->penulis }}</td>
                    <td>{{ $artikel->isi }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
