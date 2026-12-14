
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Admin - DessertBloom</title>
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
            max-width: 850px;
        }

        .section-title {
            font-size: 19px;
            color: #d63370;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #f1d5df;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            color: #593b45;
        }

        .form-group input:focus {
            border-color: #ec407a;
            box-shadow: 0 0 0 3px rgba(236,64,122,0.1);
        }

        .form-group small {
            display: block;
            margin-top: 7px;
            color: #987b85;
            font-size: 12px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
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
            padding: 0;
            color: #987b85;
            font-size: 16px;
            line-height: 1;
        }

        .toggle-password i {
            font-size: 16px;
            width: 18px;
            text-align: center;
            line-height: 1;
        }

        .toggle-password:hover {
            color: #ec407a;
        }

        .password-info {
            background: #fff5f8;
            padding: 15px;
            border-radius: 10px;
            color: #765b64;
            font-size: 13px;
            margin-bottom: 22px;
            line-height: 1.6;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-save {
            background: #ec407a;
            color: white;
            border: none;
            padding: 13px 25px;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-save:hover {
            background: #d63370;
        }

        .btn-back {
            background: #fce0eb;
            color: #d63370;
            text-decoration: none;
            padding: 13px 22px;
            border-radius: 10px;
            font-weight: bold;
        }

        .alert-error {
            background: #ffe0e0;
            color: #c0392b;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-error ul {
            padding-left: 20px;
            margin-top: 7px;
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
            background: rgba(60, 30, 42, 0.40);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }

        .success-popup {
            width: 100%;
            max-width: 380px;
            background: white;
            padding: 35px 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            animation: popupShow 0.3s ease;
        }

        .success-icon {
            font-size: 55px;
            color: #ec407a;
            margin-bottom: 20px;
        }

        .success-popup h3 {
            color: #593b45;
            font-size: 19px;
            margin-bottom: 10px;
        }

        .success-popup p {
            color: #987b85;
            font-size: 13px;
            line-height: 1.6;
        }

        .success-popup button {
            margin-top: 22px;
            background: #ec407a;
            color: white;
            border: none;
            padding: 12px 35px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
        }

        .success-popup button:hover {
            background: #d63370;
        }

        @keyframes popupShow {
            from {
                opacity: 0;
                transform: scale(0.85);
            }
            to {
                opacity: 1;
                transform: scale(1);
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
        }

        @media (max-width: 600px) {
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
            }
        }
    </style>
</head>

<body>

{{-- POPUP SUKSES --}}
@if(session('success'))
    <div class="success-overlay" id="successPopup">
        <div class="success-popup">
            <div class="success-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h3>{{ session('success') }}</h3>

            <p>Data profil admin kamu berhasil disimpan.</p>

            <button type="button" onclick="closeSuccessPopup()">
                OK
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
        <h1>Edit Profil Admin</h1>

        <div class="admin-badge">
            👤 {{ $admin->name }}
        </div>
    </div>

    <div class="content">

        <h2 class="section-title">Ubah Informasi Akun</h2>

        @if($errors->any())
            <div class="alert-error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Admin</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $admin->name) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email Admin</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $admin->email) }}"
                    required
                >
            </div>

            <div class="password-info">
                <strong>Ganti Password</strong><br>
                Kosongkan kolom password jika kamu tidak ingin mengganti password lama.
                Password baru minimal 8 karakter.
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password"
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

                <small>Kosongkan jika tidak ingin mengganti password.</small>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.profile.index') }}" class="btn-back">
                    Kembali
                </a>
            </div>
        </form>

    </div>

</main>

<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);

        if (input.type === 'password') {
            input.type = 'text';
            button.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
            button.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            input.type = 'password';
            button.innerHTML = '<i class="fa-solid fa-eye"></i>';
            button.setAttribute('aria-label', 'Tampilkan password');
        }
    }

    function closeSuccessPopup() {
        const popup = document.getElementById('successPopup');

        if (popup) {
            popup.remove();
        }
    }
</script>

</body>
</html>
