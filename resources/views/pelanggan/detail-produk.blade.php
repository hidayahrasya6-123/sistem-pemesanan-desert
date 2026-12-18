<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>Detail Produk | DessertBloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&display=swap" rel="stylesheet">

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

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--brown);
            background: var(--cream);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        img {
            display: block;
            max-width: 100%;
        }

        .topbar {
            background: var(--brown);
            color: #fff;
            text-align: center;
            padding: 10px 15px;
            font-size: 10px;
            letter-spacing: 1.7px;
            font-weight: 600;
        }

        .topbar span {
            color: #ffc2d7;
            margin: 0 5px;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 17px 7%;
            background: rgba(255, 255, 255, .94);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid rgba(223, 103, 147, .10);
            box-shadow: 0 5px 25px rgba(73, 50, 59, .04);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1.2px;
            color: var(--pink);
            white-space: nowrap;
        }

        .logo span {
            color: var(--brown);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
        }

        .nav-links a {
            position: relative;
            font-size: 12px;
            font-weight: 700;
            color: #67515a;
            transition: .3s;
        }

        .nav-links a:not(.nav-button)::after {
            content: "";
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -7px;
            left: 0;
            background: var(--pink);
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--pink-dark);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links .nav-button {
            background: var(--pink);
            color: white;
            padding: 13px 21px;
            border-radius: 30px;
            box-shadow: 0 7px 18px rgba(223, 103, 147, .25);
            transition: .3s;
        }

        .nav-button:hover {
            background: var(--pink-dark);
            transform: translateY(-3px);
        }

        .breadcrumb {
            padding: 18px 8%;
            background: white;
            border-bottom: 1px solid #f5e8ed;
            color: var(--muted);
            font-size: 11px;
        }

        .breadcrumb a {
            color: var(--pink-dark);
            font-weight: 700;
            transition: .3s;
        }

        .breadcrumb a:hover {
            color: var(--pink);
        }

        .breadcrumb span {
            margin: 0 9px;
            color: #d5b8c3;
        }

        .container {
            max-width: 1440px;
            margin: auto;
            padding: 45px 8% 100px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 30px;
            color: var(--pink-dark);
            font-size: 12px;
            font-weight: 800;
            transition: .3s;
        }

        .back-link:hover {
            color: var(--brown);
            transform: translateX(-4px);
        }

        .product-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 65px;
        }

        .product-image-wrapper {
            position: relative;
        }

        .product-image {
            position: relative;
            height: 520px;
            overflow: hidden;
            border-radius: 25px;
            background:
                radial-gradient(circle at 20% 20%, #fbd9e6, transparent 50%),
                linear-gradient(135deg, #fff0f5, #fce7ef);
            box-shadow: var(--shadow);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .6s;
        }

        .product-image:hover img {
            transform: scale(1.05);
        }

        .image-decoration {
            position: absolute;
            right: -18px;
            bottom: -18px;
            display: grid;
            place-items: center;
            width: 105px;
            height: 105px;
            border: 8px solid var(--cream);
            border-radius: 50%;
            background: var(--pink);
            color: white;
            font-size: 39px;
            box-shadow: 0 8px 25px rgba(73, 50, 59, .12);
        }

        .product-info {
            padding: 15px 0;
            animation: fadeUp .8s ease both;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border: 1px solid #f4d4e0;
            border-radius: 30px;
            background: var(--pink-pale);
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .product-info h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(36px, 4vw, 53px);
            line-height: 1.2;
            letter-spacing: -1.5px;
            margin: 23px 0 17px;
        }

        .product-info h1 em {
            color: var(--pink);
        }

        .price {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--pink-dark);
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .description {
            color: var(--muted);
            font-size: 12px;
            line-height: 2.1;
            margin-bottom: 27px;
        }

        .info-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 25px;
        }

        .info-item {
            padding: 19px;
            border: 1px solid #f2e1e8;
            border-radius: 17px;
            background: white;
            box-shadow: 0 7px 20px rgba(73, 50, 59, .04);
        }

        .info-item small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .info-item strong {
            color: var(--brown);
            font-size: 12px;
        }

        .store-box {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            border: 1px solid #f3dce5;
            border-radius: 19px;
            background:
                radial-gradient(circle at 100% 0%, #fbd9e6, transparent 50%),
                var(--pink-pale);
            margin-bottom: 27px;
        }

        .store-icon {
            display: grid;
            place-items: center;
            width: 53px;
            height: 53px;
            flex-shrink: 0;
            border-radius: 16px;
            background: white;
            box-shadow: 0 5px 15px rgba(73, 50, 59, .06);
            font-size: 25px;
        }

        .store-box small {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
        }

        .store-box h3 {
            margin-top: 6px;
            font-family: 'Playfair Display', serif;
            font-size: 19px;
        }

        .button-group {
            display: flex;
            gap: 13px;
            flex-wrap: wrap;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 15px 23px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            text-align: center;
            transition: .3s;
        }

        .primary-button {
            flex: 1;
            background: var(--pink);
            color: white;
            box-shadow: 0 10px 25px rgba(223, 103, 147, .25);
        }

        .primary-button:hover {
            background: var(--pink-dark);
            transform: translateY(-4px);
        }

        .secondary-button {
            border: 1px solid #f0cbd9;
            background: white;
            color: var(--pink-dark);
        }

        .secondary-button:hover {
            background: var(--pink-pale);
            transform: translateY(-3px);
        }

        .note {
            margin-top: 22px;
            padding: 14px 17px;
            border-left: 3px solid var(--gold);
            border-radius: 0 12px 12px 0;
            background: #fff8ed;
            color: #9a826b;
            font-size: 10px;
            line-height: 1.9;
        }

        .sweet-promise {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 95px;
            padding: 35px;
            border: 1px solid #f2dfe7;
            border-radius: 24px;
            background:
                radial-gradient(circle at 100% 0%, #fbd9e6, transparent 40%),
                white;
            box-shadow: var(--shadow);
        }

        .promise-item {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .promise-icon {
            display: grid;
            place-items: center;
            width: 47px;
            height: 47px;
            flex-shrink: 0;
            border-radius: 15px;
            background: var(--pink-light);
            font-size: 21px;
        }

        .promise-item strong {
            display: block;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .promise-item small {
            color: var(--muted);
            font-size: 9px;
        }

        footer {
            padding: 65px 8% 22px;
            background: #49323b;
            color: white;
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
            transition: .3s;
        }

        .footer-links a:hover {
            color: #ffb6cf;
            transform: translateX(4px);
        }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding-top: 22px;
            border-top: 1px solid rgba(255,255,255,.15);
            color: #d8c1ca;
            font-size: 10px;
        }

        .footer-bottom span {
            color: #ffb6cf;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 1100px) {
            .navbar {
                padding-left: 5%;
                padding-right: 5%;
            }

            .nav-links {
                gap: 17px;
            }

            .container {
                padding-left: 6%;
                padding-right: 6%;
            }

            .product-wrapper {
                gap: 40px;
            }

            .product-image {
                height: 440px;
            }
        }

        @media (max-width: 780px) {
            .navbar {
                flex-direction: column;
                gap: 14px;
                padding: 15px 5%;
            }

            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
                gap: 13px 19px;
            }

            .nav-links a {
                font-size: 11px;
            }

            .product-wrapper {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .product-image {
                height: 420px;
            }

            .product-info {
                padding: 0;
            }

            .sweet-promise {
                grid-template-columns: 1fr;
                gap: 22px;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }
        }

        @media (max-width: 520px) {
            .topbar {
                font-size: 9px;
                letter-spacing: 1px;
            }

            .logo {
                font-size: 26px;
            }

            .nav-links {
                gap: 12px 14px;
            }

            .nav-links a {
                font-size: 10px;
            }

            .nav-links .nav-button {
                padding: 10px 15px;
            }

            .breadcrumb {
                padding-left: 6%;
                padding-right: 6%;
                font-size: 10px;
            }

            .container {
                padding: 35px 6% 70px;
            }

            .product-image {
                height: 300px;
                border-radius: 20px;
            }

            .image-decoration {
                width: 75px;
                height: 75px;
                font-size: 28px;
                border-width: 6px;
            }

            .product-info h1 {
                font-size: 37px;
            }

            .price {
                font-size: 25px;
            }

            .info-box {
                grid-template-columns: 1fr 1fr;
            }

            .button-group {
                flex-direction: column;
            }

            .button {
                width: 100%;
            }

            .sweet-promise {
                margin-top: 65px;
                padding: 25px 20px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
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
            <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">Cek Pesanan ↗</a>
        </div>
    </nav>

    <div class="breadcrumb">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('pelanggan.daftar-toko') }}">Daftar Toko</a>
        <span>/</span>
        Detail Produk
    </div>

    <main class="container">

        <a href="{{ route('pelanggan.daftar-produk', $product->store_id) }}" class="back-link">
            ← Kembali ke Daftar Produk
        </a>

        <section class="product-wrapper">

            <div class="product-image-wrapper">

                <div class="product-image">
                    @if(!empty($product->image))
                        <img
                            src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->product_name ?? $product->name }}"
                        >
                    @else
                        <img
                            src="https://placehold.co/900x900/fff0f5/df6793?text=DessertBloom"
                            alt="Gambar produk"
                        >
                    @endif
                </div>

                <div class="image-decoration">🍰</div>

            </div>

            <div class="product-info">

                <span class="badge">✦ DESSERT PILIHAN</span>

                <h1>
                    {{ $product->product_name ?? $product->name }}
                </h1>

                <div class="price">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>

                <p class="description">
                    {{ $product->description ?: 'Nikmati dessert pilihan dengan bahan berkualitas dan rasa istimewa dari toko kami.' }}
                </p>

                <div class="info-box">

                    <div class="info-item">
                        <small>📦 KETERSEDIAAN</small>
                        <strong>
                            @if($product->stock > 0)
                                Tersedia ({{ $product->stock }} stok)
                            @else
                                Stok Habis
                            @endif
                        </strong>
                    </div>

                    <div class="info-item">
                        <small>🍰 KATEGORI</small>
                        <strong>
                            {{ $product->category_name ?? 'Dessert' }}
                        </strong>
                    </div>

                </div>

                <div class="store-box">

                    <div class="store-icon">🏪</div>

                    <div>
                        <small>PRODUK DARI TOKO</small>
                        <h3>{{ $product->store_name }}</h3>
                    </div>

                </div>

                <div class="button-group">

                    @if($product->stock > 0)
                        <a
                            href="{{ route('pelanggan.formulir-pemesanan', $product->id) }}"
                            class="button primary-button"
                        >
                            Pesan Sekarang →
                        </a>
                    @else
                        <span class="button primary-button" style="opacity:.55; cursor:not-allowed;">
                            Stok Sedang Habis
                        </span>
                    @endif

                    <a
                        href="{{ route('pelanggan.daftar-produk', $product->store_id) }}"
                        class="button secondary-button"
                    >
                        ← Kembali
                    </a>

                </div>

                <p class="note">
                    Informasi produk ditampilkan berdasarkan data produk dari toko yang dipilih.
                </p>

            </div>

        </section>

        <section class="sweet-promise">

            <div class="promise-item">
                <div class="promise-icon">🍰</div>
                <div>
                    <strong>Dessert Berkualitas</strong>
                    <small>Pilihan dessert istimewa.</small>
                </div>
            </div>

            <div class="promise-item">
                <div class="promise-icon">♡</div>
                <div>
                    <strong>Dibuat dengan Cinta</strong>
                    <small>Manis untuk setiap momen.</small>
                </div>
            </div>

            <div class="promise-item">
                <div class="promise-icon">✨</div>
                <div>
                    <strong>Pengalaman Menyenangkan</strong>
                    <small>Temukan favoritmu di sini.</small>
                </div>
            </div>

        </section>

    </main>

    <footer>

        <div class="footer-content">

            <div>
                <div class="footer-logo">DessertBloom.</div>

                <p class="footer-description">
                    A little taste of happiness in every moment.
                    DessertBloom hadir untuk menghubungkan pelanggan
                    dengan berbagai toko dessert dalam satu platform.
                    Temukan rasa favoritmu dan ciptakan momen manis
                    bersama kami.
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

</body>
</html>