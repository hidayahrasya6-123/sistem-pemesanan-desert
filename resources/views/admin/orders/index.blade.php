<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seluruh Pesanan - DessertBloom</title>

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

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .stat-card p {
            color: #987b85;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 27px;
            color: #d63370;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 15px;
        }

        .content-header h2 {
            font-size: 19px;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-form input {
            padding: 11px 14px;
            border: 1px solid #edcbd8;
            border-radius: 10px;
            outline: none;
            width: 250px;
        }

        .search-form button {
            background: #ec407a;
            color: white;
            border: none;
            padding: 11px 18px;
            border-radius: 10px;
            cursor: pointer;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid #f5e5eb;
            font-size: 14px;
        }

        th {
            background: #fff5f8;
            color: #765b64;
        }

        td {
            color: #593b45;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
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

        .btn-detail {
            display: inline-block;
            background: #fce0eb;
            color: #d63370;
            text-decoration: none;
            padding: 8px 13px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: #987b85;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination svg {
            width: 18px;
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .content-header {
                align-items: flex-start;
                flex-direction: column;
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
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('admin.registrations.index') }}">📝 Pendaftaran Toko</a>
        <a href="{{ route('admin.owners.index') }}">👥 Akun Pemilik Toko</a>
        <a href="{{ route('admin.stores.index') }}">🏪 Data Toko</a>
        <a href="{{ route('admin.orders.index') }}" class="active">📦 Seluruh Pesanan</a>
        <a href="{{ route('admin.profile.index') }}">👤 Profil Admin</a>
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
        <h1>Seluruh Pesanan</h1>
        <div class="admin-badge">
    👤 {{ auth()->user()->name }}
</div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <p>Total Pesanan</p>
            <h2>{{ $totalOrders }}</h2>
        </div>

        <div class="stat-card">
            <p>Pesanan Menunggu</p>
            <h2>{{ $pendingOrders }}</h2>
        </div>

        <div class="stat-card">
            <p>Pesanan Selesai</p>
            <h2>{{ $completedOrders }}</h2>
        </div>
    </div>

    <div class="content">

        <div class="content-header">
            <h2>Daftar Semua Pesanan</h2>

            <form action="{{ route('admin.orders.index') }}" method="GET" class="search-form">
                <input
                    type="text"
                    name="search"
                    placeholder="Cari kode, pelanggan, atau toko..."
                    value="{{ request('search') }}"
                >

                <button type="submit">Cari</button>
            </form>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Nama Toko</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $index => $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $index }}</td>

                            <td>{{ $order->order_code }}</td>

                            <td>{{ $order->customer_name }}</td>

                            <td>{{ $order->store->store_name ?? '-' }}</td>

                            <td>{{ $order->created_at->format('d/m/Y') }}</td>

                            <td>Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</td>

                            <td>
                                @if($order->status === 'pending')
                                    <span class="status pending">Menunggu</span>
                                @elseif($order->status === 'processing')
                                    <span class="status processing">Diproses</span>
                                @elseif($order->status === 'completed')
                                    <span class="status completed">Selesai</span>
                                @elseif($order->status === 'cancelled')
                                    <span class="status cancelled">Dibatalkan</span>
                                @else
                                    <span class="status">{{ ucfirst($order->status) }}</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-detail">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty">
                                    <div class="empty-icon">📦</div>
                                    <strong>Belum Ada Pesanan</strong>
                                    <p>Pesanan dari pelanggan akan muncul di halaman ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $orders->links() }}
        </div>

    </div>
</main>

</body>
</html>
