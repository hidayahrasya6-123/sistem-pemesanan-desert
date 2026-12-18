
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan | DessertBloom</title>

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

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--brown);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* TOPBAR */
        .topbar {
            background: var(--brown);
            color: var(--white);
            text-align: center;
            padding: 10px 15px;
            font-size: 10px;
            letter-spacing: 1.7px;
            font-weight: 600;
        }

        /* NAVBAR */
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
            white-space: nowrap;
        }

        .logo span {
            color: var(--brown);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 27px;
            font-size: 12px;
            font-weight: 700;
        }

        .nav-links a {
            transition: .25s;
        }

        .nav-links a:hover {
            color: var(--pink);
        }

        .nav-cta {
            background: var(--pink);
            color: var(--white);
            padding: 13px 21px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            transition: .25s;
            white-space: nowrap;
        }

        .nav-cta:hover {
            background: var(--pink-dark);
            transform: translateY(-2px);
        }

        /* HALAMAN KONFIRMASI */
        .container {
            max-width: 850px;
            margin: auto;
            padding: 75px 25px 100px;
        }

        .success-card {
            background: var(--white);
            border: 1px solid #f4e4ea;
            border-radius: 25px;
            padding: 45px;
            text-align: center;
            box-shadow: var(--shadow);
        }

        .success-icon {
            width: 95px;
            height: 95px;
            background: var(--pink-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 43px;
            color: var(--pink-dark);
            margin: 0 auto 25px;
        }

        .success-label {
            color: var(--pink-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            color: var(--brown);
            margin: 13px 0;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
            max-width: 500px;
            margin: auto;
        }

        .order-code {
            background: var(--pink-pale);
            border: 1px dashed var(--pink);
            border-radius: 17px;
            padding: 23px;
            margin: 32px 0;
        }

        .order-code small {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 10px;
        }

        .order-code strong {
            color: var(--pink-dark);
            font-size: 25px;
            letter-spacing: 2px;
        }

        .order-details {
            text-align: left;
            background: #fffdfd;
            border: 1px solid #f3e5ea;
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 20px;
            color: var(--brown);
        }

        .product-row {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-bottom: 20px;
            border-bottom: 1px solid #f2e3e9;
        }

        .product-row img {
            width: 75px;
            height: 75px;
            border-radius: 13px;
            object-fit: cover;
        }

        .product-row h3 {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .product-row p {
            color: var(--muted);
            font-size: 12px;
        }

        .product-price {
            margin-left: auto;
            color: var(--pink-dark);
            font-weight: 800;
            font-size: 13px;
            white-space: nowrap;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 17px;
            font-size: 13px;
        }

        .detail-row span {
            color: var(--muted);
        }

        .detail-row strong {
            text-align: right;
            overflow-wrap: anywhere;
        }

        .total-row {
            border-top: 1px solid #f2e3e9;
            padding-top: 20px;
            margin-top: 20px;
            font-size: 14px;
            font-weight: 800;
        }

        .total-row strong {
            color: var(--pink-dark);
            font-size: 20px;
        }

        .payment-note {
            background: var(--pink-pale);
            border: 1px solid #f8e5ec;
            border-radius: 15px;
            padding: 19px;
            text-align: left;
            margin-bottom: 28px;
        }

        .payment-note strong {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            color: var(--brown);
        }

        .payment-note p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .button-group {
            display: flex;
            gap: 13px;
        }

        .button {
            flex: 1;
            padding: 15px 18px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            transition: .25s;
            text-align: center;
        }

        .primary-button {
            background: var(--pink);
            color: var(--white);
        }

        .primary-button:hover {
            background: var(--pink-dark);
            transform: translateY(-3px);
        }

        .secondary-button {
            background: var(--white);
            border: 1px solid #efcbd9;
            color: var(--pink-dark);
        }

        .secondary-button:hover {
            background: var(--pink-pale);
        }

        .footer-note {
            margin-top: 25px;
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        /* FOOTER */
        footer {
            background: var(--brown);
            color: var(--white);
            padding: 65px 8% 22px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 1.6fr 1fr 1fr;
            gap: 55px;
            padding-bottom: 45px;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 800;
            color: #ffb6cf;
            margin-bottom: 15px;
        }

        .footer-description {
            color: #e5d5dc;
            font-size: 12px;
            line-height: 1.9;
            max-width: 320px;
        }

        .footer-heading {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin-bottom: 20px;
            color: #ffb6cf;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: #e5d5dc;
            font-size: 12px;
            transition: .25s;
        }

        .footer-links a:hover {
            color: #ffb6cf;
            padding-left: 4px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, .13);
            padding-top: 20px;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            color: #d8c5ce;
            font-size: 11px;
        }

        .footer-bottom span {
            color: #ffb6cf;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .nav-links {
                gap: 17px;
            }
        }

        @media(max-width: 780px) {
            .nav-links {
                display: none;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }

            .footer-brand {
                grid-column: 1 / -1;
            }
        }

        @media(max-width: 520px) {
            .topbar {
                font-size: 8px;
                letter-spacing: 1px;
            }

            .navbar {
                padding: 15px 5%;
            }

            .logo {
                font-size: 25px;
            }

            .nav-cta {
                padding: 11px 15px;
                font-size: 10px;
            }

            .container {
                padding: 45px 15px 65px;
            }

            .success-card {
                padding: 30px 18px;
                border-radius: 20px;
            }

            h1 {
                font-size: 30px;
            }

            .success-icon {
                width: 80px;
                height: 80px;
                font-size: 36px;
            }

            .order-code strong {
                font-size: 20px;
            }

            .order-details {
                padding: 18px 14px;
            }

            .product-row {
                gap: 10px;
            }

            .product-row img {
                width: 60px;
                height: 60px;
            }

            .product-row h3 {
                font-size: 12px;
            }

            .product-price {
                font-size: 11px;
            }

            .detail-row {
                font-size: 11px;
            }

            .total-row strong {
                font-size: 17px;
            }

            .button-group {
                flex-direction: column;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .footer-brand {
                grid-column: auto;
            }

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
        ♡ A LITTLE SWEETNESS MAKES EVERY MOMENT SPECIAL ♡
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
        </div>

        <a href="{{ route('pelanggan.cek-status') }}" class="nav-cta">
            Cek Pesanan ↗
        </a>
    </nav>

    <main class="container">

        <section class="success-card">

            <div class="success-icon">✓</div>

            <span class="success-label">ORDER CONFIRMATION</span>

            <h1>Terima Kasih!</h1>

            <p class="subtitle">
                Pesananmu berhasil dibuat. Terima kasih telah memilih
                DessertBloom untuk menemani momen manismu.
            </p>

            <div class="order-code">
                <small>Kode Pesanan Kamu</small>
                <strong>DB-2026-00125</strong>
            </div>

            <div class="order-details">

                <h2 class="section-title">Ringkasan Pesanan</h2>

                <div class="product-row">
                    <img
                        src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400"
                        alt="Chocolate Cake"
                    >

                    <div>
                        <h3>Chocolate Premium Cake</h3>
                        <p>Jumlah: 1 item</p>
                    </div>

                    <span class="product-price">Rp 85.000</span>
                </div>

                <div class="detail-row">
                    <span>Nama Pemesan</span>
                    <strong>Nama Pelanggan</strong>
                </div>

                <div class="detail-row">
                    <span>Nomor WhatsApp</span>
                    <strong>08xxxxxxxxxx</strong>
                </div>

                <div class="detail-row">
                    <span>Metode Pembayaran</span>
                    <strong>Transfer Bank</strong>
                </div>

                <div class="detail-row">
                    <span>Biaya Pengiriman</span>
                    <strong>Rp 10.000</strong>
                </div>

                <div class="detail-row total-row">
                    <span>Total Pembayaran</span>
                    <strong>Rp 95.000</strong>
                </div>

            </div>

            <div class="payment-note">
                <strong>💗 Informasi Pembayaran</strong>
                <p>
                    Silakan ikuti petunjuk pembayaran dari toko.
                    Informasi rekening atau QRIS akan ditampilkan
                    setelah sistem pemesanan terhubung.
                </p>
            </div>

            <div class="button-group">
                <a href="{{ route('pelanggan.cek-status') }}" class="button primary-button">
                    Cek Status Pesanan →
                </a>

                <a href="{{ route('pelanggan.beranda') }}" class="button secondary-button">
                    Kembali ke Beranda
                </a>
            </div>

            <p class="footer-note">
                Simpan kode pesananmu untuk memeriksa perkembangan pesanan.
                Halaman ini masih menggunakan data contoh.
            </p>

        </section>

    </main>

    <footer>
        <div class="footer-content">

            <div class="footer-brand">
                <div class="footer-logo">DessertBloom.</div>
                <p class="footer-description">
                    Temukan berbagai pilihan dessert istimewa dari toko-toko
                    pilihan. Hadirkan sedikit rasa manis untuk setiap momen
                    berhargamu.
                </p>
            </div>

            <div>
                <h3 class="footer-heading">Jelajahi</h3>
                <div class="footer-links">
                    <a href="{{ route('pelanggan.beranda') }}">Beranda</a>
                    <a href="{{ route('pelanggan.tentang') }}">Tentang Kami</a>
                    <a href="{{ route('pelanggan.daftar-toko') }}">Daftar Toko</a>
                    <a href="{{ route('pelanggan.galeri') }}">Galeri</a>
                </div>
            </div>

            <div>
                <h3 class="footer-heading">Bantuan</h3>
                <div class="footer-links">
                    <a href="{{ route('pelanggan.cek-status') }}">Cek Pesanan</a>
                    <a href="{{ route('pelanggan.kontak') }}">Kontak Kami</a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© {{ date('Y') }} DessertBloom. All rights reserved.</p>
            <p>Made with <span>♥</span> for every sweet moment.</p>
        </div>
    </footer>

</body>
</html>
