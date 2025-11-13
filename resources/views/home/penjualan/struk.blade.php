<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body { font-family: monospace; font-size: 12px; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; }
    </style>
</head>
<body>
    <div class="center">
        <strong>TOKO PENJUALAN BAJU</strong><br>
        Jl. Raya Bandung No. 45<br>
        Telp: 0812-3456-7890
    </div>

    <div class="line"></div>
    <table>
        <tr>
            <td>No Bon</td>
            <td>{{ $penjualan->no_bon }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td>{{ $penjualan->tgl }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>{{ $penjualan->user->nama_kasir }}</td>
        </tr>
        @if($penjualan->member)
        <tr>
            <td>Member</td>
            <td>{{ $penjualan->member->nama }}</td>
        </tr>
        @endif
    </table>

    <div class="line"></div>

    <table>
        @php
            $totalKotor = 0;
        @endphp

        @foreach ($penjualan->detailPenjualans as $d)
            @php
                $subTotal = $d->barang->harga_barang * $d->jumlah;
                $totalKotor += $subTotal;
            @endphp
            <tr>
                <td>{{ $d->barang->nama_barang }}</td>
                <td style="text-align:right;">
                    {{ $d->jumlah }} x {{ number_format($d->barang->harga_barang) }}
                </td>
            </tr>
        @endforeach
    </table>

    <table>
        <tr>
            <td>Total</td>
            <td style="text-align:right;">Rp {{ number_format($totalKotor) }}</td>
        </tr>

        @if ($penjualan->id_member != 1)
            <tr>
                <td>Diskon</td>
                <td style="text-align:right;">Member ({{ number_format($penjualan->diskon,0)}}%)</td>
            </tr> 
            @else 
            <tr>
                <td>Diskon</td>
                <td style="text-align:right;">Tidak ada</td>
            </tr>
        @endif
        <tr>
            <td>Total Akhir</td>
            <td style="text-align:right;">Rp {{ number_format($penjualan->total) }}</td>
        </tr>
        <tr>
            <td>Bayar</td>
            <td style="text-align:right;">Rp {{ number_format($penjualan->bayar) }}</td>
        </tr>
        <tr>
            <td>Kembalian</td>
            <td style="text-align:right;">Rp {{ number_format($penjualan->kembalian) }}</td>
        </tr>
    </table>

    <div class="line"></div>
    <div class="center">Terima Kasih <br>Belanja di toko kami</div>
</body>
</html>