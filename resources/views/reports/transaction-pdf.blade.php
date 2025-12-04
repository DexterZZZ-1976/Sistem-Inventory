<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #666;
        }
        .section-title {
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: bold;
            background-color: #f8f9fa;
            padding: 10px;
            border-left: 4px solid #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-row {
            background-color: #e7f3ff;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }
        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN TRANSAKSI STOK</h2>
        <p>Periode: {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <div class="section-title">STOK MASUK</div>
    <table>
        <thead>
            <tr>
                <th>Referensi</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>User</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockIns as $item)
            <tr>
                <td>{{ $item->reference }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px; padding: 10px; background-color: #e7f3ff; border-left: 4px solid #007bff;">
        <strong>Total Masuk: {{ $stockIns->sum('quantity') }}</strong>
    </div>

    <div class="section-title">STOK KELUAR</div>
    <table>
        <thead>
            <tr>
                <th>Referensi</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Alasan</th>
                <th>User</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockOuts as $item)
            <tr>
                <td>{{ $item->reference }}</td>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->reason }}</td>
                <td>{{ $item->user->name }}</td>
                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px; padding: 10px; background-color: #ffe7f0; border-left: 4px solid #dc3545;">
        <strong>Total Keluar: {{ $stockOuts->sum('quantity') }}</strong>
    </div>

    <div class="footer">
        <p>Sistem Inventory - {{ config('app.name') }}</p>
    </div>

    <script>
        if (window.location.hash === '#print') {
            window.print();
        }
    </script>
</body>
</html>
