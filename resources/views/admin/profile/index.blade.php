<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#faf7f8">

    <title>Profil Admin | DessertBloom</title>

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

        .logout-button i {
            width: 20px;
            text-align: center;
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

        /* HEADER */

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
            letter-spacing: -0.7px;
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
            color: #49323b;
        }

        .admin-role {
            font-size: 11px;
            color: #927b85;
        }

        /* PROFILE CONTAINER */

        .profile-container {
            background: white;
            border: 1px solid #f0e3e8;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 22px rgba(73, 50, 59, 0.05);
        }

        .profile-banner {
            height: 145px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(
                120deg,
                #df6793,
                #bd416f
            );
        }

        .profile-banner::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.09);
            right: -40px;
            top: -100px;
        }

        .profile-main {
            padding: 0 32px 32px;
        }

        /* PROFILE IDENTITY */

        .profile-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
            padding-top: 25px;
            padding-bottom: 28px;
            border-bottom: 1px solid #f1e7eb;
        }

        .profile-identity {
            display: flex;
            align-items: center;
            gap: 20px;
            min-width: 0;
        }

        .profile-avatar {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            border: 4px solid white;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 4px 14px rgba(189, 65, 111, 0.16);
        }

        .profile-heading {
            min-width: 0;
        }

        .profile-heading h2 {
            font-size: 22px;
            font-weight: 700;
            color: #49323b;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .profile-heading p {
            font-size: 13px;
            color: #927b85;
            margin-top: 5px;
            overflow-wrap: anywhere;
            line-height: 1.6;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #fff0f5;
            color: #bd416f;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 10px;
        }

        /* BUTTON EDIT */

        .btn-edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            text-decoration: none;
            padding: 12px 19px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(189, 65, 111, 0.15);
            transition: 0.2s;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(189, 65, 111, 0.22);
        }

        /* ACCOUNT INFORMATION */

        .account-section {
            padding-top: 27px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .section-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            background: #fff0f5;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .section-heading h3 {
            font-size: 18px;
            font-weight: 600;
            color: #49323b;
            line-height: 1.5;
        }

        .section-heading p {
            font-size: 12px;
            color: #927b85;
            margin-top: 3px;
            line-height: 1.6;
        }

        .information-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .information-row {
            background: #fffafb;
            border: 1px solid #f5e8ed;
            border-radius: 13px;
            padding: 18px;
            min-width: 0;
            transition: 0.2s;
        }

        .information-row:hover {
            background: #fff8fa;
            border-color: #edc5d4;
        }

        .information-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #927b85;
            font-size: 12px;
            font-weight: 500;
            margin-bottom: 9px;
        }

        .information-label i {
            color: #bd416f;
            font-size: 13px;
        }

        .information-value {
            font-size: 14px;
            font-weight: 600;
            color: #49323b;
            overflow-wrap: anywhere;
            line-height: 1.7;
        }

        /* ACCOUNT STATUS */

        .account-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .account-status.active {
            background: #e1f5e8;
            color: #26834a;
        }

        .account-status.inactive {
            background: #ffe3e3;
            color: #c43b3b;
        }

        /* PROFILE NOTE */

        .profile-note {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 15px 17px;
            margin-top: 23px;
            background: #fff8fa;
            border-left: 3px solid #df6793;
            border-radius: 5px 10px 10px 5px;
        }

        .profile-note i {
            color: #bd416f;
            font-size: 14px;
            margin-top: 3px;
            flex-shrink: 0;
        }

        .profile-note p {
            font-size: 12px;
            color: #927b85;
            line-height: 1.8;
        }

        /* SUCCESS POPUP */

        .success-overlay {
            position: fixed;
            inset: 0;
            background: rgba(45, 25, 34, 0.48);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        }

        .success-popup {
            width: 100%;
            max-width: 390px;
            background: white;
            padding: 35px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(80, 30, 50, 0.2);
            animation: popupIn 0.35s ease;
        }

        .success-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #eaf8ef;
            color: #2e9b5b;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }

        .success-popup h2 {
            color: #49323b;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .success-popup p {
            color: #987b85;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 22px;
        }

        .success-popup button {
            width: 100%;
            border: none;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            padding: 13px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes popupIn {
            from {
                opacity: 0;
                transform: scale(0.88) translateY(12px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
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

            .profile-main {
                padding-left: 25px;
                padding-right: 25px;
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

            .admin-badge {
                width: 100%;
            }

            .profile-top {
                align-items: flex-start;
                flex-direction: column;
                gap: 20px;
            }

            .btn-edit {
                width: 100%;
            }

            .information-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 450px) {
            .main {
                padding: 15px;
            }

            .header h1 {
                font-size: 23px;
            }

            .profile-banner {
                height: 95px;
            }

            .profile-main {
                padding-left: 18px;
                padding-right: 18px;
            }

            .profile-identity {
                align-items: flex-start;
                gap: 13px;
            }

            .profile-avatar {
                width: 72px;
                height: 72px;
                font-size: 27px;
            }

            .profile-heading h2 {
                font-size: 17px;
            }

            .profile-heading p {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    {{-- NOTIFIKASI BERHASIL --}}

    @if(session('success'))
        <div class="success-overlay" id="successPopup">

            <div class="success-popup">

                <div class="success-icon">
                    <i class="fa-solid fa-check"></i>
                </div>

                <h2>Berhasil Diperbarui!</h2>

                <p>{{ session('success') }}</p>

                <button type="button" onclick="closeSuccessPopup()">
                    OK, Mengerti
                </button>

            </div>

        </div>
    @endif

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

            <a href="{{ route('admin.manajemen-toko.index') }}">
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
            <a href="{{ route('admin.profile.index') }}" class="active">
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
                <h1>Profil Admin</h1>

                <p>
                    Kelola informasi dan detail akun administrator DessertBloom.
                </p>
            </div>

            <div class="admin-badge">

                <div class="admin-avatar">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>

                    <div class="admin-name">
                        {{ $admin->name }}
                    </div>

                    <div class="admin-role">
                        Administrator
                    </div>

                </div>

            </div>

        </header>

        {{-- PROFILE CONTENT --}}

        <section class="profile-container">

            <div class="profile-banner"></div>

            <div class="profile-main">

                {{-- IDENTITAS ADMIN --}}

                <div class="profile-top">

                    <div class="profile-identity">

                        <div class="profile-avatar">
                            {{ strtoupper(substr($admin->name, 0, 1)) }}
                        </div>

                        <div class="profile-heading">

                            <h2>{{ $admin->name }}</h2>

                            <p>{{ $admin->email }}</p>

                            <span class="role-badge">
                                <i class="fa-solid fa-shield-halved"></i>
                                Admin Utama
                            </span>

                        </div>

                    </div>

                    <a href="{{ route('admin.profile.edit') }}"
                       class="btn-edit">

                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit Profil

                    </a>

                </div>

                {{-- INFORMASI AKUN --}}

                <div class="account-section">

                    <div class="section-heading">

                        <div class="section-icon">
                            <i class="fa-solid fa-id-card"></i>
                        </div>

                        <div>

                            <h3>Informasi Akun</h3>

                            <p>
                                Detail informasi administrator yang terdaftar
                                pada sistem.
                            </p>

                        </div>

                    </div>

                    <div class="information-list">

                        {{-- NAMA ADMIN --}}

                        <div class="information-row">

                            <div class="information-label">
                                <i class="fa-solid fa-user"></i>
                                Nama Admin
                            </div>

                            <div class="information-value">
                                {{ $admin->name }}
                            </div>

                        </div>

                        {{-- EMAIL ADMIN --}}

                        <div class="information-row">

                            <div class="information-label">
                                <i class="fa-solid fa-envelope"></i>
                                Email Admin
                            </div>

                            <div class="information-value">
                                {{ $admin->email }}
                            </div>

                        </div>

                        {{-- JABATAN --}}

                        <div class="information-row">

                            <div class="information-label">
                                <i class="fa-solid fa-user-shield"></i>
                                Jabatan
                            </div>

                            <div class="information-value">
                                Admin Utama
                            </div>

                        </div>

                        {{-- STATUS AKUN --}}

                        <div class="information-row">

                            <div class="information-label">
                                <i class="fa-solid fa-circle-check"></i>
                                Status Akun
                            </div>

                            <div class="information-value">

                                @if($admin->is_active)

                                    <span class="account-status active">
                                        <i class="fa-solid fa-circle-check"></i>
                                        Aktif
                                    </span>

                                @else

                                    <span class="account-status inactive">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        Tidak Aktif
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

                {{-- INFORMASI TAMBAHAN --}}

                <div class="profile-note">

                    <i class="fa-solid fa-circle-info"></i>

                    <p>
                        Pastikan informasi akun administrator selalu benar
                        dan terbaru. Gunakan tombol Edit Profil apabila
                        ingin memperbarui informasi akun.
                    </p>

                </div>

            </div>

        </section>

    </main>

    <script>
        function closeSuccessPopup() {
            const popup = document.getElementById('successPopup');

            if (popup) {
                popup.style.opacity = '0';

                setTimeout(function () {
                    popup.remove();
                }, 200);
            }
        }
    </script>

</body>
</html>