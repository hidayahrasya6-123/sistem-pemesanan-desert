<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>Galeri Dessert | DessertBloom</title>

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

        /* TOPBAR - SAMA DENGAN BERANDA */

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

        /* NAVBAR - SAMA DENGAN BERANDA */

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
            white-space: nowrap;
        }

        .nav-button:hover {
            background: var(--pink-dark);
            transform: translateY(-3px);
        }

        /* HERO GALERI */

        .hero {
            position: relative;
            min-height: 390px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 65px 20px;
            background:
                linear-gradient(rgba(73, 50, 59, .52), rgba(73, 50, 59, .52)),
                url('https://images.unsplash.com/photo-1488477181946-6428a0291777?w=1600') center/cover;
            color: var(--white);
        }

        .hero-content {
            max-width: 700px;
        }

        .hero small {
            letter-spacing: 3px;
            font-size: 11px;
            font-weight: 700;
            color: #ffe3ed;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 6vw, 58px);
            margin: 15px 0;
        }

        .hero p {
            font-size: 13px;
            line-height: 1.9;
            color: #fff1f5;
        }

        /* GALERI */

        .gallery-section {
            padding: 75px 7%;
            max-width: 1450px;
            margin: auto;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-heading span {
            color: var(--pink-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin: 10px 0;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
        }

        /* FILTER */

        .filters {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 38px;
        }

        .filter-btn {
            border: 1px solid #f0cbd9;
            background: var(--white);
            color: var(--brown);
            padding: 11px 23px;
            border-radius: 30px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--pink);
            color: var(--white);
            border-color: var(--pink);
            box-shadow: 0 5px 15px rgba(223, 103, 147, .2);
        }

        /* GRID GALERI */

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .gallery-card {
            background: var(--white);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 7px 25px rgba(92, 48, 66, .07);
            transition: .35s;
        }

        .gallery-card:hover {
            transform: translateY(-7px);
            box-shadow: var(--shadow);
        }

        .gallery-image {
            height: 230px;
            overflow: hidden;
            position: relative;
        }

        .gallery-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .5s;
        }

        .gallery-card:hover img {
            transform: scale(1.08);
        }

        .gallery-info {
            padding: 17px;
        }

        .gallery-info small {
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .gallery-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            margin-top: 7px;
        }

        .gallery-info p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 7px;
            line-height: 1.7;
        }

        .gallery-card.hide {
            display: none;
        }

        /* BANNER BAWAH */

        .bottom-banner {
            margin: 10px 7% 75px;
            padding: 45px 25px;
            text-align: center;
            border-radius: 22px;
            background: linear-gradient(120deg, #fce7ef, #fff5f7);
            border: 1px solid #f7e2eb;
        }

        .bottom-banner h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .bottom-banner p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .bottom-banner a {
            display: inline-block;
            background: var(--pink);
            color: var(--white);
            padding: 13px 25px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            transition: .25s;
        }

        .bottom-banner a:hover {
            background: var(--pink-dark);
            transform: translateY(-3px);
        }

        /* FOOTER - SAMA DENGAN BERANDA */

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

        /* RESPONSIVE - MENGIKUT BERANDA */

        @media (max-width: 1100px) {
            .navbar {
                padding-left: 5%;
                padding-right: 5%;
            }

            .nav-links {
                gap: 17px;
            }

            .gallery-grid {
                grid-template-columns: repeat(3, 1fr);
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

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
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

            .hero {
                min-height: 320px;
            }

            .gallery-section {
                padding: 55px 5%;
            }

            .section-heading h2 {
                font-size: 32px;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .gallery-image {
                height: 240px;
            }

            .bottom-banner {
                margin: 0 5% 55px;
                padding: 35px 20px;
            }

            .bottom-banner h2 {
                font-size: 24px;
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

    <!-- TOPBAR -->
    <div class="topbar">
        <span>♡</span> A LITTLE SWEETNESS MAKES EVERY MOMENT SPECIAL <span>♡</span>
    </div>

    <!-- NAVBAR -->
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

    <!-- HERO GALERI -->
    <section class="hero">
        <div class="hero-content">
            <small>OUR SWEET COLLECTION</small>
            <h1>Galeri Dessert</h1>
            <p>
                Temukan berbagai inspirasi dessert yang cantik,
                lezat, dan dibuat dengan penuh cinta.
                Setiap hidangan punya cerita manisnya sendiri!
            </p>
        </div>
    </section>

    <!-- GALERI -->
    <section class="gallery-section">

        <div class="section-heading">
            <span>MANISNYA SETIAP MOMEN</span>
            <h2>Jelajahi Koleksi Kami</h2>
            <p>Lihat berbagai pilihan dessert yang menggugah selera.</p>
        </div>

        <!-- FILTER -->
        <div class="filters">
            <button class="filter-btn active" data-filter="all">Semua</button>
            <button class="filter-btn" data-filter="cake">Cake</button>
            <button class="filter-btn" data-filter="dessert-box">Dessert Box</button>
            <button class="filter-btn" data-filter="pudding">Pudding</button>
            <button class="filter-btn" data-filter="cookies">Cookies</button>
        </div>

        <!-- FOTO DESSERT -->
        <div class="gallery-grid">

            <div class="gallery-card" data-category="cake">
                <div class="gallery-image">
                    <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=700" alt="Chocolate Cake">
                </div>
                <div class="gallery-info">
                    <small>Cake</small>
                    <h3>Chocolate Birthday Cake</h3>
                    <p>Kue cokelat lembut untuk momen spesial.</p>
                </div>
            </div>

            <div class="gallery-card" data-category="dessert-box">
                <div class="gallery-image">
                    <img src="https://images.unsplash.com/photo-1488477181946-6428a0291777?w=700" alt="Dessert">
                </div>
                <div class="gallery-info">
                    <small>Dessert Box</small>
                    <h3>Sweet Cream Dessert</h3>
                    <p>Perpaduan krim lembut dengan rasa manis.</p>
                </div>
            </div>

            <div class="gallery-card" data-category="cookies">
                <div class="gallery-image">
                    <img src="https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=700" alt="Cookies">
                </div>
                <div class="gallery-info">
                    <small>Cookies</small>
                    <h3>Chocolate Cookies</h3>
                    <p>Cookies renyah dengan taburan cokelat.</p>
                </div>
            </div>

            <div class="gallery-card" data-category="cake">
                <div class="gallery-image">
                    <img src="https://images.unsplash.com/photo-1571115177098-24ec42ed204d?w=700" alt="Strawberry Cake">
                </div>
                <div class="gallery-info">
                    <small>Cake</small>
                    <h3>Strawberry Cream Cake</h3>
                    <p>Kue lembut dengan sentuhan buah segar.</p>
                </div>
            </div>

            <div class="gallery-card" data-category="pudding">
                <div class="gallery-image">
                    <img src="https://images.unsplash.com/photo-1488477181946-6428a0291777?w=700" alt="Pudding">
                </div>
                <div class="gallery-info">
                    <small>Pudding</small>
                    <h3>Vanilla Sweet Pudding</h3>
                    <p>Pudding lembut dengan rasa vanilla.</p>
                </div>
            </div>

            <div class="gallery-card" data-category="dessert-box">
                <div class="gallery-image">
                    <img src="https://images.unsplash.com/photo-1551024506-0bccd828d307?w=700" alt="Dessert Box">
                </div>
                <div class="gallery-info">
                    <small>Dessert Box</small>
                    <h3>Chocolate Sweet Treat</h3>
                    <p>Camilan manis untuk menemani harimu.</p>
                </div>
            </div>

            <div class="gallery-card" data-category="cookies">
                <div class="gallery-image">
                    <img src="https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=700" alt="Cookies">
                </div>
                <div class="gallery-info">
                    <small>Cookies</small>
                    <h3>Homemade Cookies</h3>
                    <p>Kue kering dengan rasa yang istimewa.</p>
                </div>
            </div>

            <div class="gallery-card" data-category="cake">
                <div class="gallery-image">
                    <img src="https://images.unsplash.com/photo-1565958011703-44f9829ba187?w=700" alt="Strawberry Dessert">
                </div>
                <div class="gallery-info">
                    <small>Cake</small>
                    <h3>Berry Delight Cake</h3>
                    <p>Manis dan segar dalam satu sajian.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- BANNER BAWAH -->
    <section class="bottom-banner">
        <h2>Sudah Menemukan Favoritmu? 💗</h2>
        <p>Yuk, jelajahi toko dessert dan temukan hidangan manis pilihanmu!</p>
        <a href="{{ route('pelanggan.daftar-toko') }}">Jelajahi Toko</a>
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

    <!-- FILTER GALERI -->
    <script>
        const filterButtons = document.querySelectorAll('.filter-btn');
        const galleryCards = document.querySelectorAll('.gallery-card');

        filterButtons.forEach(button => {
            button.addEventListener('click', function () {
                const selectedCategory = this.dataset.filter;

                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');

                galleryCards.forEach(card => {
                    const category = card.dataset.category;

                    if (selectedCategory === 'all' || category === selectedCategory) {
                        card.classList.remove('hide');
                    } else {
                        card.classList.add('hide');
                    }
                });
            });
        });
    </script>

</body>
</html>