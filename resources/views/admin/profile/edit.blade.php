<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Admin - DessertBloom</title>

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
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 19px;
            color: #987b85;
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

        @media (max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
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
                    >👁</button>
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
            button.textContent = '🙈';
            button.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            input.type = 'password';
            button.textContent = '👁';
            button.setAttribute('aria-label', 'Tampilkan password');
        }
    }
</script>

</body>
</html>
