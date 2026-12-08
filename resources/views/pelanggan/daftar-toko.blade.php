
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Toko Dessert | DessertBloom</title>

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
            gap: 25px;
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
            padding: 65px 7%;
            text-align: center;
            background:
                radial-gradient(circle at 10% 10%, #ffe0eb, transparent 30%),
                radial-gradient(circle at 90% 90%, #ffe8dc, transparent 30%),
                var(--soft);
        }

        .eyebrow {
            color: var(--pink);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(35px, 5vw, 53px);
            margin-bottom: 15px;
        }

        .hero h1 span { color: var(--pink); }

        .hero p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.9;
            max-width: 650px;
            margin: auto;
        }

        .content {
            padding: 65px 7% 85px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 35px;
        }

        .toolbar h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
        }

        .search-box {
            width: 330px;
            max-width: 100%;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid #f0dce4;
            border-radius: 30px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            background: white;
        }

        .search-box input:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px #e85b911a;
        }

        .store-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .store-card {
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 9px 30px #4930390d;
            border: 1px solid #f7e9ee;
            transition: .3s;
        }

        .store-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 17px 35px #49303919;
        }

        .store-image {
            height: 225px;
            position: relative;
            overflow: hidden;
            background: var(--soft);
        }

        .store-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: .5s;
        }

        .store-card:hover .store-image img {
            transform: scale(1.06);
        }

        .store-label {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 8px 13px;
            background: white;
            color: var(--dark);
            font-size: 10px;
            font-weight: 800;
            border-radius: 20px;
        }

        .store-info { padding: 22px; }

        .store-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 10px;
        }

        .store-info p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            min-height: 46px;
            margin-bottom: 17px;
        }

        .store-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            color: var(--muted);
            font-size: 12px;
        }

        .store-link {
            display: block;
            background: var(--pink);
            color: white;
            text-align: center;
            padding: 13px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 800;
            transition: .3s;
        }

        .store-link:hover {
            background: var(--dark);
        }

        .empty-state {
            background: white;
            padding: 55px 25px;
            border-radius: 25px;
            text-align: center;
            color: var(--muted);
            grid-column: 1 / -1;
            line-height: 1.9;
        }

        .empty-state .icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            color: var(--brown);
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            margin-bottom: 10px;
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

        @media(max-width: 950px) {
            .store-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 600px) {
            .navbar { flex-direction: column; gap: 15px; }
            .nav-links { flex-wrap: wrap; justify-content: center; gap: 12px; }
            .nav-links a { font-size: 12px; }
            .toolbar { flex-direction: column; align-items: stretch; }
            .search-box { width: 100%; }
            .store-grid { grid-template-columns: 1fr; }
            .content { padding: 45px 6%; }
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
        <a href="{{ route('pelanggan.daftar-produk') }}" class="active">Produk Dessert</a>
        <a href="{{ route('pelanggan.galeri') }}">Galeri</a>
        <a href="{{ route('pelanggan.kontak') }}">Kontak</a>
        <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">Cek Pesanan</a>
    </div>
</nav>

<header class="hero">
    <div class="eyebrow">DISCOVER OUR DESSERT SHOPS</div>

    <h1>Temukan <span>Toko Dessert</span></h1>

    <p>
        Jelajahi berbagai toko dessert yang tersedia di DessertBloom.
        Pilih toko favoritmu dan temukan beragam produk manis
        yang siap menemani hari istimewamu.
    </p>
</header>

<main class="content">

    <div class="toolbar">
        <h2>Toko Dessert Pilihan ♡</h2>

        <div class="search-box">
            <input
                type="text"
                id="searchStore"
                placeholder="Cari nama toko dessert..."
                onkeyup="searchStores()">
        </div>
    </div>

    <div class="store-grid" id="storeGrid">

        @forelse(($stores ?? []) as $store)

            <article class="store-card"
                data-name="{{ strtolower($store->name) }}">

                <div class="store-image">
                    <img
                        src="{{ !empty($store->image) ? asset('storage/' . $store->image) : 'https://placehold.co/600x400/fff0f5/c83e76?text=DessertBloom' }}"
                        alt="{{ $store->name }}">

                    <span class="store-label">DESSERT SHOP</span>
                </div>

                <div class="store-info">
                    <h3>{{ $store->name }}</h3>

                    <p>
                        {{ $store->description ?? 'Temukan berbagai pilihan dessert lezat dari toko ini.' }}
                    </p>

                    <div class="store-meta">
                        <span>♡ Toko Dessert</span>
                        <span>{{ $store->products_count ?? ($store->products->count() ?? 0) }} Produk</span>
                    </div>

                    <a
                        href="{{ route('pelanggan.detail-toko', ['store' => $store->id]) }}"
                        class="store-link">
                        Lihat Toko →
                    </a>
                </div>
            </article>

        @empty

            <div class="empty-state" id="emptyState">
                <div class="icon">🍰</div>
                <h3>Belum Ada Toko Dessert</h3>
                <p>
                    Toko dessert yang sudah tersedia akan muncul di halaman ini.
                    Silakan kembali lagi nanti.
                </p>
            </div>

        @endforelse

    </div>

</main>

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

<script>
    function searchStores() {
        const keyword = document
            .getElementById('searchStore')
            .value.toLowerCase();

        const cards = document.querySelectorAll('.store-card');

        cards.forEach(card => {
            const name = card.dataset.name;
            card.style.display = name.includes(keyword) ? '' : 'none';
        });
    }
</script>

</body>
</html>