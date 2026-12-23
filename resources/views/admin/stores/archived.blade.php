<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fffaf5">
    <title>Arsip Toko | DessertBloom</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #fffaf5;
            color: #49323b;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #ffffff;
            padding: 28px 18px;
            border-right: 1px solid #f0e3e8;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
            margin-bottom: 38px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            box-shadow: 0 5px 12px rgba(189, 65, 111, .2);
        }

        .brand-text h2 {
            font-size: 17px;
            font-weight: 800;
            color: #49323b;
            letter-spacing: -.5px;
        }

        .brand-text span {
            font-size: 10px;
            color: #a17c89;
            font-weight: 500;
        }

        .menu-label {
            font-size: 10px;
            font-weight: 700;
            color: #b69ba5;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 13px;
            text-transform: uppercase;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            text-decoration: none;
            color: #765b64;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 11px;
            transition: .25s ease;
            font-size: 12px;
            font-weight: 600;
        }

        .menu a i {
            width: 20px;
            text-align: center;
            font-size: 16px;
            color: #d889a6;
        }

        .menu a:hover {
            background: #fff3f7;
            color: #bd416f;
        }

        .menu a.active {
            background: #fce6ee;
            color: #bd416f;
        }

        .menu a.active i {
            color: #bd416f;
        }

        .logout-form {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #f3e5ea;
        }

        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border: none;
            border-radius: 11px;
            background: #fff3f7;
            color: #bd416f;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .25s;
        }

        .logout-button i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .logout-button:hover {
            background: #bd416f;
            color: white;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 255px;
            padding: 32px 38px;
            min-height: 100vh;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 25px;
            font-weight: 700;
            color: #49323b;
        }

        .header p {
            color: #a17c89;
            font-size: 12px;
            margin-top: 5px;
        }

        .admin-badge {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid #f2e5ea;
            padding: 9px 16px 9px 10px;
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(180, 90, 120, .05);
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #fce6ee;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .admin-info strong {
            display: block;
            color: #49323b;
            font-size: 11px;
            font-weight: 700;
        }

        .admin-info span {
            display: block;
            color: #a17c89;
            font-size: 9px;
            margin-top: 2px;
        }

        /* ALERT */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 22px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #eaf8ef;
            color: #26834a;
            border: 1px solid #d2efdc;
        }

        /* WELCOME */
        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #bd416f, #df6793);
            padding: 27px 30px;
            border-radius: 18px;
            color: white;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 22px rgba(189, 65, 111, .13);
        }

        .welcome-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
        }

        .welcome h2 {
            font-size: 18px;
            font-weight: 700;
        }

        .welcome p {
            margin-top: 8px;
            font-size: 11px;
            line-height: 1.8;
            color: rgba(255, 255, 255, .9);
        }

        .welcome-icon {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            border-radius: 18px;
            background: rgba(255, 255, 255, .16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 29px;
            margin-left: 20px;
        }

        /* CONTENT */
        .content {
            background: white;
            padding: 25px;
            border-radius: 17px;
            border: 1px solid #f2e8ec;
            box-shadow: 0 5px 20px rgba(180, 90, 120, .045);
        }

        .top-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 23px;
        }

        .content-heading h3 {
            font-size: 15px;
            font-weight: 700;
            color: #49323b;
        }

        .content-heading p {
            color: #a17c89;
            margin-top: 5px;
            font-size: 11px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* SEARCH */
        .search-form {
            display: flex;
            align-items: center;
        }

        .search-box {
            position: relative;
            width: 280px;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #bd8da0;
            font-size: 13px;
        }

        .search-box input {
            width: 100%;
            height: 42px;
            padding: 0 15px 0 39px;
            border: 1px solid #f0dce5;
            border-radius: 10px;
            outline: none;
            background: #fffdfd;
            color: #49323b;
            font-size: 11px;
            transition: .2s;
        }

        .search-box input:focus {
            border-color: #df6793;
            box-shadow: 0 0 0 3px rgba(223, 103, 147, .1);
        }

        .search-box input::placeholder {
            color: #b69ba5;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            padding: 11px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            font-size: 11px;
            transition: .25s;
            white-space: nowrap;
        }

        .btn-back {
            background: #fce6ee;
            color: #bd416f;
        }

        .btn-back:hover {
            background: #f7d4e1;
        }

        /* TABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 950px;
        }

        thead th {
            background: #fff3f7;
            color: #bd416f;
            padding: 15px 13px;
            text-align: left;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
            border-bottom: 1px solid #f5e3ea;
        }

        thead th:first-child {
            border-radius: 9px 0 0 9px;
        }

        thead th:last-child {
            border-radius: 0 9px 9px 0;
        }

        tbody td {
            padding: 15px 13px;
            border-bottom: 1px solid #f7edf1;
            font-size: 11px;
            color: #694d58;
            vertical-align: middle;
        }

        tbody tr {
            transition: .2s;
        }

        tbody tr:hover {
            background: #fffafd;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .number-cell {
            color: #a17c89;
            font-weight: 600;
        }

        .store-name {
            font-weight: 700;
            color: #49323b;
            font-size: 11px;
        }

        .store-address {
            color: #a17c89;
            font-size: 10px;
            margin-top: 5px;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
        }

        .approved {
            background: #eaf8ef;
            color: #26834a;
        }

        .pending {
            background: #fff5df;
            color: #b77b18;
        }

        .rejected {
            background: #fff0f0;
            color: #c43b3b;
        }

        .archived-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff5df;
            color: #a66b16;
            font-size: 9px;
            font-weight: 700;
        }

        .date-text {
            white-space: nowrap;
            color: #765b64;
            font-size: 10px;
        }

        /* BUTTON RESTORE */
        .btn-restore {
            background: #eaf8ef;
            color: #26834a;
            padding: 9px 13px;
        }

        .btn-restore:hover {
            background: #d2efdc;
            transform: translateY(-1px);
        }

        /* EMPTY STATE */
        .empty {
            text-align: center;
            padding: 55px 20px;
            color: #a17c89;
        }

        .empty-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 17px;
            border-radius: 20px;
            background: #fff3f7;
            color: #df6793;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .empty h3 {
            color: #49323b;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .empty p {
            font-size: 11px;
        }

        /* PAGINATION */
        .pagination-wrapper {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #f7edf1;
        }

        .pagination-wrapper nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination-wrapper svg {
            width: 16px;
            height: 16px;
        }

        .pagination-wrapper a,
        .pagination-wrapper span {
            font-size: 11px;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .main {
                padding: 25px;
            }

            .top-content {
                align-items: flex-start;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu-label {
                width: 100%;
            }

            .menu a {
                margin-bottom: 0;
                padding: 10px;
                font-size: 10px;
            }

            .menu a i {
                width: auto;
            }

            .logout-form {
                margin-top: 15px;
                padding-top: 12px;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .header h1 {
                font-size: 21px;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 15px;
            }

            .welcome-icon {
                width: 48px;
                height: 48px;
                font-size: 22px;
            }

            .content {
                padding: 18px 14px;
            }

            .top-actions {
                width: 100%;
            }

            .search-form {
                flex: 1;
                min-width: 0;
            }

            .search-box {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .welcome-icon {
                display: none;
            }

            .top-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-back {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-cake-candles"></i>
        </div>

        <div class="brand-text">
            <h2>DessertBloom</h2>
            <span>Admin Panel</span>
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

        <a href="{{ route('admin.owners.index') }}">
            <i class="fa-solid fa-users"></i>
            <span>Akun Pemilik Toko</span>
        </a>

        <a href="{{ route('admin.stores.index') }}" class="active">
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

<main class="main">

    <header class="header">
        <div>
            <h1>Arsip Toko</h1>
            <p>Kelola dan pulihkan data toko yang telah diarsipkan.</p>
        </div>

        <div class="admin-badge">
            <div class="admin-avatar">
                <i class="fa-solid fa-user-shield"></i>
            </div>

            <div class="admin-info">
                <strong>{{ auth()->user()->name }}</strong>
                <span>Administrator</span>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <section class="welcome">
        <div class="welcome-content">
            <h2>Tempat Penyimpanan Arsip Toko</h2>

            <p>
                Toko yang diarsipkan tidak ditampilkan kepada pelanggan.
                Data produk dan riwayat pesanannya tetap tersimpan.
                Admin dapat memulihkan toko kapan saja melalui halaman ini.
            </p>
        </div>

        <div class="welcome-icon">
            <i class="fa-solid fa-box-archive"></i>
        </div>
    </section>

    <section class="content">

        <div class="top-content">

            <div class="content-heading">
                <h3>Daftar Toko Diarsipkan</h3>
                <p>
                    Total toko diarsipkan:
                    <strong>{{ $stores->total() }}</strong> toko
                </p>
            </div>

            <div class="top-actions">

                <form action="{{ route('admin.stores.archived') }}"
                      method="GET"
                      class="search-form"
                      id="searchForm">

                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="search"
                            id="searchInput"
                            placeholder="Cari nama toko atau pemilik..."
                            value="{{ $search }}"
                            autocomplete="off"
                        >
                    </div>

                </form>

                <a href="{{ route('admin.stores.index') }}" class="btn btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali ke Data Toko
                </a>

            </div>

        </div>

        @if($stores->count() > 0)

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Informasi Toko</th>
                            <th>Nama Pemilik</th>
                            <th>Telepon</th>
                            <th>Status Persetujuan</th>
                            <th>Tanggal Diarsipkan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($stores as $index => $store)

                            <tr>
                                <td class="number-cell">
                                    {{ $stores->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="store-name">
                                        {{ $store->store_name }}
                                    </div>

                                    <div class="store-address" title="{{ $store->address }}">
                                        <i class="fa-solid fa-location-dot"></i>
                                        {{ $store->address }}
                                    </div>
                                </td>

                                <td>
                                    {{ $store->owner_name }}
                                </td>

                                <td>
                                    {{ $store->phone }}
                                </td>

                                <td>
                                    @if($store->status === 'approved')
                                        <span class="status approved">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Disetujui
                                        </span>
                                    @elseif($store->status === 'pending')
                                        <span class="status pending">
                                            <i class="fa-solid fa-clock"></i>
                                            Menunggu
                                        </span>
                                    @else
                                        <span class="status rejected">
                                            <i class="fa-solid fa-circle-xmark"></i>
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="date-text">
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ $store->deleted_at->format('d-m-Y H:i') }}
                                    </span>
                                </td>

                                <td>
                                    <form action="{{ route('admin.stores.restore', $store->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin memulihkan toko ini?')">

                                        @csrf

                                        <button type="submit" class="btn btn-restore">
                                            <i class="fa-solid fa-rotate-left"></i>
                                            Pulihkan
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        @endforeach
                    </tbody>
                </table>

            </div>

            <div class="pagination-wrapper">
                {{ $stores->appends(request()->query())->links() }}
            </div>

        @else

            <div class="empty">
                <div class="empty-icon">
                    <i class="fa-solid fa-box-open"></i>
                </div>

                <h3>
                    @if($search)
                        Toko Tidak Ditemukan
                    @else
                        Belum Ada Toko Diarsipkan
                    @endif
                </h3>

                <p>
                    @if($search)
                        Tidak ada toko yang cocok dengan kata kunci pencarian.
                    @else
                        Semua toko masih berada dalam daftar toko aktif.
                    @endif
                </p>
            </div>

        @endif

    </section>

</main>

<script>
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.getElementById('searchForm');

    let searchTimeout;

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(function () {
            searchForm.submit();
        }, 500);
    });
</script>

</body>
</html>