
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | DessertBloom</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #FFF7FA;
            color: #6D3B48;
        }

        .main {
            margin-left: 255px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .topbar p {
            color: #AA8995;
            font-size: 12px;
            margin-top: 5px;
        }

        .back {
            display: inline-block;
            background: white;
            color: #EC407A;
            padding: 11px 17px;
            border-radius: 11px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            box-shadow: 0 4px 15px #E9B8CA20;
            white-space: nowrap;
        }

        .back:hover {
            background: #FFF0F5;
        }

        .welcome {
            background: linear-gradient(120deg, #F48FB1, #EC407A);
            color: white;
            border-radius: 22px;
            padding: 25px 30px;
            margin-bottom: 25px;
            box-shadow: 0 12px 25px #EC407A30;
        }

        .welcome h2 {
            font-size: 19px;
            margin-bottom: 6px;
        }

        .welcome p {
            font-size: 12px;
            opacity: .95;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .success {
            background: #E8F8ED;
            color: #287B45;
            border: 1px solid #C8EBD3;
        }

        .error {
            background: #FFF0F0;
            color: #C0392B;
            border: 1px solid #F5CACA;
        }

        .error p + p {
            margin-top: 5px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 7px 25px #E9B8CA25;
            margin-bottom: 22px;
        }

        .card h2 {
            color: #EC407A;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .info-item {
            margin-bottom: 18px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-item .label {
            color: #B096A0;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-item .value {
            color: #6D3B48;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .total-price {
            color: #EC407A !important;
            font-size: 21px !important;
            font-weight: 800 !important;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .menunggu {
            background: #FFF5D6;
            color: #A87900;
        }

        .diproses {
            background: #E3F2FD;
            color: #1976D2;
        }

        .siap_diambil {
            background: #F3E5F5;
            color: #8E24AA;
        }

        .dikirim {
            background: #E8EAF6;
            color: #3949AB;
        }

        .selesai {
            background: #E8F8ED;
            color: #287B45;
        }

        .dibatalkan {
            background: #FFEBEE;
            color: #C62828;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: #FFF0F5;
        }

        th {
            padding: 15px;
            color: #EC407A;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #FCE4EC;
            color: #765563;
            font-size: 11px;
        }

        tbody tr:hover {
            background: #FFFAFC;
        }

        .product-name {
            color: #6D3B48;
            font-weight: 600;
        }

        .subtotal {
            font-weight: 700;
            color: #6D3B48;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #B096A0;
            font-size: 12px;
        }

        .payment-total {
            display: flex;
            justify-content: flex-end;
            margin-top: 22px;
        }

        .total-box {
            background: #FFF0F5;
            padding: 18px 22px;
            border-radius: 14px;
            text-align: right;
        }

        .total-box p {
            color: #A17E89;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .total-box strong {
            color: #EC407A;
            font-size: 20px;
            font-weight: 800;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #F3B5CA;
            border-radius: 11px;
            background: #FFFAFC;
            color: #6D3B48;
            font-size: 12px;
            outline: none;
            margin-bottom: 20px;
        }

        select:focus {
            border-color: #EC407A;
            box-shadow: 0 0 0 3px #EC407A15;
        }

        .save-btn {
            background: #EC407A;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .save-btn:hover {
            background: #D81B60;
            transform: translateY(-2px);
        }

        .note {
            background: #FFF7FA;
            color: #A17E89;
            padding: 13px 15px;
            border-radius: 11px;
            font-size: 11px;
            margin-bottom: 20px;
        }

        @media(max-width: 850px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .card {
                padding: 20px;
            }

            .welcome {
                padding: 22px 20px;
            }
        }
    </style>
</head>

<body>

@include('layouts.pemilik-sidebar')

<main class="main">
    <div class="container">

        <div class="topbar">
            <div>
                <h1>Detail Pesanan 🧾</h1>
                <p>Informasi lengkap pesanan pelanggan tokomu.</p>
            </div>

            <a href="{{ route('pemilik.pesanan.index') }}" class="back">
                ← Kembali ke Pesanan
            </a>
        </div>

        <div class="welcome">
            <h2>Informasi Pesanan 💗</h2>
            <p>
                Periksa data pelanggan, produk yang dipesan,
                dan perbarui status pesanan di halaman ini.
            </p>
        </div>

        @if(session('success'))
            <div class="alert success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <strong>Terjadi kesalahan:</strong>
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="info-grid">

            <!-- INFORMASI PESANAN -->
            <section class="card">
                <h2>🧾 Informasi Pesanan</h2>

                <div class="info-item">
                    <p class="label">Kode Pesanan</p>
                    <p class="value">{{ $order->order_code }}</p>
                </div>

                <div class="info-item">
                    <p class="label">Tanggal Pesanan</p>
                    <p class="value">
                        {{ $order->created_at->format('d F Y, H:i') }}
                    </p>
                </div>

                <div class="info-item">
                    <p class="label">Total Pembayaran</p>
                    <p class="value total-price">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </p>
                </div>

                <div class="info-item">
                    <p class="label">Status Pesanan</p>
                    <span class="status {{ $order->status }}">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>
            </section>

            <!-- INFORMASI PELANGGAN -->
            <section class="card">
                <h2>👤 Informasi Pelanggan</h2>

                <div class="info-item">
                    <p class="label">Nama Pelanggan</p>
                    <p class="value">{{ $order->customer_name }}</p>
                </div>

                <div class="info-item">
                    <p class="label">Nomor HP</p>
                    <p class="value">{{ $order->customer_phone }}</p>
                </div>

                <div class="info-item">
                    <p class="label">Alamat Pelanggan</p>
                    <p class="value">{{ $order->customer_address }}</p>
                </div>

                <div class="info-item">
                    <p class="label">Catatan</p>
                    <p class="value">
                        {{ $order->notes ?: 'Tidak ada catatan.' }}
                    </p>
                </div>
            </section>

        </div>

        <!-- PRODUK YANG DIPESAN -->
        <section class="card">
            <h2>🍰 Produk yang Dipesan</h2>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($order->orderDetails as $detail)
                            <tr>
                                <td class="product-name">
                                    {{ $detail->product_name }}
                                </td>

                                <td>
                                    Rp {{ number_format($detail->price, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $detail->quantity }}
                                </td>

                                <td class="subtotal">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty">
                                    Belum ada detail produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="payment-total">
                <div class="total-box">
                    <p>Total Pembayaran</p>
                    <strong>
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </section>

        <!-- UPDATE STATUS -->
        <section class="card">
            <h2>🔄 Perbarui Status Pesanan</h2>

            <div class="note">
                Pilih status terbaru sesuai perkembangan pesanan pelanggan.
                Perubahan akan disimpan ke database.
            </div>

            <form action="{{ route('pemilik.pesanan.updateStatus', $order->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <label for="status">Pilih Status Pesanan</label>

                <select name="status" id="status" required>
                    <option value="menunggu"
                        {{ $order->status == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="diproses"
                        {{ $order->status == 'diproses' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="siap_diambil"
                        {{ $order->status == 'siap_diambil' ? 'selected' : '' }}>
                        Siap Diambil
                    </option>

                    <option value="dikirim"
                        {{ $order->status == 'dikirim' ? 'selected' : '' }}>
                        Dikirim
                    </option>

                    <option value="selesai"
                        {{ $order->status == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="dibatalkan"
                        {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>
                </select>

                <button type="submit" class="save-btn">
                    💾 Simpan Status
                </button>

            </form>
        </section>

    </div>
</main>

</body>
</html>
