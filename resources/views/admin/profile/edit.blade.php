<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fffaf5">
    <title>Edit Profil Admin | DessertBloom</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #fffaf5;
            color: #49323b;
        }

        /* SIDEBAR - DISESUAIKAN DENGAN HALAMAN OWNERS */
        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            padding: 28px 18px;
            border-right: 1px solid #f0e3e8;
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
            min-width: 44px;
            border-radius: 14px;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            box-shadow: 0 5px 12px rgba(189, 65, 111, .2);
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-text h2 {
            font-size: 21px;
            font-weight: 700;
            color: #bd416f;
            letter-spacing: -.8px;
            line-height: 1.3;
            white-space: nowrap;
        }

        .brand-text span {
            font-size: 11px;
            color: #9c8790;
            font-weight: 500;
            line-height: 1.5;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 600;
            color: #a18b94;
            letter-spacing: 1.5px;
            padding: 0 14px;
            margin-bottom: 15px;
            text-transform: uppercase;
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
            text-decoration: none;
            color: #765b64;
            padding: 14px 16px;
            border-radius: 12px;
            transition: .25s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .menu a i {
            width: 20px;
            min-width: 20px;
            text-align: center;
            font-size: 17px;
            color: #d889a6;
        }

        .menu a:hover,
        .menu a.active {
            background: #fce6ee;
            color: #bd416f;
        }

        .menu a.active i {
            color: #bd416f;
        }

        .logout-form {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #f3e5ea;
        }

        .logout-button {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border: none;
            border-radius: 12px;
            background: #fff3f7;
            color: #bd416f;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: .25s;
        }

        .logout-button i {
            width: 20px;
            min-width: 20px;
            text-align: center;
            font-size: 17px;
        }

        .logout-button:hover {
            background: #bd416f;
            color: white;
        }

        /* MAIN */
        .main {
            margin-left: 255px;
            min-height: 100vh;
            padding: 35px;
        }

        /* HEADER */
        .header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #49323b;
        }

        .header p {
            color: #a17c89;
            font-size: 14px;
            margin-top: 5px;
        }

        .admin-badge {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            border: 1px solid #f2e5ea;
            padding: 9px 16px 9px 10px;
            border-radius: 13px;
            box-shadow: 0 4px 15px rgba(180, 90, 120, .05);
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

        .admin-info strong {
            display: block;
            color: #49323b;
            font-size: 14px;
            font-weight: 700;
        }

        .admin-info span {
            display: block;
            color: #a17c89;
            font-size: 11px;
            margin-top: 2px;
        }

        /* FORM CARD */
        .content {
            width: 100%;
            background: #fff;
            padding: 35px 40px;
            border-radius: 18px;
            border: 1px solid #f2e8ec;
            box-shadow: 0 6px 25px rgba(180, 90, 120, .06);
        }

        .content-heading {
            margin-bottom: 30px;
            padding-bottom: 22px;
            border-bottom: 1px solid #f5e8ee;
        }

        .heading-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .heading-icon {
            width: 42px;
            height: 42px;
            min-width: 42px;
            border-radius: 12px;
            background: #fce6ee;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .content-heading h2 {
            color: #49323b;
            font-size: 17px;
            font-weight: 700;
        }

        .content-heading p {
            color: #a17c89;
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.7;
        }

        /* ERROR */
        .alert-error {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #fff0f0;
            color: #bd3c3c;
            border: 1px solid #f6d5d5;
            padding: 15px 17px;
            border-radius: 11px;
            margin-bottom: 25px;
            font-size: 12px;
        }

        .alert-error > i {
            margin-top: 2px;
            font-size: 15px;
        }

        .alert-error strong {
            font-size: 13px;
        }

        .alert-error ul {
            padding-left: 17px;
            margin-top: 7px;
            line-height: 1.8;
        }

        /* FORM */
        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #59414b;
            margin-bottom: 10px;
        }

        .form-group label i {
            color: #d889a6;
            font-size: 13px;
        }

        .form-group input {
            width: 100%;
            height: 50px;
            padding: 0 16px;
            border: 1px solid #f0dce5;
            border-radius: 10px;
            background: #fffdfd;
            font-size: 13px;
            outline: none;
            color: #49323b;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #df6793;
            box-shadow: 0 0 0 3px rgba(223, 103, 147, .1);
            background: #fff;
        }

        .form-group input::placeholder {
            color: #b69ba5;
        }

        .form-group input.is-invalid {
            border-color: #d95353;
            background: #fffafa;
        }

        .field-error {
            display: block;
            margin-top: 7px;
            color: #c43b3b;
            font-size: 11px;
        }

        .form-group small {
            display: block;
            margin-top: 7px;
            color: #a17c89;
            font-size: 11px;
            line-height: 1.6;
        }

        /* PASSWORD */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            cursor: pointer;
            color: #987b85;
            font-size: 14px;
            transition: .2s;
        }

        .toggle-password:hover {
            color: #bd416f;
        }

        /* PASSWORD INFO */
        .password-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            background: #fff4f7;
            border: 1px solid #f7e2eb;
            padding: 17px 19px;
            border-radius: 11px;
            color: #765b64;
            font-size: 12px;
            margin: 28px 0;
            line-height: 1.8;
        }

        .password-info > i {
            color: #df6793;
            font-size: 16px;
            margin-top: 2px;
        }

        .password-info strong {
            display: block;
            color: #bd416f;
            font-size: 13px;
            margin-bottom: 3px;
        }

        /* BUTTONS */
        .button-group {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 32px;
            padding-top: 25px;
            border-top: 1px solid #f5e8ee;
        }

        .btn-save,
        .btn-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            padding: 13px 23px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .25s;
        }

        .btn-save {
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            box-shadow: 0 5px 12px rgba(189, 65, 111, .15);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 17px rgba(189, 65, 111, .22);
        }

        .btn-back {
            background: #fce6ee;
            color: #bd416f;
        }

        .btn-back:hover {
            background: #f7d4e1;
        }

        /* SUCCESS POPUP */
        .success-overlay {
            position: fixed;
            inset: 0;
            background: rgba(45, 25, 34, .48);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
            animation: fadeIn .3s ease;
        }

        .success-popup {
            width: 100%;
            max-width: 380px;
            background: white;
            padding: 35px 28px;
            border-radius: 21px;
            text-align: center;
            box-shadow: 0 15px 50px rgba(80, 30, 50, .2);
            animation: popupShow .3s ease;
        }

        .success-icon {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #eaf8ef;
            color: #2e9b5b;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            margin: 0 auto 20px;
        }

        .success-popup h3 {
            color: #49323b;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .success-popup p {
            color: #987b85;
            font-size: 12px;
            line-height: 1.8;
        }

        .success-popup button {
            margin-top: 23px;
            width: 100%;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            border: none;
            padding: 13px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: .25s;
        }

        .success-popup button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(189, 65, 111, .2);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes popupShow {
            from {
                opacity: 0;
                transform: scale(.85) translateY(12px);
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
                padding: 30px;
            }

            .content {
                padding: 30px;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                width: 100%;
                height: auto;
                min-height: auto;
                position: relative;
                padding: 22px 18px;
            }

            .brand {
                margin-bottom: 25px;
            }

            .menu {
                gap: 5px;
            }

            .menu a {
                padding: 12px 14px;
                font-size: 13px;
            }

            .logout-form {
                margin-top: 18px;
            }

            .main {
                margin-left: 0;
                padding: 25px 18px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
                margin-bottom: 23px;
            }

            .header h1 {
                font-size: 24px;
            }

            .content {
                padding: 25px 20px;
            }
        }

        @media (max-width: 480px) {
            .button-group {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-save,
            .btn-back {
                width: 100%;
            }

            .content-heading p {
                font-size: 11px;
            }

            .success-popup {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

@if(session('success'))
    <div class="success-overlay" id="successPopup">
        <div class="success-popup">
            <div class="success-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h3>Berhasil Diperbarui!</h3>
            <p>{{ session('success') }}</p>

            <button type="button" onclick="closeSuccessPopup()">
                OK, Mengerti
            </button>
        </div>
    </div>
@endif

<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-cake-candles"></i>
        </div>

        <div class="brand-text">
            <h2>DessertBloom</h2>
            <span>Admin Panel</span>
        </div>
    </div>

    <div class="menu-label">Menu Utama</div>

    <nav class="menu">

    <a href="{{ route('admin.dashboard') }}">
        <i class="fa-solid fa-chart-pie"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('admin.manajemen-toko.index', ['tab' => 'stores']) }}">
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

    <form action="{{ route('logout') }}" method="POST" class="logout-form">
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
            <h1>Edit Profil Admin</h1>
            <p>Perbarui informasi akun administrator DessertBloom.</p>
        </div>

        <div class="admin-badge">
            <div class="admin-avatar">
                <i class="fa-solid fa-user-shield"></i>
            </div>

            <div class="admin-info">
                <strong>{{ $admin->name }}</strong>
                <span>Administrator</span>
            </div>
        </div>
    </header>

    <section class="content">

        <div class="content-heading">
            <div class="heading-title">
                <div class="heading-icon">
                    <i class="fa-solid fa-user-pen"></i>
                </div>

                <h2>Ubah Informasi Akun</h2>
            </div>

            <p>
                Perbarui informasi akun administrator dengan data yang benar.
                Pastikan seluruh perubahan sudah sesuai sebelum disimpan.
            </p>
        </div>

        @if($errors->any())
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>

                <div>
                    <strong>Terjadi kesalahan saat menyimpan data.</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">
                    <i class="fa-solid fa-user"></i>
                    Nama Admin
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $admin->name) }}"
                    placeholder="Masukkan nama admin"
                    class="@error('name') is-invalid @enderror"
                    required
                >

                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">
                    <i class="fa-solid fa-envelope"></i>
                    Email Admin
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $admin->email) }}"
                    placeholder="Masukkan email admin"
                    class="@error('email') is-invalid @enderror"
                    required
                >

                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="password-info">
                <i class="fa-solid fa-lock"></i>

                <div>
                    <strong>Informasi Penggantian Password</strong>
                    Kosongkan kolom password apabila kamu tidak ingin mengganti
                    password lama. Password baru minimal 8 karakter.
                </div>
            </div>

            <div class="form-group">
                <label for="password">
                    <i class="fa-solid fa-key"></i>
                    Password Baru
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password"
                        class="@error('password') is-invalid @enderror"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password"
                    >
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>

                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror

                <small>
                    Gunakan minimal 8 karakter untuk password baru.
                </small>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.profile.index') }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>
            </div>

        </form>

    </section>

</main>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
            button.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
            button.setAttribute('aria-label', 'Tampilkan password');
        }
    }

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