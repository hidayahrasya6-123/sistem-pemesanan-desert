
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami | DessertBloom</title>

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
            gap: 27px;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .nav-links a:hover,
        .nav-links .active { color: var(--pink); }

        .nav-button {
            background: var(--pink);
            color: white !important;
            padding: 12px 22px;
            border-radius: 30px;
        }

        .hero {
            padding: 75px 7%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 50px;
            background: var(--soft);
        }

        .eyebrow {
            color: var(--pink);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 17px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(40px, 5vw, 58px);
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero h1 span { color: var(--pink); }

        .hero p {
            color: var(--muted);
            font-size: 15px;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        .hero img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 30px;
            border: 8px solid white;
            box-shadow: 0 15px 40px #49303920;
        }

        .section {
            padding: 80px 7%;
        }

        .heading {
            text-align: center;
            margin-bottom: 42px;
        }

        .heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            margin-bottom: 13px;
        }

        .heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
        }

        .story {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            align-items: center;
            gap: 55px;
        }

        .story img {
            width: 100%;
            height: 390px;
            object-fit: cover;
            border-radius: 28px;
        }

        .story h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            margin-bottom: 18px;
        }

        .story p {
            color: var(--muted);
            line-height: 1.9;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .values-section { background: #fff1f5; }

        .values {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .value-card {
            background: white;
            padding: 32px 25px;
            border-radius: 24px;
            text-align: center;
            box-shadow: 0 8px 25px #4930390c;
            transition: .3s;
        }

        .value-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 30px #e85b9120;
        }

        .value-icon {
            width: 75px;
            height: 75px;
            background: var(--soft);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 35px;
            margin: 0 auto 20px;
        }

        .value-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-bottom: 12px;
        }

        .value-card p {
            font-size: 13px;
            line-height: 1.8;
            color: var(--muted);
        }

        .cta {
            padding: 65px 7%;
        }

        .cta-box {
            background: linear-gradient(120deg, #e85b91, #f59bb9);
            padding: 55px;
            border-radius: 30px;
            color: white;
            text-align: center;
        }

        .cta-box h2 {
            font-family: 'Playfair Display', serif;
            font-size: 37px;
            margin-bottom: 15px;
        }

        .cta-box p {
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .cta-box a {
            display: inline-block;
            padding: 14px 25px;
            background: white;
            color: var(--dark);
            border-radius: 30px;
            font-weight: 800;
            font-size: 13px;
        }

        footer {
            background: var(--brown);
            color: white;
            padding: 45px 7% 22px;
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

        @media(max-width: 800px) {
            .hero, .story { grid-template-columns: 1fr; }
            .values { grid-template-columns: 1fr; }
        }

        @media(max-width: 600px) {
            .navbar { flex-direction: column; gap: 15px; }
            .nav-links { flex-wrap: wrap; justify-content: center; gap: 12px; }
            .nav-links a { font-size: 12px; }
            .hero { padding: 50px 6%; }
            .hero img { height: 280px; }
            .section { padding: 55px 6%; }
            .heading h2 { font-size: 30px; }
            .cta-box { padding: 35px 22px; }
            .cta-box h2 { font-size: 29px; }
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
        <a href="{{ route('pelanggan.tentang') }}" class="active">Tentang Kami</a>
        <a href="{{ route('pelanggan.daftar-produk') }}">Produk Dessert</a>
        <a href="{{ route('pelanggan.galeri') }}">Galeri</a>
        <a href="{{ route('pelanggan.kontak') }}">Kontak</a>
        <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">Cek Pesanan</a>
    </div>
</nav>

<header class="hero">
    <div>
        <div class="eyebrow">GET TO KNOW US ♡</div>

        <h1>
            Tentang <span>DessertBloom</span>
        </h1>

        <p>
            DessertBloom merupakan platform pemesanan dessert berbasis
            website yang menghadirkan berbagai toko dessert dalam satu
            tempat. Kami membantu pelanggan menemukan dan memesan dessert
            favorit dengan cara yang lebih mudah dan praktis.
        </p>

        <p>
            Mulai dari cake, brownies, pudding, dessert box, hingga aneka
            camilan manis lainnya, semuanya dapat ditemukan melalui
            DessertBloom.
        </p>
    </div>

    <img
        src="https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1000&q=85"
        alt="Dessert cantik">
</header>

<section class="section">
    <div class="story">
        <img
            src="https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=1000&q=85"
            alt="Aneka dessert">

        <div>
            <div class="eyebrow">OUR STORY</div>
            <h2>Satu Platform, Banyak Pilihan Rasa</h2>

            <p>
                Kami memahami bahwa setiap toko dessert memiliki keunikan
                dan produk andalannya masing-masing. Namun, pelanggan
                terkadang kesulitan menemukan berbagai pilihan dessert
                dari toko yang berbeda.
            </p>

            <p>
                Karena itu, DessertBloom hadir untuk menghubungkan
                pelanggan dengan berbagai toko dessert melalui satu
                platform pemesanan yang praktis.
            </p>

            <p>
                Pelanggan dapat melihat toko, menjelajahi produk,
                melakukan pemesanan, dan memeriksa status pesanan
                menggunakan kode pesanan.
            </p>
        </div>
    </div>
</section>

<section class="section values-section">
    <div class="heading">
        <div class="eyebrow">WHY DESSERTBLOOM?</div>
        <h2>Mengapa Memilih Kami?</h2>
        <p>Kami ingin membuat pengalaman menemukan dessert menjadi lebih menyenangkan.</p>
    </div>

    <div class="values">
        <div class="value-card">
            <div class="value-icon">🍰</div>
            <h3>Banyak Pilihan</h3>
            <p>
                Temukan berbagai jenis dessert dari beragam toko
                dalam satu platform.
            </p>
        </div>

        <div class="value-card">
            <div class="value-icon">💗</div>
            <h3>Mudah dan Praktis</h3>
            <p>
                Jelajahi produk dan lakukan pemesanan dengan
                proses yang sederhana.
            </p>
        </div>

        <div class="value-card">
            <div class="value-icon">📦</div>
            <h3>Pantau Pesanan</h3>
            <p>
                Periksa perkembangan pesanan menggunakan kode
                pesanan yang diberikan.
            </p>
        </div>
    </div>
</section>

<section class="cta">
    <div class="cta-box">
        <h2>Yuk, Temukan Dessert Favoritmu!</h2>

        <p>
            Jelajahi berbagai produk manis dari toko-toko dessert
            pilihan dan nikmati pengalaman pemesanan yang praktis.
        </p>

        <a href="{{ route('pelanggan.daftar-produk') }}">
            Jelajahi Produk →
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