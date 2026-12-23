
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - DessertBloom</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FFF7FA;
            color: #6D3B48;
        }

        .main {
            margin-left: 255px;
            padding: 38px 40px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            color: #EC407A;
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 7px;
        }

        .page-header p {
            color: #987783;
            font-size: 13px;
        }

        .edit-card {
            background: white;
            padding: 32px;
            border-radius: 22px;
            box-shadow: 0 8px 30px rgba(236, 64, 122, 0.07);
            border: 1px solid #FCE4EC;
            max-width: 850px;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 23px;
            border-bottom: 1px solid #FCE4EC;
            margin-bottom: 25px;
        }

        .heading-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: #FFF0F5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .card-heading h2 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .card-heading p {
            color: #A17D87;
            font-size: 11px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            font-size: 12px;
            margin-bottom: 9px;
            color: #6D3B48;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #F3C5D5;
            border-radius: 12px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #6D3B48;
            background: #FFFCFD;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #EC407A;
            background: white;
            box-shadow: 0 0 0 3px rgba(236, 64, 122, 0.1);
        }

        .form-group input::placeholder {
            color: #C5AAB3;
            font-size: 11px;
        }

        .form-group small {
            display: block;
            color: #987783;
            font-size: 11px;
            margin-top: 8px;
            line-height: 1.6;
        }

        .error-message {
            color: #D32F2F;
            font-size: 11px;
            margin-top: 7px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 115px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: #FFF0F5;
            padding: 7px 11px;
            border-radius: 8px;
            cursor: pointer;
            color: #EC407A;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
        }

        .toggle-password:hover {
            background: #FCE0EA;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            padding-top: 23px;
            border-top: 1px solid #FCE4EC;
            flex-wrap: wrap;
        }

        .btn {
            border: none;
            padding: 13px 22px;
            border-radius: 12px;
            font-family: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: .2s;
        }

        .btn-save {
            background: linear-gradient(135deg, #F48FB1, #EC407A);
            color: white;
            box-shadow: 0 5px 14px #EC407A30;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px #EC407A40;
        }

        .btn-cancel {
            background: #FFF0F5;
            color: #EC407A;
        }

        .btn-cancel:hover {
            background: #FCE0EA;
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 25px 16px;
            }

            .edit-card {
                padding: 22px;
            }
        }

        @media(max-width: 480px) {
            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    @include('layouts.pemilik-sidebar')

    <main class="main">

        <div class="page-header">
            <h1>✏️ Edit Profil</h1>
            <p>Perbarui informasi akun pemilik toko Anda.</p>
        </div>

        <div class="edit-card">

            <div class="card-heading">
                <div class="heading-icon">👤</div>
                <div>
                    <h2>Informasi Akun</h2>
                    <p>Pastikan informasi akun Anda selalu benar dan terbaru.</p>
                </div>
            </div>

            <form action="{{ route('pemilik.profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Masukkan alamat email"
                        required
                    >

                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password Baru</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Kosongkan jika tidak ingin mengganti password"
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                        >
                            Lihat
                        </button>
                    </div>

                    <small>
                        Isi hanya jika ingin mengganti password. Minimal 8 karakter.
                        Jika dikosongkan, password lama tidak akan berubah.
                    </small>

                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-save">
                        💾 Simpan Perubahan
                    </button>

                    <a href="{{ route('pemilik.profil.index') }}" class="btn btn-cancel">
                        Batal
                    </a>
                </div>

            </form>

        </div>

    </main>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>
</html>
