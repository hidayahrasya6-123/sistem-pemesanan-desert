
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - DessertBloom</title>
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
            left: 0;
            top: 0;
            background: white;
            padding: 30px 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            z-index: 5;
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
            transition: 0.3s;
        }

        .btn-edit:hover {
            background: #d63370;
            transform: translateY(-2px);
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

        /* POPUP BERHASIL */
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
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(80, 30, 50, 0.2);
            animation: popupIn 0.35s ease;
        }

        .success-icon {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: #fce0eb;
            color: #ec407a;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 42px;
            margin: 0 auto 22px;
        }

        .success-popup h2 {
            color: #593b45;
            font-size: 23px;
            margin-bottom: 12px;
        }

        .success-popup p {
            color: #987b85;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .success-popup button {
            width: 100%;
            border: none;
            background: linear-gradient(135deg, #ec407a, #d63370);
            color: white;
            padding: 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .success-popup button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(236, 64, 122, 0.25);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes popupIn {
            from {
                opacity: 0;
                transform: scale(0.85) translateY(15px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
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

        @media (max-width: 550px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .logo {
                font-size: 0;
                text-align: center;
            }

            .logo:first-letter {
                font-size: 25px;
            }

            .menu a {
                justify-content: center;
                padding: 14px 5px;
            }

            .menu a span {
                display: none;
            }

            .logout-button {
                text-align: center;
                font-size: 0;
            }

            .logout-button i {
                font-size: 17px;
            }

            .main {
                margin-left: 70px;
                padding: 18px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .header h1 {
                font-size: 22px;
            }

            .content {
                padding: 18px;
            }

            .profile-card {
                gap: 15px;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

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

        <a href="{{ route('admin.stores.index') }}">
            <i class="fa-solid fa-store"></i>
            <span>Data Toko</span>
        </a>

        <a href="{{ route('admin.profile.index') }}" class="active">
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

    <div class="header">
        <h1>Profil Admin</h1>

        <div class="admin-badge">
            <i class="fa-solid fa-user"></i>
            {{ $admin->name }}
        </div>
    </div>

    <div class="content">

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
            <i class="fa-solid fa-pen-to-square"></i>
            Edit Profil
        </a>

    </div>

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
