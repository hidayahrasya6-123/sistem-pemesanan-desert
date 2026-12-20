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
            box-shadow: 0 4px 15px rgba(73, 50, 59, 0.04);
        }

        .notification-button:hover {
            background: #fff0f5;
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

        /* WELCOME SECTION */

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #df6793, #bd416f);
            color: white;
            padding: 35px;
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
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .welcome p {
            position: relative;
            z-index: 1;
            font-size: 14px;
            line-height: 1.7;
            color: #fff5f8;
        }

        /* STATISTIC CARDS */

        .section-title {
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            border: 1px solid #f0e3e8;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(73, 50, 59, 0.09);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .card-icon {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            background: #fce6ee;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .card-icon.pending {
            background: #fff3e4;
            color: #c98225;
        }

        .card h3 {
            font-size: 15px;
            font-weight: 500;
            color: #927b85;
            margin-top: 18px;
        }

        .card .number {
            font-size: 36px;
            font-weight: 700;
            color: #bd416f;
            line-height: 1.3;
            margin-top: 5px;
        }

        .card-description {
            font-size: 12px;
            color: #927b85;
            margin-top: 8px;
        }

        /* INFORMATION */

        .content-box {
            margin-top: 28px;
            background: white;
            padding: 25px;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .content-box h2 {
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .content-box p {
            color: #806b75;
            font-size: 14px;
            line-height: 1.8;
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

            .cards {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 25px;
            }

            .notification-dropdown {
                right: auto;
                left: 0;
                width: 280px;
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

            <a href="{{ route('admin.dashboard') }}" class="active">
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

    <main class="main">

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
                                <p>Tidak ada pendaftaran yang menunggu.</p>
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

        <section class="welcome">

            <h2>Selamat Datang, Admin</h2>

            <p>
                Kelola pendaftaran toko, akun pemilik toko,
                dan data toko melalui dashboard DessertBloom.
            </p>

        </section>

        <h2 class="section-title">Statistik Dashboard</h2>

        <section class="cards">

            <div class="card">

                <div class="card-header">
                    <div class="card-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>
                </div>

                <h3>Total Toko</h3>

                <div class="number">
                    {{ $totalStores }}
                </div>

                <p class="card-description">
                    Jumlah toko yang terdaftar dalam sistem.
                </p>

            </div>

            <div class="card">

                <div class="card-header">
                    <div class="card-icon pending">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                </div>

                <h3>Pendaftaran Menunggu</h3>

                <div class="number">
                    {{ $pendingRegistrations }}
                </div>

                <p class="card-description">
                    Pendaftaran yang membutuhkan persetujuan Admin.
                </p>

            </div>

        </section>

        <section class="content-box">

            <h2>Informasi Dashboard</h2>

            <p>
                Melalui dashboard ini, Admin dapat memantau
                pendaftaran toko dessert, mengelola akun pemilik
                toko, serta mengelola data toko yang terdaftar
                pada platform DessertBloom.
            </p>

        </section>

    </main>

    <script>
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
    </script>

</body>
</html>