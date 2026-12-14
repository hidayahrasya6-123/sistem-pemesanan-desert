
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DessertBloom</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #fff0f5, #fce4ec);
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 35px;
            border-radius: 24px;
            box-shadow: 0 12px 35px rgba(180, 90, 120, 0.12);
        }

        .logo {
            text-align: center;
            color: #ec407a;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #9b7a85;
            font-size: 14px;
            margin-bottom: 30px;
        }

        h2 {
            text-align: center;
            color: #593b45;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #a17c89;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .role-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 10px;
        }

        .role-option input {
            display: none;
        }

        .role-card {
            display: block;
            text-align: center;
            padding: 18px 10px;
            border: 2px solid #f8d5e2;
            border-radius: 15px;
            cursor: pointer;
            transition: 0.3s;
            color: #765b64;
        }

        .role-card .icon {
            display: block;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .role-option input:checked + .role-card {
            border-color: #ec407a;
            background: #fff0f5;
            color: #ec407a;
        }

        .role-option input:focus-visible + .role-card {
            outline: 2px solid #ec407a;
            outline-offset: 3px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #593b45;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 13px;
            border: 1px solid #f0c6d5;
            border-radius: 11px;
            outline: none;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #ec407a;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 45px;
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
            color: #9b7a85;
            cursor: pointer;
            padding: 0;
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

        .error {
            color: #d32f2f;
            font-size: 13px;
            margin-top: 7px;
        }

        .alert {
            background: #fff0f0;
            color: #c62828;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .role-error {
            display: none;
            background: #fff0f0;
            color: #c62828;
            padding: 11px;
            border-radius: 10px;
            font-size: 13px;
            margin: 10px 0 18px;
            border: 1px solid #ffcdd2;
        }

        .role-error.show {
            display: block;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #ec407a;
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #d81b60;
        }

        .footer {
            text-align: center;
            color: #b08d98;
            font-size: 12px;
            margin-top: 25px;
        }

        @media (max-width: 400px) {
            .login-container {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="logo">🍰 DessertBloom</div>
    <p class="subtitle">Platform Pemesanan Dessert Multi-Store</p>

    <h2>Selamat Datang!</h2>
    <p class="description">Silakan pilih jenis akun dan masuk ke akun Anda.</p>

    @if ($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST" id="loginForm">
        @csrf

        <div class="role-options">

            <label class="role-option">
                <input
                    type="radio"
                    name="role"
                    value="admin"
                    {{ old('role') == 'admin' ? 'checked' : '' }}
                >
                <span class="role-card">
                    <span class="icon">👑</span>
                    <strong>Admin Utama</strong>
                </span>
            </label>

            <label class="role-option">
                <input
                    type="radio"
                    name="role"
                    value="pemilik_toko"
                    {{ old('role') == 'pemilik_toko' ? 'checked' : '' }}
                >
                <span class="role-card">
                    <span class="icon">🏪</span>
                    <strong>Pemilik Toko</strong>
                </span>
            </label>

        </div>

        <div class="role-error" id="roleError" role="alert">
            ⚠️ Silakan pilih jenis akun terlebih dahulu sebelum masuk.
        </div>

        @error('role')
            <p class="error">{{ $message }}</p>
        @enderror

        <div class="form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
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

            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-login">
            Masuk Sekarang
        </button>

    </form>

    <div class="footer">
        © 2026 DessertBloom. All Rights Reserved.
    </div>

</div>

<script>
    const loginForm = document.getElementById('loginForm');
    const roleError = document.getElementById('roleError');
    const roleInputs = document.querySelectorAll('input[name="role"]');

    loginForm.addEventListener('submit', function(event) {
        const selectedRole = document.querySelector('input[name="role"]:checked');

        if (!selectedRole) {
            event.preventDefault();

            roleError.classList.add('show');

            document.querySelector('.role-options').scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            return;
        }

        roleError.classList.remove('show');
    });

    roleInputs.forEach(function(input) {
        input.addEventListener('change', function() {
            roleError.classList.remove('show');
        });
    });

    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('togglePassword');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleButton.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
            toggleButton.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            passwordInput.type = 'password';
            toggleButton.innerHTML = '<i class="fa-solid fa-eye"></i>';
            toggleButton.setAttribute('aria-label', 'Tampilkan password');
        }
    }
</script>

</body>
</html>
