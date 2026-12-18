
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik Toko - DessertBloom</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff7fa;
            color: #6d3b48;
        }

        .main {
            margin-left: 255px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 24px;
            font-weight: 700;
        }

        .topbar p {
            color: #ad8995;
            font-size: 12px;
            margin-top: 5px;
        }

        .profile {
            background: white;
            border-radius: 30px;
            padding: 10px 17px;
            font-size: 12px;
            color: #ec407a;
            font-weight: 600;
            box-shadow: 0 4px 15px #e9b8ca20;
        }

        .welcome {
            background: linear-gradient(120deg, #f48fb1, #ec407a);
            border-radius: 22px;
            padding: 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            box-shadow: 0 12px 25px #ec407a30;
        }

        .welcome h2 {
            font-size: 21px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 12px;
            line-height: 1.8;
            opacity: .95;
        }

        .welcome-icon {
            font-size: 65px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 18px;
            box-shadow: 0 7px 25px #e9b8ca20;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: #fff0f5;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .stat-card p {
            font-size: 11px;
            color: #ad8995;
        }

        .stat-card h3 {
            font-size: 25px;
            margin-top: 5px;
        }

        .content {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            padding: 23px;
            border-radius: 19px;
            box-shadow: 0 7px 25px #e9b8ca20;
            min-width: 0;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .card-header h3 {
            font-size: 15px;
        }

        .card-header a {
            text-decoration: none;
            color: #ec407a;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .card-header a:hover {
            text-decoration: underline;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 450px;
        }

        th {
            text-align: left;
            color: #b096a0;
            font-size: 10px;
            padding: 12px 8px;
            border-bottom: 1px solid #f7e7ed;
        }

        td {
            padding: 14px 8px;
            font-size: 10px;
            border-bottom: 1px solid #f9edf1;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 9px;
            background: #fff0f5;
            color: #ec407a;
            white-space: nowrap;
        }

        .status.selesai {
            background: #e8f8ed;
            color: #287b45;
        }

        .status.dibatalkan {
            background: #fff0f0;
            color: #d9534f;
        }

        .status.dikirim {
            background: #eaf3ff;
            color: #3974bd;
        }

        .status.diproses {
            background: #fff5df;
            color: #a87515;
        }

        .quick-menu {
            display: grid;
            gap: 12px;
        }

        .quick-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            text-decoration: none;
            border: 1px solid #f7e3eb;
            padding: 14px;
            border-radius: 13px;
            color: #76515e;
            transition: .2s;
        }

        .quick-menu a:hover {
            background: #fff7fa;
            border-color: #f48fb1;
            transform: translateY(-2px);
        }

        .quick-icon {
            width: 40px;
            height: 40px;
            background: #fff0f5;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .quick-menu strong {
            display: block;
            font-size: 11px;
        }

        .quick-menu small {
            color: #b096a0;
            font-size: 9px;
        }

        .empty {
            text-align: center;
            padding: 30px 10px;
            color: #b096a0;
            font-size: 11px;
        }

        .empty div {
            font-size: 35px;
            margin-bottom: 10px;
        }

        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .content {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .welcome {
                padding: 22px;
            }

            .welcome-icon {
                font-size: 40px;
            }

            .topbar h1 {
                font-size: 19px;
            }

            .topbar p {
                font-size: 10px;
            }

            .profile {
                font-size: 10px;
                padding: 9px 12px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-card h3 {
                font-size: 21px;
            }

            .card {
                padding: 17px;
            }
        }

        @media(max-width: 420px) {
            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome h2 {
                font-size: 17px;
            }

            .welcome p {
                font-size: 10px;
            }

            .welcome-icon {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR BERSAMA --}}
    @include('layouts.pemilik-sidebar')

    <main class="main">

        {{-- TOPBAR --}}
        <div class="topbar">
            <div>
                <h1>Dashboard Pemilik Toko 🧁</h1>
                <p>Selamat datang di pusat pengelolaan toko DessertBloom.</p>
            </div>

            <div class="profile">
                👤 {{ Auth::user()->name }}
            </div>
        </div>

        {{-- WELCOME --}}
        <section class="welcome">
            <div>
                <h2>Halo, {{ Auth::user()->name }}! 💗</h2>
                <p>
                    Selamat datang kembali di dashboard toko
                    <strong>{{ $store->store_name }}</strong>.
                    Yuk, kelola toko dessert kamu hari ini!
                </p>
            </div>

            <div class="welcome-icon">🧁🍓</div>
        </section>

        {{-- STATISTIK --}}
        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">🧁</div>
                <p>Total Produk</p>
                <h3>{{ $totalProducts }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📂</div>
                <p>Total Kategori</p>
                <h3>{{ $totalCategories }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <p>Total Pesanan</p>
                <h3>{{ $totalOrders }}</h3>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <p>Pesanan Menunggu</p>
                <h3>{{ $pendingOrders }}</h3>
            </div>

        </section>

        {{-- KONTEN UTAMA --}}
        <section class="content">

            {{-- PESANAN TERBARU --}}
            <div class="card">
                <div class="card-header">
                    <h3>📋 Pesanan Terbaru</h3>

                    <a href="{{ route('pemilik.pesanan.index') }}">
                        Lihat Semua →
                    </a>
                </div>

                <div class="table-wrapper">

                    @if($latestOrders->isNotEmpty())

                        <table>
                            <thead>
                                <tr>
                                    <th>KODE PESANAN</th>
                                    <th>PELANGGAN</th>
                                    <th>TOTAL</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($latestOrders as $order)
                                    <tr>
                                        <td>{{ $order->order_code }}</td>
                                        <td>{{ $order->customer_name }}</td>
                                        <td>
                                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <span class="status {{ $order->status }}">
                                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    @else

                        <div class="empty">
                            <div>🍓</div>
                            <strong>Belum Ada Pesanan</strong>
                            <p>Pesanan pelanggan akan muncul di sini.</p>
                        </div>

                    @endif

                </div>
            </div>

            {{-- MENU CEPAT --}}
            <div class="card">
                <div class="card-header">
                    <h3>✨ Menu Cepat</h3>
                </div>

                <div class="quick-menu">

                    <a href="{{ route('pemilik.produk.create') }}">
                        <div class="quick-icon">🧁</div>
                        <div>
                            <strong>Tambah Produk</strong>
                            <small>Tambahkan dessert baru ke toko.</small>
                        </div>
                    </a>

                    <a href="{{ route('pemilik.produk.index') }}">
                        <div class="quick-icon">📋</div>
                        <div>
                            <strong>Kelola Produk</strong>
                            <small>Lihat dan ubah daftar produk.</small>
                        </div>
                    </a>

                    <a href="{{ route('pemilik.kategori.index') }}">
                        <div class="quick-icon">📂</div>
                        <div>
                            <strong>Kelola Kategori</strong>
                            <small>Atur kategori produk toko.</small>
                        </div>
                    </a>

                </div>
            </div>

        </section>

    </main>

</body>
</html>