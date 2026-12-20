
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fffaf5">
    <title>Detail Data Toko | DessertBloom</title>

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

        /* LOGOUT */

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

        /* MAIN CONTENT */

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
            color: #49323b;
        }

        .header p {
            font-size: 14px;
            color: #927b85;
            margin-top: 5px;
        }

        /* ADMIN PROFILE */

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
            color: #49323b;
        }

        .admin-role {
            font-size: 11px;
            color: #927b85;
        }

        /* BREADCRUMB */

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
            margin-bottom: 22px;
            font-size: 13px;
            color: #a18b94;
        }

        .breadcrumb a {
            color: #bd416f;
            text-decoration: none;
            font-weight: 500;
        }

        .breadcrumb a:hover {
            color: #a93260;
        }

        .breadcrumb i {
            font-size: 10px;
            color: #c6b3bb;
        }

        /* WELCOME SECTION */

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #df6793, #bd416f);
            color: white;
            padding: 30px 35px;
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
            top: -90px;
        }

        .welcome h2 {
            position: relative;
            z-index: 1;
            font-size: 23px;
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

        /* ALERT */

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

        /* CONTENT CARD */

        .content {
            background: white;
            padding: 28px;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .section-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff0f5;
            color: #bd416f;
            border-radius: 12px;
            font-size: 17px;
            flex-shrink: 0;
        }

        .section-heading h2 {
            font-size: 18px;
            font-weight: 600;
            color: #49323b;
        }

        .section-heading p {
            font-size: 12px;
            color: #927b85;
            margin-top: 3px;
        }

        /* DETAIL GRID */

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .detail-item {
            background: #fffafb;
            border: 1px solid #f5e8ed;
            padding: 18px;
            border-radius: 13px;
            min-width: 0;
            transition: 0.2s;
        }

        .detail-item:hover {
            border-color: #edc5d4;
            background: #fff8fa;
        }

        .detail-item label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #927b85;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 9px;
        }

        .detail-item label i {
            color: #bd416f;
            font-size: 12px;
        }

        .detail-item p {
            font-size: 14px;
            font-weight: 600;
            color: #49323b;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .detail-full {
            grid-column: 1 / -1;
        }

        /* STATUS */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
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

        /* BUTTONS */

        .button-group {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 12px 19px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: 0.2s;
        }

        .btn-back {
            background: #f5edf0;
            color: #765b64;
            border: 1px solid #eee0e6;
        }

        .btn-back:hover {
            background: #eadde3;
            transform: translateY(-2px);
        }

        .btn-edit {
            background: #bd416f;
            color: white;
            box-shadow: 0 4px 12px rgba(189, 65, 111, 0.15);
        }

        .btn-edit:hover {
            background: #a93260;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(189, 65, 111, 0.22);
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

            .header-right {
                width: 100%;
            }

            .admin-badge {
                width: 100%;
            }

            .welcome {
                padding: 25px;
            }

            .content {
                padding: 20px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-full {
                grid-column: auto;
            }
        }

        @media (max-width: 450px) {
            .main {
                padding: 15px;
            }

            .header h1 {
                font-size: 23px;
            }

            .button-group {
                flex-direction: column;
                align-items: stretch;
            }

            .button-group .btn {
                width: 100%;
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

    {{-- MAIN CONTENT --}}

    <main class="main">

        {{-- HEADER --}}

        <header class="header">

            <div>
                <h1>Detail Data Toko</h1>
                <p>Lihat informasi lengkap toko yang terdaftar di DessertBloom.</p>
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

        {{-- BREADCRUMB --}}

        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <i class="fa-solid fa-chevron-right"></i>
            <a href="{{ route('admin.stores.index') }}">Data Toko</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Detail Toko</span>
        </div>

        {{-- NOTIFIKASI --}}

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- WELCOME SECTION --}}

        <section class="welcome">

            <h2>Informasi Detail Toko</h2>

            <p>
                Berikut adalah informasi toko yang terdaftar di DessertBloom.
                Halaman ini digunakan untuk melihat data toko tanpa mengubah informasi.
            </p>

        </section>

        {{-- DETAIL CONTENT --}}

        <section class="content">

            <div class="section-heading">

                <div class="section-icon">
                    <i class="fa-solid fa-store"></i>
                </div>

                <div>
                    <h2>Informasi Toko</h2>
                    <p>Data lengkap toko yang terdaftar di DessertBloom.</p>
                </div>

            </div>

            <div class="detail-grid">

                <div class="detail-item">
                    <label>
                        <i class="fa-solid fa-store"></i>
                        Nama Toko
                    </label>
                    <p>{{ $store->store_name }}</p>
                </div>

                <div class="detail-item">
                    <label>
                        <i class="fa-solid fa-user"></i>
                        Nama Pemilik
                    </label>
                    <p>{{ $store->owner_name }}</p>
                </div>

                <div class="detail-item">
                    <label>
                        <i class="fa-solid fa-envelope"></i>
                        Email Pemilik
                    </label>
                    <p>{{ $store->user->email ?? '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>
                        <i class="fa-solid fa-phone"></i>
                        Nomor Telepon
                    </label>
                    <p>{{ $store->phone }}</p>
                </div>

                <div class="detail-item">
                    <label>
                        <i class="fa-solid fa-location-dot"></i>
                        Alamat Toko
                    </label>
                    <p>{{ $store->address }}</p>
                </div>

                <div class="detail-item">
                    <label>
                        <i class="fa-solid fa-circle-info"></i>
                        Status Toko
                    </label>

                    <p>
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
                    </p>
                </div>

                <div class="detail-item detail-full">
                    <label>
                        <i class="fa-solid fa-align-left"></i>
                        Deskripsi Toko
                    </label>

                    <p>
                        {{ $store->description ?: 'Belum ada deskripsi toko.' }}
                    </p>
                </div>

            </div>

            {{-- BUTTON ACTION --}}

<div class="button-group">

    <a href="{{ route('admin.stores.index') }}"
       class="btn btn-back">

        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Data Toko

    </a>

</div>

        </section>

    </main>

</body>
</html>
