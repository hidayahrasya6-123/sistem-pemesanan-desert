<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fffaf5">
    <title>Login | DessertBloom</title>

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
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px 20px;
            background:
                radial-gradient(circle at 10% 10%, rgba(223, 103, 147, .12), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(189, 65, 111, .10), transparent 30%),
                #fffaf5;
            color: #49323b;
        }

        .login-container {
            width: 100%;
            max-width: 490px;
            background: #fff;
            padding: 42px 42px 32px;
            border: 1px solid #f2e5ea;
            border-radius: 25px;
            box-shadow: 0 15px 50px rgba(100, 50, 70, .09);
            position: relative;
            overflow: hidden;
        }

        .login-container::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #df6793, #bd416f);
        }

        /* LOGO */
        .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 8px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            font-size: 23px;
            box-shadow: 0 6px 15px rgba(189, 65, 111, .2);
        }

        .brand-name {
            color: #bd416f;
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .subtitle {
            text-align: center;
            color: #a18b94;
            font-size: 12px;
            margin-bottom: 32px;
        }

        /* HEADING */
        .login-heading {
            text-align: center;
            margin-bottom: 27px;
        }

        .login-heading h2 {
            color: #49323b;
            font-size: 23px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .login-heading p {
            color: #a18b94;
            font-size: 12px;
            line-height: 1.7;
        }

        /* ALERT */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #fff0f0;
            color: #c62828;
            padding: 13px 15px;
            border: 1px solid #f5d4d4;
            border-radius: 11px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .alert i {
            margin-top: 2px;
        }

        .alert-success {
            background: #effaf2;
            color: #287d43;
            border-color: #cdebd5;
        }

        /* FORM */
        .form-group {
            margin-top: 21px;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 9px;
            color: #59414b;
            font-size: 12px;
            font-weight: 600;
        }

        .form-group label i {
            color: #d889a6;
            font-size: 13px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-group input {
            width: 100%;
            height: 49px;
            padding: 0 15px;
            border: 1px solid #f0dce5;
            border-radius: 11px;
            background: #fffdfd;
            outline: none;
            font-size: 12px;
            color: #49323b;
            transition: .2s ease;
        }

        .form-group input:focus {
            border-color: #df6793;
            background: white;
            box-shadow: 0 0 0 3px rgba(223, 103, 147, .10);
        }

        .form-group input::placeholder {
            color: #b69ba5;
        }

        .password-wrapper input {
            padding-right: 48px;
        }

        /* SHOW / HIDE PASSWORD */
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 29px;
            height: 29px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            color: #a18b94;
            cursor: pointer;
            font-size: 14px;
            transition: .2s;
        }

        .toggle-password:hover {
            color: #bd416f;
        }

        /* LOGIN BUTTON */
        .btn-login {
            width: 100%;
            height: 49px;
            margin-top: 27px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #df6793, #bd416f);
            border: none;
            border-radius: 11px;
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(189, 65, 111, .18);
            transition: .25s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(189, 65, 111, .25);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* REGISTRASI PELANGGAN */
        .register-section {
            margin-top: 24px;
            text-align: center;
            padding: 18px;
            border: 1px solid #f3dce6;
            background: #fff7fa;
            border-radius: 15px;
        }

        .register-section p {
            font-size: 12px;
            color: #806873;
            margin-bottom: 12px;
        }

        .btn-register {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 43px;
            padding: 10px 15px;
            border: 1px solid #df6793;
            border-radius: 10px;
            background: white;
            color: #bd416f;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s ease;
        }

        .btn-register:hover {
            background: #bd416f;
            border-color: #bd416f;
            color: white;
            transform: translateY(-2px);
        }

        /* KEMBALI KE BERANDA */
        .back-home {
            text-align: center;
            margin-top: 18px;
        }

        .back-home a {
            color: #a18b94;
            font-size: 12px;
            text-decoration: none;
            transition: .2s;
        }

        .back-home a:hover {
            color: #bd416f;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            color: #ad929c;
            font-size: 10px;
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid #f5e8ee;
        }

        .footer i {
            color: #df6793;
            margin-right: 4px;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            body {
                padding: 20px 13px;
            }

            .login-container {
                padding: 35px 23px 25px;
                border-radius: 20px;
            }

            .brand-name {
                font-size: 24px;
            }

            .login-heading h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-cake-candles"></i>
        </div>

        <div class="brand-name">DessertBloom</div>
    </div>

    <p class="subtitle">Platform Pemesanan Dessert Multi-Store</p>

    <div class="login-heading">
        <h2>Selamat Datang!</h2>
        <p>Silakan masuk menggunakan akun Anda untuk melanjutkan.</p>
    </div>

    <!-- NOTIFIKASI REGISTRASI BERHASIL -->
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            <i class="fa-solid fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- NOTIFIKASI ERROR -->
    @if ($errors->any())
        <div class="alert" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>

            <span>
                @if ($errors->has('account_status'))
                    <strong>Informasi Status Akun</strong><br>
                    {{ $errors->first('account_status') }}
                @else
                    {{ $errors->first() }}
                @endif
            </span>
        </div>
    @endif

    <!-- FORM LOGIN -->
    <form
        action="{{ route('login.process') }}"
        method="POST"
        autocomplete="off"
    >
        @csrf

        <!-- EMAIL -->
        <div class="form-group">
            <label for="email">
                <i class="fa-solid fa-envelope"></i>
                Email
            </label>

            <div class="input-wrapper">
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email Anda"
                    autocomplete="email"
                    required
                >
            </div>
        </div>

        <!-- PASSWORD -->
        <div class="form-group">
            <label for="password">
                <i class="fa-solid fa-lock"></i>
                Password
            </label>

            <div class="input-wrapper password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password Anda"
                    autocomplete="current-password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    id="togglePassword"
                    onclick="togglePasswordVisibility()"
                    aria-label="Tampilkan password"
                >
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>

        <!-- LOGIN BUTTON -->
        <button type="submit" class="btn-login">
            <i class="fa-solid fa-right-to-bracket"></i>
            Masuk Sekarang
        </button>

    </form>

    <!-- REGISTRASI PELANGGAN -->
    <div class="register-section">
        <p>Belum punya akun pelanggan?</p>

        <a href="{{ route('pelanggan.registrasi') }}" class="btn-register">
            <i class="fa-solid fa-user-plus"></i>
            Daftar Akun Pelanggan
        </a>
    </div>

    <!-- KEMBALI KE BERANDA -->
    <div class="back-home">
        <a href="{{ route('pelanggan.beranda') }}">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali ke Beranda
        </a>
    </div>

    <div class="footer">
        <i class="fa-regular fa-copyright"></i>
        2026 DessertBloom. All Rights Reserved.
    </div>

</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');
        const icon = toggleButton.querySelector('i');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
            toggleButton.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
            toggleButton.setAttribute('aria-label', 'Tampilkan password');
        }
    }
</script>

</body>
</html>