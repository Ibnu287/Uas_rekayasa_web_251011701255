<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan FashionVault</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 22px;
            letter-spacing: 2px;
        }

        .header p {
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #aaa;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #242424;
            color: white;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>FASHIONVAULT.</h1>
    <h3>LAPORAN DATA KOLEKSI FASHION</h3>
    <p>Fashion Collection Management System</p>
    <p>Tanggal Cetak: {{ date('d-m-Y H:i') }}</p>
</div>

<table>
    <thead>
        <tr>
            <th>ID Fashion</th>
            <th>Nama Item</th>
            <th>Ukuran</th>
            <th>Warna</th>
            <th>Brand</th>
        </tr>
    </thead>

    <tbody>
        @forelse($fashions as $fashion)
            <tr>
                <td>{{ $fashion->id }}</td>
                <td>{{ $fashion->nama_item }}</td>
                <td>{{ $fashion->ukuran }}</td>
                <td>{{ $fashion->warna }}</td>
                <td>{{ $fashion->brand }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada data fashion.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <p>Total data: {{ $fashions->count() }} item</p>
    <p>Dicetak melalui FashionVault Administration System.</p>
</div>

</body>
</html>