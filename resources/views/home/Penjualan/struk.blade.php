<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Penjualan</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            width: 300px;
            margin: auto;
            border: 1px dashed #000;
            padding: 10px;
        }

        h2,
        p {
            text-align: center;
            margin: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        td {
            font-size: 14px;
        }

        .total {
            border-top: 1px dashed #000;
            font-weight: bold;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        @media print {
            body {
                width: 100%;
                border: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <h2>Toko THE_MISFI_STITCH Jaya</h2>
    <p>Jl. Merdeka No. 123, Jakarta</p>
    <hr>
    <p><strong>Tanggal:</strong> {{ $penjualan->tanggal_penjualan }}</p>
    <p><strong>Kasir:</strong> {{ $penjualan->user->nama }}</p>
    <p><strong>Pembeli:</strong> {{ $penjualan->nama_pembeli }}</p>

    <table>
        <tr>
            <td>{{ $penjualan->barang->nama_barang }}</td>
            <td class="right">{{ number_format($penjualan->barang->harga, 0, ',', '.') }}</td>
        </tr>
        <tr class="total">
            <td>Total</td>
            <td class="right">{{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
        </tr>
    </table>

    <p class="center">Terima kasih sudah berbelanja!</p>
</body>

</html>