<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pesanan Admin | DessertBloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #faf7f8;
            color: #49323b;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: white;
            border-right: 1px solid #f0e3e8;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
            margin-bottom: 42px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
        }

        .brand-name {
            font-size: 21px;
            font-weight: 700;
            color: #bd416f;
            letter-spacing: -0.8px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #9c8790;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 600;
            color: #a18b94;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin: 0 14px 15px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 12px;
            text-decoration: none;
            color: #69545d;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s;
        }

        .menu a i {
            width: 20px;
            text-align: center;
            font-size: 17px;
            color: #a88c98;
        }

        .menu a:hover,
        .menu a.active {
            background: #fce6ee;
            color: #bd416f;
        }

        .menu a.active {
            font-weight: 600;
        }

        .menu a.active i {
            color: #bd416f;
        }

        .logout-form {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #f0e3e8;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: #fff0f5;
            color: #bd416f;
            padding: 14px 16px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: #bd416f;
            color: white;
        }

        /* ================= MAIN CONTENT ================= */

        .main {
            margin-left: 255px;
            padding: 35px;
            min-height: 100vh;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .header p {
            font-size: 14px;
            color: #927b85;
            margin-top: 5px;
        }

        .admin-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border: 1px solid #f0e3e8;
            padding: 9px 16px;
            border-radius: 15px;
            flex-shrink: 0;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fce6ee;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-name {
            font-size: 14px;
            font-weight: 600;
        }

        .admin-role {
            font-size: 11px;
            color: #927b85;
        }

        /* ================= BANNER ================= */

        .welcome {
            background: linear-gradient(120deg, #df6793, #bd416f);
            color: white;
            padding: 30px 35px;
            border-radius: 22px;
            margin-bottom: 25px;
            box-shadow: 0 8px 24px rgba(189, 65, 111, 0.16);
            position: relative;
            overflow: hidden;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 13px;
            line-height: 1.7;
            color: #fff5f8;
        }

        /* ================= CONTENT ================= */

        .content {
            background: white;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .section-title {
            font-size: 19px;
            margin-bottom: 5px;
        }

        .section-description {
            font-size: 13px;
            color: #927b85;
            margin-bottom: 20px;
        }

        /* ================= FILTER ================= */

        .filter-form {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .search-box i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #bd416f;
            pointer-events: none;
        }

        .search-box input,
        .filter-form select {
            width: 100%;
            padding: 13px 16px;
            border: 1px solid #ead9e0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            background: #fffafb;
            color: #49323b;
            transition: 0.2s;
        }

        .search-box input {
            padding-left: 43px;
        }

        .search-box input:focus,
        .filter-form select:focus {
            border-color: #bd416f;
            background: white;
            box-shadow: 0 0 0 3px rgba(189, 65, 111, 0.08);
        }

        .filter-form select {
            width: auto;
            min-width: 155px;
            cursor: pointer;
        }

        /* ================= TABLE ================= */

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            background: #fff0f5;
            color: #a93260;
            text-align: left;
            padding: 15px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0e3e8;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fffafb;
        }

        .order-code {
            font-weight: 600;
            color: #bd416f;
        }

        .customer-name {
            font-weight: 600;
        }

        .customer-phone {
            font-size: 11px;
            color: #927b85;
            margin-top: 4px;
        }

        .price {
            font-weight: 600;
            white-space: nowrap;
        }

        /* ================= STATUS ================= */

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .diproses {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .siap_diambil {
            background: #ede0ff;
            color: #7541b0;
        }

        .dikirim {
            background: #d9f3f4;
            color: #087e83;
        }

        .selesai {
            background: #dff5e7;
            color: #247443;
        }

        .dibatalkan {
            background: #ffe3e3;
            color: #b43434;
        }

        .status-default {
            background: #eee9ec;
            color: #69545d;
        }

        /* ================= BUTTON RESET ================= */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border: none;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: 0.2s;
        }

        .btn-secondary {
            background: #f5edf0;
            color: #765b64;
        }

        .btn-secondary:hover {
            background: #eadce2;
        }

        /* ================= EMPTY & PAGINATION ================= */

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #927b85;
        }

        .empty i {
            display: block;
            font-size: 35px;
            color: #df6793;
            margin-bottom: 12px;
        }

        .pagination {
            margin-top: 20px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 1000px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .brand {
                margin-bottom: 20px;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .logout-form {
                margin-top: 20px;
            }

            .content {
                padding: 16px;
            }

            .welcome {
                padding: 22px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-form select {
                width: 100%;
            }

            .search-box {
                min-width: 0;
            }
        }
    </style>
</head>

<body>

    {{-- ================= SIDEBAR ADMIN ================= --}}

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                <i class="fa-solid fa-cake-candles"></i>
            </div>

            <div>
                <div class="brand-name">DessertBloom</div>
                <div class="brand-subtitle">Admin Panel</div>
            </div>

        </div>

        <div class="menu-label">Menu Utama</div>

        <nav class="menu">

            <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.manajemen-toko.index') }}">
                <i class="fa-solid fa-store"></i>
                <span>Manajemen Toko</span>
            </a>

            <a href="{{ route('admin.pesanan.index') }}"
               class="active">

                <i class="fa-solid fa-receipt"></i>
                <span>Pesanan</span>
            </a>
<a href="{{ route('admin.ranking.index') }}"
   class="{{ request()->routeIs('admin.ranking.*') ? 'active' : '' }}">
    <i class="fas fa-trophy"></i>
    <span>Ranking</span>
</a>
            <a href="{{ route('admin.profile.index') }}">
                <i class="fa-solid fa-user-circle"></i>
                <span>Profil Admin</span>
            </a>

        </nav>

        <form action="{{ route('logout') }}"
              method="POST"
              class="logout-form">

            @csrf

            <button type="submit" class="logout-button">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </button>

        </form>

    </aside>

    {{-- ================= MAIN CONTENT ================= --}}

    <main class="main">

        <header class="header">

            <div>
                <h1>Pesanan</h1>

                <p>
                    Pantau seluruh pesanan pelanggan DessertBloom.
                </p>
            </div>

            <div class="admin-badge">

                <div class="admin-avatar">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>

                    <div class="admin-name">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="admin-role">
                        Administrator
                    </div>

                </div>

            </div>

        </header>

        {{-- ================= BANNER ================= --}}

        <section class="welcome">

            <h2>Monitoring Pesanan</h2>

            <p>
                Lihat seluruh pesanan pelanggan dari berbagai toko
                yang terdaftar di DessertBloom.
            </p>

        </section>

        {{-- ================= DAFTAR PESANAN ================= --}}

        <section class="content">

            <h2 class="section-title">
                Daftar Pesanan
            </h2>

            <p class="section-description">
                Cari dan pantau pesanan berdasarkan pelanggan,
                toko, atau status pesanan.
            </p>

            {{-- ================= FILTER PESANAN ================= --}}

            <form action="{{ route('admin.pesanan.index') }}"
                  method="GET"
                  class="filter-form"
                  id="filterForm">

                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="text"
                           name="search"
                           id="liveSearch"
                           value="{{ $search }}"
                           placeholder="Cari pelanggan, kode, atau toko..."
                           autocomplete="off">

                </div>

                <select name="store_id" id="storeFilter">

                    <option value="">Semua Toko</option>

                    @foreach($stores as $store)

                        <option value="{{ $store->id }}"
                            {{ (string) $storeId === (string) $store->id ? 'selected' : '' }}>

                            {{ $store->store_name }}

                        </option>

                    @endforeach

                </select>

                <select name="status" id="statusFilter">

                    <option value="">Semua Status</option>

                    <option value="menunggu"
                        {{ $status === 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="diproses"
                        {{ $status === 'diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="siap_diambil"
                        {{ $status === 'siap_diambil' ? 'selected' : '' }}>
                        Siap Diambil
                    </option>

                    <option value="dikirim"
                        {{ $status === 'dikirim' ? 'selected' : '' }}>
                        Dikirim
                    </option>

                    <option value="selesai"
                        {{ $status === 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="dibatalkan"
                        {{ $status === 'dibatalkan' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>

                </select>

                <button type="button"
                        class="btn btn-secondary"
                        id="resetFilter">

                    <i class="fa-solid fa-rotate-left"></i>
                    Reset

                </button>

            </form>

            {{-- ================= TABEL PESANAN ================= --}}

            <div id="searchResults">

                <div class="table-wrap">

                    <table>

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>Kode Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Nama Toko</th>
                                <th>Total Pesanan</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($orders as $order)

                                @php
                                    $statusLabels = [
                                        'menunggu' => 'Menunggu',
                                        'diproses' => 'Diproses',
                                        'siap_diambil' => 'Siap Diambil',
                                        'dikirim' => 'Dikirim',
                                        'selesai' => 'Selesai',
                                        'dibatalkan' => 'Dibatalkan',
                                    ];

                                    $statusClass = array_key_exists(
                                        $order->status,
                                        $statusLabels
                                    ) ? $order->status : 'status-default';
                                @endphp

                                <tr>

                                    <td>
                                        {{ $orders->firstItem() + $loop->index }}
                                    </td>

                                    <td class="order-code">
                                        {{ $order->order_code }}
                                    </td>

                                    <td>

                                        <div class="customer-name">
                                            {{ $order->customer_name }}
                                        </div>

                                        <div class="customer-phone">
                                            {{ $order->customer_phone ?? '-' }}
                                        </div>

                                    </td>

                                    <td>
                                        {{ $order->store?->store_name ?? '-' }}
                                    </td>

                                    <td class="price">
                                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                    </td>

                                    <td>

                                        <span class="status {{ $statusClass }}">
                                            {{ $statusLabels[$order->status] ?? $order->status }}
                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="empty">

                                        <i class="fa-solid fa-receipt"></i>

                                        @if($search || $storeId || $status)

                                            Pesanan yang dicari tidak ditemukan.

                                        @else

                                            Belum ada data pesanan.

                                        @endif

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

        </section>

    </main>

    {{-- ================= LIVE SEARCH ================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById('filterForm');
            const input = document.getElementById('liveSearch');
            const store = document.getElementById('storeFilter');
            const status = document.getElementById('statusFilter');
            const reset = document.getElementById('resetFilter');
            const results = document.getElementById('searchResults');

            let timer;
            let controller = null;
            let requestVersion = 0;

            async function searchOrders() {

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                const currentVersion = ++requestVersion;

                const url = new URL(form.action);

                const formData = new FormData(form);

                url.search = new URLSearchParams(formData).toString();

                results.style.opacity = '0.5';

                try {

                    const response = await fetch(url.toString(), {
                        method: 'GET',
                        signal: controller.signal,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Pencarian gagal.');
                    }

                    const html = await response.text();

                    if (currentVersion !== requestVersion) {
                        return;
                    }

                    const parser = new DOMParser();

                    const doc = parser.parseFromString(
                        html,
                        'text/html'
                    );

                    const newResults = doc.getElementById('searchResults');

                    if (!newResults) {
                        throw new Error('Hasil pencarian tidak tersedia.');
                    }

                    results.innerHTML = newResults.innerHTML;

                    window.history.replaceState(
                        {},
                        '',
                        url.toString()
                    );

                } catch (error) {

                    if (error.name !== 'AbortError') {
                        console.error(error);
                    }

                } finally {

                    if (currentVersion === requestVersion) {
                        results.style.opacity = '1';
                    }

                }

            }

            // Pencarian otomatis saat mengetik.
            input.addEventListener('input', function () {

                clearTimeout(timer);

                requestVersion++;

                if (controller) {
                    controller.abort();
                }

                timer = setTimeout(function () {
                    searchOrders();
                }, 300);

            });

            // Filter toko otomatis.
            store.addEventListener('change', function () {

                clearTimeout(timer);

                searchOrders();

            });

            // Filter status otomatis.
            status.addEventListener('change', function () {

                clearTimeout(timer);

                searchOrders();

            });

            // Mencegah refresh saat menekan Enter.
            form.addEventListener('submit', function (event) {

                event.preventDefault();

                clearTimeout(timer);

                searchOrders();

            });

            // Reset pencarian dan filter.
            reset.addEventListener('click', function () {

                clearTimeout(timer);

                input.value = '';
                store.value = '';
                status.value = '';

                searchOrders();

                input.focus();

            });

        });
    </script>

</body>
</html>