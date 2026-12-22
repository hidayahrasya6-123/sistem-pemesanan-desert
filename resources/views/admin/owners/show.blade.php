<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Akun Pemilik Toko | DessertBloom</title>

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

        /* ADMIN PROFILE */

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
            padding: 9px 16px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(73, 50, 59, 0.04);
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

        /* BREADCRUMB */

        .breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
            font-size: 12px;
            color: #a18b94;
        }

        .breadcrumb a {
            color: #bd416f;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }

        .breadcrumb a:hover {
            color: #a93260;
        }

        .breadcrumb i {
            font-size: 10px;
            color: #c9b5bd;
        }

        /* WELCOME SECTION */

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #df6793, #bd416f);
            color: white;
            padding: 30px 35px;
            border-radius: 22px;
            margin-bottom: 28px;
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
            font-size: 23px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .welcome p {
            position: relative;
            z-index: 1;
            font-size: 13px;
            line-height: 1.8;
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

        /* DETAIL LAYOUT */

        .detail-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(250px, 0.8fr);
            gap: 22px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            padding: 26px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f0e3e8;
            margin-bottom: 22px;
        }

        .card-header-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #fff0f5;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .card-header h2 {
            font-size: 17px;
            font-weight: 600;
            color: #49323b;
        }

        .card-header p {
            font-size: 11px;
            color: #a18b94;
            margin-top: 3px;
        }

        /* PROFILE */

        .profile {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 20px;
            background: linear-gradient(135deg, #fff8fa, #fff0f5);
            border: 1px solid #f8e5ec;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .avatar {
            width: 68px;
            height: 68px;
            flex-shrink: 0;
            border-radius: 18px;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            box-shadow: 0 5px 15px rgba(189, 65, 111, 0.18);
        }

        .profile h3 {
            font-size: 18px;
            font-weight: 600;
            color: #49323b;
            margin-bottom: 5px;
        }

        .profile p {
            color: #927b85;
            font-size: 12px;
        }

        /* INFORMATION */

        .section-label {
            font-size: 11px;
            font-weight: 600;
            color: #bd416f;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .info-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 22px;
        }

        .info {
            padding: 17px 0;
            border-bottom: 1px solid #f3e9ed;
            min-width: 0;
        }

        .info label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #a18b94;
            font-size: 11px;
            margin-bottom: 9px;
        }

        .info label i {
            color: #c77b98;
            width: 14px;
        }

        .info p {
            font-size: 13px;
            font-weight: 500;
            color: #49323b;
            overflow-wrap: anywhere;
            line-height: 1.7;
        }

        .info.full-width {
            grid-column: 1 / -1;
        }

        /* STATUS */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .active-status {
            background: #e1f5e8;
            color: #26834a;
        }

        .inactive-status {
            background: #ffe3e3;
            color: #c43b3b;
        }

        /* STORE INFORMATION */

        .store-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .store-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            background: #fff8fa;
            border: 1px solid #f5e3ea;
            border-radius: 12px;
        }

        .store-icon {
            width: 38px;
            height: 38px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            background: #fce6ee;
            color: #bd416f;
            font-size: 15px;
        }

        .store-item p {
            font-size: 13px;
            font-weight: 600;
            color: #49323b;
            line-height: 1.5;
        }

        .store-item small {
            display: block;
            color: #a18b94;
            font-size: 10px;
            margin-top: 3px;
        }

        .no-store {
            padding: 18px;
            background: #fff8fa;
            border: 1px dashed #edcfda;
            border-radius: 12px;
            color: #a18b94;
            font-size: 12px;
            text-align: center;
        }

        .no-store i {
            display: block;
            font-size: 23px;
            color: #c77b98;
            margin-bottom: 9px;
        }

        /* SIDE CARD */

        .side-card {
            background: white;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            padding: 23px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .side-card h3 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .side-card .description {
            color: #a18b94;
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .account-status-box {
            padding: 17px;
            background: #fff8fa;
            border: 1px solid #f5e3ea;
            border-radius: 13px;
            margin-bottom: 20px;
        }

        .account-status-box label {
            display: block;
            color: #a18b94;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .account-status-box p {
            font-size: 12px;
            color: #69545d;
            margin-top: 10px;
            line-height: 1.6;
        }

        /* ACTION BUTTONS */

        .actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            border: none;
            padding: 12px 17px;
            border-radius: 11px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-back {
            background: #fff0f5;
            color: #bd416f;
            border: 1px solid #f5d5e1;
        }

        .btn-back:hover {
            background: #fce6ee;
            transform: translateY(-2px);
        }

        .btn-activate {
            background: #26834a;
            color: white;
        }

        .btn-activate:hover {
            background: #1e6d3d;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(38, 131, 74, 0.18);
        }

        .btn-deactivate {
            background: #bd416f;
            color: white;
        }

        .btn-deactivate:hover {
            background: #a93260;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(189, 65, 111, 0.18);
        }

        .action-note {
            font-size: 10px;
            color: #a18b94;
            line-height: 1.7;
            margin-top: 14px;
            text-align: center;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .detail-layout {
                grid-template-columns: 1fr;
            }

            .side-card {
                max-width: none;
            }

            .actions {
                flex-direction: row;
            }

            .actions .btn {
                flex: 1;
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

            .welcome {
                padding: 25px;
            }

            .card {
                padding: 20px;
            }

            .info-list {
                grid-template-columns: 1fr;
            }

            .info.full-width {
                grid-column: auto;
            }

            .actions {
                flex-direction: column;
            }
        }

        @media (max-width: 450px) {
            .profile {
                align-items: flex-start;
                padding: 15px;
            }

            .avatar {
                width: 55px;
                height: 55px;
                font-size: 22px;
            }

            .profile h3 {
                font-size: 15px;
            }

            .header h1 {
                font-size: 23px;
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
                <h1>Detail Akun Pemilik Toko</h1>

                <p>
                    Lihat informasi lengkap dan kelola status akun pemilik toko.
                </p>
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

            <a href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>

            <i class="fa-solid fa-chevron-right"></i>

            <a href="{{ route('admin.owners.index') }}">
                Akun Pemilik Toko
            </a>

            <i class="fa-solid fa-chevron-right"></i>

            <span>Detail Akun</span>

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

            <h2>Informasi Akun Pemilik Toko</h2>

            <p>
                Halaman ini menampilkan informasi akun pemilik toko,
                tanggal bergabung, status keaktifan akun, serta toko
                yang dimiliki oleh pemilik tersebut.
            </p>

        </section>

        {{-- DETAIL CONTENT --}}

        <div class="detail-layout">

            {{-- INFORMASI AKUN --}}

            <section class="card">

                <div class="card-header">

                    <div class="card-header-icon">
                        <i class="fa-solid fa-id-card"></i>
                    </div>

                    <div>
                        <h2>Informasi Akun</h2>
                        <p>Data lengkap pemilik toko yang terdaftar.</p>
                    </div>

                </div>

                {{-- PROFILE --}}

                <div class="profile">

                    <div class="avatar">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <div>
                        <h3>{{ $owner->name }}</h3>
                        <p>Pemilik Toko DessertBloom</p>
                    </div>

                </div>

                <div class="section-label">
                    Data Pribadi
                </div>

                <div class="info-list">

                    <div class="info">

                        <label>
                            <i class="fa-solid fa-user"></i>
                            Nama Pemilik
                        </label>

                        <p>{{ $owner->name }}</p>

                    </div>

                    <div class="info">

                        <label>
                            <i class="fa-solid fa-envelope"></i>
                            Email
                        </label>

                        <p>{{ $owner->email }}</p>

                    </div>

                    <div class="info">

                        <label>
                            <i class="fa-solid fa-user-tag"></i>
                            Role Akun
                        </label>

                        <p>
                            {{ ucfirst(str_replace('_', ' ', $owner->role)) }}
                        </p>

                    </div>

                    <div class="info">

                        <label>
                            <i class="fa-solid fa-calendar-days"></i>
                            Tanggal Bergabung
                        </label>

                        <p>
                            {{ $owner->created_at->format('d F Y, H:i') }}
                        </p>

                    </div>

                    <div class="info full-width">

                        <label>
                            <i class="fa-solid fa-circle-info"></i>
                            Status Akun
                        </label>

                        @if($owner->is_active)

                            <span class="status active-status">
                                <i class="fa-solid fa-circle-check"></i>
                                Aktif
                            </span>

                        @else

                            <span class="status inactive-status">
                                <i class="fa-solid fa-circle-xmark"></i>
                                Nonaktif
                            </span>

                        @endif

                    </div>

                </div>

                {{-- INFORMASI TOKO --}}

                <div class="info full-width" style="margin-top: 20px; border-bottom: none;">

                    <div class="section-label" style="margin-bottom: 15px;">
                        Toko yang Dimiliki
                    </div>

                    @forelse($owner->stores as $store)

                        <div class="store-list">

                            <div class="store-item">

                                <div class="store-icon">
                                    <i class="fa-solid fa-store"></i>
                                </div>

                                <div>
                                    <p>{{ $store->store_name }}</p>
                                    <small>Terdaftar sebagai toko pemilik</small>
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="no-store">

                            <i class="fa-solid fa-store-slash"></i>

                            Pemilik ini belum memiliki toko.

                        </div>

                    @endforelse

                </div>

            </section>

            {{-- PANEL KELOLA AKUN --}}

            <aside class="side-card">

                <h3>Kelola Status Akun</h3>

                <p class="description">
                    Gunakan bagian ini untuk melihat status akun
                    dan mengatur keaktifan pemilik toko.
                </p>

                <div class="account-status-box">

                    <label>Status akun saat ini</label>

                    @if($owner->is_active)

                        <span class="status active-status">
                            <i class="fa-solid fa-circle-check"></i>
                            Aktif
                        </span>

                        <p>
                            Akun pemilik toko sedang aktif.
                        </p>

                    @else

                        <span class="status inactive-status">
                            <i class="fa-solid fa-circle-xmark"></i>
                            Nonaktif
                        </span>

                        <p>
                            Akun pemilik toko sedang dinonaktifkan.
                        </p>

                    @endif

                </div>

                <div class="actions">

                    <a href="{{ route('admin.owners.index') }}"
                       class="btn btn-back">

                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali ke Daftar Akun

                    </a>

                    <form action="{{ route('admin.owners.toggleStatus', $owner->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin mengubah status akun pemilik toko ini?')">

                        @csrf

                        @if($owner->is_active)

                            <button type="submit" class="btn btn-deactivate">

                                <i class="fa-solid fa-user-slash"></i>
                                Nonaktifkan Akun

                            </button>

                        @else

                            <button type="submit" class="btn btn-activate">

                                <i class="fa-solid fa-user-check"></i>
                                Aktifkan Akun

                            </button>

                        @endif

                    </form>

                </div>

                <p class="action-note">
                    Perubahan status akun akan memengaruhi akses
                    pemilik toko untuk masuk ke sistem DessertBloom.
                </p>

            </aside>

        </div>

    </main>

</body>
</html>