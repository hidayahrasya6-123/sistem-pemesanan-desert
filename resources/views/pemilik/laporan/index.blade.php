
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan | DessertBloom</title>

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

        .filter-card {
            background: white;
            border-radius: 20px;
            padding: 23px;
            margin-bottom: 25px;
            box-shadow: 0 7px 25px #E9B8CA25;
        }

        .filter-heading {
            margin-bottom: 18px;
        }

        .filter-heading h3 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        .filter-heading p {
            color: #B096A0;
            font-size: 11px;
        }

        .filter-form {
            display: flex;
            align-items: end;
            flex-wrap: wrap;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            flex: 1;
            min-width: 180px;
        }

        .form-group label {
            font-size: 11px;
            font-weight: 600;
            color: #765563;
        }

        .form-group input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #F3D5E0;
            border-radius: 10px;
            color: #6D3B48;
            outline: none;
            font-size: 11px;
        }

        .form-group input:focus {
            border-color: #EC407A;
        }

        .filter-btn,
        .reset-btn {
            display: inline-block;
            padding: 12px 18px;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .filter-btn {
            background: #EC407A;
            color: white;
        }

        .filter-btn:hover {
            background: #D81B60;
        }

        .reset-btn {
            background: #FFF0F5;
            color: #EC407A;
        }

        .reset-btn:hover {
            background: #FCE0EA;
        }

        .statistics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 19px;
            box-shadow: 0 7px 25px #E9B8CA25;
            position: relative;
            overflow: hidden;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            right: -20px;
            top: -25px;
            width: 90px;
            height: 90px;
            background: #FFF0F5;
            border-radius: 50%;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            background: #FFF0F5;
            color: #EC407A;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 13px;
            font-size: 21px;
            margin-bottom: 17px;
        }

        .stat-card p {
            color: #AA8995;
            font-size: 11px;
            margin-bottom: 7px;
        }

        .stat-card h2 {
            color: #6D3B48;
            font-size: 22px;
            font-weight: 800;
            overflow-wrap: anywhere;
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

        .heading-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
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

        .download-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: linear-gradient(120deg, #F48FB1, #EC407A);
            color: white;
            padding: 10px 16px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 5px 13px #EC407A30;
            transition: .2s;
            white-space: nowrap;
        }

        .download-btn:hover {
            background: #D81B60;
            transform: translateY(-2px);
            box-shadow: 0 8px 17px #EC407A40;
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
            background: #E8F8ED;
            color: #287B45;
            white-space: nowrap;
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

        /* PAGINATION CUSTOM */
        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 25px;
        }

        .pagination-info {
            color: #AA8995;
            font-size: 11px;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-link {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 35px;
            height: 35px;
            padding: 0 11px;
            border-radius: 9px;
            background: #FFF7FA;
            border: 1px solid #FCE4EC;
            color: #8D6876;
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .page-link:hover {
            background: #FCE4EC;
            color: #EC407A;
        }

        .page-link.active {
            background: #EC407A;
            color: white;
            border-color: #EC407A;
        }

        .page-link.disabled {
            color: #D5C3CA;
            background: #FFF7FA;
            cursor: not-allowed;
            pointer-events: none;
        }

        .page-dots {
            color: #AA8995;
            font-size: 12px;
            padding: 0 3px;
        }

        @media(max-width: 1000px) {
            .statistics {
                grid-template-columns: repeat(2, 1fr);
            }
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

            .statistics {
                grid-template-columns: 1fr;
            }

            .card,
            .filter-card {
                padding: 18px;
            }

            .card-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .heading-actions {
                width: 100%;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .form-group {
                width: 100%;
            }

            .pagination {
                flex-direction: column;
                align-items: flex-start;
            }

            .pagination-links {
                flex-wrap: wrap;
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
                <h1>Laporan Penjualan 📊</h1>
                <p>Pantau hasil penjualan dan transaksi tokomu.</p>
            </div>

            <div class="profile">👤 Pemilik Toko</div>
        </div>

        <div class="welcome">
            <h2>Laporan Penjualan {{ $store->store_name }} 💗</h2>
            <p>
                Lihat ringkasan omzet, jumlah transaksi, dan produk
                yang berhasil terjual dari tokomu.
            </p>
        </div>

        <!-- FILTER TANGGAL -->
        <section class="filter-card">

            <div class="filter-heading">
                <h3>🔎 Filter Periode Penjualan</h3>
                <p>Pilih rentang tanggal untuk melihat laporan penjualan.</p>
            </div>

            <form action="{{ route('pemilik.laporan.index') }}"
                  method="GET"
                  class="filter-form">

                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai</label>
                    <input type="date"
                           id="tanggal_mulai"
                           name="tanggal_mulai"
                           value="{{ $tanggalMulai }}">
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input type="date"
                           id="tanggal_selesai"
                           name="tanggal_selesai"
                           value="{{ $tanggalSelesai }}">
                </div>

                <button type="submit" class="filter-btn">
                    Terapkan Filter
                </button>

                <a href="{{ route('pemilik.laporan.index') }}"
                   class="reset-btn">
                    Reset
                </a>

            </form>
        </section>

        <!-- STATISTIK -->
        <section class="statistics">

            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <p>Total Omzet Penjualan</p>
                <h2>
                    Rp {{ number_format($totalOmzet, 0, ',', '.') }}
                </h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <p>Transaksi Selesai</p>
                <h2>
                    {{ number_format($jumlahTransaksi, 0, ',', '.') }}
                    Pesanan
                </h2>
            </div>

            <div class="stat-card">
                <div class="stat-icon">🧁</div>
                <p>Produk Terjual</p>
                <h2>
                    {{ number_format($jumlahProdukTerjual, 0, ',', '.') }}
                    Produk
                </h2>
            </div>

        </section>

        <!-- TABEL PENJUALAN -->
        <section class="card">

            <div class="card-heading">
                <div>
                    <h3>📋 Riwayat Penjualan</h3>
                    <p>Daftar transaksi yang sudah selesai.</p>
                </div>

                <div class="heading-actions">

                    <div class="total">
                        Total {{ $orders->total() }} Transaksi
                    </div>

                    <!-- TOMBOL DOWNLOAD PDF -->
                    <a href="{{ route('pemilik.laporan.download', request()->only('tanggal_mulai', 'tanggal_selesai')) }}"
                       class="download-btn">
                        📄 Unduh PDF
                    </a>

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
                                <th>Jumlah Produk</th>
                                <th>Total Penjualan</th>
                                <th>Status</th>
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

                                    <td>
                                        {{ $order->orderDetails->sum('quantity') }}
                                        Produk
                                    </td>

                                    <td class="price">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>

                                    <td>
                                        <span class="status">Selesai</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION CUSTOM -->
                @if($orders->hasPages())
                    <div class="pagination">

                        <div class="pagination-info">
                            Menampilkan {{ $orders->firstItem() }}
                            sampai {{ $orders->lastItem() }}
                            dari {{ $orders->total() }} transaksi
                        </div>

                        <div class="pagination-links">

                            {{-- Tombol Previous --}}
                            @if($orders->onFirstPage())
                                <span class="page-link disabled">
                                    Previous
                                </span>
                            @else
                                <a href="{{ $orders->previousPageUrl() }}"
                                   class="page-link">
                                    Previous
                                </a>
                            @endif

                            {{-- Halaman pertama --}}
                            @if($orders->currentPage() > 2)
                                <a href="{{ $orders->url(1) }}"
                                   class="page-link">1</a>
                            @endif

                            {{-- Titik-titik sebelum halaman aktif --}}
                            @if($orders->currentPage() > 3)
                                <span class="page-dots">...</span>
                            @endif

                            {{-- Nomor halaman sekitar halaman aktif --}}
                            @for($page = max(1, $orders->currentPage() - 1); $page <= min($orders->lastPage(), $orders->currentPage() + 1); $page++)
                                <a href="{{ $orders->url($page) }}"
                                   class="page-link {{ $orders->currentPage() == $page ? 'active' : '' }}">
                                    {{ $page }}
                                </a>
                            @endfor

                            {{-- Titik-titik setelah halaman aktif --}}
                            @if($orders->currentPage() < $orders->lastPage() - 2)
                                <span class="page-dots">...</span>
                            @endif

                            {{-- Halaman terakhir --}}
                            @if($orders->currentPage() < $orders->lastPage() - 1)
                                <a href="{{ $orders->url($orders->lastPage()) }}"
                                   class="page-link">
                                    {{ $orders->lastPage() }}
                                </a>
                            @endif

                            {{-- Tombol Next --}}
                            @if($orders->hasMorePages())
                                <a href="{{ $orders->nextPageUrl() }}"
                                   class="page-link">
                                    Next
                                </a>
                            @else
                                <span class="page-link disabled">
                                    Next
                                </span>
                            @endif

                        </div>
                    </div>
                @endif

            @else

                <div class="empty">
                    <div class="emoji">🍰</div>
                    <h3>Belum Ada Penjualan</h3>
                    <p>
                        Belum ada pesanan selesai pada periode ini.
                        Penjualan yang sudah selesai akan muncul otomatis.
                    </p>
                </div>

            @endif

        </section>

    </div>
</main>

</body>
</html>
