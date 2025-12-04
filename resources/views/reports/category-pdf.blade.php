<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Per Kategori</title>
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
        .category-title {
            margin-top: 30px;
            margin-bottom: 15px;
            font-weight: bold;
            background-color: #f8f9fa;
            padding: 10px;
            border-left: 4px solid #28a745;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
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
        <h2>LAPORAN STOK PER KATEGORI</h2>
        <p>Periode: {{ $startDate->format('d/m/Y') }} - {{ $endDate->format('d/m/Y') }}</p>
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

    @foreach($categories as $category)
        <div class="category-title">{{ $category->name }}</div>
        
        @if($category->products->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($category->products as $product)
                <tr>
                    <td>{{ $product->code }}</td>
                    <td>{{ $product->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stockIns->sum('quantity') }}</td>
                    <td>{{ $product->stockOuts->sum('quantity') }}</td>
                    <td><strong>{{ $product->stock }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p style="margin: 10px 0; color: #999;">Tidak ada produk di kategori ini</p>
        @endif
    @endforeach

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
