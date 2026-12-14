
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>Kontak Kami | DessertBloom</title>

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

        button {
            font: inherit;
        }

        /* TOP BAR - SAMA DENGAN BERANDA */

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

        /* NAVIGATION - SAMA DENGAN BERANDA */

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

        /* HERO KONTAK */

        .hero {
            position: relative;
            min-height: 390px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 80px 8%;
            text-align: center;
            color: white;
            background:
                linear-gradient(rgba(73, 50, 59, .68), rgba(73, 50, 59, .68)),
                url('https://images.unsplash.com/photo-1551024506-0bccd828d307?w=1600') center/cover;
        }

        .hero::before {
            content: "✿";
            position: absolute;
            top: -75px;
            left: 8%;
            color: rgba(255,255,255,.10);
            font-size: 220px;
            transform: rotate(-20deg);
        }

        .hero::after {
            content: "♡";
            position: absolute;
            right: 8%;
            bottom: -65px;
            color: rgba(255,255,255,.10);
            font-size: 200px;
            transform: rotate(15deg);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 750px;
            animation: fadeUp .9s ease both;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 11px 18px;
            margin-bottom: 20px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 30px;
            background: rgba(255,255,255,.13);
            color: #ffe2ec;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 5.5vw, 65px);
            line-height: 1.15;
            margin-bottom: 20px;
        }

        .hero h1 em {
            color: #ffc2d7;
        }

        .hero p {
            max-width: 600px;
            margin: auto;
            color: #fce5ed;
            font-size: 13px;
            line-height: 2;
        }

        /* GENERAL SECTION */

        .contact-section {
            padding: 95px 8%;
            background:
                radial-gradient(circle at 5% 10%, #fce7ef 0, transparent 25%),
                var(--cream);
        }

        .section-heading {
            max-width: 650px;
            margin: 0 auto 48px;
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

        /* CONTACT GRID */

        .contact-grid {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 25px;
            align-items: stretch;
        }

        .contact-info {
            position: relative;
            overflow: hidden;
            padding: 38px;
            border-radius: 25px;
            background:
                linear-gradient(145deg, rgba(73, 50, 59, .96), rgba(189, 65, 111, .94));
            color: white;
            box-shadow: 0 20px 45px rgba(92, 48, 66, .14);
        }

        .contact-info::after {
            content: "♡";
            position: absolute;
            right: -20px;
            bottom: -75px;
            color: rgba(255,255,255,.08);
            font-size: 220px;
            pointer-events: none;
        }

        .contact-info h3 {
            position: relative;
            z-index: 1;
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            margin-bottom: 12px;
        }

        .contact-info > p {
            position: relative;
            z-index: 1;
            color: #fce5ed;
            font-size: 12px;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        .info-item {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 15px;
            align-items: flex-start;
            margin: 15px 0;
            padding: 14px 12px;
            border-radius: 15px;
            transition: .3s;
        }

        .info-item:hover {
            background: rgba(255,255,255,.12);
            transform: translateX(5px);
        }

        .info-item a {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            width: 100%;
            color: white;
        }

        .info-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 45px;
            height: 45px;
            border-radius: 14px;
            background: rgba(255,255,255,.17);
            font-size: 20px;
        }

        .info-item h4 {
            font-size: 12px;
            margin-bottom: 5px;
        }

        .info-item p {
            color: #fce5ed;
            font-size: 11px;
            line-height: 1.8;
        }

        .click-hint {
            display: inline-block;
            margin-top: 5px;
            color: #ffc2d7;
            font-size: 10px;
            text-decoration: underline;
        }

        /* CONTACT FORM */

        .contact-form {
            padding: 38px;
            border: 1px solid #f2e3e8;
            border-radius: 25px;
            background: white;
            box-shadow: var(--shadow);
        }

        .form-heading {
            margin-bottom: 27px;
        }

        .form-heading small {
            color: var(--pink-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .form-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin: 9px 0;
        }

        .form-heading p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 11px;
            font-weight: 800;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #eed9e1;
            border-radius: 12px;
            outline: none;
            background: #fffafc;
            color: var(--brown);
            font-family: inherit;
            font-size: 12px;
            transition: .3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(223, 103, 147, .10);
            background: white;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #b49da5;
        }

        .form-group textarea {
            min-height: 135px;
            resize: vertical;
        }

        .submit-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 16px 24px;
            border: none;
            border-radius: 35px;
            background: var(--pink);
            color: white;
            font-family: inherit;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(223, 103, 147, .25);
            transition: .3s;
        }

        .submit-btn:hover {
            background: var(--pink-dark);
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(223, 103, 147, .30);
        }

        /* SERVICE HOURS */

        .hours {
            position: relative;
            overflow: hidden;
            margin-top: 45px;
            padding: 38px 30px;
            border: 1px solid #f3dce5;
            border-radius: 25px;
            background:
                radial-gradient(circle at 90% 10%, #f9dce7 0, transparent 30%),
                white;
            text-align: center;
            box-shadow: 0 10px 30px rgba(73, 50, 59, .05);
        }

        .hours-icon {
            display: grid;
            place-items: center;
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            border-radius: 17px;
            background: var(--pink-light);
            font-size: 24px;
        }

        .hours h3 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .hours p {
            max-width: 600px;
            margin: auto;
            color: var(--muted);
            font-size: 12px;
            line-height: 2;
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

        /* ANIMATION */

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

        /* RESPONSIVE - MENGIKUTI BERANDA */

        @media (max-width: 1100px) {
            .navbar {
                padding-left: 5%;
                padding-right: 5%;
            }

            .nav-links {
                gap: 17px;
            }
        }

        @media (max-width: 850px) {
            .contact-grid {
                grid-template-columns: 1fr;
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

            .contact-section {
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

            .hero {
                min-height: 330px;
                padding: 60px 6%;
            }

            .hero h1 {
                font-size: 42px;
            }

            .hero p {
                font-size: 12px;
            }

            .contact-section {
                padding: 65px 6%;
            }

            .section-heading {
                margin-bottom: 32px;
            }

            .section-heading h2 {
                font-size: 32px;
            }

            .contact-info,
            .contact-form {
                padding: 27px 23px;
            }

            .contact-info h3,
            .form-heading h3 {
                font-size: 25px;
            }

            .hours {
                padding: 30px 20px;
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

    <!-- HERO -->
    <header class="hero">
        <div class="hero-content">
            <div class="hero-label">
                <span>✦</span> WE'D LOVE TO HEAR FROM YOU
            </div>

            <h1>
                Hubungi <em>Kami.</em>
            </h1>

            <p>
                Ada pertanyaan, saran, atau ingin mengetahui lebih lanjut?
                Kami senang bisa membantu perjalanan manismu bersama DessertBloom.
            </p>
        </div>
    </header>

    <!-- CONTACT SECTION -->
    <main class="contact-section">

        <div class="section-heading">
            <div class="eyebrow">LET'S CONNECT</div>

            <h2>
                Jangan Ragu
                <em>Menyapa Kami.</em>
            </h2>

            <p>
                Pilih informasi kontak untuk mengetahui cara menghubungi
                tim DessertBloom atau kirimkan pesan melalui formulir berikut.
            </p>
        </div>

        <div class="contact-grid">

            <!-- CONTACT INFORMATION -->
            <div class="contact-info">

                <h3>Informasi Kontak ♡</h3>

                <p>
                    Kami ingin selalu dekat denganmu.
                    Informasi kontak resmi akan ditampilkan setelah
                    pengaturan website selesai.
                </p>

                <div class="info-item">
                    <a href="#" onclick="kontakBelumTersedia(event, 'WhatsApp')">
                        <div class="info-icon">📱</div>
                        <div>
                            <h4>WhatsApp</h4>
                            <p>Nomor WhatsApp resmi DessertBloom.</p>
                            <span class="click-hint">Klik untuk membuka WhatsApp →</span>
                        </div>
                    </a>
                </div>

                <div class="info-item">
                    <a href="#" onclick="kontakBelumTersedia(event, 'Email')">
                        <div class="info-icon">✉️</div>
                        <div>
                            <h4>Email</h4>
                            <p>Alamat email resmi DessertBloom.</p>
                            <span class="click-hint">Klik untuk mengirim email →</span>
                        </div>
                    </a>
                </div>

                <div class="info-item">
                    <a href="#" onclick="kontakBelumTersedia(event, 'Lokasi')">
                        <div class="info-icon">📍</div>
                        <div>
                            <h4>Alamat</h4>
                            <p>Lokasi resmi DessertBloom.</p>
                            <span class="click-hint">Klik untuk membuka Google Maps →</span>
                        </div>
                    </a>
                </div>

                <div class="info-item">
                    <a href="#" onclick="kontakBelumTersedia(event, 'Layanan Pelanggan')">
                        <div class="info-icon">💬</div>
                        <div>
                            <h4>Layanan Pelanggan</h4>
                            <p>Hubungi kami jika membutuhkan bantuan.</p>
                            <span class="click-hint">Klik untuk mendapatkan bantuan →</span>
                        </div>
                    </a>
                </div>

            </div>

            <!-- CONTACT FORM -->
            <div class="contact-form">

                <div class="form-heading">
                    <small>WE'RE HERE FOR YOU</small>
                    <h3>Kirim Pesan 💌</h3>
                    <p>
                        Sampaikan pertanyaan, saran, atau pesanmu
                        kepada tim DessertBloom melalui formulir ini.
                    </p>
                </div>

                <form id="contactForm">

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input
                            type="text"
                            id="name"
                            placeholder="Masukkan nama kamu"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input
                            type="email"
                            id="email"
                            placeholder="nama@email.com"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subjek Pesan</label>
                        <input
                            type="text"
                            id="subject"
                            placeholder="Apa yang ingin kamu tanyakan?"
                            required>
                    </div>

                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea
                            id="message"
                            placeholder="Tuliskan pesan kamu di sini..."
                            required></textarea>
                    </div>

                    <button type="submit" class="submit-btn">
                        Kirim Pesan <span>♡</span>
                    </button>

                </form>

            </div>

        </div>

        <!-- SERVICE HOURS -->
        <div class="hours">
            <div class="hours-icon">🕒</div>

            <h3>Jam Layanan</h3>

            <p>
                Informasi jam operasional resmi akan ditambahkan kemudian.
                Silakan hubungi kami melalui kontak yang tersedia
                setelah pengaturan website selesai.
            </p>
        </div>

    </main>

    <!-- FOOTER - SAMA DENGAN BERANDA -->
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

    <script>
        function kontakBelumTersedia(event, namaKontak) {
            event.preventDefault();

            alert(
                'Informasi ' + namaKontak +
                ' belum diatur. Kontak resmi akan ditambahkan saat tahap integrasi website.'
            );
        }

        document.getElementById('contactForm').addEventListener('submit', function(event) {
            event.preventDefault();

            alert(
                'Terima kasih! Formulir ini masih berupa simulasi ' +
                'dan belum mengirim pesan ke database.'
            );

            this.reset();
        });
    </script>

</body>
</html>
