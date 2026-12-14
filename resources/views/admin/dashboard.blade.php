<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - DessertBloom</title>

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
            background: #fff;
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
            box-shadow: 4px 0 20px rgba(180, 90, 120, 0.08);
        }

        .logo {
            color: #ec407a;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #765b64;
            padding: 14px 16px;
            margin-bottom: 9px;
            border-radius: 12px;
            transition: 0.3s;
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

        .header h1 {
            font-size: 28px;
        }

        .header p {
            color: #a17c89;
            margin-top: 7px;
        }

        .admin-badge {
            background: white;
            padding: 12px 20px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
        }

        .welcome {
            background: linear-gradient(120deg, #f48fb1, #ec407a);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
        }

        .card .icon {
            font-size: 28px;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 14px;
            color: #a17c89;
            margin-bottom: 12px;
        }

        .card .number {
            font-size: 30px;
            font-weight: bold;
            color: #ec407a;
        }

        .content-box {
            margin-top: 30px;
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
        }

        .content-box h2 {
            margin-bottom: 12px;
        }

        .content-box p {
            color: #a17c89;
            line-height: 1.7;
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

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">🍰 DessertBloom</div>

        <nav class="menu">
            <a href="{{ route('admin.dashboard') }}" class="active">
                🏠 Dashboard
            </a>

            <a href="{{ route('admin.registrations.index') }}">
                📝 Pendaftaran Toko
            </a>

            <a href="{{ route('admin.owners.index') }}">
                👥 Akun Pemilik Toko
            </a>

            <a href="{{ route('admin.stores.index') }}">
                🏪 Data Toko
            </a>

            <a href="{{ route('admin.profile.index') }}">
                👤 Profil Admin
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf

            <button type="submit" class="logout-button">
                🚪 Logout
            </button>
        </form>
    </aside>

    <main class="main">

        <header class="header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang di halaman pengelolaan DessertBloom.</p>
            </div>

            <div class="admin-badge">
                👤 {{ auth()->user()->name }}
            </div>
        </header>

        <section class="welcome">
            <h2>Halo, Admin! 👋</h2>
            <p>Kelola seluruh aktivitas toko dessert dengan mudah melalui satu dashboard.</p>
        </section>

        <section class="cards">

            <div class="card">
                <div class="icon">🏪</div>
                <h3>Total Toko</h3>
                <div class="number">{{ $totalStores }}</div>
            </div>

            <div class="card">
                <div class="icon">📝</div>
                <h3>Pendaftaran Menunggu</h3>
                <div class="number">{{ $pendingRegistrations }}</div>
            </div>

            <div class="card">
                <div class="icon">👥</div>
                <h3>Total Pemilik Toko</h3>
                <div class="number">{{ $totalOwners }}</div>
            </div>

        </section>

        <section class="content-box">
            <h2>Informasi Dashboard</h2>
            <p>
                Melalui dashboard ini, Admin Utama dapat memantau pendaftaran
                toko dessert, mengelola akun pemilik toko, serta mengelola
                data toko yang terdaftar di platform DessertBloom.
            </p>
        </section>

    </main>

</body>
</html>
