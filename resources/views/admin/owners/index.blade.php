<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf7f8">

    <title>Kelola Akun Pemilik Toko | DessertBloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: #fff;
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

        .logout-button i {
            width: 20px;
            text-align: center;
        }

        .logout-button:hover {
            background: #bd416f;
            color: white;
        }

        /* MAIN */

        .main {
            margin-left: 255px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        /* HEADER */

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 27px;
        }

        .header h1 {
            font-size: 25px;
            font-weight: 700;
            color: #49323b;
            letter-spacing: -0.5px;
        }

        .header p {
            font-size: 12px;
            color: #927b85;
            margin-top: 6px;
        }

        .admin-badge {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid #f0e3e8;
            padding: 8px 14px;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #fce6ee;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .admin-name {
            font-size: 12px;
            font-weight: 600;
            color: #49323b;
        }

        .admin-role {
            font-size: 10px;
            color: #927b85;
            margin-top: 2px;
        }

        /* WELCOME */

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(115deg, #df6793, #bd416f);
            color: white;
            padding: 25px 29px;
            border-radius: 15px;
            margin-bottom: 23px;
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: rgba(255,255,255,.09);
            right: -35px;
            top: -75px;
        }

        .welcome h2 {
            position: relative;
            z-index: 1;
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .welcome p {
            position: relative;
            z-index: 1;
            font-size: 11px;
            line-height: 1.8;
            color: #fff5f8;
            max-width: 650px;
        }

        /* ALERT */

        .alert {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 17px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success {
            background: #eaf7ee;
            color: #26834a;
            border: 1px solid #c8e8d1;
        }

        .alert-error {
            background: #fff0f0;
            color: #c43b3b;
            border: 1px solid #f3cccc;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border: 1px solid #f0e3e8;
            border-radius: 13px;
            padding: 19px 21px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.2s;
        }

        .stat-card:hover {
            border-color: #e8bfd0;
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .stat-icon.active {
            background: #eaf7ee;
            color: #26834a;
        }

        .stat-icon.inactive {
            background: #fff0f0;
            color: #c43b3b;
        }

        .stat-info p {
            font-size: 11px;
            color: #927b85;
            margin-bottom: 3px;
        }

        .stat-info h3 {
            font-size: 23px;
            font-weight: 700;
            color: #49323b;
        }

        /* MAIN DATA PANEL */

        .data-panel {
            background: white;
            border: 1px solid #f0e3e8;
            border-radius: 15px;
            overflow: hidden;
        }

        .panel-header {
            padding: 23px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            border-bottom: 1px solid #f3e9ed;
        }

        .panel-title h2 {
            font-size: 16px;
            font-weight: 600;
            color: #49323b;
            margin-bottom: 5px;
        }

        .panel-title p {
            font-size: 11px;
            color: #927b85;
        }

        /* SEARCH */

        .search-form {
            width: 310px;
            max-width: 100%;
        }

        .search-box {
            position: relative;
            width: 100%;
        }

        .search-box > i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #bd416f;
            font-size: 13px;
        }

        .search-box input {
            width: 100%;
            padding: 11px 39px;
            border: 1px solid #eadde2;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
            font-size: 11px;
            color: #49323b;
            background: #fff;
            transition: 0.2s;
        }

        .search-box input:focus {
            border-color: #df6793;
            box-shadow: 0 0 0 3px rgba(223,103,147,.10);
        }

        .search-box input::placeholder {
            color: #ad9ba2;
        }

        .clear-search {
            position: absolute;
            right: 11px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #a88c98;
            cursor: pointer;
            display: none;
            font-size: 13px;
            padding: 5px;
        }

        .clear-search:hover {
            color: #bd416f;
        }

        /* TABLE SECTION */

        .table-section {
            padding: 23px 25px 25px;
        }

        .table-section + .table-section {
            border-top: 1px solid #f0e3e8;
        }

        .section-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 17px;
            flex-wrap: wrap;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-heading h3 {
            font-size: 13px;
            font-weight: 600;
            color: #49323b;
        }

        .section-heading p {
            font-size: 10px;
            color: #927b85;
            margin-top: 3px;
        }

        .section-symbol {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .section-symbol.active {
            background: #eaf7ee;
            color: #26834a;
        }

        .section-symbol.inactive {
            background: #fff0f0;
            color: #c43b3b;
        }

        .total-info {
            font-size: 11px;
            color: #927b85;
        }

        .total-info strong {
            color: #bd416f;
            font-weight: 600;
        }

        /* TABLE */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        th {
            background: #fff7f9;
            color: #98717f;
            text-align: left;
            padding: 13px 14px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.2px;
            border-top: 1px solid #f5e9ee;
            border-bottom: 1px solid #f0e3e8;
        }

        td {
            padding: 15px 14px;
            border-bottom: 1px solid #f4edf0;
            font-size: 11px;
            color: #69545d;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover td {
            background: #fffafb;
        }

        .number-cell {
            color: #a18b94;
            width: 45px;
        }

        .owner-name {
            font-weight: 600;
            color: #49323b;
        }

        .email-cell {
            color: #806d75;
        }

        /* STATUS */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .active-status {
            background: #eaf7ee;
            color: #26834a;
        }

        .inactive-status {
            background: #fff0f0;
            color: #c43b3b;
        }

        /* DETAIL BUTTON */

        .btn-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 12px;
            border: 1px solid #f1d5e0;
            border-radius: 8px;
            text-decoration: none;
            color: #bd416f;
            background: #fff7f9;
            font-size: 10px;
            font-weight: 600;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-detail:hover {
            background: #bd416f;
            border-color: #bd416f;
            color: white;
        }

        /* EMPTY */

        .empty {
            text-align: center;
            padding: 32px 15px;
            color: #927b85;
        }

        .empty i {
            display: block;
            font-size: 25px;
            color: #d889a6;
            margin-bottom: 10px;
        }

        .empty h4 {
            font-size: 13px;
            color: #49323b;
            margin-bottom: 5px;
        }

        .empty p {
            font-size: 10px;
            line-height: 1.7;
        }

        /* PAGINATION */

        .pagination {
            margin-top: 17px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        .pagination nav div:first-child {
            display: none;
        }

        .pagination nav span,
        .pagination nav a {
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 28px;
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
                margin-bottom: 22px;
            }

            .main {
                margin-left: 0;
                padding: 22px 17px;
            }

            .logout-form {
                margin-top: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .admin-badge {
                width: 100%;
            }

            .welcome {
                padding: 22px;
            }

            .stats-grid {
                gap: 12px;
            }

            .panel-header {
                padding: 19px;
            }

            .table-section {
                padding: 20px 18px;
            }

            .search-form {
                width: 100%;
            }
        }

        @media (max-width: 500px) {
            .header h1 {
                font-size: 21px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .welcome h2 {
                font-size: 17px;
            }

            .welcome p {
                font-size: 10px;
            }

            .section-top {
                align-items: flex-start;
                flex-direction: column;
            }

            .panel-title h2 {
                font-size: 15px;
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

            <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.registrations.index') }}">
                <i class="fa-solid fa-file-circle-check"></i>
                <span>Pendaftaran Toko</span>
            </a>

            <a href="{{ route('admin.owners.index') }}" class="active">
                <i class="fa-solid fa-users"></i>
                <span>Akun Pemilik Toko</span>
            </a>

            <a href="{{ route('admin.stores.index') }}">
                <i class="fa-solid fa-store"></i>
                <span>Data Toko</span>
            </a>

            <a href="{{ route('admin.profile.index') }}">
                <i class="fa-solid fa-user-circle"></i>
                <span>Profil Admin</span>
            </a>

        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf

            <button type="submit" class="logout-button">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </button>
        </form>

    </aside>

    {{-- MAIN CONTENT --}}

    <main class="main">

        <header class="header">

            <div>
                <h1>Kelola Akun Pemilik Toko</h1>
                <p>Kelola dan pantau akun pemilik toko yang terdaftar di DessertBloom.</p>
            </div>

            <div class="admin-badge">

                <div class="admin-avatar">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <div class="admin-name">{{ auth()->user()->name }}</div>
                    <div class="admin-role">Administrator</div>
                </div>

            </div>

        </header>

        {{-- NOTIFIKASI --}}

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- WELCOME --}}

        <section class="welcome">
            <h2>Manajemen Akun Pemilik Toko</h2>
            <p>
                Pantau akun pemilik toko aktif dan nonaktif melalui satu halaman.
                Informasi disusun terpisah agar pengelolaan akun lebih mudah dan teratur.
            </p>
        </section>

        {{-- STATISTIK --}}

        <section class="stats-grid">

            <div class="stat-card">
                <div class="stat-icon active">
                    <i class="fa-solid fa-user-check"></i>
                </div>

                <div class="stat-info">
                    <p>Total Akun Aktif</p>
                    <h3>{{ $totalActive }}</h3>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon inactive">
                    <i class="fa-solid fa-user-slash"></i>
                </div>

                <div class="stat-info">
                    <p>Total Akun Nonaktif</p>
                    <h3>{{ $totalInactive }}</h3>
                </div>
            </div>

        </section>

        {{-- PANEL DATA PEMILIK --}}

        <section class="data-panel">

            <div class="panel-header">

                <div class="panel-title">
                    <h2>Daftar Akun Pemilik Toko</h2>
                    <p>Cari akun berdasarkan nama pemilik atau alamat email.</p>
                </div>

                <form action="{{ route('admin.owners.index') }}"
                      method="GET"
                      class="search-form"
                      id="searchForm">

                    <div class="search-box">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="search"
                            id="searchInput"
                            placeholder="Cari nama pemilik atau email..."
                            value="{{ $search }}"
                            autocomplete="off"
                        >

                        <button
                            type="button"
                            class="clear-search"
                            id="clearSearch"
                            title="Hapus pencarian"
                            style="{{ $search !== '' ? 'display:block;' : '' }}"
                        >
                            <i class="fa-solid fa-xmark"></i>
                        </button>

                    </div>

                </form>

            </div>

            {{-- TABEL AKUN AKTIF --}}

            <div class="table-section">

                <div class="section-top">

                    <div class="section-heading">

                        <div class="section-symbol active">
                            <i class="fa-solid fa-user-check"></i>
                        </div>

                        <div>
                            <h3>Akun Pemilik Toko Aktif</h3>
                            <p>Akun yang masih aktif dan dapat login ke sistem.</p>
                        </div>

                    </div>

                    <div class="total-info">
                        Total akun: <strong>{{ $totalActive }}</strong>
                    </div>

                </div>

                @if($activeOwners->count() > 0)

                    <div class="table-wrapper">

                        <table>

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Pemilik</th>
                                    <th>Email</th>
                                    <th>Status Akun</th>
                                    <th>Tanggal Bergabung</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($activeOwners as $owner)

                                    <tr>

                                        <td class="number-cell">
                                            {{ $activeOwners->firstItem() + $loop->index }}
                                        </td>

                                        <td class="owner-name">
                                            {{ $owner->name }}
                                        </td>

                                        <td class="email-cell">
                                            {{ $owner->email }}
                                        </td>

                                        <td>
                                            <span class="status active-status">
                                                <i class="fa-solid fa-circle-check"></i>
                                                Aktif
                                            </span>
                                        </td>

                                        <td>
                                            {{ $owner->created_at ? $owner->created_at->format('d-m-Y') : '-' }}
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.owners.show', $owner->id) }}"
                                               class="btn-detail">
                                                <i class="fa-solid fa-eye"></i>
                                                Detail
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="pagination">
                        {{ $activeOwners->links() }}
                    </div>

                @else

                    <div class="empty">
                        <i class="fa-solid fa-user-check"></i>
                        <h4>Tidak Ada Akun Aktif</h4>
                        <p>
                            @if($search !== '')
                                Tidak ditemukan akun aktif dengan kata kunci tersebut.
                            @else
                                Saat ini belum ada akun pemilik toko yang aktif.
                            @endif
                        </p>
                    </div>

                @endif

            </div>

            {{-- TABEL AKUN NONAKTIF --}}

            <div class="table-section">

                <div class="section-top">

                    <div class="section-heading">

                        <div class="section-symbol inactive">
                            <i class="fa-solid fa-user-slash"></i>
                        </div>

                        <div>
                            <h3>Akun Pemilik Toko Nonaktif</h3>
                            <p>Akun yang dinonaktifkan atau tokonya diarsipkan.</p>
                        </div>

                    </div>

                    <div class="total-info">
                        Total akun: <strong>{{ $totalInactive }}</strong>
                    </div>

                </div>

                @if($inactiveOwners->count() > 0)

                    <div class="table-wrapper">

                        <table>

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Pemilik</th>
                                    <th>Email</th>
                                    <th>Status Akun</th>
                                    <th>Tanggal Bergabung</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($inactiveOwners as $owner)

                                    <tr>

                                        <td class="number-cell">
                                            {{ $inactiveOwners->firstItem() + $loop->index }}
                                        </td>

                                        <td class="owner-name">
                                            {{ $owner->name }}
                                        </td>

                                        <td class="email-cell">
                                            {{ $owner->email }}
                                        </td>

                                        <td>
                                            <span class="status inactive-status">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                Nonaktif
                                            </span>
                                        </td>

                                        <td>
                                            {{ $owner->created_at ? $owner->created_at->format('d-m-Y') : '-' }}
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.owners.show', $owner->id) }}"
                                               class="btn-detail">
                                                <i class="fa-solid fa-eye"></i>
                                                Detail
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    <div class="pagination">
                        {{ $inactiveOwners->links() }}
                    </div>

                @else

                    <div class="empty">
                        <i class="fa-solid fa-user-slash"></i>
                        <h4>Tidak Ada Akun Nonaktif</h4>
                        <p>
                            @if($search !== '')
                                Tidak ditemukan akun nonaktif dengan kata kunci tersebut.
                            @else
                                Saat ini belum ada akun pemilik toko yang dinonaktifkan.
                            @endif
                        </p>
                    </div>

                @endif

            </div>

        </section>

    </main>

    {{-- JAVASCRIPT PENCARIAN OTOMATIS --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');
            const clearSearch = document.getElementById('clearSearch');

            let searchTimer;

            searchInput.addEventListener('input', function () {

                clearTimeout(searchTimer);

                clearSearch.style.display =
                    this.value.trim() !== '' ? 'block' : 'none';

                searchTimer = setTimeout(function () {
                    searchForm.submit();
                }, 500);

            });

            clearSearch.addEventListener('click', function () {

                clearTimeout(searchTimer);
                searchInput.value = '';
                searchForm.submit();

            });

        });
    </script>

</body>
</html>