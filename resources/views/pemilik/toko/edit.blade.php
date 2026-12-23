
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Informasi Toko - DessertBloom</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff7fa;
            color: #6d3b48;
        }

        .main {
            margin-left: 255px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            font-weight: 700;
            color: #ec407a;
        }

        .page-header p {
            font-size: 12px;
            color: #ad8995;
            margin-top: 6px;
        }

        .form-card {
            background: white;
            padding: 30px;
            border-radius: 22px;
            box-shadow: 0 7px 25px #e9b8ca20;
            max-width: 950px;
        }

        .form-intro {
            margin-bottom: 25px;
            padding: 17px 20px;
            background: #fff0f5;
            border-radius: 13px;
            font-size: 12px;
            color: #987783;
            line-height: 1.8;
        }

        .form-section-title {
            font-size: 15px;
            font-weight: 700;
            color: #ec407a;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #76515e;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #f1d5e0;
            border-radius: 12px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: #6d3b48;
            background: #fffafd;
            transition: .2s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #ec407a;
            box-shadow: 0 0 0 3px #ec407a15;
            background: white;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group input[type="file"] {
            background: #fff8fa;
            padding: 11px;
            cursor: pointer;
        }

        .form-hint {
            display: block;
            margin-top: 8px;
            font-size: 10px;
            color: #ad8995;
            line-height: 1.7;
        }

        .image-preview {
            margin-bottom: 13px;
            border: 1px solid #f7e3eb;
            background: #fff8fa;
            padding: 12px;
            border-radius: 13px;
        }

        .image-preview img {
            display: block;
            max-width: 100%;
            object-fit: cover;
            border-radius: 9px;
        }

        .logo-preview img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
        }

        .banner-preview img {
            width: 100%;
            height: 190px;
        }

        .qris-preview img {
            width: 240px;
            height: 240px;
            object-fit: contain;
            background: white;
        }

        .preview-label {
            font-size: 10px;
            color: #ad8995;
            margin-bottom: 10px;
        }

        .error-box {
            background: #fff0f0;
            border: 1px solid #ffd4d4;
            color: #c03939;
            padding: 16px 20px;
            border-radius: 13px;
            margin-bottom: 22px;
            font-size: 12px;
        }

        .error-box strong {
            display: block;
            margin-bottom: 8px;
        }

        .error-box ul {
            padding-left: 20px;
            line-height: 1.9;
        }

        .section-divider {
            height: 1px;
            background: #f7e7ed;
            margin: 27px 0;
        }

        .shipping-box,
        .payment-box {
            padding: 22px;
            background: linear-gradient(135deg, #fff0f5, #fff9fb);
            border: 1px solid #f7dce7;
            border-radius: 16px;
            margin-bottom: 25px;
        }

        .shipping-description,
        .payment-description {
            font-size: 11px;
            color: #987783;
            line-height: 1.8;
            margin-bottom: 18px;
        }

        .shipping-input-wrapper {
            position: relative;
        }

        .shipping-input-wrapper span {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            font-weight: 700;
            color: #ec407a;
        }

        .shipping-input-wrapper input {
            padding-left: 48px;
            font-weight: 600;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid #f7e7ed;
            margin-top: 28px;
        }

        .btn {
            border: none;
            border-radius: 12px;
            padding: 13px 22px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .btn-save {
            background: #ec407a;
            color: white;
            box-shadow: 0 5px 12px #ec407a25;
        }

        .btn-save:hover {
            background: #d92e69;
            transform: translateY(-2px);
        }

        .btn-cancel {
            background: #fff0f5;
            color: #ec407a;
        }

        .btn-cancel:hover {
            background: #fce0eb;
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .form-card {
                padding: 20px 16px;
            }

            .page-header h1 {
                font-size: 21px;
            }

            .banner-preview img {
                height: 140px;
            }
        }
    </style>
</head>

<body>

    @include('layouts.pemilik-sidebar')

    <main class="main">

        <div class="page-header">
            <h1>✏️ Edit Informasi Toko</h1>
            <p>Perbarui identitas dan informasi toko dessert kamu.</p>
        </div>

        <div class="form-card">

            <div class="form-intro">
                💗 Pastikan informasi toko selalu benar dan terbaru agar pelanggan
                lebih mudah mengenal toko dessert kamu.
            </div>

            @if($errors->any())
                <div class="error-box">
                    <strong>⚠️ Periksa kembali data berikut:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pemilik.toko.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                {{-- INFORMASI DASAR --}}
                <h3 class="form-section-title">🏪 Informasi Dasar Toko</h3>

                <div class="form-group">
                    <label for="store_name">Nama Toko</label>
                    <input type="text" id="store_name" name="store_name"
                        value="{{ old('store_name', $store->store_name) }}"
                        placeholder="Masukkan nama toko" required>
                </div>

                <div class="form-group">
                    <label for="owner_name">Nama Pemilik</label>
                    <input type="text" id="owner_name" name="owner_name"
                        value="{{ old('owner_name', $store->owner_name) }}"
                        placeholder="Masukkan nama pemilik" required>
                </div>

                <div class="form-group">
                    <label for="phone">Nomor HP</label>
                    <input type="text" id="phone" name="phone"
                        value="{{ old('phone', $store->phone) }}"
                        placeholder="Masukkan nomor HP" required>
                </div>

                <div class="form-group">
                    <label for="address">Alamat Toko</label>
                    <textarea id="address" name="address" rows="3"
                        placeholder="Masukkan alamat lengkap toko"
                        required>{{ old('address', $store->address) }}</textarea>
                </div>

                <div class="form-group">
                    <label for="description">Deskripsi Toko</label>
                    <textarea id="description" name="description" rows="4"
                        placeholder="Ceritakan tentang toko dessert kamu...">{{ old('description', $store->description) }}</textarea>
                </div>

                <div class="section-divider"></div>

                {{-- BIAYA PENGIRIMAN --}}
                <h3 class="form-section-title">🚚 Pengaturan Biaya Pengiriman</h3>

                <div class="shipping-box">
                    <p class="shipping-description">
                        Atur biaya pengiriman untuk pesanan pelanggan di toko kamu.
                        Biaya ini akan digunakan pada formulir pemesanan pelanggan.
                    </p>

                    <div class="form-group">
                        <label for="shipping_fee">Biaya Pengiriman</label>

                        <div class="shipping-input-wrapper">
                            <span>Rp</span>
                            <input type="number" id="shipping_fee" name="shipping_fee"
                                value="{{ old('shipping_fee', $store->shipping_fee ?? 0) }}"
                                placeholder="Contoh: 10000" min="0"
                                max="9999999999.99" step="0.01" required>
                        </div>

                        <span class="form-hint">
                            Masukkan nominal dalam Rupiah tanpa titik atau koma.
                            Contoh: 10000 untuk Rp10.000. Isi 0 jika tidak ada biaya.
                        </span>
                    </div>
                </div>

                <div class="section-divider"></div>

                {{-- PEMBAYARAN --}}
                <h3 class="form-section-title">💳 Pengaturan Pembayaran</h3>

                <div class="payment-box">
                    <p class="payment-description">
                        Isi informasi rekening bank dan unggah QRIS toko kamu.
                        Informasi ini akan ditampilkan otomatis kepada pelanggan
                        ketika mereka memilih metode pembayaran Transfer atau QRIS.
                    </p>

                    <div class="form-group">
                        <label for="bank_name">Nama Bank</label>
                        <select id="bank_name" name="bank_name">
                            <option value="">-- Pilih Bank --</option>
                            @foreach(['BCA', 'BRI', 'BNI', 'Mandiri', 'BSI', 'CIMB Niaga', 'Permata', 'Danamon', 'BTN', 'Bank lainnya'] as $bank)
                                <option value="{{ $bank }}"
                                    {{ old('bank_name', $store->bank_name) == $bank ? 'selected' : '' }}>
                                    {{ $bank }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="bank_account_name">Nama Pemilik Rekening</label>
                        <input type="text" id="bank_account_name"
                            name="bank_account_name"
                            value="{{ old('bank_account_name', $store->bank_account_name) }}"
                            placeholder="Contoh: Nama pemilik rekening">
                    </div>

                    <div class="form-group">
                        <label for="bank_account_number">Nomor Rekening</label>
                        <input type="text" id="bank_account_number"
                            name="bank_account_number"
                            value="{{ old('bank_account_number', $store->bank_account_number) }}"
                            placeholder="Masukkan nomor rekening">
                    </div>

                    <span class="form-hint">
                        Informasi rekening akan muncul ketika pelanggan memilih Transfer Bank.
                    </span>

                    <div class="section-divider"></div>

                    <div class="form-group">
                        <label>QRIS Saat Ini</label>

                        @if($store->qris_image)
                            <div class="image-preview qris-preview">
                                <p class="preview-label">QRIS yang sedang digunakan</p>
                                <img src="{{ asset('storage/' . $store->qris_image) }}"
                                     alt="QRIS Toko">
                            </div>
                        @else
                            <div class="image-preview">
                                <p class="preview-label">Belum ada gambar QRIS.</p>
                            </div>
                        @endif

                        <label for="qris_image">Unggah Gambar QRIS</label>
                        <input type="file" id="qris_image" name="qris_image"
                            accept="image/jpeg,image/png,image/webp">

                        <span class="form-hint">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti QRIS.
                        </span>
                    </div>
                </div>

                <div class="section-divider"></div>

                {{-- LOGO --}}
                <h3 class="form-section-title">🍰 Logo Toko</h3>

                <div class="form-group">
                    <label>Logo Saat Ini</label>

                    @if($store->logo)
                        <div class="image-preview logo-preview">
                            <p class="preview-label">Logo yang sedang digunakan</p>
                            <img src="{{ asset('storage/' . $store->logo) }}"
                                 alt="Logo Toko">
                        </div>
                    @else
                        <div class="image-preview">
                            <p class="preview-label">Belum ada logo toko.</p>
                        </div>
                    @endif

                    <label for="logo">Unggah Logo Baru</label>
                    <input type="file" id="logo" name="logo"
                        accept="image/jpeg,image/png,image/webp">

                    <span class="form-hint">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti logo.
                    </span>
                </div>

                <div class="section-divider"></div>

                {{-- BANNER --}}
                <h3 class="form-section-title">🌸 Banner Toko</h3>

                <div class="form-group">
                    <label>Banner Saat Ini</label>

                    @if($store->banner)
                        <div class="image-preview banner-preview">
                            <p class="preview-label">Banner yang sedang digunakan</p>
                            <img src="{{ asset('storage/' . $store->banner) }}"
                                 alt="Banner Toko">
                        </div>
                    @else
                        <div class="image-preview">
                            <p class="preview-label">Belum ada banner toko.</p>
                        </div>
                    @endif

                    <label for="banner">Unggah Banner Baru</label>
                    <input type="file" id="banner" name="banner"
                        accept="image/jpeg,image/png,image/webp">

                    <span class="form-hint">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 4 MB.
                        Kosongkan jika tidak ingin mengganti banner.
                    </span>
                </div>

                {{-- TOMBOL --}}
                <div class="form-actions">
                    <button type="submit" class="btn btn-save">
                        💾 Simpan Perubahan
                    </button>

                    <a href="{{ route('pemilik.toko.index') }}"
                       class="btn btn-cancel">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </main>

</body>
</html>
