<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran - DessertBloom</title>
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

        .welcome {
            background: linear-gradient(120deg,#f48fb1,#ec407a);
            color: white;
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 9px;
        }

        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180,90,120,.07);
        }

        .card h3 {
            color: #ec407a;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f8e5ec;
        }

        .info {
            margin-bottom: 20px;
        }

        .info label {
            display: block;
            font-size: 12px;
            color: #a17c89;
            margin-bottom: 7px;
        }

        .info p {
            font-size: 14px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .pending {
            background: #fff3cd;
            color: #a87900;
        }

        .approved {
            background: #e1f5e8;
            color: #26834a;
        }

        .rejected {
            background: #ffe3e3;
            color: #c43b3b;
        }

        .notes {
            margin-top: 20px;
            background: #fff0f5;
            padding: 18px;
            border-radius: 12px;
        }

        .notes p {
            margin-top: 8px;
            line-height: 1.6;
            font-size: 14px;
        }

        /* Tombol Aksi */
        .action-buttons {
            margin-top: 25px;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .action-form {
            flex: 1;
            min-width: 250px;
        }

        .action-form textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #f0cbd9;
            border-radius: 10px;
            resize: vertical;
            font-family: Arial, sans-serif;
            margin-bottom: 10px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-approve {
            background: #28a45b;
        }

        .btn-reject {
            background: #dc4545;
        }

        .btn-approve:hover {
            background: #218548;
        }

        .btn-reject:hover {
            background: #bd3535;
        }

        .error-message {
            color: #dc4545;
            font-size: 13px;
            margin-bottom: 10px;
        }

        @media(max-width: 850px) {
            .content {
                grid-template-columns: 1fr;
            }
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
    <a href="{{ route('admin.dashboard') }}" >
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('admin.registrations.index') }}" class="active">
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
            <h1>Detail Pendaftaran</h1>
            <p>Informasi lengkap permohonan pendaftaran toko.</p>
        </div>

        <div class="admin-badge">
    👤 {{ auth()->user()->name }}
</div>
    </header>

    <a href="{{ route('admin.registrations.index') }}" class="back">
        ← Kembali ke Daftar Pendaftaran
    </a>

    <section class="welcome">
        <h2>{{ $registration->store_name }}</h2>
        <p>Detail informasi pendaftaran toko dessert.</p>
    </section>

    <section class="content">

        {{-- Informasi Toko --}}
        <div class="card">
            <h3>🏪 Informasi Toko</h3>

            <div class="info">
                <label>Nama Toko</label>
                <p>{{ $registration->store_name }}</p>
            </div>

            <div class="info">
                <label>Deskripsi Toko</label>
                <p>{{ $registration->description ?: 'Belum ada deskripsi.' }}</p>
            </div>

            <div class="info">
                <label>Alamat Toko</label>
                <p>{{ $registration->address }}</p>
            </div>

            <div class="info">
                <label>Nomor Telepon</label>
                <p>{{ $registration->phone }}</p>
            </div>
        </div>

        {{-- Informasi Pemilik --}}
        <div class="card">
            <h3>👤 Informasi Pemilik</h3>

            <div class="info">
                <label>Nama Pemilik</label>
                <p>{{ $registration->owner_name }}</p>
            </div>

            <div class="info">
                <label>Email Akun</label>
                <p>{{ $registration->user->email ?? '-' }}</p>
            </div>

            <div class="info">
                <label>Tanggal Pendaftaran</label>
                <p>{{ $registration->created_at->format('d F Y, H:i') }}</p>
            </div>

            <div class="info">
                <label>Status Pendaftaran</label>
                <span class="status {{ $registration->status }}">
                    {{ ucfirst($registration->status) }}
                </span>
            </div>

            {{-- Catatan Admin --}}
            @if ($registration->admin_notes)
                <div class="notes">
                    <strong>Catatan Admin</strong>
                    <p>{{ $registration->admin_notes }}</p>
                </div>
            @endif

            {{-- Tombol Aksi Pendaftaran --}}
            @if ($registration->status === 'pending')
                <div class="action-buttons">

                    {{-- Setujui Pendaftaran --}}
                    <form class="action-form"
                          action="{{ route('admin.registrations.approve', $registration->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menyetujui pendaftaran toko ini?')">
                        @csrf

                        <button type="submit" class="btn btn-approve">
                            Setujui Pendaftaran
                        </button>
                    </form>

                    {{-- Tolak Pendaftaran --}}
                    <form class="action-form"
                          action="{{ route('admin.registrations.reject', $registration->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menolak pendaftaran toko ini?')">
                        @csrf

                        <textarea name="admin_notes"
                                  required
                                  placeholder="Tuliskan alasan penolakan..."
                                  rows="3"></textarea>

                        @error('admin_notes')
                            <p class="error-message">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="btn btn-reject">
                            Tolak Pendaftaran
                        </button>
                    </form>

                </div>
            @endif

        </div>

    </section>

</main>

</body>
</html>
