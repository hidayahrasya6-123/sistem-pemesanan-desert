
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DessertBloom | Beranda</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --pink: #e85b91;
            --dark: #c83e76;
            --soft: #fff0f5;
            --cream: #fffaf6;
            --brown: #493039;
            --muted: #927b83;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--brown);
        }

        a { text-decoration: none; color: inherit; }

        .navbar {
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 5px 25px #4930390c;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 800;
            color: var(--pink);
        }

        .logo span { color: var(--brown); }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .nav-links a:hover { color: var(--pink); }

        .nav-button {
            background: var(--pink);
            color: white !important;
            padding: 12px 22px;
            border-radius: 30px;
        }

        .hero {
            padding: 85px 7%;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 45px;
            background:
                radial-gradient(circle at 10% 15%, #ffe1ec, transparent 32%),
                radial-gradient(circle at 90% 90%, #ffe8dc, transparent 30%),
                var(--soft);
        }

        .hero-tag {
            display: inline-block;
            background: white;
            color: var(--dark);
            padding: 10px 18px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 5vw, 65px);
            line-height: 1.15;
            margin-bottom: 22px;
        }

        .hero h1 span { color: var(--pink); }

        .hero p {
            color: var(--muted);
            line-height: 1.9;
            font-size: 15px;
            max-width: 520px;
            margin-bottom: 30px;
        }

        .primary-btn {
            display: inline-block;
            padding: 15px 25px;
            border-radius: 30px;
            background: var(--pink);
            color: white;
            font-weight: 800;
            font-size: 14px;
            box-shadow: 0 9px 22px #e85b9140;
            transition: .3s;
        }

        .primary-btn:hover {
            background: var(--dark);
            transform: translateY(-3px);
        }

        .hero-image { position: relative; }

        .hero-image img {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border: 9px solid white;
            border-radius: 35px;
            box-shadow: 0 20px 55px #5f2d412b;
        }

        .hero-note {
            position: absolute;
            bottom: 25px;
            left: -20px;
            padding: 17px 22px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 10px 30px #461e321f;
        }

        .hero-note strong {
            display: block;
            color: var(--dark);
        }

        .hero-note small { color: var(--muted); }

        section { padding: 75px 7%; }

        .section-heading {
            text-align: center;
            margin-bottom: 38px;
        }

        .eyebrow {
            color: var(--pink);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(29px, 4vw, 41px);
            margin-bottom: 12px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .category {
            padding: 27px 15px;
            text-align: center;
            background: white;
            border: 1px solid #f8e3eb;
            border-radius: 23px;
            transition: .3s;
        }

        .category:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 28px #e85b9120;
        }

        .category-icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 15px;
            display: grid;
            place-items: center;
            background: var(--soft);
            border-radius: 50%;
            font-size: 34px;
        }

        .category h3 { font-size: 15px; }

        .product-section { background: #fff1f5; }

        .store-block { margin-bottom: 48px; }

        .store-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .store-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
        }

        .store-heading a {
            color: var(--dark);
            font-size: 13px;
            font-weight: 800;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .product-card {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 8px 25px #4930390c;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 30px #49303918;
        }

        .product-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: var(--soft);
        }

        .product-info { padding: 18px; }

        .product-info h4 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .product-info p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 12px;
        }

        .product-price {
            color: var(--dark);
            font-weight: 800;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .product-link {
            display: block;
            text-align: center;
            padding: 11px;
            border-radius: 25px;
            color: white;
            background: var(--pink);
            font-size: 12px;
            font-weight: 800;
        }

        .empty-state {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 20px;
            color: var(--muted);
            line-height: 1.8;
        }

        .promo { padding: 65px 7%; }

        .promo-box {
            background: linear-gradient(120deg, #e85b91, #f59bb9);
            color: white;
            padding: 50px;
            border-radius: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .promo-box h2 {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            margin-bottom: 12px;
        }

        .promo-box p {
            font-size: 14px;
            line-height: 1.8;
            max-width: 550px;
        }

        .white-btn {
            display: inline-block;
            background: white;
            color: var(--dark);
            padding: 15px 23px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        footer {
            background: var(--brown);
            color: white;
            padding: 48px 7% 22px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 35px;
            margin-bottom: 35px;
        }

        footer h3 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin-bottom: 14px;
        }

        footer h4 { margin-bottom: 14px; }

        footer p, footer a {
            color: #e8d7de;
            font-size: 13px;
            line-height: 2;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
        }

        .copyright {
            border-top: 1px solid #ffffff25;
            padding-top: 20px;
            text-align: center;
            color: #d9c3cc;
            font-size: 12px;
        }

        @media(max-width: 950px) {
            .hero { grid-template-columns: 1fr; }
            .category-grid { grid-template-columns: repeat(2, 1fr); }
            .product-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 600px) {
            .navbar { flex-direction: column; gap: 15px; }
            .nav-links { flex-wrap: wrap; justify-content: center; gap: 13px; }
            .nav-links a { font-size: 12px; }
            .hero { padding: 55px 6%; }
            .hero-image img { height: 290px; }
            .hero-note { left: 5px; }
            section { padding: 55px 6%; }
            .category-grid, .product-grid { grid-template-columns: 1fr; }
            .promo-box { padding: 32px 25px; flex-direction: column; align-items: flex-start; }
            .promo-box h2 { font-size: 28px; }
            .footer-content { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('pelanggan.beranda') }}" class="logo">
        Dessert<span>Bloom.</span>
    </a>

    <div class="nav-links">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <a href="{{ route('pelanggan.tentang') }}">Tentang Kami</a>
        <a href="{{ route('pelanggan.daftar-produk') }}">Produk Dessert</a>
        <a href="{{ route('pelanggan.galeri') }}">Galeri</a>
        <a href="{{ route('pelanggan.kontak') }}">Kontak</a>
        <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">Cek Pesanan</a>
    </div>
</nav>

<header class="hero">
    <div>
        <span class="hero-tag">♡ SWEET MOMENTS START HERE</span>

        <h1>
            Temukan Kelezatan
            <span>di Setiap Gigitan.</span>
        </h1>

        <p>
            Nikmati berbagai pilihan dessert favorit dari toko-toko pilihan.
            Temukan cake, brownies, pudding, dessert box, dan berbagai
            hidangan manis lainnya hanya di DessertBloom.
        </p>

        <a href="{{ route('pelanggan.daftar-produk') }}" class="primary-btn">
            Jelajahi Produk →
        </a>
    </div>

    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1000&q=85" alt="Aneka cake dessert">
        <div class="hero-note">
            <strong>♡ Made with Love</strong>
            <small>Sweetness in every bite</small>
        </div>
    </div>
</header>

<section>
    <div class="section-heading">
        <div class="eyebrow">OUR CATEGORIES</div>
        <h2>Temukan Dessert Favoritmu</h2>
        <p>Pilih jenis dessert yang paling kamu sukai.</p>
    </div>

    <div class="category-grid">
        <div class="category">
            <div class="category-icon">🎂</div>
            <h3>Cake</h3>
        </div>
        <div class="category">
            <div class="category-icon">🍫</div>
            <h3>Brownies</h3>
        </div>
        <div class="category">
            <div class="category-icon">🍮</div>
            <h3>Pudding</h3>
        </div>
        <div class="category">
            <div class="category-icon">🍩</div>
            <h3>Donat</h3>
        </div>
    </div>
</section>

<section class="product-section">
    <div class="section-heading">
        <div class="eyebrow">FRESH FROM OUR STORES</div>
        <h2>Produk Dessert Pilihan</h2>
        <p>Lihat produk-produk dessert yang tersedia dari setiap toko.</p>
    </div>

    @forelse(($stores ?? []) as $store)
        <div class="store-block">
            <div class="store-heading">
                <h3>{{ $store->name }}</h3>
                <a href="{{ route('pelanggan.daftar-produk', ['store' => $store->id]) }}">
                    Lihat Semua Produk →
                </a>
            </div>

            <div class="product-grid">
                @forelse(($store->products ?? []) as $product)
                    <article class="product-card">
                        <img
                            src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/600x400/fff0f5/c83e76?text=DessertBloom' }}"
                            alt="{{ $product->name }}">

                        <div class="product-info">
                            <h4>{{ $product->name }}</h4>

                            <p>
                                {{ \Illuminate\Support\Str::limit($product->description ?? 'Dessert lezat dari toko pilihan.', 75) }}
                            </p>

                            <div class="product-price">
                                Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                            </div>

                            <a
                                href="{{ route('pelanggan.detail-produk', ['product' => $product->id]) }}"
                                class="product-link">
                                Lihat Detail Produk
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        Belum ada produk yang tersedia dari toko ini.
                    </div>
                @endforelse
            </div>
        </div>
    @empty
        <div class="empty-state">
            <h3>Belum Ada Produk Dessert</h3>
            <p>Produk dari toko yang tersedia akan muncul di halaman ini.</p>
        </div>
    @endforelse
</section>

<section class="promo">
    <div class="promo-box">
        <div>
            <h2>Sudah Menemukan Dessert Favoritmu?</h2>
            <p>
                Pilih produk yang kamu sukai, lakukan pemesanan dengan mudah,
                dan pantau status pesananmu melalui DessertBloom.
            </p>
        </div>

        <a href="{{ route('pelanggan.daftar-produk') }}" class="white-btn">
            Lihat Produk →
        </a>
    </div>
</section>

<footer>
    <div class="footer-content">
        <div>
            <h3>DessertBloom.</h3>
            <p>
                Platform pemesanan dessert yang menghubungkan pelanggan
                dengan berbagai toko dessert dalam satu tempat.
            </p>
        </div>

        <div>
            <h4>Navigasi</h4>
            <div class="footer-links">
                <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
                <a href="{{ route('pelanggan.tentang') }}">Tentang Kami</a>
                <a href="{{ route('pelanggan.daftar-produk') }}">Produk Dessert</a>
                <a href="{{ route('pelanggan.galeri') }}">Galeri</a>
            </div>
        </div>

        <div>
            <h4>Bantuan</h4>
            <div class="footer-links">
                <a href="{{ route('pelanggan.kontak') }}">Kontak</a>
                <a href="{{ route('pelanggan.cek-status') }}">Cek Status Pesanan</a>
            </div>
        </div>
    </div>

    <div class="copyright">
        © 2026 DessertBloom. All Rights Reserved.
    </div>
</footer>

</body>
</html>