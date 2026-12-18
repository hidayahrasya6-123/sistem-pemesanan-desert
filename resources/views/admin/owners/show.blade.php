<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Akun Pemilik Toko - DessertBloom</title>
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
            margin-bottom: 25px;
        }

        .header p {
            color: #a17c89;
            margin-top: 8px;
        }

        .admin-badge {
            background: white;
            padding: 12px 20px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
            font-weight: bold;
            color: #593b45;
        }

        .back {
            display: inline-block;
            text-decoration: none;
            color: #ec407a;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180,90,120,.07);
            max-width: 850px;
        }

        .card h2 {
            color: #ec407a;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f8e5ec;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 30px;
        }

        .avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #fce0eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .profile h3 {
            margin-bottom: 7px;
        }

        .profile p {
            color: #a17c89;
            font-size: 14px;
        }

        .info {
            padding: 17px 0;
            border-bottom: 1px solid #f8e5ec;
        }

        .info label {
            display: block;
            color: #a17c89;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .info p {
            font-size: 15px;
        }

        .store-name {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #593b45;
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .store-name:last-child {
            margin-bottom: 0;
        }

        .store-name i {
            color: #ec407a;
        }

        .no-store {
            color: #a17c89;
            font-size: 14px;
            font-style: italic;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .active-status {
            background: #e1f5e8;
            color: #26834a;
        }

        .inactive-status {
            background: #ffe3e3;
            color: #c43b3b;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 13px 20px;
            border-radius: 10px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-back {
            background: #fce0eb;
            color: #d63370;
        }

        .btn-activate {
            background: #28a45b;
            color: white;
        }

        .btn-deactivate {
            background: #dc4545;
            color: white;
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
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
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🍰 DessertBloom</div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">
            🏠 Dashboard
        </a>

        <a href="{{ route('admin.registrations.index') }}">
            📝 Pendaftaran Toko
        </a>

        <a href="{{ route('admin.owners.index') }}" class="active">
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
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </button>
    </form>
</aside>

<main class="main">

    <header class="header">
        <div>
            <h1>Detail Akun Pemilik Toko</h1>
            <p>Informasi lengkap akun pemilik toko.</p>
        </div>

        <div class="admin-badge">
            👤 {{ auth()->user()->name }}
        </div>
    </header>

    <a href="{{ route('admin.owners.index') }}" class="back">
        ← Kembali ke Daftar Akun
    </a>

    @if (session('success'))
        <div class="alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    <section class="card">

        <h2>Informasi Akun</h2>

        <div class="profile">
            <div class="avatar">👤</div>

            <div>
                <h3>{{ $owner->name }}</h3>
                <p>Pemilik Toko DessertBloom</p>
            </div>
        </div>

        <div class="info">
            <label>Nama Pemilik</label>
            <p>{{ $owner->name }}</p>
        </div>

        <div class="info">
            <label>Email</label>
            <p>{{ $owner->email }}</p>
        </div>

        <div class="info">
            <label>Role Akun</label>
            <p>{{ ucfirst(str_replace('_', ' ', $owner->role)) }}</p>
        </div>

        <div class="info">
            <label>Tanggal Bergabung</label>
            <p>{{ $owner->created_at->format('d F Y, H:i') }}</p>
        </div>

        <div class="info">
            <label>Status Akun</label>

            @if ($owner->is_active)
                <span class="status active-status">Aktif</span>
            @else
                <span class="status inactive-status">Nonaktif</span>
            @endif
        </div>

        {{-- Informasi nama toko yang dimiliki --}}
        <div class="info">
            <label>Nama Toko yang Dimiliki</label>

            @forelse ($owner->stores as $store)
                <div class="store-name">
                    <i class="fa-solid fa-store"></i>
                    {{ $store->store_name }}
                </div>
            @empty
                <p class="no-store">Pemilik ini belum memiliki toko.</p>
            @endforelse
        </div>

        <div class="actions">

            <a href="{{ route('admin.owners.index') }}"
               class="btn btn-back">
                Kembali
            </a>

            <form action="{{ route('admin.owners.toggleStatus', $owner->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin mengubah status akun ini?')">
                @csrf

                @if ($owner->is_active)
                    <button type="submit" class="btn btn-deactivate">
                        Nonaktifkan Akun
                    </button>
                @else
                    <button type="submit" class="btn btn-activate">
                        Aktifkan Akun
                    </button>
                @endif
            </form>

        </div>

    </section>

</main>

</body>
</html>
