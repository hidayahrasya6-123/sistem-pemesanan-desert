
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - {{ $store->store_name }}</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #49343b;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #ec407a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            color: #d94b80;
            font-size: 23px;
            margin: 0 0 6px;
        }

        .header p {
            margin: 4px 0;
            color: #765965;
        }

        .period {
            text-align: center;
            margin-bottom: 20px;
            color: #765965;
        }

        .statistics {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: separate;
            border-spacing: 8px;
        }

        .statistics td {
            width: 33.33%;
            background-color: #fff0f5;
            border: 1px solid #f5c4d5;
            padding: 12px;
            text-align: center;
        }

        .statistics .label {
            font-size: 9px;
            color: #765965;
            margin-bottom: 6px;
        }

        .statistics .value {
            font-size: 16px;
            font-weight: bold;
            color: #d94b80;
        }

        h3 {
            color: #d94b80;
            margin-bottom: 10px;
        }

        table.sales {
            width: 100%;
            border-collapse: collapse;
        }

        table.sales th {
            background-color: #ec407a;
            color: #ffffff;
            padding: 10px 7px;
            border: 1px solid #ec407a;
            text-align: center;
        }

        table.sales td {
            padding: 9px 7px;
            border: 1px solid #ead5dd;
        }

        table.sales tr:nth-child(even) {
            background-color: #fff7fa;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .total-row {
            background-color: #fff0f5;
            font-weight: bold;
            color: #d94b80;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #765965;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 9px;
            color: #765965;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>DessertBloom</h1>
        <p>LAPORAN PENJUALAN</p>
        <p>{{ $store->store_name }}</p>
    </div>

    <div class="period">
        Periode:
        {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') : 'Awal' }}
        -
        {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') : 'Sekarang' }}
    </div>

    <table class="statistics">
        <tr>
            <td>
                <div class="label">Total Omzet</div>
                <div class="value">
                    Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="label">Jumlah Transaksi</div>
                <div class="value">{{ $jumlahTransaksi }}</div>
            </td>

            <td>
                <div class="label">Produk Terjual</div>
                <div class="value">{{ $jumlahProdukTerjual }}</div>
            </td>
        </tr>
    </table>

    <h3>Rincian Transaksi Penjualan</h3>

    <table class="sales">
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="18%">Kode Pesanan</th>
                <th width="23%">Nama Pelanggan</th>
                <th width="17%">Tanggal</th>
                <th width="12%">Jumlah Produk</th>
                <th width="17%">Total Harga</th>
                <th width="8%">Status</th>
            </tr>
        </thead>

        <tbody>
            @if($orders->count() > 0)

                @foreach($orders as $index => $order)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>

                        <td>{{ $order->order_code }}</td>

                        <td>{{ $order->customer_name }}</td>

                        <td class="center">
                            {{ \Carbon\Carbon::parse($order->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
                        </td>

                        <td class="center">
                            {{ $order->orderDetails->sum('quantity') }}
                        </td>

                        <td class="right">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>

                        <td class="center">Selesai</td>
                    </tr>
                @endforeach

                <tr class="total-row">
                    <td colspan="4" style="text-align: left;">
                        TOTAL PENJUALAN
                    </td>

                    <td class="center">
                        {{ $jumlahProdukTerjual }}
                    </td>

                    <td class="right">
                        Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                    </td>

                    <td></td>
                </tr>

            @else
                <tr>
                    <td colspan="7" class="empty">
                        Belum ada transaksi penjualan pada periode ini.
                    </td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada:
        {{ now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}
        <br>
        DessertBloom - Laporan Penjualan Toko
    </div>

</body>
</html>
