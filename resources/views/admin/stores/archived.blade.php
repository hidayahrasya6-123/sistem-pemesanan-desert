
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Toko - DessertBloom</title>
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
            transition: .3s;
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
        }

        .welcome {
            background: linear-gradient(120deg, #a66b16, #e7b65d);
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
            line-height: 1.6;
        }

        .welcome-icon {
            font-size: 48px;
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

        .btn-back {
            background: #fce0eb;
            color: #d63370;
        }

        .btn-restore {
            background: #e1f5e8;
            color: #26834a;
        }

        .btn-restore:hover {
            background: #c8ebd4;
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

        .archived-label {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            background: #fff2d8;
            color: #a66b16;
            font-size: 11px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 45px 20px;
            color: #a17c89;
        }

        .empty i {
            font-size: 40px;
            color: #e9b4c8;
            margin-bottom: 15px;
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
        }

        .logout-button:hover {
            background: #ec407a;
            color: white;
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

            .top-content {
                align-items: flex-start;
            }

            .search-form {
                width: 100%;
            }

            .search-form input {
                min-width: 0;
                width: 100%;
            }

            .welcome-icon {
                font-size: 35px;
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
            <h1>Arsip Toko</h1>
            <p>Daftar toko yang sudah diarsipkan oleh Admin.</p>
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
            <h2>Tempat Penyimpanan Arsip Toko</h2>
            <p>
                Toko yang diarsipkan tidak ditampilkan kepada pelanggan.
                Data produk dan riwayat pesanannya tetap tersimpan.
            </p>
        </div>

        <div class="welcome-icon">
            <i class="fa-solid fa-box-archive"></i>
        </div>
    </section>

    <section class="content">

        <div class="top-content">
            <div>
                <h3>Daftar Toko Diarsipkan</h3>
                <p>Total toko diarsipkan: {{ $stores->total() }}</p>
            </div>

            <form action="{{ route('admin.stores.archived') }}"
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

                <a href="{{ route('admin.stores.index') }}" class="btn btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>
            </form>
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

                                <td>
                                    {{ $store->deleted_at->format('d-m-Y H:i') }}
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

            <div style="margin-top: 20px;">
                {{ $stores->links() }}
            </div>

        @else

            <div class="empty">
                <i class="fa-solid fa-box-open"></i>
                <h3>Belum Ada Toko Diarsipkan</h3>
                <p>Semua toko masih berada dalam daftar toko aktif.</p>
            </div>

        @endif

    </section>

</main>

</body>
</html>