
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Toko | DessertBloom</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #fffaf7;
            color: #493039;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .navbar {
            background: rgba(255,255,255,.96);
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(100,40,60,.06);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 800;
            color: #d94d83;
        }

        .logo span {
            color: #493039;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links .active {
            color: #df5488;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #d94d83;
            font-weight: 700;
        }

        .container {
            max-width: 1180px;
            margin: auto;
            padding: 45px 25px 80px;
        }

        .store-cover {
            height: 360px;
            border-radius: 28px;
            overflow: hidden;
            position: relative;
            background: linear-gradient(120deg, #f7b8cd, #fce4ec);
        }

        .store-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .store-cover::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(0deg, rgba(40,15,25,.55), transparent 65%);
        }

        .cover-label {
            position: absolute;
            bottom: 30px;
            left: 35px;
            z-index: 1;
            color: white;
        }

        .cover-label small {
            background: #e85b91;
            padding: 8px 15px;
            border-radius: 30px;
            font-weight: 700;
        }

        .cover-label h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            margin-top: 15px;
        }

        .store-content {
            display: grid;
            grid-template-columns: 1.5fr .8fr;
            gap: 25px;
            margin-top: 30px;
        }

        .info-card,
        .contact-card {
            background: white;
            border: 1px solid #f7e5eb;
            border-radius: 23px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(100,40,60,.05);
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            margin-bottom: 18px;
        }

        .description {
            color: #806b73;
            line-height: 1.9;
            font-size: 14px;
        }

        .store-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 25px;
        }

        .detail-item {
            background: #fff5f8;
            padding: 17px;
            border-radius: 15px;
        }

        .detail-item small {
            color: #a1848e;
            display: block;
            margin-bottom: 7px;
        }

        .detail-item strong {
            font-size: 14px;
        }

        .contact-card {
            background: linear-gradient(145deg, #fff0f5, #fff);
        }

        .contact-card p {
            color: #806b73;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .pink-button {
            display: block;
            text-align: center;
            background: #e85b91;
            color: white;
            padding: 15px 20px;
            border-radius: 14px;
            font-weight: 800;
            transition: .25s;
        }

        .pink-button:hover {
            background: #c83e76;
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(232,91,145,.25);
        }

        .products-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin: 65px 0 25px;
        }

        .products-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
        }

        .products-heading p {
            color: #a1848e;
            font-size: 13px;
            margin-top: 7px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .product-card {
            background: white;
            border: 1px solid #f5e5eb;
            border-radius: 22px;
            overflow: hidden;
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 30px rgba(100,40,60,.09);
        }

        .product-image {
            height: 210px;
            background: #fce4ec;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .product-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            margin-bottom: 9px;
        }

        .product-info p {
            font-size: 13px;
            color: #9b828c;
            line-height: 1.6;
            min-height: 42px;
        }

        .product-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 18px;
        }

        .price {
            color: #d94d83;
            font-weight: 800;
        }

        .detail-button {
            background: #fff0f5;
            color: #d94d83;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 800;
        }

        .empty-state {
            grid-column: 1 / -1;
            background: white;
            padding: 45px;
            text-align: center;
            border-radius: 20px;
            color: #987d88;
        }

        footer {
            background: #493039;
            color: white;
            text-align: center;
            padding: 30px 20px;
            margin-top: 80px;
            font-size: 13px;
        }

        @media(max-width: 800px) {
            .nav-links {
                display: none;
            }

            .store-content {
                grid-template-columns: 1fr;
            }

            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .cover-label h1 {
                font-size: 30px;
            }
        }

        @media(max-width: 550px) {
            .product-grid,
            .store-details {
                grid-template-columns: 1fr;
            }

            .store-cover {
                height: 260px;
            }

            .products-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('pelanggan.beranda') }}" class="logo">Dessert<span>Bloom.</span></a>

    <div class="nav-links">
        <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
        <a href="{{ route('pelanggan.tentang') }}">Tentang Kami</a>
        <a href="{{ route('pelanggan.daftar-toko') }}" class="active">Daftar Toko</a>
        <a href="{{ route('pelanggan.galeri') }}">Galeri</a>
        <a href="{{ route('pelanggan.kontak') }}">Kontak</a>
    </div>
</nav>

<main class="container">

    <a href="{{ route('pelanggan.daftar-toko') }}" class="back-link">
        ← Kembali ke Daftar Toko
    </a>

    <section class="store-cover">
        <img
            src="{{ !empty($store?->image) ? asset('storage/' . $store->image) : 'https://images.unsplash.com/photo-1556217477-d325251ece38?w=1400' }}"
            alt="Foto Toko Dessert"
        >

        <div class="cover-label">
            <small>✦ Toko Dessert</small>
            <h1>{{ $store?->name ?? 'Nama Toko Dessert' }}</h1>
        </div>
    </section>

    <section class="store-content">

        <div class="info-card">
            <h2 class="section-title">Tentang Toko Ini</h2>

            <p class="description">
                {{ $store?->description ?? 'Selamat datang di toko dessert kami! Kami menyediakan berbagai pilihan dessert lezat yang dibuat dengan bahan berkualitas dan penuh perhatian. Temukan dessert favoritmu dan nikmati pengalaman manis bersama kami.' }}
            </p>

            <div class="store-details">
                <div class="detail-item">
                    <small>📍 Alamat Toko</small>
                    <strong>{{ $store?->address ?? 'Informasi alamat belum tersedia' }}</strong>
                </div>

                <div class="detail-item">
                    <small>📞 Nomor Telepon</small>
                    <strong>{{ $store?->phone ?? 'Informasi kontak belum tersedia' }}</strong>
                </div>
            </div>
        </div>

        <aside class="contact-card">
            <h2 class="section-title">Yuk, Pilih Dessert!</h2>

            <p>
                Jelajahi berbagai pilihan dessert yang tersedia di toko ini.
                Temukan menu favoritmu dan lakukan pemesanan dengan mudah.
            </p>

            <a href="{{ route('pelanggan.daftar-produk', ['store' => $store?->id]) }}"
               class="pink-button">
                Lihat Semua Produk →
            </a>
        </aside>

    </section>

    <section>
        <div class="products-heading">
            <div>
                <h2>Menu Dessert Pilihan</h2>
                <p>Temukan berbagai dessert lezat dari toko ini.</p>
            </div>
        </div>

        <div class="product-grid">
            @forelse(($store?->products ?? collect())->take(3) as $product)
                <article class="product-card">
                    <div class="product-image">
                        <img
                            src="{{ !empty($product->image) ? asset('storage/' . $product->image) : 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=700' }}"
                            alt="{{ $product->name }}"
                        >
                    </div>

                    <div class="product-info">
                        <h3>{{ $product->name }}</h3>

                        <p>
                            {{ $product->description ?? 'Dessert lezat dengan rasa istimewa.' }}
                        </p>

                        <div class="product-bottom">
                            <span class="price">
                                Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                            </span>

                            <a href="{{ route('pelanggan.detail-produk', ['product' => $product->id]) }}"
                               class="detail-button">
                                Detail →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <h3>Belum Ada Produk</h3>
                    <p>Produk dari toko ini akan ditampilkan di sini.</p>
                </div>
            @endforelse
        </div>
    </section>

</main>

<footer>
    © {{ date('Y') }} DessertBloom. Temukan kebahagiaan dalam setiap gigitan.
</footer>

</body>
</html>