<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Data Toko - DessertBloom</title>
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
            padding: 12px 20px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
            font-weight: bold;
            color: #593b45;
        }

        .content {
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
        }

        .section-title {
            font-size: 19px;
            margin-bottom: 20px;
            color: #d63370;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .detail-item {
            background: #fff5f8;
            padding: 18px;
            border-radius: 12px;
        }

        .detail-item label {
            display: block;
            color: #987b85;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .detail-item p {
            font-size: 15px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .approved {
            background: #d9f5e5;
            color: #218653;
        }

        .pending {
            background: #fff0c2;
            color: #a87900;
        }

        .rejected {
            background: #ffe0e0;
            color: #c0392b;
        }

        .form-section {
            border-top: 1px solid #f3dce5;
            padding-top: 25px;
            margin-top: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #edcbd8;
            border-radius: 10px;
            outline: none;
            font-size: 14px;
            color: #593b45;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #ec407a;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn {
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back {
            background: #f3e5eb;
            color: #765b64;
        }

        .btn-save {
            background: #ec407a;
            color: white;
        }

        .btn-archive {
            background: #fff0c2;
            color: #987000;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d9f5e5;
            color: #218653;
        }

        .alert-error {
            background: #ffe0e0;
            color: #c0392b;
        }

        .error-text {
            color: #c0392b;
            font-size: 12px;
            margin-top: 6px;
        }

        .archive-info {
            margin-top: 25px;
            padding: 18px;
            background: #fff8e8;
            border: 1px solid #f5e2b8;
            border-radius: 12px;
            color: #876b2c;
            font-size: 13px;
            line-height: 1.6;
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

        @media (max-width: 800px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
                padding: 20px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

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

        <a href="{{ route('admin.stores.index') }}" class="active">
            <i class="fa-solid fa-store"></i>
            <span>Data Toko</span>
        </a>

        <a href="{{ route('admin.profile.index') }}">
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
        <h1>Detail Data Toko</h1>
        <div class="admin-badge">
            <i class="fa-solid fa-user"></i>
            {{ auth()->user()->name }}
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            Terdapat kesalahan pada pengisian data. Periksa kembali formulir.
        </div>
    @endif

    <div class="content">

        <h2 class="section-title">Informasi Toko</h2>

        <div class="detail-grid">
            <div class="detail-item">
                <label>Nama Toko</label>
                <p>{{ $store->store_name }}</p>
            </div>

            <div class="detail-item">
                <label>Nama Pemilik</label>
                <p>{{ $store->owner_name }}</p>
            </div>

            <div class="detail-item">
                <label>Email Pemilik</label>
                <p>{{ $store->user->email ?? '-' }}</p>
            </div>

            <div class="detail-item">
                <label>Nomor Telepon</label>
                <p>{{ $store->phone }}</p>
            </div>

            <div class="detail-item">
                <label>Alamat Toko</label>
                <p>{{ $store->address }}</p>
            </div>

            <div class="detail-item">
                <label>Status Toko</label>
                <p>
                    @if($store->status === 'approved')
                        <span class="status approved">Disetujui</span>
                    @elseif($store->status === 'pending')
                        <span class="status pending">Menunggu</span>
                    @else
                        <span class="status rejected">Ditolak</span>
                    @endif
                </p>
            </div>

            <div class="detail-item" style="grid-column: 1 / -1;">
                <label>Deskripsi Toko</label>
                <p>{{ $store->description ?: 'Belum ada deskripsi toko.' }}</p>
            </div>
        </div>

        <div class="form-section">
            <h2 class="section-title">Edit Informasi Toko</h2>

            <form action="{{ route('admin.stores.update', $store->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Toko</label>
                    <input type="text" name="store_name"
                        value="{{ old('store_name', $store->store_name) }}" required>
                    @error('store_name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nama Pemilik</label>
                    <input type="text" name="owner_name"
                        value="{{ old('owner_name', $store->owner_name) }}" required>
                    @error('owner_name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="text" name="phone"
                        value="{{ old('phone', $store->phone) }}" required>
                    @error('phone')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Alamat Toko</label>
                    <textarea name="address" required>{{ old('address', $store->address) }}</textarea>
                    @error('address')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Deskripsi Toko</label>
                    <textarea name="description">{{ old('description', $store->description) }}</textarea>
                    @error('description')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="button-group">
                    <a href="{{ route('admin.stores.index') }}" class="btn btn-back">
                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-save">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            <div class="archive-info">
                <i class="fa-solid fa-circle-info"></i>
                <strong>Informasi Arsip:</strong>
                Toko yang diarsipkan tidak akan tampil di daftar toko aktif.
                Data produk dan riwayat pesanan tetap tersimpan dan toko dapat dipulihkan kembali.
            </div>

            <form action="{{ route('admin.stores.destroy', $store->id) }}"
                method="POST"
                onsubmit="return confirm('Apakah kamu yakin ingin mengarsipkan toko ini? Data toko tidak akan dihapus permanen dan masih dapat dipulihkan melalui menu Arsip Toko.')"
                style="margin-top: 20px;">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-archive">
                    <i class="fa-solid fa-box-archive"></i>
                    Arsipkan Toko
                </button>
            </form>
        </div>

    </div>
</main>

</body>
</html>