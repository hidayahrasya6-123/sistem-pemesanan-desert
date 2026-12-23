
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - DessertBloom</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FFF7FA;
            color: #6D3B48;
        }

        .main {
            margin-left: 255px;
            padding: 38px 40px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            color: #EC407A;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .page-header p {
            color: #987783;
            font-size: 13px;
        }

        .success-message {
            background: #E8F8EE;
            color: #247A45;
            padding: 14px 18px;
            border-radius: 13px;
            margin-bottom: 22px;
            font-size: 13px;
            border: 1px solid #C8EBD4;
        }

        .profile-card {
            background: white;
            border-radius: 22px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(236, 64, 122, 0.07);
            border: 1px solid #FCE4EC;
            max-width: 950px;
        }

        .profile-top {
            display: flex;
            align-items: center;
            gap: 22px;
            padding-bottom: 28px;
            border-bottom: 1px solid #FCE4EC;
            margin-bottom: 28px;
        }

        .profile-avatar {
            width: 90px;
            height: 90px;
            min-width: 90px;
            border-radius: 25px;
            background: linear-gradient(135deg, #F8BBD0, #EC407A);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: 800;
            box-shadow: 0 8px 18px #EC407A30;
        }

        .profile-name {
            font-size: 22px;
            font-weight: 800;
            color: #6D3B48;
            margin-bottom: 7px;
            overflow-wrap: anywhere;
        }

        .profile-email {
            color: #A17D87;
            font-size: 13px;
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .profile-role {
            display: inline-block;
            background: #FFF0F5;
            color: #EC407A;
            padding: 7px 15px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 18px;
            color: #6D3B48;
        }

        .profile-info {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .info-item {
            background: #FFF8FA;
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #FCE4EC;
        }

        .info-item small {
            display: block;
            color: #A17D87;
            font-size: 11px;
            margin-bottom: 9px;
        }

        .info-item strong {
            display: block;
            color: #6D3B48;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .status-active {
            color: #219653 !important;
        }

        .status-inactive {
            color: #D9534F !important;
        }

        .profile-actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            flex-wrap: wrap;
        }

        .btn {
            text-decoration: none;
            padding: 13px 21px;
            border-radius: 12px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
        }

        .btn-edit {
            background: linear-gradient(135deg, #F48FB1, #EC407A);
            color: white;
            box-shadow: 0 5px 14px #EC407A30;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px #EC407A40;
        }

        .btn-back {
            background: #FFF0F5;
            color: #EC407A;
        }

        .btn-back:hover {
            background: #FCE0EA;
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 25px 16px;
            }

            .profile-card {
                padding: 22px;
            }

            .profile-top {
                align-items: flex-start;
                gap: 15px;
            }

            .profile-avatar {
                width: 68px;
                height: 68px;
                min-width: 68px;
                border-radius: 20px;
                font-size: 29px;
            }

            .profile-name {
                font-size: 18px;
            }
        }

        @media(max-width: 480px) {
            .profile-info {
                grid-template-columns: 1fr;
            }

            .profile-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('layouts.pemilik-sidebar')

    <main class="main">

        <div class="page-header">
            <h1>👤 Profil Saya</h1>
            <p>Kelola informasi akun pemilik toko DessertBloom.</p>
        </div>

        @if(session('success'))
            <div class="success-message">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="profile-card">

            <div class="profile-top">
                <div class="profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div>
                    <div class="profile-name">{{ $user->name }}</div>
                    <div class="profile-email">{{ $user->email }}</div>
                    <span class="profile-role">🍰 Pemilik Toko</span>
                </div>
            </div>

            <h3 class="section-title">Informasi Akun</h3>

            <div class="profile-info">

                <div class="info-item">
                    <small>Nama Lengkap</small>
                    <strong>{{ $user->name }}</strong>
                </div>

                <div class="info-item">
                    <small>Email</small>
                    <strong>{{ $user->email }}</strong>
                </div>

                <div class="info-item">
                    <small>Jenis Akun</small>
                    <strong>Pemilik Toko</strong>
                </div>

                <div class="info-item">
                    <small>Status Akun</small>
                    <strong class="{{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                        {{ $user->is_active ? '● Aktif' : '● Tidak Aktif' }}
                    </strong>
                </div>

            </div>

            <div class="profile-actions">
                <a href="{{ route('pemilik.profil.edit') }}" class="btn btn-edit">
                    ✏️ Edit Profil
                </a>

                <a href="{{ route('pemilik.dashboard') }}" class="btn btn-back">
                    ← Kembali ke Dashboard
                </a>
            </div>

        </div>

    </main>

</body>
</html>
