
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>Daftar Toko | DessertBloom</title>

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

        button,
        input {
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
            padding: 85px 8% 75px;
            text-align: center;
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
            max-width: 700px;
            margin: auto;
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
            font-size: clamp(42px, 5vw, 62px);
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

        /* STORE SECTION */

        .store-section {
            padding: 85px 8% 100px;
            background:
                radial-gradient(circle at 95% 8%, #f8dce7 0, transparent 25%),
                linear-gradient(135deg, #fff7f8, #fffaf5);
        }

        .section-heading {
            max-width: 650px;
            margin: 0 auto 38px;
            text-align: center;
        }

        .eyebrow {
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 3px;
            margin-bottom: 14px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 47px);
            line-height: 1.2;
            margin-bottom: 15px;
        }

        .section-heading h2 em {
            color: var(--pink);
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        /* SEARCH */

        .search-wrapper {
            max-width: 580px;
            margin: 0 auto 45px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 9px 8px 20px;
            border: 1px solid #f0dce4;
            border-radius: 35px;
            background: white;
            box-shadow: 0 10px 30px rgba(73, 50, 59, .06);
            transition: .3s;
        }

        .search-box:focus-within {
            border-color: var(--pink);
            box-shadow: 0 10px 30px rgba(223, 103, 147, .13);
        }

        .search-icon {
            color: var(--pink-dark);
            font-size: 19px;
        }

        .search-box input {
            width: 100%;
            min-width: 0;
            padding: 11px 0;
            border: none;
            outline: none;
            background: transparent;
            color: var(--brown);
            font-size: 12px;
        }

        .search-box input::placeholder {
            color: #b49fa6;
        }

        .search-box button {
            flex-shrink: 0;
            padding: 13px 23px;
            border: none;
            border-radius: 30px;
            background: var(--pink);
            color: white;
            font-size: 11px;
            font-weight: 800;
            cursor: pointer;
            transition: .3s;
        }

        .search-box button:hover {
            background: var(--pink-dark);
        }

        /* STORE GRID */

        .store-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .store-card {
            overflow: hidden;
            border: 1px solid rgba(239, 220, 228, .8);
            border-radius: 21px;
            background: white;
            box-shadow: 0 8px 25px rgba(73, 50, 59, .06);
            transition: .35s;
        }

        .store-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(73, 50, 59, .13);
        }

        .store-image {
            position: relative;
            height: 225px;
            overflow: hidden;
            background: var(--pink-light);
        }

        .store-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .55s;
        }

        .store-card:hover .store-image img {
            transform: scale(1.08);
        }

        .store-label {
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

        .store-info {
            padding: 21px;
        }

        .store-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-bottom: 9px;
        }

        .store-description {
            min-height: 43px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
            margin-bottom: 17px;
        }

        .store-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 0;
            margin-bottom: 15px;
            border-top: 1px solid #f4e8ed;
            border-bottom: 1px solid #f4e8ed;
            color: var(--muted);
            font-size: 10px;
        }

        .store-meta span {
            color: var(--pink-dark);
            font-size: 14px;
        }

        .store-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px;
            border-radius: 30px;
            background: var(--pink-light);
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            transition: .3s;
        }

        .store-link:hover {
            background: var(--pink);
            color: white;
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
            font-size: 24px;
            margin-bottom: 9px;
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

            .store-section {
                padding-left: 6%;
                padding-right: 6%;
            }

            .store-grid {
                grid-template-columns: repeat(2, 1fr);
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

            .store-section {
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

            .store-section {
                padding: 65px 6%;
            }

            .section-heading {
                margin-bottom: 32px;
            }

            .section-heading h2 {
                font-size: 32px;
            }

            .search-wrapper {
                margin-bottom: 32px;
            }

            .search-box {
                padding-left: 14px;
            }

            .search-box button {
                padding: 12px 16px;
            }

            .store-grid {
                grid-template-columns: 1fr;
                gap: 19px;
            }

            .store-image {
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
                <span>✦</span> DISCOVER OUR DESSERT STORES
            </div>

            <h1>
                Find Your Sweet
                <em>Favorite Store.</em>
            </h1>

            <p>
                Jelajahi berbagai toko dessert pilihan yang tersedia
                di DessertBloom. Temukan toko favoritmu, lihat pilihan
                produknya, dan pilih dessert yang paling kamu sukai.
            </p>

        </div>
    </header>

    <!-- STORE LIST -->
    <section class="store-section">

        <div class="section-heading">
            <div class="eyebrow">A LITTLE WORLD OF SWEETNESS</div>

            <h2>
                Our Lovely
                <em>Dessert Stores.</em>
            </h2>

            <p>
                Setiap toko punya keunikan dan sajian istimewanya sendiri.
                Temukan berbagai pilihan dessert lezat dari toko-toko
                yang menjadi bagian dari keluarga DessertBloom.
            </p>
        </div>

        <!-- SEARCH -->
        <div class="search-wrapper">
            <div class="search-box">
                <span class="search-icon">⌕</span>

                <input
                    type="text"
                    id="storeSearch"
                    placeholder="Cari nama toko dessert..."
                    autocomplete="off">

                <button type="button" onclick="searchStores()">
                    Cari Toko
                </button>
            </div>
        </div>

        <!-- STORE CARDS -->
        <div class="store-grid" id="storeGrid">

            @forelse(($stores ?? []) as $store)

                <article
                    class="store-card"
                    data-name="{{ strtolower($store->name) }}">

                    <div class="store-image">
                        <img
                            src="{{ $store->image ? asset('storage/' . $store->image) : 'https://placehold.co/600x400/fff0f5/bd416f?text=DessertBloom' }}"
                            alt="{{ $store->name }}"
                            loading="lazy">

                        <span class="store-label">
                            ✦ DESSERTBLOOM STORE
                        </span>
                    </div>

                    <div class="store-info">

                        <h3>{{ $store->name }}</h3>

                        <p class="store-description">
                            {{ $store->description ?: 'Temukan berbagai pilihan dessert lezat dan istimewa dari toko ini.' }}
                        </p>

                        <div class="store-meta">
                            <span>🍰</span>
                            {{ $store->products_count ?? 0 }} Produk tersedia
                        </div>

                        <a
                            href="{{ route('pelanggan.daftar-produk', ['store' => $store->id]) }}"
                            class="store-link">
                            Jelajahi Produk <span>→</span>
                        </a>

                    </div>

                </article>

            @empty

                <div class="empty-state" id="emptyState">
                    <div class="empty-icon">🧁</div>

                    <h3>A Sweet Collection is Coming!</h3>

                    <p>
                        Belum ada toko dessert yang tersedia saat ini.
                        Silakan kunjungi kembali nanti untuk menemukan
                        berbagai toko dan pilihan dessert yang menarik.
                    </p>
                </div>

            @endforelse

            <div class="empty-state" id="searchEmpty" style="display: none;">
                <div class="empty-icon">🔎</div>

                <h3>Oops! Store Not Found</h3>

                <p>
                    Toko yang kamu cari belum ditemukan.
                    Coba gunakan kata kunci lain untuk menemukan
                    toko dessert favoritmu.
                </p>
            </div>

        </div>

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

    <!-- SEARCH SCRIPT -->
    <script>
        function searchStores() {
            const searchInput = document.getElementById('storeSearch');
            const keyword = searchInput.value.toLowerCase().trim();

            const cards = document.querySelectorAll('.store-card');
            const searchEmpty = document.getElementById('searchEmpty');

            let visibleCount = 0;

            cards.forEach(card => {
                const storeName = card.dataset.name || '';
                const isMatch = storeName.includes(keyword);

                card.style.display = isMatch ? '' : 'none';

                if (isMatch) {
                    visibleCount++;
                }
            });

            if (searchEmpty) {
                searchEmpty.style.display =
                    cards.length > 0 && visibleCount === 0 ? 'block' : 'none';
            }
        }

        document.getElementById('storeSearch').addEventListener('input', searchStores);
    </script>

</body>
</html>