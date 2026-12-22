
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Toko | DessertBloom</title>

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
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #49323b;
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
            box-shadow: 0 4px 15px rgba(73, 50, 59, 0.04);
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
            font-size: 17px;
        }

        .admin-name {
            font-size: 14px;
            font-weight: 600;
        }

        .admin-role {
            font-size: 11px;
            color: #927b85;
        }

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #df6793, #bd416f);
            color: white;
            padding: 32px 35px;
            border-radius: 22px;
            margin-bottom: 25px;
            box-shadow: 0 8px 24px rgba(189, 65, 111, 0.16);
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            right: -50px;
            top: -80px;
        }

        .welcome h2 {
            position: relative;
            z-index: 1;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .welcome p {
            position: relative;
            z-index: 1;
            font-size: 13px;
            line-height: 1.7;
            color: #fff5f8;
            max-width: 650px;
        }

        /* STATISTIK */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border: 1px solid #f0e3e8;
            border-radius: 17px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.04);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(73, 50, 59, 0.07);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            margin-bottom: 15px;
        }

        .stat-icon.pink {
            background: #fce6ee;
            color: #bd416f;
        }

        .stat-icon.green {
            background: #e1f5e8;
            color: #26834a;
        }

        .stat-icon.orange {
            background: #fff3e4;
            color: #c98225;
        }

        .stat-icon.archive {
            background: #eee9f8;
            color: #8061ad;
        }

        .stat-card h2 {
            color: #49323b;
            font-size: 26px;
            font-weight: 700;
        }

        .stat-card p {
            color: #927b85;
            font-size: 12px;
            margin-top: 5px;
        }

        .content-box {
            background: white;
            padding: 25px;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .top-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .content-title h2 {
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .content-title p {
            color: #927b85;
            font-size: 13px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            width: 290px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #bd416f;
            font-size: 14px;
            pointer-events: none;
        }

        .search-box input {
            width: 100%;
            height: 42px;
            padding: 0 15px 0 40px;
            border: 1px solid #eadde2;
            border-radius: 11px;
            outline: none;
            background: #fff;
            color: #49323b;
            font-family: inherit;
            font-size: 12px;
            transition: 0.2s;
        }

        .search-box input::placeholder {
            color: #ad9aa2;
        }

        .search-box input:focus {
            border-color: #df6793;
            box-shadow: 0 0 0 3px rgba(223, 103, 147, 0.10);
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
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-archive {
            background: #fff4e5;
            color: #a66b16;
            border: 1px solid #f5e1c2;
        }

        .btn-archive:hover {
            background: #f8e6c9;
            transform: translateY(-2px);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #f0e3e8;
            border-radius: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1050px;
        }

        th {
            background: #fff0f5;
            color: #bd416f;
            text-align: left;
            padding: 16px 15px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        td {
            padding: 16px 15px;
            border-bottom: 1px solid #f0e3e8;
            font-size: 12px;
            color: #69545d;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover td {
            background: #fff8fa;
        }

        .store-name {
            font-weight: 600;
            color: #49323b;
            font-size: 13px;
        }

        .store-address {
            color: #927b85;
            font-size: 11px;
            margin-top: 5px;
            max-width: 210px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .approved {
            background: #e1f5e8;
            color: #26834a;
        }

        .pending {
            background: #fff3e4;
            color: #c98225;
        }

        .rejected {
            background: #ffe3e3;
            color: #c43b3b;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .btn-detail,
        .btn-edit,
        .btn-row-archive {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 11px;
            border-radius: 9px;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-detail {
            border: 1px solid #f5d5e1;
            color: #c45b82;
            background: #fff4f7;
        }

        .btn-detail:hover {
            background: #bd416f;
            border-color: #bd416f;
            color: white;
            transform: translateY(-2px);
        }

        .btn-edit {
            border: 1px solid #cfe5fa;
            color: #3478ae;
            background: #eff7ff;
        }

        .btn-edit:hover {
            background: #3478ae;
            border-color: #3478ae;
            color: white;
            transform: translateY(-2px);
        }

        .btn-row-archive {
            border: 1px solid #f5e1c2;
            color: #a66b16;
            background: #fff4e5;
        }

        .btn-row-archive:hover {
            background: #a66b16;
            border-color: #a66b16;
            color: white;
            transform: translateY(-2px);
        }

        .archive-form {
            display: inline-flex;
            margin: 0;
        }

        .empty {
            text-align: center;
            padding: 40px 20px;
            color: #927b85;
            font-size: 13px;
        }

        .empty i {
            display: block;
            font-size: 30px;
            color: #bd416f;
            margin-bottom: 12px;
        }

        .no-results {
            text-align: center;
            padding: 50px 20px;
            background: #fff9fb;
            border: 1px dashed #f0bfd1;
            border-radius: 15px;
            margin-top: 10px;
        }

        .no-results-icon {
            width: 68px;
            height: 68px;
            background: #fce6ee;
            color: #bd416f;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin: 0 auto 16px;
        }

        .no-results h3 {
            color: #49323b;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .no-results p {
            color: #927b85;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .search-keyword {
            color: #bd416f;
            font-weight: 600;
        }

        .btn-reset {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #bd416f;
            color: white;
            padding: 11px 18px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-reset:hover {
            background: #a93260;
            transform: translateY(-2px);
        }

        .pagination {
            margin-top: 20px;
        }

        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #e1f5e8;
            color: #26834a;
            border: 1px solid #b8e5c7;
        }

        @media (max-width: 1200px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .top-actions {
                width: 100%;
            }

            .search-box {
                flex: 1;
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

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 25px;
            }

            .content-box {
                padding: 18px;
            }

            .top-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                width: 100%;
            }

            .btn-archive {
                justify-content: center;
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
                <h1>Kelola Data Toko</h1>
                <p>Kelola seluruh toko yang terdaftar di platform DessertBloom.</p>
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

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        <section class="welcome">
            <h2>Kelola Data Toko</h2>
            <p>
                Pantau informasi, aktivitas, dan status seluruh toko dessert
                yang terdaftar di platform DessertBloom.
            </p>
        </section>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon pink">
                    <i class="fa-solid fa-store"></i>
                </div>
                <h2>{{ $totalStores }}</h2>
                <p>Total Toko Aktif</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h2>{{ $approvedStores }}</h2>
                <p>Toko Disetujui</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <h2>{{ $pendingStores }}</h2>
                <p>Toko Menunggu Persetujuan</p>
            </div>

            {{-- STATISTIK TOKO DIARSIPKAN --}}
            <div class="stat-card">
                <div class="stat-icon archive">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
                <h2>{{ $archivedStores }}</h2>
                <p>Toko Diarsipkan</p>
            </div>

        </section>

        <section class="content-box">

            <div class="top-content">
                <div class="content-title">
                    <h2>Daftar Toko Aktif</h2>

                    <p id="total-info">
                        @if($search !== '')
                            Hasil pencarian: {{ $stores->total() }} toko
                        @else
                            Total toko aktif: {{ $stores->total() }}
                        @endif
                    </p>
                </div>

                <div class="top-actions">

                    <a href="{{ route('admin.stores.archived') }}" class="btn btn-archive">
                        <i class="fa-solid fa-box-archive"></i>
                        Arsip Toko
                    </a>

                    <form action="{{ route('admin.stores.index') }}"
                          method="GET"
                          class="search-box"
                          id="searchForm">

                        <i class="fa-solid fa-magnifying-glass"></i>

                        <input
                            type="text"
                            name="search"
                            id="searchInput"
                            placeholder="Cari nama toko atau pemilik..."
                            value="{{ $search }}"
                            autocomplete="off"
                        >
                    </form>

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
                                <th>Status</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($stores as $index => $store)
                                <tr>
                                    <td>{{ $stores->firstItem() + $index }}</td>

                                    <td>
                                        <div class="store-name">{{ $store->store_name }}</div>
                                        <div class="store-address">{{ $store->address }}</div>
                                    </td>

                                    <td>{{ $store->owner_name }}</td>
                                    <td>{{ $store->phone }}</td>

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

                                    <td>{{ $store->created_at->format('d-m-Y') }}</td>

                                    <td>
                                        <div class="action-buttons">

                                            <a href="{{ route('admin.stores.show', $store->id) }}"
                                               class="btn-detail">
                                                <i class="fa-solid fa-eye"></i>
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.stores.edit', $store->id) }}"
                                               class="btn-edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.stores.destroy', $store->id) }}"
                                                  method="POST"
                                                  class="archive-form"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin mengarsipkan toko {{ addslashes($store->store_name) }}?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-row-archive">
                                                    <i class="fa-solid fa-box-archive"></i>
                                                    Arsip
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $stores->links() }}
                </div>

            @elseif($search !== '')

                <div class="no-results">
                    <div class="no-results-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <h3>Data Tidak Ditemukan</h3>

                    <p>
                        Toko dengan kata kunci
                        <span class="search-keyword">"{{ $search }}"</span>
                        tidak ditemukan. Silakan coba kata kunci lainnya.
                    </p>

                    <a href="{{ route('admin.stores.index') }}" class="btn-reset">
                        <i class="fa-solid fa-rotate-left"></i>
                        Tampilkan Semua Toko
                    </a>
                </div>

            @else

                <div class="empty">
                    <i class="fa-solid fa-store"></i>
                    Belum ada data toko aktif.
                </div>

            @endif

        </section>

    </main>

    <script>
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');

        let searchTimer;

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function () {
                searchForm.submit();
            }, 500);
        });
    </script>

</body>
</html>
