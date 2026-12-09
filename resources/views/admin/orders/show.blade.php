<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - DessertBloom</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #593b45;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: white;
            padding: 30px 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }

        .logo {
            color: #ec407a;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #765b64;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 9px;
        }

        .menu a:hover,
        .menu a.active {
            background: #fce0eb;
            color: #d63370;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 26px;
        }

        .admin-badge {
            background: white;
            padding: 13px 20px;
            border-radius: 14px;
        }

        .content {
            background: white;
            padding: 28px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 19px;
            color: #d63370;
            margin-bottom: 20px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .detail-item {
            background: #fff5f8;
            padding: 17px;
            border-radius: 12px;
        }

        .detail-item label {
            display: block;
            color: #987b85;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .detail-item p {
            font-size: 15px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fff0c2;
            color: #a87900;
        }

        .processing {
            background: #dcecff;
            color: #2670b9;
        }

        .completed {
            background: #d9f5e5;
            color: #218653;
        }

        .cancelled {
            background: #ffe0e0;
            color: #c0392b;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #f5e5eb;
            font-size: 14px;
        }

        th {
            background: #fff5f8;
            color: #765b64;
        }

        .total-row {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #d63370;
            margin-top: 22px;
        }

        .btn-back {
            display: inline-block;
            background: #fce0eb;
            color: #d63370;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-weight: bold;
            margin-top: 10px;
        }

        .btn-back:hover {
            background: #f8c9dc;
        }

        .empty {
            padding: 30px;
            text-align: center;
            color: #987b85;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }
        }
        .logout-form {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #f3dce5;
}

.logout-button {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 12px;
    background: #fff0f5;
    color: #d63370;
    font-size: 15px;
    font-weight: bold;
    text-align: left;
    cursor: pointer;
    transition: 0.3s;
}

.logout-button:hover {
    background: #ec407a;
    color: white;
}
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="logo">🍰 DessertBloom</div>

    <nav class="menu">
    <a href="{{ route('admin.dashboard') }}">
        🏠 Dashboard
    </a>

    <a href="{{ route('admin.registrations.index') }}">
        📝 Pendaftaran Toko
    </a>

    <a href="{{ route('admin.owners.index') }}">
        👥 Akun Pemilik Toko
    </a>

    <a href="{{ route('admin.stores.index') }}">
        🏪 Data Toko
    </a>

    <a href="{{ route('admin.orders.index') }}" class="active">
        📦 Seluruh Pesanan
    </a>

    <a href="{{ route('admin.profile.index') }}">
        👤 Profil Admin
    </a>
</nav>
<form action="{{ route('logout') }}" method="POST" class="logout-form">
    @csrf

    <button type="submit" class="logout-button">
        🚪 Logout
    </button>
</form>
</aside>

<main class="main">

    <div class="header">
        <h1>Detail Pesanan</h1>
        <div class="admin-badge">
    👤 {{ auth()->user()->name }}
</div>
    </div>

    <div class="content">
        <h2 class="section-title">Informasi Pesanan</h2>

        <div class="detail-grid">
            <div class="detail-item">
                <label>Kode Pesanan</label>
                <p>{{ $order->order_code }}</p>
            </div>

            <div class="detail-item">
                <label>Tanggal Pesanan</label>
                <p>{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="detail-item">
                <label>Nama Pelanggan</label>
                <p>{{ $order->customer_name }}</p>
            </div>

            <div class="detail-item">
                <label>Nama Toko</label>
                <p>{{ $order->store->store_name ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Nomor Telepon</label>
                <p>{{ $order->customer_phone ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Status Pesanan</label>
                <p>
                    @if($order->status === 'menunggu')
                        <span class="status pending">Menunggu</span>
                    @elseif($order->status === 'diproses')
                        <span class="status processing">Diproses</span>
                    @elseif($order->status === 'siap_diambil')
                        <span class="status processing">Siap Diambil</span>
                    @elseif($order->status === 'dikirim')
                        <span class="status processing">Dikirim</span>
                    @elseif($order->status === 'selesai')
                        <span class="status completed">Selesai</span>
                    @elseif($order->status === 'dibatalkan')
                        <span class="status cancelled">Dibatalkan</span>
                    @else
                        <span class="status">{{ ucfirst($order->status) }}</span>
                    @endif
                </p>
            </div>

            <div class="detail-item" style="grid-column: 1 / -1;">
                <label>Alamat Pengiriman</label>
                <p>{{ $order->customer_address ?? '-' }}</p>
            </div>

            <div class="detail-item" style="grid-column: 1 / -1;">
                <label>Catatan Pesanan</label>
                <p>{{ $order->notes ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="content">
        <h2 class="section-title">Produk yang Dipesan</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($order->orderDetails as $index => $detail)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $detail->product_name }}</td>
                            <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    Belum ada detail produk pada pesanan ini.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="total-row">
            Total Pembayaran:
            Rp {{ number_format($order->total_price, 0, ',', '.') }}
        </div>
    </div>

    <a href="{{ route('admin.orders.index') }}" class="btn-back">
        ← Kembali ke Seluruh Pesanan
    </a>

</main>

</body>
</html>
