
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff7f8">
    <title>Cek Status Pesanan | DessertBloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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

        .topbar {
            background: var(--brown);
            color: var(--white);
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
            letter-spacing: -1.2px;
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
            color: #67515a;
            position: relative;
            transition: .25s;
        }

        .nav-links a:not(.nav-button)::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 0;
            height: 2px;
            background: var(--pink);
            transition: .25s;
        }

        .nav-links a:hover {
            color: var(--pink);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-button {
            background: var(--pink);
            color: var(--white) !important;
            padding: 13px 21px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            transition: .25s;
            white-space: nowrap;
            box-shadow: 0 7px 18px rgba(223, 103, 147, .20);
        }

        .nav-button:hover {
            background: var(--pink-dark);
            transform: translateY(-2px);
        }

        .nav-button::after {
            display: none;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            padding: 55px 25px 90px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: var(--pink-dark);
            font-size: 13px;
            font-weight: 700;
            transition: .25s;
        }

        .back-link:hover {
            transform: translateX(-4px);
        }

        .heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .heading small {
            color: var(--pink-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 40px;
            margin: 13px 0;
            color: var(--brown);
        }

        .heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        .search-card {
            max-width: 650px;
            margin: auto;
            background: var(--white);
            border: 1px solid #f4e4ea;
            border-radius: 22px;
            padding: 32px;
            box-shadow: var(--shadow);
        }

        .search-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin-bottom: 12px;
        }

        .search-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 22px;
        }

        .search-form {
            display: flex;
            gap: 12px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 15px;
            border: 1px solid #f0dce4;
            border-radius: 30px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: var(--brown);
        }

        .search-form input:focus {
            border-color: var(--pink);
            box-shadow: 0 0 0 3px rgba(223, 103, 147, .10);
        }

        .search-form button {
            background: var(--pink);
            color: var(--white);
            border: none;
            padding: 15px 23px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            transition: .25s;
            white-space: nowrap;
        }

        .search-form button:hover {
            background: var(--pink-dark);
            transform: translateY(-2px);
        }

        .error-message {
            margin-top: 18px;
            padding: 14px 17px;
            border-radius: 12px;
            background: #fff0f0;
            color: #b84646;
            font-size: 12px;
            line-height: 1.7;
        }

        .result-card {
            background: var(--white);
            border: 1px solid #f4e4ea;
            border-radius: 22px;
            padding: 32px;
            margin-top: 30px;
            box-shadow: var(--shadow);
        }

        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            border-bottom: 1px solid #f4e3e9;
            padding-bottom: 22px;
        }

        .result-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
        }

        .order-number {
            color: var(--pink-dark);
            font-weight: 800;
            font-size: 12px;
            margin-top: 7px;
        }

        .status-badge {
            display: inline-block;
            background: #fff0d8;
            color: #bd842b;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
        }

        .status-menunggu {
            background: #fff0d8;
            color: #bd842b;
        }

        .status-diproses {
            background: #eaf2ff;
            color: #4675bb;
        }

        .status-siap_diambil,
        .status-dikirim {
            background: #f0eaff;
            color: #8058bb;
        }

        .status-selesai {
            background: #e7f8ed;
            color: #348653;
        }

        .status-dibatalkan {
            background: #ffe8e8;
            color: #bd4545;
        }

        .order-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin: 25px 0 35px;
        }

        .info-item {
            background: var(--pink-pale);
            padding: 17px;
            border-radius: 14px;
            overflow-wrap: anywhere;
        }

        .info-item small {
            display: block;
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 8px;
        }

        .info-item strong {
            font-size: 13px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 20px;
        }

        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .product-table th,
        .product-table td {
            padding: 14px 10px;
            border-bottom: 1px solid #f4e3e9;
            text-align: left;
            font-size: 12px;
        }

        .product-table th {
            color: var(--muted);
            font-weight: 700;
            background: var(--pink-pale);
        }

        .product-table td:last-child,
        .product-table th:last-child {
            text-align: right;
        }

        .payment-summary {
            max-width: 370px;
            margin-left: auto;
            margin-bottom: 35px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 9px 0;
            font-size: 12px;
            color: var(--muted);
        }

        .summary-row strong {
            color: var(--brown);
        }

        .summary-row.total {
            border-top: 1px solid #f0dce4;
            margin-top: 7px;
            padding-top: 15px;
            font-size: 15px;
            font-weight: 800;
            color: var(--brown);
        }

        .timeline-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 25px;
        }

        .timeline {
            position: relative;
            padding-left: 35px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 10px;
            bottom: 15px;
            width: 2px;
            background: #f2c7d7;
        }

        .timeline-item {
            position: relative;
            padding-bottom: 28px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -32px;
            top: 2px;
            width: 16px;
            height: 16px;
            background: #f3d5e0;
            border: 3px solid var(--white);
            border-radius: 50%;
            box-shadow: 0 0 0 2px #f3d5e0;
        }

        .timeline-item.done .timeline-dot {
            background: var(--pink);
            box-shadow: 0 0 0 2px var(--pink);
        }

        .timeline-item h3 {
            font-size: 13px;
            margin-bottom: 5px;
        }

        .timeline-item p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.7;
        }

        .help-box {
            margin-top: 30px;
            background: var(--pink-pale);
            border: 1px solid #f6e5eb;
            border-radius: 18px;
            padding: 25px;
            text-align: center;
        }

        .help-box h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .help-box p {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.8;
        }

        .help-box a {
            display: inline-block;
            color: var(--pink-dark);
            font-weight: 800;
            margin-top: 12px;
            font-size: 12px;
        }

        .help-box a:hover {
            color: var(--brown);
        }

        footer {
            padding: 65px 8% 22px;
            background: var(--brown);
            color: var(--white);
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
            font-weight: 800;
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
            transition: .25s;
        }

        .footer-links a:hover {
            color: #ffb6cf;
            transform: translateX(4px);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, .15);
            color: #d8c1ca;
            font-size: 10px;
            gap: 15px;
        }

        .footer-bottom span {
            color: #ffb6cf;
        }

        @media(max-width: 1100px) {
            .navbar {
                padding-left: 5%;
                padding-right: 5%;
            }

            .nav-links {
                gap: 17px;
            }
        }

        @media(max-width: 780px) {
            .navbar {
                flex-direction: column;
                gap: 14px;
                padding: 15px 5%;
            }

            .nav-links {
                justify-content: center;
                flex-wrap: wrap;
                gap: 13px 19px;
                font-size: 11px;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 35px;
            }
        }

        @media(max-width: 520px) {
            .topbar {
                font-size: 8px;
                letter-spacing: 1px;
            }

            .logo {
                font-size: 26px;
            }

            .nav-links {
                gap: 12px 14px;
                font-size: 10px;
            }

            .nav-button {
                padding: 10px 15px;
            }

            .container {
                padding: 45px 15px 65px;
            }

            .heading h1 {
                font-size: 31px;
            }

            .search-form {
                flex-direction: column;
            }

            .order-info {
                grid-template-columns: 1fr;
            }

            .search-card,
            .result-card {
                padding: 23px;
            }

            .product-table th,
            .product-table td {
                padding: 11px 6px;
                font-size: 10px;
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
        <span>♡</span> A LITTLE SWEETNESS MAKES EVERY MOMENT SPECIAL <span>♡</span>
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
            <a href="{{ route('pelanggan.cek-status') }}" class="nav-button">
                Cek Pesanan ↗
            </a>
        </div>
    </nav>

    <main class="container">

        <a href="{{ route('pelanggan.beranda') }}" class="back-link">
            ← Kembali ke Beranda
        </a>

        <div class="heading">
            <small>ORDER TRACKING</small>
            <h1>Cek Status Pesanan</h1>
            <p>
                Masukkan kode pesanan untuk mengetahui perkembangan
                dessert favoritmu.
            </p>
        </div>

        <section class="search-card">
            <h2>Temukan Pesananmu 🍰</h2>

            <p>
                Gunakan kode pesanan yang kamu dapatkan setelah melakukan
                pemesanan.
            </p>

            <form class="search-form" action="{{ route('pelanggan.cek-status') }}" method="GET">
                <input
                    type="text"
                    name="kode"
                    id="kodePesanan"
                    value="{{ $kode ?? request('kode') }}"
                    placeholder="Contoh: DB-AB12CD34EF"
                    required
                >

                <button type="submit">Cari Pesanan</button>
            </form>

            @if(request()->filled('kode') && !$pesanan)
                <div class="error-message">
                    Kode pesanan tidak ditemukan. Periksa kembali kode pesanan yang kamu masukkan.
                </div>
            @endif
        </section>

        @if($pesanan)
            @php
                $statusLabels = [
                    'menunggu' => 'Menunggu Konfirmasi',
                    'diproses' => 'Sedang Diproses',
                    'siap_diambil' => 'Siap Diambil',
                    'dikirim' => 'Sedang Dikirim',
                    'selesai' => 'Pesanan Selesai',
                    'dibatalkan' => 'Pesanan Dibatalkan',
                ];

                $status = $pesanan->status;
                $statusLabel = $statusLabels[$status] ?? ucfirst($status);

                $timeline = [
                    'menunggu' => [
                        'Pesanan Diterima',
                        'Pesanan Diproses',
                        'Siap Diambil / Dikirim',
                        'Pesanan Selesai',
                    ],
                    'diproses' => [
                        'Pesanan Diterima',
                        'Pesanan Diproses',
                        'Siap Diambil / Dikirim',
                        'Pesanan Selesai',
                    ],
                    'siap_diambil' => [
                        'Pesanan Diterima',
                        'Pesanan Diproses',
                        'Siap Diambil / Dikirim',
                        'Pesanan Selesai',
                    ],
                    'dikirim' => [
                        'Pesanan Diterima',
                        'Pesanan Diproses',
                        'Siap Diambil / Dikirim',
                        'Pesanan Selesai',
                    ],
                    'selesai' => [
                        'Pesanan Diterima',
                        'Pesanan Diproses',
                        'Siap Diambil / Dikirim',
                        'Pesanan Selesai',
                    ],
                    'dibatalkan' => [
                        'Pesanan Diterima',
                        'Pesanan Dibatalkan',
                    ],
                ];

                $timelineItems = $timeline[$status] ?? $timeline['menunggu'];

                $statusProgress = [
                    'menunggu' => 0,
                    'diproses' => 1,
                    'siap_diambil' => 2,
                    'dikirim' => 2,
                    'selesai' => 3,
                    'dibatalkan' => 1,
                ];

                $progress = $statusProgress[$status] ?? 0;

                $paymentLabels = [
                    'transfer' => 'Transfer Bank',
                    'qris' => 'QRIS',
                    'cod' => 'Bayar di Tempat (COD)',
                ];
            @endphp

            <section class="result-card">

                <div class="result-header">
                    <div>
                        <h2>Detail Pesanan</h2>
                        <p class="order-number">
                            Kode Pesanan: {{ $pesanan->order_code }}
                        </p>
                    </div>

                    <span class="status-badge status-{{ $status }}">
                        {{ $statusLabel }}
                    </span>
                </div>

                <div class="order-info">
                    <div class="info-item">
                        <small>Nama Pelanggan</small>
                        <strong>{{ $pesanan->customer_name }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Nama Toko</small>
                        <strong>{{ $pesanan->store_name }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Tanggal Pesanan</small>
                        <strong>{{ \Carbon\Carbon::parse($pesanan->created_at)->format('d F Y, H:i') }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Nomor Telepon</small>
                        <strong>{{ $pesanan->customer_phone }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Metode Pembayaran</small>
                        <strong>{{ $paymentLabels[$pesanan->payment_method] ?? ucfirst($pesanan->payment_method ?? '-') }}</strong>
                    </div>

                    <div class="info-item">
                        <small>Alamat Pengiriman</small>
                        <strong>{{ $pesanan->customer_address }}</strong>
                    </div>
                </div>

                <h2 class="section-title">Produk yang Dipesan</h2>

                <div style="overflow-x:auto;">
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($detailPesanan as $detail)
                                <tr>
                                    <td>{{ $detail->product_name }}</td>
                                    <td>{{ $detail->quantity }}</td>
                                    <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">Belum ada detail produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="payment-summary">
                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <strong>Rp {{ number_format($pesanan->shipping_cost ?? 0, 0, ',', '.') }}</strong>
                    </div>

                    <div class="summary-row total">
                        <span>Total Pembayaran</span>
                        <strong>Rp {{ number_format($pesanan->total_price, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <h2 class="timeline-title">Perjalanan Pesanan</h2>

                <div class="timeline">
                    @foreach($timelineItems as $index => $item)
                        @php
                            $isDone = $index <= $progress;
                        @endphp

                        <div class="timeline-item {{ $isDone ? 'done' : '' }}">
                            <div class="timeline-dot"></div>
                            <h3>{{ $item }}</h3>

                            <p>
                                @if($status === 'dibatalkan' && $index === 1)
                                    Pesanan telah dibatalkan oleh toko.
                                @elseif($index === 0)
                                    Pesanan berhasil dibuat dan tercatat di sistem.
                                @elseif($index === 1)
                                    Toko sedang menyiapkan pesananmu.
                                @elseif($index === 2)
                                    Pesanan siap diterima atau sedang dalam pengiriman.
                                @else
                                    Pesanan telah selesai. Selamat menikmati!
                                @endif
                            </p>
                        </div>
                    @endforeach
                </div>

            </section>
        @endif

        <section class="help-box">
            <h3>Butuh Bantuan?</h3>
            <p>
                Jika mengalami kendala saat memeriksa pesanan,
                silakan hubungi tim DessertBloom.
            </p>

            <a href="{{ route('pelanggan.kontak') }}">
                Hubungi Kami →
            </a>
        </section>

    </main>

    <footer>
        <div class="footer-content">

            <div>
                <div class="footer-logo">DessertBloom.</div>
                <p class="footer-description">
                    Temukan berbagai pilihan dessert istimewa dari toko-toko
                    pilihan. Hadirkan sedikit rasa manis untuk setiap momen
                    berhargamu.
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
