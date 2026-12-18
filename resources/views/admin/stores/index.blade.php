
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Toko - DessertBloom</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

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
            background: white;
            padding: 30px 20px;
            box-shadow: 4px 0 20px rgba(180,90,120,.08);
        }

        .logo {
            color: #ec407a;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: #765b64;
            padding: 14px 16px;
            margin-bottom: 9px;
            border-radius: 12px;
            transition: 0.3s;
            font-size: 14px;
            font-weight: 600;
        }

        .menu a i {
            width: 20px;
            text-align: center;
            font-size: 17px;
            color: #d889a6;
        }

        .menu a:hover,
        .menu a.active {
            background: #fce0eb;
            color: #d63370;
        }

        .menu a:hover i,
        .menu a.active i {
            color: #ec407a;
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

        .header p {
            color: #a17c89;
            margin-top: 8px;
        }

        .admin-badge {
            background: white;
            padding: 12px 20px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(180,90,120,.07);
            font-weight: bold;
            color: #593b45;
        }

        .welcome {
            background: linear-gradient(120deg, #ec407a, #f48fb1);
            padding: 25px 28px;
            border-radius: 18px;
            color: white;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome p {
            margin-top: 8px;
            font-size: 13px;
        }

        .welcome-icon {
            font-size: 48px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180,90,120,.07);
        }

        .stat-card .icon {
            font-size: 27px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            color: #ec407a;
            font-size: 27px;
        }

        .stat-card p {
            color: #a17c89;
            font-size: 13px;
            margin-top: 6px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180,90,120,.07);
        }

        .top-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .top-content p {
            color: #a17c89;
            margin-top: 7px;
            font-size: 13px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-form input {
            padding: 11px 15px;
            border: 1px solid #f0cbd9;
            border-radius: 10px;
            outline: none;
            min-width: 230px;
        }

        .search-form input:focus {
            border-color: #ec407a;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 11px 17px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-search {
            background: #ec407a;
            color: white;
        }

        .btn-search:hover {
            background: #d63370;
        }

        .btn-archive {
            background: #fff0d9;
            color: #a66b16;
        }

        .btn-archive:hover {
            background: #f8dfb5;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #fff0f5;
            color: #d63370;
            padding: 15px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f8e5ec;
            font-size: 13px;
        }

        tbody tr:hover {
            background: #fffafd;
        }

        .store-name {
            font-weight: bold;
            color: #593b45;
        }

        .store-address {
            color: #a17c89;
            font-size: 11px;
            margin-top: 5px;
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .approved {
            background: #e1f5e8;
            color: #26834a;
        }

        .pending {
            background: #fff2d8;
            color: #b77b18;
        }

        .rejected {
            background: #ffe3e3;
            color: #c43b3b;
        }

        .btn-detail {
            background: #fce0eb;
            color: #d63370;
        }

        .btn-detail:hover {
            background: #ec407a;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #a17c89;
        }

        .no-results {
            text-align: center;
            padding: 55px 20px;
            background: #fffafd;
            border: 1px dashed #f0b8cd;
            border-radius: 15px;
            margin-top: 10px;
        }

        .no-results-icon {
            width: 75px;
            height: 75px;
            background: #fce0eb;
            color: #ec407a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }

        .no-results h3 {
            color: #593b45;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .no-results p {
            color: #a17c89;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .search-keyword {
            color: #ec407a;
            font-weight: bold;
        }

        .btn-reset {
            display: inline-block;
            background: #ec407a;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-reset:hover {
            background: #d63370;
            transform: translateY(-2px);
        }

        .pagination {
            margin-top: 20px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #e1f5e8;
            color: #26834a;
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

        @media(max-width: 900px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .welcome-icon {
                font-size: 35px;
            }

            .top-actions,
            .search-form {
                width: 100%;
            }

            .search-form input {
                min-width: 0;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🍰 DessertBloom</div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-house"></i>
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
            Logout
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
            👤 {{ auth()->user()->name }}
        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <section class="welcome">
        <div>
            <h2>Selamat Datang di Data Toko! 🍓</h2>
            <p>Pantau informasi dan status seluruh toko dessert yang terdaftar di DessertBloom.</p>
        </div>

        <div class="welcome-icon">🧁</div>
    </section>

    <section class="stats">

        <div class="stat-card">
            <div class="icon">🏪</div>
            <h2>{{ $totalStores }}</h2>
            <p>Total Toko Aktif</p>
        </div>

        <div class="stat-card">
            <div class="icon">✅</div>
            <h2>{{ $approvedStores }}</h2>
            <p>Toko Disetujui</p>
        </div>

        <div class="stat-card">
            <div class="icon">⏳</div>
            <h2>{{ $pendingStores }}</h2>
            <p>Toko Menunggu Persetujuan</p>
        </div>

    </section>

    <section class="content">

        <div class="top-content">
            <div>
                <h3>Daftar Toko Aktif</h3>

                <p>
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
                      class="search-form">

                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama toko atau pemilik..."
                        value="{{ $search }}"
                    >

                    <button type="submit" class="btn btn-search">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Cari
                    </button>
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
                                    <div class="store-name">
                                        {{ $store->store_name }}
                                    </div>

                                    <div class="store-address">
                                        {{ $store->address }}
                                    </div>
                                </td>

                                <td>{{ $store->owner_name }}</td>

                                <td>{{ $store->phone }}</td>

                                <td>
                                    @if($store->status === 'approved')
                                        <span class="status approved">Disetujui</span>
                                    @elseif($store->status === 'pending')
                                        <span class="status pending">Menunggu</span>
                                    @else
                                        <span class="status rejected">Ditolak</span>
                                    @endif
                                </td>

                                <td>{{ $store->created_at->format('d-m-Y') }}</td>

                                <td>
                                    <a href="{{ route('admin.stores.show', $store->id) }}"
                                       class="btn btn-detail">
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
                {{ $stores->links() }}
            </div>

        @elseif($search !== '')

            <div class="no-results">
                <div class="no-results-icon">
                    <i class="fa-solid fa-store-slash"></i>
                </div>

                <h3>Data Tidak Ditemukan</h3>

                <p>
                    Maaf, toko dengan kata kunci
                    <span class="search-keyword">"{{ $search }}"</span>
                    tidak ditemukan.<br>
                    Silakan periksa kembali kata kunci pencarian kamu.
                </p>

                <a href="{{ route('admin.stores.index') }}" class="btn-reset">
                    <i class="fa-solid fa-rotate-left"></i>
                    Tampilkan Semua Toko
                </a>
            </div>

        @else

            <div class="empty">
                <i class="fa-solid fa-store" style="font-size: 35px; margin-bottom: 15px;"></i>
                <br>
                Belum ada data toko aktif.
            </div>

        @endif

    </section>

</main>

</body>
</html>