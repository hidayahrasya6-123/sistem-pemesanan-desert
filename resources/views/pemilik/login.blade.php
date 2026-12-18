
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pemilik Toko - DessertBloom</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #fff0f5, #fce4ec, #f8bbd0);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .container {
            width: 100%;
            max-width: 950px;
            min-height: 570px;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            box-shadow: 0 15px 45px #d77c9b35;
        }

        .left {
            background: linear-gradient(145deg, #f48fb1, #ec407a);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 35px;
        }

        .illustration {
            font-size: 105px;
            margin-bottom: 20px;
        }

        .left h1 {
            font-size: 26px;
            margin-bottom: 13px;
        }

        .left p {
            font-size: 13px;
            line-height: 1.9;
            opacity: .95;
        }

        .right {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h2 {
            color: #6d3b48;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #ad8995;
            font-size: 12px;
            margin-bottom: 30px;
        }

        label {
            display: block;
            color: #76515e;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #f1d5df;
            border-radius: 12px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
            margin-bottom: 20px;
            color: #6d3b48;
        }

        input:focus {
            border-color: #ec407a;
            box-shadow: 0 0 0 3px #ec407a15;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: #ec407a;
            border: none;
            border-radius: 12px;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 5px;
            transition: .2s;
        }

        .login-btn:hover {
            background: #d92e69;
            transform: translateY(-2px);
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
            padding: 12px;
            border-radius: 10px;
            font-size: 11px;
            margin-bottom: 18px;
        }

        .register {
            text-align: center;
            color: #a68b95;
            font-size: 11px;
            margin-top: 23px;
        }

        .register a {
            color: #ec407a;
            font-weight: 700;
            text-decoration: none;
        }

        .back {
            text-align: center;
            margin-top: 15px;
        }

        .back a {
            color: #b58d9c;
            text-decoration: none;
            font-size: 11px;
        }

        @media(max-width: 700px) {
            .container {
                grid-template-columns: 1fr;
            }

            .left {
                padding: 35px 25px;
            }

            .illustration {
                font-size: 65px;
                margin-bottom: 10px;
            }

            .left h1 {
                font-size: 21px;
            }

            .right {
                padding: 40px 25px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="left">
            <div class="logo">DessertBloom.</div>

            <div class="illustration">🧁🍓</div>

            <h1>Selamat Datang Kembali!</h1>

            <p>
                Kelola toko dessert kesayanganmu dengan mudah.
                Tambahkan produk, atur kategori, dan pantau pesanan
                pelanggan melalui DessertBloom.
            </p>
        </div>

        <div class="right">
            <h2>Login Pemilik Toko</h2>

            <p class="subtitle">
                Masukkan akun yang sudah kamu daftarkan.
            </p>

            @if($errors->any())
                <div class="error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('pemilik.login.store') }}" method="POST">
                @csrf

                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                >

                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >

                <button type="submit" class="login-btn">
                    Login Sekarang →
                </button>
            </form>

            <div class="register">
                Belum memiliki akun?
                <a href="{{ route('pemilik.registrasi') }}">Daftar Toko</a>
            </div>

            <div class="back">
                <a href="/">← Kembali ke Beranda</a>
            </div>
        </div>

    </div>
</body>
</html>
