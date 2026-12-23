<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ranking | DessertBloom</title>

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
            background: #f8f7fb;
            color: #49323b;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: #ffffff;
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

        .menu a:hover {
            background: #fff0f5;
            color: #bd416f;
        }

        .menu a.active {
            background: #fce6ee;
            color: #bd416f;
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

        /* MAIN */

        .main {
            margin-left: 255px;
            padding: 30px 35px;
            min-height: 100vh;
        }

        /* HEADER */

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 29px;
            font-weight: 700;
            letter-spacing: -1px;
            color: #49323b;
        }

        .header p {
            font-size: 13px;
            color: #927b85;
            margin-top: 5px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border: 1px solid #f0e3e8;
            padding: 10px 16px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(73, 50, 59, 0.04);
        }

        .admin-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #fce6ee;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .admin-name {
            font-size: 14px;
            font-weight: 600;
        }

        .admin-role {
            font-size: 11px;
            color: #927b85;
        }

        /* BANNER */

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                115deg,
                #b93669 0%,
                #d95888 55%,
                #ed91ae 100%
            );
            color: white;
            padding: 32px;
            border-radius: 24px;
            margin-bottom: 28px;
            box-shadow: 0 10px 25px rgba(189, 65, 111, 0.18);
        }

        .welcome::before {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 35px solid rgba(255, 255, 255, 0.10);
            border-radius: 50%;
            right: -35px;
            top: -100px;
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.09);
            border-radius: 50%;
            right: 110px;
            bottom: -90px;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            max-width: 75%;
        }

        .welcome-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.18);
            padding: 6px 13px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 500;
            margin-bottom: 13px;
        }

        .welcome h2 {
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .welcome p {
            font-size: 13px;
            line-height: 1.8;
            color: #fff5f8;
        }

        .welcome-art {
            position: absolute;
            right: 55px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 75px;
            color: rgba(255, 255, 255, 0.28);
        }

        /* JENIS RANKING */

        .section-title {
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .ranking-cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 26px;
        }

        .ranking-card {
            display: block;
            position: relative;
            overflow: hidden;
            background: white;
            border: 1px solid #f0e5eb;
            padding: 23px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.045);
            text-decoration: none;
            color: #49323b;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .ranking-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(73, 50, 59, 0.09);
        }

        .ranking-card.selected {
            border: 1px solid #df6793;
            background: #fffafb;
            box-shadow: 0 5px 20px rgba(189, 65, 111, 0.12);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .icon-store {
            background: #fce6ee;
            color: #bd416f;
        }

        .icon-customer {
            background: #eee7ff;
            color: #8055bf;
        }

        .icon-product {
            background: #fff1dc;
            color: #d58a24;
        }

        .stat-tag {
            font-size: 10px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fff0f5;
            color: #bd416f;
        }

        .stat-title {
            font-size: 16px;
            font-weight: 600;
        }

        .stat-description {
            font-size: 11px;
            color: #927b85;
            margin-top: 5px;
            line-height: 1.7;
        }

        /* RANKING TERTINGGI DAN TERENDAH */

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 26px;
        }

        .summary-card {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.045);
        }

        .summary-high {
            background: linear-gradient(135deg, #fff8e8, #ffffff);
            border: 1px solid #f0dba6;
        }

        .summary-low {
            background: linear-gradient(135deg, #f4f1ff, #ffffff);
            border: 1px solid #ded5f5;
        }

        .summary-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .summary-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .summary-high .summary-icon {
            background: #ffedbd;
            color: #b47a21;
        }

        .summary-low .summary-icon {
            background: #e9e1ff;
            color: #8055bf;
        }

        .summary-header h3 {
            font-size: 16px;
            font-weight: 600;
        }

        .summary-high h3 {
            color: #a56b17;
        }

        .summary-low h3 {
            color: #7050a8;
        }

        .summary-name {
            font-size: 21px;
            font-weight: 700;
            color: #49323b;
            overflow-wrap: anywhere;
            margin-bottom: 5px;
        }

        .summary-value {
            font-size: 14px;
            font-weight: 600;
            color: #bd416f;
            margin-top: 8px;
        }

        .summary-detail {
            font-size: 12px;
            color: #927b85;
            line-height: 1.8;
        }

        /* CONTENT */

        .chart-box {
            min-width: 0;
            background: white;
            border: 1px solid #f0e5eb;
            padding: 24px;
            border-radius: 22px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.045);
        }

        .chart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .chart-header h2 {
            font-size: 17px;
            font-weight: 600;
            color: #49323b;
        }

        .chart-header p {
            font-size: 11px;
            color: #927b85;
            margin-top: 5px;
            line-height: 1.7;
        }

        .chart-icon {
            flex-shrink: 0;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #fff0f5;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        /* LIVE SEARCH */

        .search-form {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-input-wrap {
            position: relative;
            flex: 1;
            min-width: 0;
        }

        .search-input-wrap > i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #bd416f;
            pointer-events: none;
        }

        .search-form input[type="text"] {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border: 1px solid #f0e3e8;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13px;
            background: #faf7f9;
            color: #49323b;
            outline: none;
            transition: 0.2s;
        }

        .search-form input:focus {
            border-color: #df6793;
            background: white;
            box-shadow: 0 0 0 3px rgba(223, 103, 147, 0.12);
        }

        .reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            background: #fff0f5;
            color: #bd416f;
            padding: 14px 16px;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
        }

        .reset-btn:hover {
            background: #bd416f;
            color: white;
        }

        /* TABLE */

        .table-wrap {
            overflow-x: auto;
            border: 1px solid #f0e3e8;
            border-radius: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: #fff0f5;
            color: #9d365e;
            padding: 16px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #f4e7ec;
            font-size: 13px;
            color: #69545d;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #fff9fb;
        }

        .rank {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 8px;
            border-radius: 12px;
            background: #f5edf0;
            color: #634653;
            font-weight: 600;
        }

        .gold {
            background: #fff1dc;
            color: #b47a21;
        }

        .silver {
            background: #e8ebef;
            color: #56616d;
        }

        .bronze {
            background: #f8dfcd;
            color: #97552d;
        }

        .money {
            color: #bd416f;
            font-weight: 600;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 35px 15px;
            color: #927b85;
        }

        .empty i {
            display: block;
            font-size: 32px;
            color: #df6793;
            margin-bottom: 12px;
        }

        .chart-note {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #f0e5eb;
            font-size: 11px;
            color: #927b85;
            line-height: 1.7;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px;
            }

            .brand-name {
                font-size: 18px;
            }

            .ranking-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 20px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .logout-form {
                margin-top: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .ranking-cards,
            .summary-cards {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 24px;
            }

            .welcome-content {
                max-width: 100%;
            }

            .welcome-art {
                display: none;
            }

            .chart-box {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR ADMIN --}}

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

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>

            </a>

            <a href="{{ route('admin.manajemen-toko.index') }}"
               class="{{ request()->routeIs('admin.manajemen-toko.*') ? 'active' : '' }}">

                <i class="fa-solid fa-store"></i>
                <span>Manajemen Toko</span>

            </a>

            <a href="{{ route('admin.pesanan.index') }}"
               class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">

                <i class="fa-solid fa-receipt"></i>
                <span>Pesanan</span>

            </a>

            <a href="{{ route('admin.ranking.index') }}"
               class="{{ request()->routeIs('admin.ranking.*') ? 'active' : '' }}">

                <i class="fa-solid fa-trophy"></i>
                <span>Ranking</span>

            </a>

            <a href="{{ route('admin.profile.index') }}"
               class="{{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">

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
                <span>Logout</span>

            </button>

        </form>

    </aside>

    <main class="main">

        {{-- HEADER --}}

        <header class="header">

            <div>
                <h1>Ranking</h1>
                <p>Peringkat toko, pelanggan, dan produk DessertBloom.</p>
            </div>

            <div class="header-right">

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

            </div>

        </header>

        {{-- BANNER RANKING --}}

        <section class="welcome">

            <div class="welcome-content">

                <div class="welcome-label">
                    <i class="fa-solid fa-chart-line"></i>
                    Ranking
                </div>

                <h2>Ranking DessertBloom</h2>

                <p>
                    Pantau peringkat toko, pelanggan, dan produk
                    berdasarkan transaksi yang telah selesai.
                </p>

            </div>

            <div class="welcome-art">
                <i class="fa-solid fa-trophy"></i>
            </div>

        </section>

        {{-- JENIS RANKING --}}

        <h2 class="section-title">Jenis Ranking</h2>

        <section class="ranking-cards">

            <a href="{{ route('admin.ranking.index', ['tab' => 'toko']) }}"
               class="ranking-card {{ $tab === 'toko' ? 'selected' : '' }}">

                <div class="stat-top">

                    <div class="stat-icon icon-store">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    @if($tab === 'toko')
                        <span class="stat-tag">Aktif</span>
                    @endif

                </div>

                <h3 class="stat-title">Ranking Toko</h3>

                <p class="stat-description">
                    Peringkat toko berdasarkan transaksi penjualan.
                </p>

            </a>

            <a href="{{ route('admin.ranking.index', ['tab' => 'pelanggan']) }}"
               class="ranking-card {{ $tab === 'pelanggan' ? 'selected' : '' }}">

                <div class="stat-top">

                    <div class="stat-icon icon-customer">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    @if($tab === 'pelanggan')
                        <span class="stat-tag">Aktif</span>
                    @endif

                </div>

                <h3 class="stat-title">Ranking Pelanggan</h3>

                <p class="stat-description">
                    Peringkat pelanggan berdasarkan jumlah pesanan.
                </p>

            </a>

            <a href="{{ route('admin.ranking.index', ['tab' => 'produk']) }}"
               class="ranking-card {{ $tab === 'produk' ? 'selected' : '' }}">

                <div class="stat-top">

                    <div class="stat-icon icon-product">
                        <i class="fa-solid fa-cake-candles"></i>
                    </div>

                    @if($tab === 'produk')
                        <span class="stat-tag">Aktif</span>
                    @endif

                </div>

                <h3 class="stat-title">Ranking Produk</h3>

                <p class="stat-description">
                    Peringkat produk berdasarkan jumlah terjual.
                </p>

            </a>

        </section>

        {{-- PERINGKAT TERTINGGI DAN TERENDAH --}}

        <section class="summary-cards" id="summaryCards">

            {{-- PERINGKAT TERTINGGI --}}

            <div class="summary-card summary-high">

                <div class="summary-header">

                    <div class="summary-icon">
                        <i class="fa-solid fa-trophy"></i>
                    </div>

                    <h3>Peringkat Tertinggi</h3>

                </div>

                @if($rankingTertinggi)

                    @if($tab === 'toko')

                        <div class="summary-name">
                            {{ $rankingTertinggi->store_name }}
                        </div>

                        <div class="summary-detail">
                            Jumlah pesanan:
                            {{ $rankingTertinggi->jumlah_pesanan }}
                        </div>

                        <div class="summary-value">
                            Rp {{ number_format($rankingTertinggi->total_penjualan, 0, ',', '.') }}
                        </div>

                    @elseif($tab === 'pelanggan')

                        <div class="summary-name">
                            {{ $rankingTertinggi->customer_name }}
                        </div>

                        <div class="summary-detail">
                            Nomor HP: {{ $rankingTertinggi->customer_phone }}
                        </div>

                        <div class="summary-value">
                            {{ $rankingTertinggi->jumlah_pesanan }} Pesanan
                        </div>

                        <div class="summary-detail">
                            Total belanja:
                            Rp {{ number_format($rankingTertinggi->total_belanja, 0, ',', '.') }}
                        </div>

                    @elseif($tab === 'produk')

                        <div class="summary-name">
                            {{ $rankingTertinggi->product_name }}
                        </div>

                        <div class="summary-detail">
                            Toko: {{ $rankingTertinggi->store_name }}
                        </div>

                        <div class="summary-value">
                            {{ $rankingTertinggi->jumlah_terjual }} Terjual
                        </div>

                        <div class="summary-detail">
                            Rp {{ number_format($rankingTertinggi->total_penjualan, 0, ',', '.') }}
                        </div>

                    @endif

                @else

                    <div class="summary-detail">
                        Belum ada data ranking.
                    </div>

                @endif

            </div>

            {{-- PERINGKAT TERENDAH --}}

            <div class="summary-card summary-low">

                <div class="summary-header">

                    <div class="summary-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                    <h3>Peringkat Terendah</h3>

                </div>

                @if($rankingTerendah)

                    @if($tab === 'toko')

                        <div class="summary-name">
                            {{ $rankingTerendah->store_name }}
                        </div>

                        <div class="summary-detail">
                            Jumlah pesanan:
                            {{ $rankingTerendah->jumlah_pesanan }}
                        </div>

                        <div class="summary-value">
                            Rp {{ number_format($rankingTerendah->total_penjualan, 0, ',', '.') }}
                        </div>

                    @elseif($tab === 'pelanggan')

                        <div class="summary-name">
                            {{ $rankingTerendah->customer_name }}
                        </div>

                        <div class="summary-detail">
                            Nomor HP: {{ $rankingTerendah->customer_phone }}
                        </div>

                        <div class="summary-value">
                            {{ $rankingTerendah->jumlah_pesanan }} Pesanan
                        </div>

                        <div class="summary-detail">
                            Total belanja:
                            Rp {{ number_format($rankingTerendah->total_belanja, 0, ',', '.') }}
                        </div>

                    @elseif($tab === 'produk')

                        <div class="summary-name">
                            {{ $rankingTerendah->product_name }}
                        </div>

                        <div class="summary-detail">
                            Toko: {{ $rankingTerendah->store_name }}
                        </div>

                        <div class="summary-value">
                            {{ $rankingTerendah->jumlah_terjual }} Terjual
                        </div>

                        <div class="summary-detail">
                            Rp {{ number_format($rankingTerendah->total_penjualan, 0, ',', '.') }}
                        </div>

                    @endif

                @else

                    <div class="summary-detail">
                        Belum ada data ranking.
                    </div>

                @endif

            </div>

        </section>

        {{-- DATA RANKING --}}

        <section class="chart-box">

            <div class="chart-header">

                <div>

                    <h2>Ranking {{ ucfirst($tab) }}</h2>

                    <p>
                        Data peringkat berdasarkan transaksi selesai.
                    </p>

                </div>

                <div class="chart-icon">
                    <i class="fa-solid fa-trophy"></i>
                </div>

            </div>

            {{-- LIVE SEARCH --}}

            <form action="{{ route('admin.ranking.index') }}"
                  method="GET"
                  class="search-form"
                  id="searchForm">

                <input type="hidden"
                       name="tab"
                       value="{{ $tab }}">

                <div class="search-input-wrap">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="text"
                           id="searchInput"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari {{ $tab }}..."
                           autocomplete="off">

                </div>

                <button type="button"
                        class="reset-btn"
                        id="resetSearch">

                    <i class="fa-solid fa-rotate-left"></i>
                    Reset

                </button>

            </form>

            {{-- HASIL RANKING --}}

            <div class="table-wrap" id="rankingTable">

                <table>

                    <thead>

                        <tr>

                            <th>Peringkat</th>

                            @if($tab === 'toko')

                                <th>Nama Toko</th>
                                <th>Jumlah Pesanan</th>
                                <th>Total Penjualan</th>

                            @elseif($tab === 'pelanggan')

                                <th>Nama Pelanggan</th>
                                <th>Nomor HP</th>
                                <th>Jumlah Pesanan</th>
                                <th>Total Belanja</th>

                            @elseif($tab === 'produk')

                                <th>Nama Produk</th>
                                <th>Nama Toko</th>
                                <th>Jumlah Terjual</th>
                                <th>Total Penjualan</th>

                            @endif

                        </tr>

                    </thead>

                    <tbody>

                        @php
                            $dataRanking = match ($tab) {
                                'toko' => $rankingToko,
                                'pelanggan' => $rankingPelanggan,
                                'produk' => $rankingProduk,
                                default => collect(),
                            };
                        @endphp

                        @forelse($dataRanking as $item)

                            <tr>

                                <td>

                                    <span class="rank {{ $item->peringkat == 1 ? 'gold' : ($item->peringkat == 2 ? 'silver' : ($item->peringkat == 3 ? 'bronze' : '')) }}">

                                        {{ $item->peringkat }}

                                    </span>

                                </td>

                                @if($tab === 'toko')

                                    <td>{{ $item->store_name }}</td>

                                    <td>{{ $item->jumlah_pesanan }}</td>

                                    <td class="money">
                                        Rp {{ number_format($item->total_penjualan, 0, ',', '.') }}
                                    </td>

                                @elseif($tab === 'pelanggan')

                                    <td>{{ $item->customer_name }}</td>

                                    <td>{{ $item->customer_phone }}</td>

                                    <td>{{ $item->jumlah_pesanan }}</td>

                                    <td class="money">
                                        Rp {{ number_format($item->total_belanja, 0, ',', '.') }}
                                    </td>

                                @elseif($tab === 'produk')

                                    <td>{{ $item->product_name }}</td>

                                    <td>{{ $item->store_name }}</td>

                                    <td>{{ $item->jumlah_terjual }}</td>

                                    <td class="money">
                                        Rp {{ number_format($item->total_penjualan, 0, ',', '.') }}
                                    </td>

                                @endif

                            </tr>

                        @empty

                            <tr>

                                <td colspan="{{ $tab === 'toko' ? 4 : 5 }}"
                                    class="empty">

                                    <i class="fa-solid fa-magnifying-glass"></i>

                                    {{ $search !== '' ? 'Data tidak ditemukan.' : 'Belum ada data ranking.' }}

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="chart-note">

                <i class="fa-solid fa-circle-info"></i>

                Ranking berdasarkan transaksi yang telah selesai
                dalam sistem DessertBloom.

            </div>

        </section>

    </main>

    {{-- JAVASCRIPT LIVE SEARCH --}}

    <script>
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');
        const resetButton = document.getElementById('resetSearch');
        const rankingTable = document.getElementById('rankingTable');
        const summaryCards = document.getElementById('summaryCards');

        let searchTimer = null;
        let currentRequest = null;

        async function cariRanking() {

            if (currentRequest) {
                currentRequest.abort();
            }

            const controller = new AbortController();

            currentRequest = controller;

            const url = new URL(searchForm.action);

            const formData = new FormData(searchForm);

            for (const [key, value] of formData.entries()) {
                url.searchParams.set(key, value);
            }

            try {

                const response = await fetch(url.toString(), {
                    method: 'GET',

                    headers: {
                        'Accept': 'text/html',
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil data ranking.');
                }

                const html = await response.text();

                if (controller.signal.aborted) {
                    return;
                }

                const parser = new DOMParser();

                const doc = parser.parseFromString(
                    html,
                    'text/html'
                );

                const newTable = doc.getElementById('rankingTable');

                const newSummary = doc.getElementById('summaryCards');

                if (!newTable || !newSummary) {
                    throw new Error('Data ranking tidak ditemukan.');
                }

                // Perbarui tabel ranking
                rankingTable.innerHTML = newTable.innerHTML;

                // Perbarui kartu peringkat tertinggi dan terendah
                summaryCards.innerHTML = newSummary.innerHTML;

                // Perbarui URL tanpa refresh halaman
                window.history.replaceState(
                    {},
                    '',
                    url.toString()
                );

            } catch (error) {

                if (error.name !== 'AbortError') {
                    console.error('Live Search Error:', error);
                }

            }
        }

        // PENCARIAN OTOMATIS SAAT MENGETIK

        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimer);

            if (currentRequest) {
                currentRequest.abort();
            }

            searchTimer = setTimeout(function () {

                cariRanking();

            }, 300);

        });

        // JIKA MENEKAN ENTER

        searchForm.addEventListener('submit', function (event) {

            event.preventDefault();

            clearTimeout(searchTimer);

            cariRanking();

        });

        // TOMBOL RESET

        resetButton.addEventListener('click', function () {

            clearTimeout(searchTimer);

            searchInput.value = '';

            cariRanking();

            searchInput.focus();

        });
    </script>

</body>
</html>