<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Toko | DessertBloom</title>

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

        /* ================= HEADER ================= */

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
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .store-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            flex-shrink: 0;
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 8px;
            overflow-wrap: anywhere;
        }

        .welcome p {
            font-size: 13px;
            line-height: 1.7;
            color: #fff5f8;
        }

        /* ================= DETAIL CONTENT ================= */

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .content {
            background: white;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 18px;
            margin-bottom: 20px;
            border-bottom: 1px solid #f0e3e8;
        }

        .section-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #fff0f5;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .section-title {
            font-size: 19px;
            font-weight: 600;
        }

        .section-description {
            font-size: 13px;
            color: #927b85;
        }

        .detail-item {
            padding: 13px 0;
            border-bottom: 1px solid #f5edf0;
        }

        .detail-item:first-child {
            padding-top: 0;
        }

        .detail-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .detail-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #927b85;
            margin-bottom: 6px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 500;
            color: #49323b;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        /* ================= STATUS ================= */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .approved {
            background: #dff5e7;
            color: #247443;
        }

        .rejected {
            background: #ffe3e3;
            color: #b43434;
        }

        .archived {
            background: #eee9ec;
            color: #69545d;
        }

        /* ================= ACTION BUTTONS ================= */

        .actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 18px;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: 0.2s;
        }

        .btn-primary {
            background: #bd416f;
            color: white;
        }

        .btn-primary:hover {
            background: #a93260;
        }

        .btn-secondary {
            background: #f5edf0;
            color: #765b64;
        }

        .btn-secondary:hover {
            background: #eadce2;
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

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .content {
                padding: 16px;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 19px;
            }

            .header h1 {
                font-size: 23px;
            }

            .logout-form {
                margin-top: 20px;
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

            <a href="{{ route('admin.manajemen-toko.index') }}"
               class="active">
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

        {{-- ================= HEADER ================= --}}

        <header class="header">

            <div>
                <h1>Detail Toko</h1>
                <p>Informasi lengkap toko dan pemilik toko DessertBloom.</p>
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

        {{-- ================= BANNER TOKO ================= --}}

        <section class="welcome">

            <div class="store-icon">
                <i class="fa-solid fa-store"></i>
            </div>

            <div>

                <h2>{{ $store->store_name }}</h2>

                <p>
                    ID Toko: {{ $store->id }}
                </p>

            </div>

        </section>

        {{-- ================= DETAIL TOKO ================= --}}

        <div class="detail-grid">

            {{-- INFORMASI TOKO --}}

            <section class="content">

                <div class="section-header">

                    <div class="section-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    <h2 class="section-title">
                        Informasi Toko
                    </h2>

                </div>

                <div class="detail-item">

                    <span class="detail-label">
                        Nama Toko
                    </span>

                    <div class="detail-value">
                        {{ $store->store_name }}
                    </div>

                </div>

                <div class="detail-item">

                    <span class="detail-label">
                        Alamat Toko
                    </span>

                    <div class="detail-value">
                        {{ $store->address ?? '-' }}
                    </div>

                </div>

                <div class="detail-item">

                    <span class="detail-label">
                        Nomor Telepon
                    </span>

                    <div class="detail-value">
                        {{ $store->phone ?? '-' }}
                    </div>

                </div>
            </section>

            {{-- INFORMASI PEMILIK --}}

            <section class="content">

                <div class="section-header">

                    <div class="section-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <h2 class="section-title">
                        Informasi Pemilik
                    </h2>

                </div>

                <div class="detail-item">

                    <span class="detail-label">
                        Nama Pemilik
                    </span>

                    <div class="detail-value">
                        {{ $store->owner_name ?? '-' }}
                    </div>

                </div>

                <div class="detail-item">

                    <span class="detail-label">
                        Email Pemilik
                    </span>

                    <div class="detail-value">
                        {{ $store->user?->email ?? '-' }}
                    </div>

                </div>

                <div class="detail-item">

                    <span class="detail-label">
                        Tanggal Pendaftaran
                    </span>

                    <div class="detail-value">
                        {{ $store->created_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>

                </div>

                <div class="detail-item">

                    <span class="detail-label">
                        Status Toko
                    </span>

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

                    @elseif($store->status === 'rejected')

                        <span class="status rejected">
                            <i class="fa-solid fa-circle-xmark"></i>
                            Ditolak
                        </span>

                    @else

                        <span class="status archived">
                            <i class="fa-solid fa-box-archive"></i>
                            {{ ucfirst($store->status ?? 'Tidak diketahui') }}
                        </span>

                    @endif

                </div>

            </section>

            {{-- DESKRIPSI TOKO --}}

            <section class="content full-width">

                <div class="section-header">

                    <div class="section-icon">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>

                    <h2 class="section-title">
                        Deskripsi Toko
                    </h2>

                </div>

                <div class="detail-value">
                    {!! nl2br(e($store->description ?? 'Tidak ada deskripsi.')) !!}
                </div>

            </section>

        </div>

        {{-- ================= TOMBOL AKSI ================= --}}

        <div class="actions">

            <a href="{{ route('admin.manajemen-toko.index', ['tab' => 'stores']) }}"
               class="btn btn-secondary">

                <i class="fa-solid fa-arrow-left"></i>
                Kembali

            </a>

        </div>

    </main>

</body>
</html>