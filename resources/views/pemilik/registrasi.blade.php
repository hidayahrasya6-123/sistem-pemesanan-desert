
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pemilik Toko | DessertBloom</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #FFF0F5;
            padding: 40px 20px;
            color: #6D3B48;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 22px;
            box-shadow: 0 8px 30px rgba(236, 64, 122, 0.12);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #EC407A;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .header p {
            color: #98727D;
        }

        .section-title {
            color: #EC407A;
            font-size: 19px;
            margin: 25px 0 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #F8BBD0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #F3B5CA;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            background: #FFFAFC;
        }

        input:focus, textarea:focus {
            border-color: #EC407A;
            box-shadow: 0 0 0 3px rgba(236, 64, 122, 0.10);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            margin-top: 15px;
            border: none;
            border-radius: 12px;
            background: #EC407A;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: #D81B60;
            transform: translateY(-2px);
        }

        .alert-success {
            background: #E8F5E9;
            color: #2E7D32;
            padding: 13px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #FFEBEE;
            color: #C62828;
            padding: 13px 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            font-size: 13px;
            color: #98727D;
        }

        @media (max-width: 600px) {
            .container {
                padding: 25px 20px;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>🍰 DessertBloom</h1>
        <p>Daftarkan toko dessert kamu dan kembangkan bisnismu bersama kami!</p>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data kamu:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pemilik.registrasi.store') }}" method="POST">
        @csrf

        <h3 class="section-title">👤 Data Akun Pemilik</h3>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email aktif" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Minimal 8 karakter" required>
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
        </div>

        <h3 class="section-title">🏪 Informasi Toko Dessert</h3>

        <div class="form-group">
            <label>Nama Toko</label>
            <input type="text" name="store_name" value="{{ old('store_name') }}" placeholder="Contoh: Sweet Dessert House" required>
        </div>

        <div class="form-group">
            <label>Nama Pemilik Toko</label>
            <input type="text" name="owner_name" value="{{ old('owner_name') }}" placeholder="Masukkan nama pemilik" required>
        </div>

        <div class="form-group">
            <label>Nomor Telepon</label>
            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Masukkan nomor telepon" required>
        </div>

        <div class="form-group">
            <label>Alamat Toko</label>
            <textarea name="address" placeholder="Masukkan alamat lengkap toko" required>{{ old('address') }}</textarea>
        </div>

        <div class="form-group">
            <label>Deskripsi Toko</label>
            <textarea name="description" placeholder="Ceritakan sedikit tentang toko dessert kamu">{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn-submit">
            Daftarkan Toko Sekarang
        </button>
    </form>

    <div class="footer">
        © 2026 DessertBloom. Semua Hak Dilindungi.
    </div>

</div>

</body>
</html>
