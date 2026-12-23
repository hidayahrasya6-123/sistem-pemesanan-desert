<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pelanggan | DessertBloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fffaf5, #ffe4ef, #f8bbd0);
            color: #49323b;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 16px;
        }

        .register-card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 15px 45px rgba(189, 65, 111, 0.18);
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo {
            width: 70px;
            height: 70px;
            margin: 0 auto 12px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #f48fb1, #bd416f);
            color: white;
            font-size: 30px;
        }

        .brand {
            color: #bd416f;
            font-size: 26px;
            font-weight: 700;
        }

        h1 {
            font-size: 22px;
            margin: 8px 0;
        }

        .subtitle {
            color: #806873;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #e9cbd6;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            color: #49323b;
            outline: none;
        }

        input:focus {
            border-color: #df6793;
            box-shadow: 0 0 0 3px #fff0f5;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 45px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #bd416f;
            cursor: pointer;
            font-size: 16px;
        }

        .error {
            color: #c62828;
            font-size: 12px;
            margin-top: 5px;
        }

        .submit-btn {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 14px;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            font-family: inherit;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
        }

        .submit-btn:hover {
            filter: brightness(1.05);
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
        }

        .footer a {
            color: #bd416f;
            font-weight: 600;
            text-decoration: none;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>

    <div class="register-card">
        <div class="header">
            <div class="logo">
                <i class="fa-solid fa-cake-candles"></i>
            </div>
            <div class="brand">DessertBloom</div>
            <h1>Registrasi Pelanggan</h1>
            <p class="subtitle">
                Buat akun untuk memesan dessert favoritmu.
            </p>
        </div>

        <form action="{{ route('pelanggan.registrasi.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap" required>
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrap">
                    <input type="password" id="password" name="password"
                        placeholder="Minimal 8 karakter" required>
                    <button type="button" class="toggle-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="password-wrap">
                    <input type="password" id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password" required>
                    <button type="button" class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Tampilkan konfirmasi password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
            </button>
        </form>

        <div class="footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>

    <script>
        function togglePassword(id, button) {
            const input = document.getElementById(id);
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            button.innerHTML = show
                ? '<i class="fa-solid fa-eye-slash"></i>'
                : '<i class="fa-solid fa-eye"></i>';
            button.setAttribute('aria-label',
                show ? 'Sembunyikan password' : 'Tampilkan password');
        }
    </script>

</body>
</html>