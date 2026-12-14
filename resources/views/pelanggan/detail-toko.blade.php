```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>Detail Toko | DessertBloom</title>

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

        /* NAVBAR */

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

        /* MAIN CONTAINER */

        .container {
            max-width: 1440px;
            margin: auto;
            padding: 45px 8% 90px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 25px;
            color: var(--pink-dark);
            font-size: 12px;
            font-weight: 800;
            transition: .3s;
        }

        .back-link:hover {
            color: var(--brown);
            transform: translateX(-4px);
        }

        /* STORE COVER */

        .store-cover {
            height: 420px;
            position: relative;
            overflow: hidden;
            border-radius: 25px;
            background:
                linear-gradient(120deg, #fbd9e6, #fff0f5);
            box-shadow: var(--shadow);
        }

        .store-cover > img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .6s;
        }

        .store-cover:hover > img {
            transform: scale(1.025);
        }

        .store-cover::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                0deg,
                rgba(45, 24, 34, .78),
                rgba(45, 24, 34, .12) 70%,
                transparent
            );
        }

        .cover-label {
            position: absolute;
            left: 45px;
            bottom: 42px;
            z-index: 2;
            color: white;
        }

        .cover-label small {
            display: inline-block;
            padding: 10px 17px;
            border-radius: 30px;
            background: var(--pink);
            color: white;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.5px;
        }

        .cover-label h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(35px, 5vw, 55px);
            margin-top: 15px;
            letter-spacing: -1px;
        }

        /* STORE INFORMATION */

        .store-content {
            display: grid;
            grid-template-columns: 1.5fr .8fr;
            gap: 25px;
            margin-top: 30px;
        }

        .info-card,
        .contact-card {
            padding: 32px;
            border: 1px solid rgba(239, 220, 228, .8);
            border-radius: 23px;
            background: white;
            box-shadow: var(--shadow);
        }

        .section-label {
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2.5px;
            margin-bottom: 12px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin-bottom: 17px;
        }

        .description {
            color: var(--muted);
            font-size: 12px;
            line-height: 2;
        }

        .store-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 25px;
        }

        .detail-item {
            padding: 19px;
            border: 1px solid #f5e4eb;
            border-radius: 17px;
            background: var(--pink-pale);
        }

        .detail-item small {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .detail-item strong {
            display: block;
            color: var(--brown);
            font-size: 12px;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        /* CONTACT CARD */

        .contact-card {
            display: flex;
            flex-direction: column;
            justify-content: center;
            background:
                radial-gradient(circle at 100% 0%, #fbd9e6, transparent 45%),
                linear-gradient(145deg, #fff5f8, white);
        }

        .contact-icon {
            display: grid;
            place-items: center;
            width: 55px;
            height: 55px;
            margin-bottom: 20px;
            border-radius: 18px;
            background: white;
            box-shadow: 0 7px 20px rgba(73, 50, 59, .06);
            font-size: 25px;
        }

        .contact-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 2;
            margin-bottom: 24px;
        }

        .pink-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 15px 20px;
            border-radius: 30px;
            background: var(--pink);
            color: white;
            font-size: 11px;
            font-weight: 800;
            text-align: center;
            box-shadow: 0 10px 25px rgba(223, 103, 147, .25);
            transition: .3s;
        }

        .pink-button:hover {
            background: var(--pink-dark);
            transform: translateY(-4px);
        }

        /* PRODUCTS SECTION */

        .products-section {
            margin-top: 90px;
        }

        .products-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 32px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eed9e1;
        }

        .products-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 42px);
        }

        .products-heading h2 em {
            color: var(--pink);
        }

        .products-heading p {
            margin-top: 9px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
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
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 23px;
        }

        .product-card {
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

        .product-image {
            position: relative;
            height: 230px;
            overflow: hidden;
            background: var(--pink-light);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .55s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.08);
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

        .product-info {
            padding: 21px;
        }

        .product-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            margin-bottom: 9px;
        }

        .product-info p {
            min-height: 43px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        .product-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #f4e6ec;
        }

        .price {
            color: var(--pink-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .detail-button {
            padding: 9px 13px;
            border-radius: 25px;
            background: var(--pink-light);
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* EMPTY STATE */

        .empty-state {
            grid-column: 1 / -1;
            padding: 55px 25px;
            border: 1px dashed #e9b9ca;
            border-radius: 24px;
            background: rgba(255,255,255,.85);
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
            font-size: 26px;
            margin-bottom: 10px;
        }

        .empty-state p {
            max-width: 430px;
            margin: auto;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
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

        /* RESPONSIVE */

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

            .store-cover {
                height: 340px;
            }

            .store-content {
                grid-template-columns: 1fr;
            }

            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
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

            .store-cover {
                height: 270px;
                border-radius: 19px;
            }

            .cover-label {
                left: 22px;
                bottom: 25px;
            }

            .cover-label h1 {
                font-size: 34px;
            }

            .store-content {
                gap: 18px;
                margin-top: 20px;
            }

            .info-card,
            .contact-card {
                padding: 23px;
            }

            .store-details {
                grid-template-columns: 1fr;
            }

            .products-section {
                margin-top: 65px;
            }

            .products-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 15px;
            }

            .product-grid {
                grid-template-columns: 1fr;
                gap: 19px;
            }

            .product-image {
                height: 250px;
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
            <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">Cek Pesanan ↗</a>
        </div>
    </nav>

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('pelanggan.daftar-toko') }}">Daftar Toko</a>
        <span>/</span>
        Detail Toko
    </div>

    <main class="container">

        <a href="{{ route('pelanggan.daftar-toko') }}" class="back-link">
            ← Kembali ke Daftar Toko
        </a>

        <!-- STORE COVER -->
        <section class="store-cover">

            <img
                src="{{ !empty($store->image) ? asset('storage/' . $store->image) : 'https://images.unsplash.com/photo-1556217477-d325251ece38?w=1400' }}"
                alt="{{ $store->name }}"
                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1556217477-d325251ece38?w=1400';"
            >

            <div class="cover-label">
                <small>✦ DESSERTBLOOM STORE</small>
                <h1>{{ $store->name }}</h1>
            </div>

        </section>

        <!-- STORE INFORMATION -->
        <section class="store-content">

            <div class="info-card">

                <div class="section-label">GET TO KNOW OUR STORE</div>

                <h2 class="section-title">Tentang Toko Ini</h2>

                <p class="description">
                    {{ $store->description ?: 'Selamat datang di toko dessert kami! Kami menyediakan berbagai pilihan dessert lezat yang dibuat dengan bahan berkualitas dan penuh perhatian. Temukan dessert favoritmu dan nikmati pengalaman manis bersama kami.' }}
                </p>

                <div class="store-details">

                    <div class="detail-item">
                        <small>📍 ALAMAT TOKO</small>
                        <strong>
                            {{ $store->address ?: 'Informasi alamat belum tersedia' }}
                        </strong>
                    </div>

                    <div class="detail-item">
                        <small>📞 NOMOR TELEPON</small>
                        <strong>
                            {{ $store->phone ?: 'Informasi kontak belum tersedia' }}
                        </strong>
                    </div>

                </div>

            </div>

            <aside class="contact-card">

                <div class="contact-icon">🧁</div>

                <div class="section-label">YOUR SWEET MOMENT STARTS HERE</div>

                <h2 class="section-title">Yuk, Pilih Dessert!</h2>

                <p>
                    Jelajahi berbagai pilihan dessert yang tersedia di toko ini.
                    Temukan menu favoritmu dan lakukan pemesanan dengan mudah.
                </p>

                <a
                    href="{{ route('pelanggan.daftar-produk', ['store' => $store->id]) }}"
                    class="pink-button">
                    Lihat Semua Produk →
                </a>

            </aside>

        </section>

        <!-- PRODUCT COLLECTION -->
        <section class="products-section">

            <div class="products-heading">

                <div>
                    <div class="section-label">OUR SWEET COLLECTION</div>

                    <h2>
                        Menu Dessert <em>Pilihan.</em>
                    </h2>

                    <p>
                        Temukan berbagai dessert lezat dari toko ini.
                    </p>
                </div>

                <div class="product-count">
                    {{ $store->products->count() }} Produk
                </div>

            </div>

            <div class="product-grid">

                @forelse($store->products->take(3) as $product)

                    <article class="product-card">

                        <div class="product-image">

                            <img
                                src="{{ !empty($product->image) ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=700' }}"
                                alt="{{ $product->name }}"
                                loading="lazy"
                                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=700';"
                            >

                            <span class="product-label">
                                ✦ SWEET SELECTION
                            </span>

                        </div>

                        <div class="product-info">

                            <h3>{{ $product->name }}</h3>

                            <p>
                                {{ $product->description ?: 'Dessert lezat dengan rasa istimewa.' }}
                            </p>

                            <div class="product-bottom">

                                <span class="price">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>

                                <span class="detail-button">
                                    Stok: {{ $product->stock }}
                                </span>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="empty-state">

                        <div class="empty-icon">🧁</div>

                        <h3>Belum Ada Produk</h3>

                        <p>
                            Produk dari toko ini akan ditampilkan di sini.
                            Silakan kunjungi kembali nanti untuk melihat
                            pilihan dessert yang tersedia.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

    </main>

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