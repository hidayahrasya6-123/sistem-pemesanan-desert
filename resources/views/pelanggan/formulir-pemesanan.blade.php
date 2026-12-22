
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>Formulir Pemesanan | DessertBloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink: #df6793;
            --pink-dark: #bd416f;
            --pink-light: #fce7ef;
            --pink-pale: #fff5f7;
            --cream: #fffaf5;
            --brown: #49323b;
            --muted: #957d85;
            --white: #ffffff;
            --gold: #c49a65;
            --shadow: 0 18px 50px rgba(92, 48, 66, .09);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--brown);
        }

        a { text-decoration: none; color: inherit; }

        .topbar {
            background: var(--brown);
            color: var(--white);
            text-align: center;
            padding: 10px 15px;
            font-size: 10px;
            letter-spacing: 1.7px;
            font-weight: 600;
        }

        .topbar span { color: #ffc2d7; margin: 0 5px; }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(15px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 17px 7%;
            border-bottom: 1px solid rgba(223, 103, 147, .12);
            box-shadow: 0 5px 25px rgba(92, 48, 66, .04);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 800;
            color: var(--pink);
            letter-spacing: -1.2px;
            white-space: nowrap;
        }

        .logo span { color: var(--brown); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
            font-size: 12px;
            font-weight: 700;
        }

        .nav-links a {
            color: #67515a;
            position: relative;
            transition: .25s;
        }

        .nav-links a:not(.nav-button)::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 0;
            height: 2px;
            background: var(--pink);
            transition: .25s;
        }

        .nav-links a:hover { color: var(--pink); }
        .nav-links a:hover::after { width: 100%; }

        .nav-button {
            background: var(--pink);
            color: var(--white) !important;
            padding: 13px 21px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            transition: .25s;
            white-space: nowrap;
            box-shadow: 0 7px 18px rgba(223, 103, 147, .20);
        }

        .nav-button:hover {
            background: var(--pink-dark);
            transform: translateY(-2px);
        }

        .nav-button::after { display: none; }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 55px 25px 90px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--pink-dark);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 30px;
            transition: .25s;
        }

        .back-link:hover { transform: translateX(-4px); }

        .page-heading {
            text-align: center;
            margin-bottom: 42px;
        }

        .page-heading small {
            color: var(--pink-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            line-height: 1.2;
            margin: 13px 0;
            color: var(--brown);
        }

        .page-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .order-layout {
            display: grid;
            grid-template-columns: 1.5fr .8fr;
            gap: 25px;
            align-items: start;
        }

        .form-card, .summary-card {
            background: var(--white);
            border: 1px solid #f4e2e9;
            border-radius: 22px;
            padding: 30px;
            box-shadow: var(--shadow);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin-bottom: 25px;
            color: var(--brown);
        }

        .form-group { margin-bottom: 21px; }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
            color: var(--brown);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #f0dce4;
            border-radius: 12px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            background: #fffdfd;
            color: var(--brown);
            transition: .25s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(223, 103, 147, .10);
        }

        .form-group textarea { min-height: 105px; resize: vertical; }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .payment-options { display: grid; gap: 12px; }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 13px;
            border: 1px solid #f2dce5;
            padding: 16px;
            border-radius: 13px;
            cursor: pointer;
            transition: .25s;
        }

        .payment-option:hover {
            background: var(--pink-pale);
            border-color: var(--pink);
        }

        .payment-option:has(input:checked) {
            background: var(--pink-pale);
            border-color: var(--pink);
            box-shadow: 0 0 0 2px rgba(223, 103, 147, .08);
        }

        .payment-option input {
            accent-color: var(--pink);
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .payment-option strong {
            display: block;
            font-size: 13px;
            color: var(--brown);
        }

        .payment-option small {
            display: block;
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
        }

        /* INFORMASI PEMBAYARAN */
        .payment-detail {
            display: none;
            margin-top: 18px;
            padding: 22px;
            background: var(--pink-pale);
            border: 1px solid #f2d4e0;
            border-radius: 16px;
            animation: fadeIn .25s ease;
        }

        .payment-detail.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(7px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .payment-detail h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            color: var(--brown);
            margin-bottom: 8px;
        }

        .payment-description {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 17px;
        }

        .bank-information {
            background: white;
            border: 1px solid #f2dce5;
            border-radius: 12px;
            padding: 17px;
        }

        .bank-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #f6e8ed;
        }

        .bank-row:last-child {
            border-bottom: none;
        }

        .bank-row span {
            color: var(--muted);
            font-size: 12px;
        }

        .bank-row strong {
            font-size: 12px;
            color: var(--brown);
            text-align: right;
            overflow-wrap: anywhere;
        }

        .qris-wrapper {
            background: white;
            border: 1px solid #f2dce5;
            border-radius: 14px;
            padding: 15px;
            text-align: center;
        }

        .qris-image {
            width: 100%;
            max-width: 280px;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
            margin: 0 auto;
            display: block;
        }

        .qris-caption {
            color: var(--muted);
            font-size: 11px;
            margin-top: 12px;
            line-height: 1.7;
        }

        /* TOMBOL DOWNLOAD QRIS */
        .qris-download {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 16px;
            padding: 12px 24px;
            background: var(--pink);
            color: white;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            transition: .25s;
        }

        .qris-download:hover {
            background: var(--pink-dark);
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(223, 103, 147, .20);
        }

        .payment-warning {
            background: #fff8e9;
            border: 1px solid #f0dfb9;
            color: #89672c;
            padding: 13px 15px;
            border-radius: 11px;
            font-size: 12px;
            line-height: 1.7;
        }

        .summary-card {
            background: linear-gradient(145deg, var(--pink-light), var(--white));
            position: sticky;
            top: 110px;
        }

        .summary-product {
            display: flex;
            gap: 15px;
            align-items: center;
            padding-bottom: 22px;
            border-bottom: 1px solid #f0d8e2;
        }

        .summary-product img {
            width: 85px;
            height: 85px;
            border-radius: 14px;
            object-fit: cover;
        }

        .summary-product h3 {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            margin-bottom: 7px;
            color: var(--brown);
        }

        .summary-product p {
            color: var(--pink-dark);
            font-size: 13px;
            font-weight: 800;
        }

        .summary-detail {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 20px;
            font-size: 12px;
            color: var(--muted);
        }

        .summary-detail strong { color: var(--brown); }

        .summary-total {
            border-top: 1px solid #f0d8e2;
            padding-top: 20px;
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 13px;
        }

        .summary-total strong {
            color: var(--pink-dark);
            font-size: 19px;
            white-space: nowrap;
        }

        .submit-button {
            display: block;
            width: 100%;
            border: none;
            background: var(--pink);
            color: var(--white);
            padding: 16px;
            border-radius: 30px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 28px;
            transition: .25s;
        }

        .submit-button:hover {
            background: var(--pink-dark);
            transform: translateY(-3px);
        }

        .secure-note {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            margin-top: 15px;
            line-height: 1.8;
        }

        .error-message {
            color: #bd416f;
            font-size: 12px;
            margin-top: 7px;
        }

        .alert-error {
            background: #fff0f2;
            border: 1px solid #f4c8d4;
            color: #a83259;
            padding: 14px 17px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        footer {
            padding: 65px 8% 22px;
            background: var(--brown);
            color: var(--white);
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr;
            gap: 55px;
            margin-bottom: 45px;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            color: #ffb6cf;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .footer-description {
            max-width: 390px;
            color: #e8d5dc;
            font-size: 11px;
            line-height: 2;
        }

        .footer-column h4 {
            margin: 8px 0 20px;
            font-size: 12px;
            letter-spacing: .5px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: #e8d5dc;
            font-size: 11px;
            transition: .25s;
        }

        .footer-links a:hover {
            color: #ffb6cf;
            transform: translateX(4px);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, .15);
            color: #d8c1ca;
            font-size: 10px;
            gap: 15px;
        }

        .footer-bottom span { color: #ffb6cf; }

        @media(max-width: 1100px) {
            .navbar { padding-left: 5%; padding-right: 5%; }
            .nav-links { gap: 17px; }
            .order-layout { grid-template-columns: 1.3fr .8fr; }
        }

        @media(max-width: 780px) {
            .navbar {
                flex-direction: column;
                gap: 14px;
                padding: 15px 5%;
            }

            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
                gap: 13px 19px;
                font-size: 11px;
            }

            .order-layout { grid-template-columns: 1fr; }
            .summary-card { position: static; }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }
        }

        @media(max-width: 520px) {
            .topbar { font-size: 8px; letter-spacing: 1px; }
            .logo { font-size: 26px; }
            .nav-links { gap: 12px 14px; font-size: 10px; }
            .nav-button { padding: 10px 15px; }
            .container { padding: 40px 18px 65px; }
            .page-heading h1 { font-size: 32px; }
            .page-heading p { font-size: 13px; }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-card, .summary-card {
                padding: 22px;
                border-radius: 18px;
            }

            .section-title { font-size: 21px; }
            footer { padding: 50px 7% 20px; }
            .footer-content { grid-template-columns: 1fr; gap: 28px; }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        @media(prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition: none !important;
            }
        }
    </style>
</head>

<body>

<div class="topbar">
    <span>♡</span> A LITTLE SWEETNESS MAKES EVERY MOMENT SPECIAL <span>♡</span>
</div>

<nav class="navbar">
    <a href="{{ route('pelanggan.beranda') }}" class="logo">
        Dessert<span>Bloom.</span>
    </a>

    <div class="nav-links">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <a href="{{ route('pelanggan.tentang') }}">Tentang Kami</a>
        <a href="{{ route('pelanggan.daftar-toko') }}">Daftar Toko</a>
        <a href="{{ route('pelanggan.galeri') }}">Galeri</a>
        <a href="{{ route('pelanggan.kontak') }}">Kontak</a>
        <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">
            Cek Pesanan ↗
        </a>
    </div>
</nav>

<main class="container">

    <a href="{{ route('pelanggan.detail-produk', $product->id) }}" class="back-link">
        ← Kembali ke Detail Produk
    </a>

    <div class="page-heading">
        <small>LET'S ORDER SOMETHING SWEET</small>
        <h1>Formulir Pemesanan</h1>
        <p>Lengkapi data berikut untuk melakukan pemesanan dessert favoritmu.</p>
    </div>

    <div class="order-layout">

        <section class="form-card">

            <h2 class="section-title">Informasi Pemesan</h2>

            @if ($errors->any())
                <div class="alert-error">
                    <strong>Pesanan belum dapat diproses.</strong>
                    <ul style="padding-left:18px; margin-top:8px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pelanggan.pesanan.store') }}" method="POST">
                @csrf

                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input
                        type="text"
                        name="customer_name"
                        value="{{ old('customer_name') }}"
                        placeholder="Masukkan nama lengkap"
                        maxlength="255"
                        required
                    >
                    @error('customer_name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label>Nomor WhatsApp</label>
                        <input
                            type="tel"
                            name="customer_phone"
                            value="{{ old('customer_phone') }}"
                            placeholder="08xxxxxxxxxx"
                            maxlength="30"
                            required
                        >
                        @error('customer_phone')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Email (Opsional)</label>
                        <input
                            type="email"
                            name="customer_email"
                            value="{{ old('customer_email') }}"
                            placeholder="nama@email.com"
                        >
                        <small style="display:block; color:var(--muted); margin-top:7px; font-size:11px;">
                            Email belum disimpan ke database.
                        </small>
                    </div>

                </div>

                <div class="form-group">
                    <label>Alamat Pengiriman</label>
                    <textarea
                        name="customer_address"
                        placeholder="Masukkan alamat lengkap pengiriman"
                        required
                    >{{ old('customer_address') }}</textarea>
                    @error('customer_address')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Jumlah Produk</label>
                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="{{ old('quantity', 1) }}"
                        min="1"
                        max="{{ $product->stock }}"
                        required
                    >
                    <small style="display:block; color:var(--muted); margin-top:7px; font-size:11px;">
                        Stok tersedia: {{ $product->stock }} produk
                    </small>
                    @error('quantity')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Catatan Tambahan</label>
                    <textarea
                        name="notes"
                        placeholder="Contoh: Tolong tambahkan ucapan pada kemasan..."
                    >{{ old('notes') }}</textarea>
                </div>

                <h2 class="section-title" style="margin-top:35px;">
                    Metode Pembayaran
                </h2>

                <div class="payment-options">

                    <label class="payment-option">
                        <input
                            type="radio"
                            name="payment"
                            value="transfer"
                            {{ old('payment') == 'transfer' ? 'checked' : '' }}
                            required
                        >
                        <div>
                            <strong>🏦 Transfer Bank</strong>
                            <small>Pembayaran melalui rekening toko.</small>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input
                            type="radio"
                            name="payment"
                            value="qris"
                            {{ old('payment') == 'qris' ? 'checked' : '' }}
                        >
                        <div>
                            <strong>📱 QRIS</strong>
                            <small>Pembayaran menggunakan scan QRIS.</small>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input
                            type="radio"
                            name="payment"
                            value="cod"
                            {{ old('payment') == 'cod' ? 'checked' : '' }}
                        >
                        <div>
                            <strong>💵 Cash On Delivery (COD)</strong>
                            <small>Bayar ketika pesanan diterima.</small>
                        </div>
                    </label>

                </div>

                @error('payment')
                    <div class="error-message">{{ $message }}</div>
                @enderror

                <!-- DETAIL TRANSFER BANK -->
                <div class="payment-detail" id="transfer-detail">

                    <h3>Informasi Transfer Bank</h3>

                    <p class="payment-description">
                        Silakan transfer pembayaran ke rekening resmi toko berikut.
                    </p>

                    @if(
                        $product->bank_name &&
                        $product->bank_account_name &&
                        $product->bank_account_number
                    )
                        <div class="bank-information">

                            <div class="bank-row">
                                <span>Nama Bank</span>
                                <strong>{{ $product->bank_name }}</strong>
                            </div>

                            <div class="bank-row">
                                <span>Nama Pemilik</span>
                                <strong>{{ $product->bank_account_name }}</strong>
                            </div>

                            <div class="bank-row">
                                <span>Nomor Rekening</span>
                                <strong>{{ $product->bank_account_number }}</strong>
                            </div>

                        </div>
                    @else
                        <div class="payment-warning">
                            Toko belum melengkapi informasi rekening bank.
                            Silakan hubungi pihak toko sebelum melakukan pembayaran.
                        </div>
                    @endif

                </div>

                <!-- DETAIL QRIS -->
                <div class="payment-detail" id="qris-detail">

                    <h3>Pembayaran QRIS</h3>

                    <p class="payment-description">
                        Scan kode QRIS berikut menggunakan aplikasi pembayaran
                        yang mendukung QRIS.
                    </p>

                    @if($product->qris_image)
                        <div class="qris-wrapper">

                            <img
                                src="{{ asset('storage/' . $product->qris_image) }}"
                                alt="QRIS {{ $product->store_name }}"
                                class="qris-image"
                            >

                            <p class="qris-caption">
                                QRIS resmi {{ $product->store_name }}.
                                Pastikan nominal pembayaran sesuai total pesanan.
                            </p>

                            <a
                                href="{{ asset('storage/' . $product->qris_image) }}"
                                download="QRIS-{{ \Illuminate\Support\Str::slug($product->store_name) }}.{{ pathinfo($product->qris_image, PATHINFO_EXTENSION) }}"
                                class="qris-download"
                            >
                                ↓ Download QRIS
                            </a>

                        </div>
                    @else
                        <div class="payment-warning">
                            Toko belum mengunggah gambar QRIS.
                            Silakan hubungi pihak toko untuk informasi pembayaran.
                        </div>
                    @endif

                </div>

                <button type="submit" class="submit-button">
                    Buat Pesanan →
                </button>

            </form>

        </section>

        <aside class="summary-card">

            <h2 class="section-title">Ringkasan Pesanan</h2>

            <div class="summary-product">

                @if(!empty($product->image))
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                    >
                @else
                    <img
                        src="https://placehold.co/400x400/fff0f5/bd416f?text=DessertBloom"
                        alt="{{ $product->name }}"
                    >
                @endif

                <div>
                    <h3>{{ $product->name }}</h3>
                    <p id="product-price" data-price="{{ $product->price }}">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>

            </div>

            <div class="summary-detail">
                <span>Jumlah Produk</span>
                <strong id="summary-quantity">1 item</strong>
            </div>

            <div class="summary-detail">
                <span>Subtotal Produk</span>
                <strong id="summary-subtotal">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </strong>
            </div>

            <div class="summary-detail">
                <span>Biaya Pengiriman</span>
                <strong
                    id="summary-shipping"
                    data-shipping="{{ $shippingFee }}"
                >
                    Rp {{ number_format($shippingFee, 0, ',', '.') }}
                </strong>
            </div>

            <div class="summary-total">
                <span>Total Pembayaran</span>
                <strong id="summary-total">
                    Rp {{ number_format($product->price + $shippingFee, 0, ',', '.') }}
                </strong>
            </div>

            <p class="secure-note">
                🔒 Periksa kembali produk dan jumlah pesanan sebelum melanjutkan.
            </p>

        </aside>

    </div>

</main>

<footer>
    <div class="footer-content">

        <div>
            <div class="footer-logo">DessertBloom.</div>
            <p class="footer-description">
                Temukan berbagai pilihan dessert istimewa dari toko-toko
                pilihan. Hadirkan sedikit rasa manis untuk setiap momen
                berhargamu.
            </p>
        </div>

        <div class="footer-column">
            <h4>EXPLORE</h4>
            <div class="footer-links">
                <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
                <a href="{{ route('pelanggan.tentang') }}">Tentang Kami</a>
                <a href="{{ route('pelanggan.daftar-toko') }}">Daftar Toko</a>
                <a href="{{ route('pelanggan.galeri') }}">Galeri Dessert</a>
            </div>
        </div>

        <div class="footer-column">
            <h4>NEED HELP?</h4>
            <div class="footer-links">
                <a href="{{ route('pelanggan.kontak') }}">Hubungi Kami</a>
                <a href="{{ route('pelanggan.cek-status') }}">Cek Status Pesanan</a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 DessertBloom. All rights reserved.</p>
        <p>Made with <span>♥</span> for every sweet moment.</p>
    </div>
</footer>

<script>
    // RINGKASAN PESANAN
    const quantityInput = document.getElementById('quantity');

    const productPrice = Number(
        document.getElementById('product-price').dataset.price
    );

    const shippingFee = Number(
        document.getElementById('summary-shipping').dataset.shipping
    );

    const summaryQuantity = document.getElementById('summary-quantity');
    const summarySubtotal = document.getElementById('summary-subtotal');
    const summaryShipping = document.getElementById('summary-shipping');
    const summaryTotal = document.getElementById('summary-total');

    const maximumStock = Number(quantityInput.max);

    function formatRupiah(number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
    }

    function updateOrderSummary() {
        let quantity = Number(quantityInput.value);

        if (!Number.isFinite(quantity) || quantity < 1) {
            quantity = 1;
        }

        if (quantity > maximumStock) {
            quantity = maximumStock;
        }

        quantityInput.value = quantity;

        const subtotal = productPrice * quantity;
        const total = subtotal + shippingFee;

        summaryQuantity.textContent = quantity + ' item';
        summarySubtotal.textContent = formatRupiah(subtotal);
        summaryShipping.textContent = formatRupiah(shippingFee);
        summaryTotal.textContent = formatRupiah(total);
    }

    quantityInput.addEventListener('input', updateOrderSummary);
    quantityInput.addEventListener('change', updateOrderSummary);

    updateOrderSummary();

    // TAMPILKAN INFORMASI SESUAI METODE PEMBAYARAN
    const paymentRadios = document.querySelectorAll(
        'input[name="payment"]'
    );

    const transferDetail = document.getElementById('transfer-detail');
    const qrisDetail = document.getElementById('qris-detail');

    function updatePaymentDetail() {
        const selectedPayment = document.querySelector(
            'input[name="payment"]:checked'
        );

        transferDetail.classList.remove('active');
        qrisDetail.classList.remove('active');

        if (!selectedPayment) {
            return;
        }

        if (selectedPayment.value === 'transfer') {
            transferDetail.classList.add('active');
        }

        if (selectedPayment.value === 'qris') {
            qrisDetail.classList.add('active');
        }
    }

    paymentRadios.forEach(function(radio) {
        radio.addEventListener('change', updatePaymentDetail);
    });

    // Mempertahankan tampilan pilihan setelah validasi gagal
    updatePaymentDetail();
</script>

</body>
</html>
