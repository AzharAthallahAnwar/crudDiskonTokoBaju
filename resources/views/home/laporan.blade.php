<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h2, h3 { text-align: center; margin: 0; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #d9e1f2;
        }
    </style>
</head>
<body>

    <h2>Toko Baju Adso</h2>
    <h3>Per 31 April 2020</h3>

    <table>
        <tr>
            <th>Tanggal</th>
            <th>No. Bon</th>
            <th>Total Barang</th>
            <th>Total Penjualan</th>
            <th>Pembayaran</th>
            <th>Total Pendapatan</th>
        </tr>
  

        @foreach ($dataLaporan as $dp)
<tr>
    <td>{{ \Carbon\Carbon::parse($dp['tanggal'])->format('d/m/Y') }}</td>
    <td>{{ $dp['no_bon'] }}</td>
    <td>{{ $dp['total_barang'] }}</td>
    <td>{{ number_format($dp['total_penjualan']) }}</td>
    <td>{{ number_format($dp['pembayaran']) }}</td>
    <td>{{ number_format($dp['pendapatan']) }}</td>
</tr>
@endforeach

<tr style="font-weight: bold;">
    <td colspan="5">TOTAL PENDAPATAN</td>
    <td>{{ number_format($totalPendapatanSemua) }}</td>
</tr>

        
    </table>

        <script>
        window.print();
    </script>
</body>
</html>
