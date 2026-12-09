<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - DessertBloom</title>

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
            left: 0;
            top: 0;
            background: white;
            padding: 30px 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }

        .logo {
            color: #ec407a;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #765b64;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 9px;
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
            gap: 15px;
        }

        .header h1 {
            font-size: 26px;
        }

        .admin-badge {
            background: white;
            padding: 13px 20px;
            border-radius: 14px;
            font-weight: bold;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .profile-card {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 25px;
            background: #fff5f8;
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #fce0eb;
            color: #d63370;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            font-weight: bold;
            flex-shrink: 0;
        }

        .profile-info h2 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .profile-info p {
            color: #987b85;
            margin-bottom: 10px;
        }

        .role {
            display: inline-block;
            background: #fce0eb;
            color: #d63370;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .section-title {
            font-size: 19px;
            color: #d63370;
            margin-bottom: 20px;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .detail-item {
            background: #fff5f8;
            padding: 18px;
            border-radius: 12px;
        }

        .detail-item label {
            display: block;
            color: #987b85;
            font-size: 13px;
            margin-bottom: 9px;
        }

        .detail-item p {
            font-size: 15px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .btn-edit {
            display: inline-block;
            background: #ec407a;
            color: white;
            text-decoration: none;
            padding: 13px 23px;
            border-radius: 10px;
            font-weight: bold;
            margin-top: 25px;
        }

        .btn-edit:hover {
            background: #d63370;
        }

        .alert-success {
            background: #d9f5e5;
            color: #218653;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .profile-card {
                align-items: flex-start;
                flex-direction: column;
            }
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
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="logo">🍰 DessertBloom</div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('admin.registrations.index') }}">📝 Pendaftaran Toko</a>
        <a href="{{ route('admin.owners.index') }}">👥 Akun Pemilik Toko</a>
        <a href="{{ route('admin.stores.index') }}">🏪 Data Toko</a>
        <a href="{{ route('admin.orders.index') }}">📦 Seluruh Pesanan</a>
        <a href="{{ route('admin.profile.index') }}" class="active">👤 Profil Admin</a>
    </nav>
    <form action="{{ route('logout') }}" method="POST" class="logout-form">
    @csrf

    <button type="submit" class="logout-button">
        🚪 Logout
    </button>
</form>
</aside>

<main class="main">

    <div class="header">
        <h1>Profil Admin</h1>

        <div class="admin-badge">
            👤 {{ $admin->name }}
        </div>
    </div>

    <div class="content">

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="profile-card">
            <div class="avatar">
                {{ strtoupper(substr($admin->name, 0, 1)) }}
            </div>

            <div class="profile-info">
                <h2>{{ $admin->name }}</h2>
                <p>{{ $admin->email }}</p>
                <span class="role">Admin Utama</span>
            </div>
        </div>

        <h2 class="section-title">Informasi Akun</h2>

        <div class="detail-grid">
            <div class="detail-item">
                <label>Nama Admin</label>
                <p>{{ $admin->name }}</p>
            </div>

            <div class="detail-item">
                <label>Email Admin</label>
                <p>{{ $admin->email }}</p>
            </div>

            <div class="detail-item">
                <label>Jabatan</label>
                <p>Admin Utama</p>
            </div>

            <div class="detail-item">
                <label>Status Akun</label>
                <p>{{ $admin->is_active ? 'Aktif' : 'Tidak Aktif' }}</p>
            </div>
        </div>

        <a href="{{ route('admin.profile.edit') }}" class="btn-edit">
            ✏️ Edit Profil
        </a>

    </div>

</main>

</body>
</html>
