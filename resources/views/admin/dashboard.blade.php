<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin | DessertBloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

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

        /* MAIN DASHBOARD */

        .main {
            margin-left: 255px;
            padding: 30px 35px;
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

        /* ADMIN PROFILE */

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
        }

        .admin-name {
            font-size: 14px;
            font-weight: 600;
        }

        .admin-role {
            font-size: 11px;
            color: #927b85;
        }

        /* NOTIFICATIONS */

        .notification-wrapper {
            position: relative;
        }

        .notification-button {
            position: relative;
            width: 48px;
            height: 48px;
            border: 1px solid #f0e3e8;
            border-radius: 14px;
            background: white;
            color: #bd416f;
            font-size: 19px;
            cursor: pointer;
        }

        .notification-count {
            position: absolute;
            top: -6px;
            right: -6px;
            min-width: 21px;
            height: 21px;
            padding: 0 5px;
            border-radius: 20px;
            background: #bd416f;
            color: white;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            top: 60px;
            right: 0;
            width: 320px;
            max-height: 400px;
            overflow-y: auto;
            background: white;
            border: 1px solid #f0e3e8;
            border-radius: 16px;
            box-shadow: 0 10px 35px rgba(73, 50, 59, 0.12);
            z-index: 1000;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-heading {
            padding: 18px;
            border-bottom: 1px solid #f0e3e8;
            font-size: 15px;
            font-weight: 600;
        }

        .notification-item {
            display: block;
            padding: 15px 18px;
            text-decoration: none;
            color: #49323b;
            border-bottom: 1px solid #f8edf1;
        }

        .notification-item:hover {
            background: #fff5f8;
        }

        .notification-item strong {
            display: block;
            font-size: 14px;
        }

        .notification-item small {
            color: #927b85;
            font-size: 12px;
        }

        .notification-empty {
            padding: 25px 18px;
            text-align: center;
            color: #927b85;
            font-size: 13px;
        }

        /* WELCOME BANNER */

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

        /* SECTION TITLE */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 19px;
            font-weight: 600;
            color: #49323b;
        }

        /* STATISTIC CARDS */

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 26px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            background: white;
            border: 1px solid #f0e5eb;
            padding: 23px;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.045);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(73, 50, 59, 0.09);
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

        .icon-pending {
            background: #fff1dc;
            color: #d58a24;
        }

        .icon-owner {
            background: #eee7ff;
            color: #8055bf;
        }

        .stat-tag {
            font-size: 10px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 20px;
        }

        .tag-store {
            background: #fff0f5;
            color: #bd416f;
        }

        .tag-pending {
            background: #fff5e6;
            color: #b47a21;
        }

        .tag-owner {
            background: #f1eaff;
            color: #8055bf;
        }

        .stat-title {
            font-size: 14px;
            font-weight: 500;
            color: #806b75;
        }

        .stat-number {
            font-size: 38px;
            line-height: 1.4;
            font-weight: 700;
            letter-spacing: -1.5px;
            color: #49323b;
        }

        .stat-description {
            font-size: 11px;
            color: #927b85;
            margin-top: 5px;
            line-height: 1.7;
        }

        /* CHART LAYOUT */

        .analytics-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(0, 1fr);
            gap: 22px;
            align-items: stretch;
        }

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

        .chart-container {
            position: relative;
            height: 290px;
            width: 100%;
        }

        .donut-container {
            position: relative;
            height: 220px;
            width: 100%;
            margin: 10px 0 20px;
        }

        .donut-center {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            pointer-events: none;
        }

        .donut-center strong {
            display: block;
            font-size: 32px;
            line-height: 1.2;
            color: #49323b;
        }

        .donut-center span {
            font-size: 11px;
            color: #927b85;
        }

        /* CHART LEGEND */

        .chart-legend {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            color: #69545d;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dot-store {
            background: #df6793;
        }

        .dot-pending {
            background: #e6a23c;
        }

        .dot-owner {
            background: #9b78d5;
        }

        .summary-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px;
            border-radius: 12px;
            background: #faf7f9;
        }

        .summary-row strong {
            font-size: 14px;
            color: #49323b;
        }

        .chart-note {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #f0e5eb;
            font-size: 11px;
            color: #927b85;
            line-height: 1.7;
        }

        .chart-error {
            display: none;
            padding: 20px;
            text-align: center;
            color: #927b85;
            font-size: 13px;
        }

        /* AKSES CEPAT */

        .quick-access {
            margin-top: 25px;
            background: white;
            border: 1px solid #f0e5eb;
            padding: 24px;
            border-radius: 22px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.045);
        }

        .quick-access h2 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .quick-access p {
            font-size: 12px;
            color: #927b85;
            line-height: 1.7;
        }

        .quick-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .quick-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-top: 15px;
            padding: 11px 19px;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }

        .quick-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(189, 65, 111, 0.25);
        }

        .quick-button.secondary {
            background: #fff0f5;
            color: #bd416f;
            border: 1px solid #f3c8d8;
        }

        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .analytics-grid {
                grid-template-columns: 1fr;
            }

            .donut-container {
                height: 240px;
            }
        }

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

            .cards {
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

            .cards {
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

            .notification-dropdown {
                right: auto;
                left: 0;
                width: 270px;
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

            {{-- MENU PESANAN --}}

            <a href="{{ route('admin.pesanan.index') }}"
               class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">

                <i class="fa-solid fa-receipt"></i>
                <span>Pesanan</span>

            </a>
            <a href="{{ route('admin.ranking.index') }}"
   class="{{ request()->routeIs('admin.ranking.*') ? 'active' : '' }}">
    <i class="fas fa-trophy"></i>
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
                <h1>Dashboard Admin</h1>
                <p>Ringkasan pengelolaan sistem DessertBloom.</p>
            </div>

            <div class="header-right">

                <div class="notification-wrapper">

                    <button type="button"
                            class="notification-button"
                            onclick="toggleNotifications()"
                            aria-label="Notifikasi pendaftaran toko"
                            aria-expanded="false"
                            id="notificationButton">

                        <i class="fa-solid fa-bell"></i>

                        @if($pendingRegistrations > 0)

                            <span class="notification-count">
                                {{ $pendingRegistrations }}
                            </span>

                        @endif

                    </button>

                    <div class="notification-dropdown"
                         id="notificationDropdown">

                        <div class="notification-heading">
                            <i class="fa-solid fa-bell"></i>
                            Notifikasi Pendaftaran
                        </div>

                        @forelse($notifications as $notification)

                            <a href="{{ route('admin.registrations.show', $notification->id) }}"
                               class="notification-item">

                                <strong>
                                    {{ $notification->store_name }}
                                </strong>

                                <small>
                                    Menunggu persetujuan Admin
                                </small>

                            </a>

                        @empty

                            <div class="notification-empty">

                                <i class="fa-solid fa-circle-check"></i>

                                <p>
                                    Tidak ada pendaftaran yang menunggu.
                                </p>

                            </div>

                        @endforelse

                    </div>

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

            </div>

        </header>

        {{-- WELCOME BANNER --}}

        <section class="welcome">

            <div class="welcome-content">

                <div class="welcome-label">
                    <i class="fa-solid fa-chart-line"></i>
                    Admin Overview
                </div>

                <h2>Selamat Datang, Admin!</h2>

                <p>
                    Pantau perkembangan toko, pendaftaran,
                    akun pemilik toko, dan pesanan pelanggan
                    dalam satu dashboard DessertBloom.
                </p>

            </div>

            <div class="welcome-art">
                <i class="fa-solid fa-cake-candles"></i>
            </div>

        </section>

        {{-- STATISTIK DASHBOARD --}}

        <div class="section-heading">

            <h2 class="section-title">
                Statistik Dashboard
            </h2>

        </div>

        <section class="cards">

            {{-- TOTAL TOKO --}}

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon icon-store">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    <span class="stat-tag tag-store">
                        Toko
                    </span>

                </div>

                <h3 class="stat-title">
                    Total Toko
                </h3>

                <div class="stat-number">
                    {{ $totalStores }}
                </div>

                <p class="stat-description">
                    Jumlah toko yang terdaftar dalam sistem.
                </p>

            </div>

            {{-- PENDAFTARAN MENUNGGU --}}

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon icon-pending">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>

                    <span class="stat-tag tag-pending">
                        Pending
                    </span>

                </div>

                <h3 class="stat-title">
                    Pendaftaran Menunggu
                </h3>

                <div class="stat-number">
                    {{ $pendingRegistrations }}
                </div>

                <p class="stat-description">
                    Pendaftaran yang membutuhkan persetujuan Admin.
                </p>

            </div>

            {{-- TOTAL PEMILIK --}}

            <div class="stat-card">

                <div class="stat-top">

                    <div class="stat-icon icon-owner">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <span class="stat-tag tag-owner">
                        Pemilik
                    </span>

                </div>

                <h3 class="stat-title">
                    Total Pemilik Toko
                </h3>

                <div class="stat-number">
                    {{ $totalOwners }}
                </div>

                <p class="stat-description">
                    Jumlah akun pemilik toko dalam sistem.
                </p>

            </div>

        </section>

        {{-- GRAFIK DASHBOARD --}}

        <section class="analytics-grid">

            {{-- LINE CHART --}}

            <div class="chart-box">

                <div class="chart-header">

                    <div>

                        <h2>Statistik Sistem</h2>

                        <p>
                            Perbandingan jumlah data DessertBloom.
                        </p>

                    </div>

                    <div class="chart-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                </div>

                <div class="chart-container">

                    <canvas id="statisticsChart"
                            role="img"
                            aria-label="Perbandingan jumlah toko, pendaftaran menunggu, dan pemilik toko">
                    </canvas>

                </div>

                <div class="chart-error" id="chartError">
                    Grafik tidak dapat dimuat. Periksa koneksi internet.
                </div>

                <div class="chart-legend">

                    <div class="legend-item">
                        <span class="legend-dot dot-store"></span>
                        Total Toko
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot dot-pending"></span>
                        Pending
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot dot-owner"></span>
                        Pemilik
                    </div>

                </div>

                <div class="chart-note">

                    <i class="fa-solid fa-circle-info"></i>

                    Grafik berdasarkan jumlah data saat ini,
                    bukan riwayat bulanan.

                </div>

            </div>

            {{-- DONUT CHART --}}

            <div class="chart-box">

                <div class="chart-header">

                    <div>

                        <h2>Komposisi Data</h2>

                        <p>
                            Distribusi jumlah data sistem.
                        </p>

                    </div>

                    <div class="chart-icon">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>

                </div>

                <div class="donut-container">

                    <canvas id="distributionChart"
                            role="img"
                            aria-label="Komposisi jumlah data sistem">
                    </canvas>

                    <div class="donut-center">

                        <strong>
                            {{ $totalStores + $pendingRegistrations + $totalOwners }}
                        </strong>

                        <span>Total Data</span>

                    </div>

                </div>

                <div class="summary-list">

                    <div class="summary-row">

                        <div class="legend-item">
                            <span class="legend-dot dot-store"></span>
                            Total Toko
                        </div>

                        <strong>{{ $totalStores }}</strong>

                    </div>

                    <div class="summary-row">

                        <div class="legend-item">
                            <span class="legend-dot dot-pending"></span>
                            Pending
                        </div>

                        <strong>{{ $pendingRegistrations }}</strong>

                    </div>

                    <div class="summary-row">

                        <div class="legend-item">
                            <span class="legend-dot dot-owner"></span>
                            Pemilik Toko
                        </div>

                        <strong>{{ $totalOwners }}</strong>

                    </div>

                </div>

            </div>

        </section>

        {{-- AKSES CEPAT --}}

        <section class="quick-access">

            <h2>Akses Cepat Admin</h2>

            <p>
                Kelola pendaftaran toko, data toko, akun pemilik toko,
                dan pantau pesanan pelanggan melalui menu berikut.
            </p>

            <div class="quick-buttons">

                <a href="{{ route('admin.manajemen-toko.index') }}"
                   class="quick-button">

                    <i class="fa-solid fa-store"></i>

                    Buka Manajemen Toko

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

                <a href="{{ route('admin.pesanan.index') }}"
                   class="quick-button secondary">

                    <i class="fa-solid fa-receipt"></i>

                    Buka Pesanan

                    <i class="fa-solid fa-arrow-right"></i>

                </a>

            </div>

        </section>

    </main>

    <script>

        // NOTIFIKASI

        function toggleNotifications() {

            const dropdown = document.getElementById(
                'notificationDropdown'
            );

            const button = document.getElementById(
                'notificationButton'
            );

            const isOpen = dropdown.classList.toggle('show');

            button.setAttribute('aria-expanded', isOpen);

        }

        document.addEventListener('click', function(event) {

            const wrapper = document.querySelector(
                '.notification-wrapper'
            );

            const dropdown = document.getElementById(
                'notificationDropdown'
            );

            const button = document.getElementById(
                'notificationButton'
            );

            if (!wrapper.contains(event.target)) {

                dropdown.classList.remove('show');

                button.setAttribute('aria-expanded', 'false');

            }

        });

        // DATA DATABASE

        const totalStores = @json((int) $totalStores);

        const pendingRegistrations = @json((int) $pendingRegistrations);

        const totalOwners = @json((int) $totalOwners);

        // GRAFIK DASHBOARD

        if (typeof Chart !== 'undefined') {

            Chart.defaults.font.family = 'Poppins';

            Chart.defaults.color = '#927b85';

            const chartCanvas = document.getElementById(
                'statisticsChart'
            );

            const ctx = chartCanvas.getContext('2d');

            const gradient = ctx.createLinearGradient(
                0, 0, 0, 290
            );

            gradient.addColorStop(
                0, 'rgba(223, 103, 147, 0.35)'
            );

            gradient.addColorStop(
                1, 'rgba(223, 103, 147, 0.01)'
            );

            // LINE CHART

            new Chart(ctx, {

                type: 'line',

                data: {

                    labels: [
                        'Total Toko',
                        'Pending',
                        'Pemilik'
                    ],

                    datasets: [

                        {

                            label: 'Jumlah Data',

                            data: [
                                totalStores,
                                pendingRegistrations,
                                totalOwners
                            ],

                            borderColor: '#df6793',

                            backgroundColor: gradient,

                            borderWidth: 3,

                            fill: true,

                            tension: 0.4,

                            pointRadius: 6,

                            pointHoverRadius: 9,

                            pointBackgroundColor: '#ffffff',

                            pointBorderColor: '#bd416f',

                            pointBorderWidth: 3

                        }

                    ]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    animation: {
                        duration: 1200
                    },

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {

                            backgroundColor: '#49323b',

                            padding: 14,

                            cornerRadius: 12,

                            displayColors: false,

                            callbacks: {

                                label: function(context) {

                                    return 'Jumlah: ' +
                                        context.parsed.y;

                                }

                            }

                        }

                    },

                    scales: {

                        x: {

                            grid: {
                                display: false
                            },

                            border: {
                                display: false
                            },

                            ticks: {

                                color: '#69545d',

                                font: {
                                    size: 11,
                                    weight: '500'
                                }

                            }

                        },

                        y: {

                            beginAtZero: true,

                            suggestedMax: 5,

                            border: {
                                display: false
                            },

                            grid: {

                                color: '#f1e9ee',

                                drawTicks: false

                            },

                            ticks: {

                                precision: 0,

                                padding: 10,

                                font: {
                                    size: 11
                                }

                            }

                        }

                    }

                }

            });

            // DONUT CHART

            const donutCanvas = document.getElementById(
                'distributionChart'
            );

            new Chart(donutCanvas, {

                type: 'doughnut',

                data: {

                    labels: [
                        'Total Toko',
                        'Pendaftaran Menunggu',
                        'Pemilik Toko'
                    ],

                    datasets: [

                        {

                            data: [
                                totalStores,
                                pendingRegistrations,
                                totalOwners
                            ],

                            backgroundColor: [
                                '#df6793',
                                '#e6a23c',
                                '#9b78d5'
                            ],

                            borderColor: '#ffffff',

                            borderWidth: 4,

                            borderRadius: 6,

                            hoverOffset: 7

                        }

                    ]

                },

                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    cutout: '75%',

                    animation: {
                        duration: 1200
                    },

                    plugins: {

                        legend: {
                            display: false
                        },

                        tooltip: {

                            backgroundColor: '#49323b',

                            padding: 12,

                            cornerRadius: 10

                        }

                    }

                }

            });

        } else {

            document.getElementById(
                'statisticsChart'
            ).style.display = 'none';

            document.getElementById(
                'distributionChart'
            ).style.display = 'none';

            document.getElementById(
                'chartError'
            ).style.display = 'block';

        }

    </script>

</body>
</html>
