<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran | DessertBloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #fff7f9;
            color: #6d3b48;
            min-height: 100vh;
        }

        .navbar {
            background: white;
            padding: 20px 8%;
            box-shadow: 0 3px 18px rgba(190, 80, 120, .08);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            color: #df6793;
            text-decoration: none;
        }

        .container {
            width: min(900px, 92%);
            margin: 55px auto;
        }

        .heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            color: #bd416f;
            margin-bottom: 9px;
        }

        .heading p {
            color: #98717d;
            font-size: 14px;
        }

        .payment-card {
            background: white;
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 12px 35px rgba(190, 80, 120, .09);
        }

        .order-code {
            background: #fff0f5;
            border: 1px dashed #e9a0ba;
            border-radius: 14px;
            padding: 17px;
            text-align: center;
            margin-bottom: 25px;
        }

        .order-code small {
            display: block;
            color: #a77b89;
            margin-bottom: 6px;
        }

        .order-code strong {
            color: #bd416f;
            letter-spacing: 1px;
            font-size: 18px;
        }

        .total-box {
            text-align: center;
            padding: 25px;
            background: linear-gradient(135deg, #fff0f5, #ffe2ec);
            border-radius: 18px;
            margin-bottom: 28px;
        }

        .total-box p {
            color: #98717d;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .total-box h2 {
            font-size: 32px;
            color: #bd416f;
        }

        .method-title {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .instruction {
            background: #fff9fb;
            border: 1px solid #f5d9e3;
            border-radius: 16px;
            padding: 23px;
            margin-bottom: 22px;
            line-height: 1.8;
            font-size: 14px;
        }

        .instruction h3 {
            color: #bd416f;
            margin-bottom: 10px;
        }

        .simulation-label {
            display: inline-block;
            background: #fff0c9;
            color: #946817;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .notice {
            background: #fff0f5;
            border-left: 4px solid #df6793;
            padding: 14px;
            border-radius: 8px;
            color: #8b596a;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(135deg, #ec7da3, #bd416f);
            color: white;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-family: inherit;
            transition: .25s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(189, 65, 111, .22);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #bd416f;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            .container {
                margin: 35px auto;
            }

            .payment-card {
                padding: 22px;
            }

            .heading h1 {
                font-size: 29px;
            }

            .total-box h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('pelanggan.beranda') }}" class="logo">
            DessertBloom
        </a>
    </nav>

    <main class="container">

        <div class="heading">
            <h1>Pembayaran Pesanan</h1>
            <p>Selesaikan pembayaran pesanan dessert favoritmu.</p>
        </div>

        <section class="payment-card">

            <div class="order-code">
                <small>Kode Pesanan</small>
                <strong>{{ $order->order_code }}</strong>
            </div>

            <div class="total-box">
                <p>Total yang harus dibayar</p>
                <h2>Rp{{ number_format($order->total_price, 0, ',', '.') }}</h2>
            </div>

            @if ($order->payment_method === 'cod')

                <h3 class="method-title">Pembayaran COD</h3>

                <div class="instruction">
                    <h3>Bayar saat pesanan diterima</h3>
                    Silakan siapkan uang sesuai total pembayaran.
                    Pembayaran dilakukan langsung kepada kurir atau saat
                    pesanan diterima.
                </div>

                <div class="notice">
                    Metode COD tidak memerlukan pembayaran online.
                    Status pembayaran akan ditangani saat pesanan diterima.
                </div>

                <a href="{{ route('pelanggan.konfirmasi-pesanan', $order->order_code) }}"
                   class="btn">
                    Lihat Konfirmasi Pesanan
                </a>

            @elseif ($order->payment_method === 'qris')

                <h3 class="method-title">Pembayaran QRIS</h3>

                <div class="instruction">
                    <span class="simulation-label">MODE SIMULASI</span>
                    <h3>Petunjuk Pembayaran QRIS</h3>
                    1. Periksa kembali total pembayaran.<br>
                    2. Pada transaksi nyata, pelanggan akan memindai
                    kode QRIS melalui aplikasi pembayaran.<br>
                    3. Untuk demonstrasi ini, tekan tombol simulasi
                    setelah dianggap melakukan pembayaran.
                </div>

                <div class="notice">
                    Ini adalah simulasi pembayaran untuk keperluan
                    demonstrasi PKL. Tidak ada QRIS asli dan tidak ada
                    uang yang ditransfer.
                </div>

                <form action="{{ route('pelanggan.simulasi-pembayaran', $order->order_code) }}"
                      method="POST">
                    @csrf

                    <button type="submit" class="btn">
                        Simulasikan Pembayaran Berhasil
                    </button>
                </form>

            @else

                <h3 class="method-title">Transfer Bank</h3>

                <div class="instruction">
                    <span class="simulation-label">MODE SIMULASI</span>
                    <h3>Petunjuk Transfer Bank</h3>
                    1. Periksa kembali total pembayaran.<br>
                    2. Pada transaksi nyata, pelanggan akan
                    mentransfer uang ke rekening toko.<br>
                    3. Untuk demonstrasi ini, tekan tombol simulasi
                    setelah dianggap melakukan transfer.
                </div>

                <div class="notice">
                    Ini adalah simulasi pembayaran untuk keperluan
                    demonstrasi PKL. Tidak ada rekening asli dan tidak ada
                    uang yang ditransfer.
                </div>

                <form action="{{ route('pelanggan.simulasi-pembayaran', $order->order_code) }}"
                      method="POST">
                    @csrf

                    <button type="submit" class="btn">
                        Simulasikan Pembayaran Berhasil
                    </button>
                </form>

            @endif

            <a href="{{ route('pelanggan.beranda') }}" class="back-link">
                Kembali ke Beranda
            </a>

        </section>

    </main>

</body>
</html>
