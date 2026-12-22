
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran | DessertBloom</title>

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

        /* SIDEBAR - SAMA DENGAN HALAMAN PENDAFTARAN */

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

        /* BACK BUTTON */

        .back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 11px 17px;
    background: #bd416f;
    color: white;
    border-radius: 10px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 22px;
    transition: 0.2s;
    box-shadow: 0 4px 12px rgba(189, 65, 111, 0.12);
}

.back:hover {
    background: #a93260;
    color: white;
    transform: translateY(-2px);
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

        /* DETAIL CONTENT */

        .content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            align-items: start;
        }

        .card {
            background: white;
            padding: 25px;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 18px;
            margin-bottom: 22px;
            border-bottom: 1px solid #f0e3e8;
        }

        .card-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #fce6ee;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .card-header h3 {
            font-size: 17px;
            font-weight: 600;
            color: #49323b;
        }

        .info {
            margin-bottom: 21px;
        }

        .info:last-child {
            margin-bottom: 0;
        }

        .info label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #927b85;
            margin-bottom: 7px;
        }

        .info p {
            font-size: 13px;
            font-weight: 500;
            color: #49323b;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        /* STATUS */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .pending {
            background: #fff3e4;
            color: #c98225;
        }

        .approved {
            background: #e1f5e8;
            color: #26834a;
        }

        .rejected {
            background: #ffe3e3;
            color: #c43b3b;
        }

        /* ADMIN NOTES */

        .notes {
            margin-top: 22px;
            background: #fff0f5;
            border: 1px solid #f0e3e8;
            padding: 18px;
            border-radius: 12px;
        }

        .notes strong {
            font-size: 13px;
            color: #bd416f;
        }

        .notes p {
            margin-top: 8px;
            line-height: 1.7;
            font-size: 13px;
            color: #69545d;
            overflow-wrap: anywhere;
        }

        /* ACTION BUTTONS */

        .action-buttons {
            margin-top: 25px;
            padding-top: 22px;
            border-top: 1px solid #f0e3e8;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .action-form {
            width: 100%;
        }

        .action-form textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #f0cbd9;
            border-radius: 10px;
            resize: vertical;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #49323b;
            margin-bottom: 11px;
            outline: none;
            transition: 0.2s;
        }

        .action-form textarea:focus {
            border-color: #bd416f;
            box-shadow: 0 0 0 3px rgba(189, 65, 111, 0.08);
        }

        .action-form textarea::placeholder {
            color: #a88c98;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            padding: 12px 19px;
            border-radius: 10px;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-approve {
            background: #299b60;
        }

        .btn-approve:hover {
            background: #21804e;
            transform: translateY(-2px);
        }

        .btn-reject {
            background: #d94c58;
        }

        .btn-reject:hover {
            background: #bd3545;
            transform: translateY(-2px);
        }

        .error-message {
            color: #c43b3b;
            font-size: 12px;
            margin-bottom: 10px;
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

            .content {
                grid-template-columns: 1fr;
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
                <h1>Detail Pendaftaran</h1>
                <p>Informasi lengkap permohonan pendaftaran toko.</p>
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

        {{-- TOMBOL KEMBALI --}}

        <a href="{{ route('admin.registrations.index') }}" class="back">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Daftar Pendaftaran
        </a>

        {{-- WELCOME SECTION --}}

        <section class="welcome">

            <h2>{{ $registration->store_name }}</h2>

            <p>
                Detail informasi pendaftaran toko dessert.
            </p>

        </section>

        {{-- DETAIL PENDAFTARAN --}}

        <section class="content">

            {{-- INFORMASI TOKO --}}

            <div class="card">

                <div class="card-header">

                    <div class="card-icon">
                        <i class="fa-solid fa-store"></i>
                    </div>

                    <h3>Informasi Toko</h3>

                </div>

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

            {{-- INFORMASI PEMILIK --}}

            <div class="card">

                <div class="card-header">

                    <div class="card-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <h3>Informasi Pemilik</h3>

                </div>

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

                        @if ($registration->status === 'pending')
                            <i class="fa-solid fa-clock"></i>
                        @elseif ($registration->status === 'approved')
                            <i class="fa-solid fa-circle-check"></i>
                        @elseif ($registration->status === 'rejected')
                            <i class="fa-solid fa-circle-xmark"></i>
                        @endif

                        {{ ucfirst($registration->status) }}

                    </span>
                </div>

                {{-- CATATAN ADMIN --}}

                @if ($registration->admin_notes)

                    <div class="notes">

                        <strong>
                            <i class="fa-solid fa-note-sticky"></i>
                            Catatan Admin
                        </strong>

                        <p>{{ $registration->admin_notes }}</p>

                    </div>

                @endif

                {{-- TOMBOL AKSI PENDAFTARAN --}}

                @if ($registration->status === 'pending')

                    <div class="action-buttons">

                        {{-- SETUJUI PENDAFTARAN --}}

                        <form class="action-form"
                              action="{{ route('admin.registrations.approve', $registration->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menyetujui pendaftaran toko ini?')">

                            @csrf

                            <button type="submit" class="btn btn-approve">
                                <i class="fa-solid fa-check"></i>
                                Setujui Pendaftaran
                            </button>

                        </form>

                        {{-- TOLAK PENDAFTARAN --}}

                        <form class="action-form"
                              action="{{ route('admin.registrations.reject', $registration->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menolak pendaftaran toko ini?')">

                            @csrf

                            <textarea name="admin_notes"
                                      required
                                      placeholder="Tuliskan alasan penolakan..."
                                      rows="3">{{ old('admin_notes') }}</textarea>

                            @error('admin_notes')
                                <p class="error-message">{{ $message }}</p>
                            @enderror

                            <button type="submit" class="btn btn-reject">
                                <i class="fa-solid fa-xmark"></i>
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
