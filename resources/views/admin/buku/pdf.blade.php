<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Buku Perpustakaan</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1f2937;
        }
        .header {
            border-bottom: 2px solid #166534;
            padding-bottom: 8px;
            margin-bottom: 14px;
        }
        .header h2 {
            margin: 0;
            color: #166534;
            font-size: 16px;
        }
        .header p {
            margin: 3px 0 0;
            color: #4b5563;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th {
            background-color: #166534;
            color: #ffffff;
            text-align: left;
            padding: 7px 8px;
            font-size: 10px;
        }
        td {
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            vertical-align: middle;
        }
        tr:nth-child(even) td {
            background-color: #f9fafb;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 14px;
            font-size: 9px;
            color: #6b7280;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN DATA BUKU PERPUSTAKAAN</h2>
        <p>Pustaka Digital &mdash; Sistem Informasi S-1 Universitas Pamulang (NIM: 251011700871) | Total: {{ $buku->count() }} Buku</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 32px;">No</th>
                <th class="text-center" style="width: 75px;">ID Buku</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th class="text-center" style="width: 75px;">Tahun Terbit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($buku as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $item->kode_buku }}</td>
                    <td>{{ $item->judul_buku }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->penerbit }}</td>
                    <td class="text-center">{{ $item->tahun_terbit }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->format('d/m/Y H:i') }} oleh {{ $printedBy ?? 'Admin' }}
    </div>
</body>
</html>
