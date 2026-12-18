
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>Daftar Produk | DessertBloom</title>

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

        button {
            font: inherit;
        }

        /* TOP BAR */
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

        /* NAVIGATION */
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

        /* PAGE HERO */
        .page-hero {
            position: relative;
            overflow: hidden;
            padding: 85px 8%;
            background:
                radial-gradient(circle at 8% 10%, #fbd9e6 0, transparent 30%),
                radial-gradient(circle at 92% 90%, #f9e6d8 0, transparent 32%),
                linear-gradient(125deg, #fff2f6, #fffaf5 70%);
        }

        .page-hero::before {
            content: "✿";
            position: absolute;
            top: -85px;
            left: 8%;
            font-size: 220px;
            color: rgba(223, 103, 147, .07);
            transform: rotate(-20deg);
        }

        .page-hero::after {
            content: "♡";
            position: absolute;
            right: 7%;
            bottom: -30px;
            font-size: 150px;
            color: rgba(223, 103, 147, .08);
            transform: rotate(15deg);
        }

        .page-hero-content {
            position: relative;
            z-index: 1;
            max-width: 750px;
            margin: auto;
            text-align: center;
            animation: fadeUp .9s ease both;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 18px;
            margin-bottom: 25px;
            border: 1px solid #f5d5e1;
            border-radius: 30px;
            background: rgba(255, 255, 255, .8);
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .hero-label span {
            font-size: 15px;
        }

        .page-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 5vw, 65px);
            line-height: 1.15;
            letter-spacing: -2px;
            margin-bottom: 20px;
        }

        .page-hero h1 em {
            color: var(--pink);
            font-weight: 600;
        }

        .page-hero p {
            max-width: 570px;
            margin: auto;
            color: var(--muted);
            font-size: 13px;
            line-height: 2;
        }

        /* BREADCRUMB */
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

        /* STORE INFORMATION */
        .store-section {
            padding: 65px 8% 15px;
            background: var(--cream);
        }

        .store-card {
            display: flex;
            align-items: center;
            gap: 28px;
            padding: 25px;
            border: 1px solid rgba(239, 220, 228, .8);
            border-radius: 23px;
            background: white;
            box-shadow: var(--shadow);
        }

        .store-image,
        .store-placeholder {
            width: 125px;
            height: 125px;
            flex-shrink: 0;
            border-radius: 19px;
            object-fit: cover;
            background: var(--pink-light);
        }

        .store-placeholder {
            display: grid;
            place-items: center;
            font-size: 45px;
        }

        .store-info {
            min-width: 0;
        }

        .store-label {
            display: inline-block;
            padding: 8px 13px;
            margin-bottom: 10px;
            border-radius: 30px;
            background: var(--pink-light);
            color: var(--pink-dark);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .store-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .store-info p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
            margin-bottom: 4px;
        }

        /* PRODUCTS */
        .products-section {
            padding: 85px 8% 100px;
            background:
                radial-gradient(circle at 95% 8%, #f8dce7 0, transparent 25%),
                linear-gradient(135deg, #fff7f8, #fffaf5);
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 35px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eed9e1;
        }

        .eyebrow {
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 12px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 42px);
            line-height: 1.2;
        }

        .section-heading h2 em {
            color: var(--pink);
        }

        .product-count {
            flex-shrink: 0;
            padding: 11px 18px;
            border-radius: 30px;
            background: white;
            color: var(--pink-dark);
            box-shadow: 0 5px 18px rgba(73, 50, 59, .06);
            font-size: 10px;
            font-weight: 800;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 360px));
            justify-content: center;
            gap: 28px;
        }

        .product-card {
            width: 100%;
            overflow: hidden;
            border: 1px solid rgba(239, 220, 228, .8);
            border-radius: 21px;
            background: white;
            box-shadow: 0 8px 25px rgba(73, 50, 59, .06);
            transition: .35s;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(73, 50, 59, .13);
        }

        .product-image-wrap {
            position: relative;
            height: 230px;
            overflow: hidden;
            background: var(--pink-light);
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .55s;
        }

        .product-card:hover .product-image {
            transform: scale(1.08);
        }

        .image-placeholder {
            display: grid;
            place-items: center;
            width: 100%;
            height: 100%;
            font-size: 65px;
        }

        .product-label {
            position: absolute;
            top: 13px;
            left: 13px;
            padding: 8px 12px;
            border-radius: 30px;
            background: rgba(255,255,255,.94);
            color: var(--pink-dark);
            font-size: 9px;
            font-weight: 800;
            box-shadow: 0 4px 13px rgba(0,0,0,.06);
        }

        .product-content {
            padding: 20px;
        }

        .product-content h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            margin-bottom: 9px;
        }

        .product-description {
            min-height: 43px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
            margin-bottom: 17px;
        }

        .product-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 16px;
            border-top: 1px solid #f4e6ec;
        }

        .product-price {
            color: var(--pink-dark);
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .product-stock {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
        }

        .product-stock.available {
            color: #658b72;
        }

        .product-stock.sold-out {
            color: var(--pink-dark);
        }

        .product-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 17px;
        }

        .action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 1;
            min-width: 115px;
            padding: 12px 14px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            text-align: center;
            transition: .3s;
        }

        .detail-button {
            background: var(--pink-light);
            color: var(--pink-dark);
        }

        .detail-button:hover {
            background: #f7d4e2;
            transform: translateY(-2px);
        }

        .order-button {
            background: var(--pink);
            color: white;
            box-shadow: 0 6px 15px rgba(223, 103, 147, .2);
        }

        .order-button:hover {
            background: var(--pink-dark);
            transform: translateY(-2px);
        }

        /* EMPTY STATE */
        .empty-state {
            grid-column: 1 / -1;
            padding: 55px 25px;
            border: 1px dashed #e9b9ca;
            border-radius: 24px;
            background: rgba(255,255,255,.8);
            text-align: center;
        }

        .empty-icon {
            display: grid;
            place-items: center;
            width: 75px;
            height: 75px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: var(--pink-light);
            font-size: 34px;
        }

        .empty-state h3 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin-bottom: 10px;
        }

        .empty-state p {
            max-width: 430px;
            margin: auto;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            margin-top: 22px;
            padding: 14px 24px;
            border-radius: 35px;
            background: var(--pink);
            color: white;
            font-size: 11px;
            font-weight: 800;
            box-shadow: 0 10px 25px rgba(223, 103, 147, .25);
            transition: .3s;
        }

        .back-button:hover {
            background: var(--pink-dark);
            transform: translateY(-4px);
        }

        /* FOOTER */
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

        /* ANIMATIONS */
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

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .navbar {
                padding-left: 5%;
                padding-right: 5%;
            }

            .nav-links {
                gap: 17px;
            }

            .store-section,
            .products-section {
                padding-left: 6%;
                padding-right: 6%;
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

            .page-hero {
                padding: 65px 7%;
            }

            .breadcrumb {
                padding-left: 6%;
                padding-right: 6%;
            }

            .store-section {
                padding: 55px 6% 10px;
            }

            .store-card {
                gap: 20px;
            }

            .products-section {
                padding: 75px 6%;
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

            .page-hero {
                padding: 55px 6%;
            }

            .page-hero h1 {
                font-size: 40px;
                letter-spacing: -1.5px;
            }

            .page-hero p {
                font-size: 12px;
            }

            .breadcrumb {
                font-size: 10px;
            }

            .store-section {
                padding: 40px 6% 5px;
            }

            .store-card {
                flex-direction: column;
                align-items: flex-start;
                padding: 20px;
            }

            .store-image,
            .store-placeholder {
                width: 100%;
                height: 190px;
            }

            .store-info h2 {
                font-size: 24px;
            }

            .products-section {
                padding: 65px 6%;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
                margin-bottom: 30px;
            }

            .section-heading h2 {
                font-size: 32px;
            }

            .product-grid {
                grid-template-columns: minmax(0, 360px);
            }

            .product-image-wrap {
                height: 250px;
            }

            footer {
                padding: 50px 7% 20px;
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

    <!-- TOP BAR -->
    <div class="topbar">
        <span>♡</span> A LITTLE SWEETNESS MAKES EVERY MOMENT SPECIAL <span>♡</span>
    </div>

    <!-- NAVIGATION -->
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

    <!-- PAGE HERO -->
    <header class="page-hero">
        <div class="page-hero-content">

            <div class="hero-label">
                <span>✦</span> A SWEET COLLECTION
            </div>

            <h1>
                Discover Our
                <em>Lovely Desserts.</em>
            </h1>

            <p>
                Temukan berbagai pilihan dessert istimewa dari toko
                favoritmu. Mulai dari cake yang lembut hingga aneka
                camilan manis yang siap menemani setiap momen spesialmu.
            </p>

        </div>
    </header>

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('pelanggan.daftar-toko') }}">Daftar Toko</a>
        <span>/</span>
        Daftar Produk
    </div>

    <!-- STORE INFORMATION -->
    <section class="store-section">
        <div class="store-card">

            @if(!empty($store->image))
                <img
                    src="{{ asset('storage/' . $store->image) }}"
                    alt="{{ $store->name }}"
                    class="store-image"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
                >

                <div class="store-placeholder" style="display:none;">
                    🍰
                </div>
            @else
                <div class="store-placeholder">
                    🍰
                </div>
            @endif

            <div class="store-info">
                <span class="store-label">
                    ✦ DESSERTBLOOM STORE
                </span>

                <h2>{{ $store->name }}</h2>

                <p>
                    {{ $store->description ?: 'Selamat datang di toko dessert kami. Temukan berbagai pilihan dessert favoritmu!' }}
                </p>

                @if($store->address)
                    <p>📍 {{ $store->address }}</p>
                @endif

                @if($store->phone)
                    <p>☎ {{ $store->phone }}</p>
                @endif
            </div>

        </div>
    </section>

    <!-- PRODUCT LIST -->
    <section class="products-section">

        <div class="section-heading">
            <div>
                <div class="eyebrow">OUR SWEET COLLECTION</div>

                <h2>
                    Daftar Produk
                    <em>Spesial.</em>
                </h2>
            </div>

            <div class="product-count">
                {{ $store->products->count() }} Produk
            </div>
        </div>

        @if($store->products->count() > 0)

            <div class="product-grid">

                @foreach($store->products as $product)

                    <article class="product-card">

                        <div class="product-image-wrap">

                            @if(!empty($product->image))
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="product-image"
                                    loading="lazy"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
                                >

                                <div class="image-placeholder" style="display:none;">
                                    🍰
                                </div>
                            @else
                                <div class="image-placeholder">
                                    🍰
                                </div>
                            @endif

                            <span class="product-label">
                                ✦ SWEET SELECTION
                            </span>

                        </div>

                        <div class="product-content">

                            <h3>{{ $product->name }}</h3>

                            <p class="product-description">
                                {{ $product->description ?: 'Dessert lezat dengan rasa istimewa. Cocok untuk menemani hari-harimu.' }}
                            </p>

                            <div class="product-bottom">
                                <div>
                                    <div class="product-price">
                                        Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                    </div>

                                    @if($product->stock > 0)
                                        <div class="product-stock available">
                                            Stok tersedia: {{ $product->stock }}
                                        </div>
                                    @else
                                        <div class="product-stock sold-out">
                                            Stok habis
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="product-actions">

                                <a
                                    href="{{ route('pelanggan.detail-produk', $product->id) }}"
                                    class="action-button detail-button">
                                    Lihat Detail
                                </a>

                                @if($product->stock > 0)
                                    <a
                                        href="{{ route('pelanggan.formulir-pemesanan', $product->id) }}"
                                        class="action-button order-button">
                                        Pesan Sekarang
                                    </a>
                                @endif

                            </div>

                        </div>

                    </article>

                @endforeach

            </div>

        @else

            <div class="empty-state">

                <div class="empty-icon">🧁</div>

                <h3>Something Sweet is Coming!</h3>

                <p>
                    Toko ini belum menambahkan produk dessert.
                    Silakan kunjungi toko lainnya atau kembali lagi
                    nanti untuk menemukan pilihan dessert yang tersedia.
                </p>

                <a
                    href="{{ route('pelanggan.daftar-toko') }}"
                    class="back-button">
                    ← Kembali ke Daftar Toko
                </a>

            </div>

        @endif

    </section>

    <!-- FOOTER -->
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