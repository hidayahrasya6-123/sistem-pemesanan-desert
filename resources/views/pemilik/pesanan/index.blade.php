
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk | DessertBloom</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #FFF7FA;
            color: #6D3B48;
        }

        .main {
            margin-left: 255px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .container {
            max-width: 1400px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .topbar p {
            color: #AA8995;
            font-size: 12px;
            margin-top: 5px;
        }

        .profile {
            background: white;
            padding: 10px 17px;
            border-radius: 30px;
            color: #EC407A;
            font-weight: 600;
            font-size: 12px;
            box-shadow: 0 4px 15px #E9B8CA25;
        }

        .welcome {
            background: linear-gradient(120deg, #F48FB1, #EC407A);
            color: white;
            border-radius: 22px;
            padding: 27px 30px;
            margin-bottom: 25px;
            box-shadow: 0 12px 25px #EC407A30;
        }

        .welcome h2 {
            font-size: 20px;
            margin-bottom: 7px;
        }

        .welcome p {
            font-size: 12px;
            opacity: .95;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .success {
            background: #E8F8ED;
            color: #287B45;
            border: 1px solid #C8EBD3;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 7px 25px #E9B8CA25;
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .card-heading h3 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .card-heading p {
            color: #B096A0;
            font-size: 11px;
        }

        .total {
            background: #FFF0F5;
            color: #EC407A;
            padding: 9px 14px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: #FFF0F5;
        }

        th {
            padding: 15px 13px;
            color: #EC407A;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 16px 13px;
            border-bottom: 1px solid #FCE4EC;
            font-size: 11px;
            color: #765563;
        }

        tbody tr:hover {
            background: #FFFAFC;
        }

        .number {
            color: #B096A0;
        }

        .order-code {
            color: #EC407A;
            font-weight: 700;
        }

        .customer {
            font-weight: 600;
            color: #6D3B48;
        }

        .price {
            font-weight: 700;
            color: #6D3B48;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .menunggu {
            background: #FFF5D6;
            color: #A87900;
        }

        .diproses {
            background: #E3F2FD;
            color: #1976D2;
        }

        .siap_diambil {
            background: #F3E5F5;
            color: #8E24AA;
        }

        .dikirim {
            background: #E8EAF6;
            color: #3949AB;
        }

        .selesai {
            background: #E8F8ED;
            color: #287B45;
        }

        .dibatalkan {
            background: #FFEBEE;
            color: #C62828;
        }

        .detail-btn {
            display: inline-block;
            text-decoration: none;
            background: #EC407A;
            color: white;
            padding: 9px 14px;
            border-radius: 9px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
            transition: .2s;
        }

        .detail-btn:hover {
            background: #D81B60;
            transform: translateY(-1px);
        }

        .empty {
            text-align: center;
            padding: 55px 15px;
            background: #FFFAFC;
            border-radius: 15px;
        }

        .empty .emoji {
            font-size: 45px;
            margin-bottom: 12px;
        }

        .empty h3 {
            color: #6D3B48;
            font-size: 16px;
            margin-bottom: 7px;
        }

        .empty p {
            color: #B096A0;
            font-size: 12px;
        }

        .pagination {
            margin-top: 25px;
        }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .pagination a,
        .pagination span {
            font-size: 12px;
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .topbar {
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 19px;
            }

            .profile {
                font-size: 10px;
                padding: 9px 12px;
            }

            .welcome {
                padding: 23px 20px;
            }

            .welcome h2 {
                font-size: 17px;
            }

            .card {
                padding: 18px;
            }

            .card-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

@include('layouts.pemilik-sidebar')

<main class="main">
    <div class="container">

        <div class="topbar">
            <div>
                <h1>Pesanan Masuk 📦</h1>
                <p>Pantau dan kelola pesanan pelanggan tokomu.</p>
            </div>

            <div class="profile">👤 Pemilik Toko</div>
        </div>

        <div class="welcome">
            <h2>Kelola Pesanan Dessert 💗</h2>
            <p>
                Semua pesanan pelanggan akan muncul di halaman ini.
                Periksa detail pesanan dan perbarui statusnya.
            </p>
        </div>

        @if(session('success'))
            <div class="alert success">
                ✓ {{ session('success') }}
            </div>
        @endif

        <section class="card">

            <div class="card-heading">
                <div>
                    <h3>📋 Daftar Pesanan</h3>
                    <p>Informasi pesanan yang diterima tokomu.</p>
                </div>

                <div class="total">
                    Total {{ $orders->total() }} Pesanan
                </div>
            </div>

            @if($orders->count() > 0)

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Pesanan</th>
                                <th>Nama Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td class="number">
                                        {{ $orders->firstItem() + $loop->index }}
                                    </td>

                                    <td class="order-code">
                                        {{ $order->order_code }}
                                    </td>

                                    <td class="customer">
                                        {{ $order->customer_name }}
                                    </td>

                                    <td>
                                        {{ $order->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td class="price">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="status {{ $order->status }}">
                                            {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('pemilik.pesanan.show', $order->id) }}"
                                           class="detail-btn">
                                            Lihat Detail →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $orders->links() }}
                </div>

            @else

                <div class="empty">
                    <div class="emoji">🍰</div>
                    <h3>Belum Ada Pesanan</h3>
                    <p>
                        Pesanan pelanggan yang masuk akan ditampilkan
                        di sini secara otomatis.
                    </p>
                </div>

            @endif

        </section>

    </div>
</main>

</body>
</html>
