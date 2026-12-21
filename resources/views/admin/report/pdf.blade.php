<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pesanan</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Laporan Pesanan Lembur Kuring</h2>
    <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Detail Pesanan</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $data)
            <tr>
                <td>{{ $data->order_code }}</td>
                <td>{{ \Carbon\Carbon::parse($data->order_date)->translatedFormat('d M Y') }}</td>
                <td>{{ $data->items }}</td>
                <td>Rp {{ number_format($data->total, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
