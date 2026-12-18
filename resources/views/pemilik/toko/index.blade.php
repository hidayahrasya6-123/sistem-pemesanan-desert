
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Toko - DessertBloom</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff7fa;
            color: #6d3b48;
        }

        .main {
            margin-left: 255px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 25px;
            font-weight: 700;
            color: #ec407a;
        }

        .page-header p {
            font-size: 12px;
            color: #ad8995;
            margin-top: 6px;
        }

        .success-message {
            background: #e8f8ed;
            color: #287b45;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .store-card {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 7px 25px #e9b8ca20;
        }

        .store-banner {
            height: 240px;
            width: 100%;
            background: linear-gradient(120deg, #f8bbd0, #ec407a);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 15px;
            overflow: hidden;
        }

        .store-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .store-content {
            padding: 28px;
        }

        .store-logo {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 5px solid white;
            background: #fff0f5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            overflow: hidden;
            margin-top: -85px;
            position: relative;
            box-shadow: 0 5px 15px #e9b8ca30;
        }

        .store-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .store-heading {
            margin-top: 18px;
        }

        .store-heading h2 {
            font-size: 23px;
            font-weight: 700;
            color: #6d3b48;
        }

        .store-heading p {
            font-size: 12px;
            color: #ad8995;
            margin-top: 5px;
        }

        .store-badge {
            display: inline-block;
            margin-top: 12px;
            background: #e8f8ed;
            color: #287b45;
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .section-divider {
            height: 1px;
            background: #f7e7ed;
            margin: 27px 0;
        }

        .section-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #ec407a;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
        }

        .info-item {
            background: #fff8fa;
            border: 1px solid #f9e5ed;
            border-radius: 14px;
            padding: 18px;
        }

        .info-label {
            font-size: 10px;
            color: #ad8995;
            margin-bottom: 8px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 600;
            color: #6d3b48;
            overflow-wrap: anywhere;
            line-height: 1.7;
        }

        .description-item {
            grid-column: 1 / -1;
        }

        .description-item .info-value {
            white-space: pre-line;
            font-weight: 400;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 12px 22px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-edit {
            background: #ec407a;
            color: white;
            box-shadow: 0 5px 12px #ec407a25;
        }

        .btn-edit:hover {
            background: #d92e69;
            transform: translateY(-2px);
        }

        .btn-back {
            background: #fff0f5;
            color: #ec407a;
        }

        .btn-back:hover {
            background: #fce0eb;
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .store-content {
                padding: 20px;
            }

            .store-banner {
                height: 170px;
            }

            .store-logo {
                width: 90px;
                height: 90px;
                margin-top: -65px;
            }

            .store-heading h2 {
                font-size: 19px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .description-item {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR BERSAMA --}}
    @include('layouts.pemilik-sidebar')

    <main class="main">

        <div class="page-header">
            <h1>🏪 Informasi Toko</h1>
            <p>Lihat informasi dan identitas toko dessert kamu.</p>
        </div>

        @if(session('success'))
            <div class="success-message">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="store-card">

            {{-- BANNER TOKO --}}
            <div class="store-banner">
                @if($store->banner)
                    <img
                        src="{{ asset('storage/' . $store->banner) }}"
                        alt="Banner Toko"
                    >
                @else
                    <span>🍓 Banner Toko DessertBloom 🍰</span>
                @endif
            </div>

            <div class="store-content">

                {{-- LOGO TOKO --}}
                <div class="store-logo">
                    @if($store->logo)
                        <img
                            src="{{ asset('storage/' . $store->logo) }}"
                            alt="Logo Toko"
                        >
                    @else
                        🍰
                    @endif
                </div>

                {{-- IDENTITAS TOKO --}}
                <div class="store-heading">
                    <h2>{{ $store->store_name }}</h2>
                    <p>Informasi identitas toko dessert kamu.</p>

                    <span class="store-badge">
                        ✓ Toko Disetujui
                    </span>
                </div>

                <div class="section-divider"></div>

                {{-- DETAIL INFORMASI --}}
                <h3 class="section-title">📋 Detail Informasi Toko</h3>

                <div class="info-grid">

                    <div class="info-item">
                        <div class="info-label">🏪 Nama Toko</div>
                        <div class="info-value">{{ $store->store_name }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">👤 Nama Pemilik</div>
                        <div class="info-value">{{ $store->owner_name }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">📱 Nomor HP</div>
                        <div class="info-value">{{ $store->phone }}</div>
                    </div>

                    <div class="info-item">
                        <div class="info-label">📍 Alamat Toko</div>
                        <div class="info-value">{{ $store->address }}</div>
                    </div>

                    <div class="info-item description-item">
                        <div class="info-label">💗 Deskripsi Toko</div>
                        <div class="info-value">
                            {{ $store->description ?: 'Belum ada deskripsi toko.' }}
                        </div>
                    </div>

                </div>

                {{-- TOMBOL --}}
                <div class="actions">

                    <a
                        href="{{ route('pemilik.toko.edit') }}"
                        class="btn btn-edit"
                    >
                        ✏️ Edit Informasi Toko
                    </a>

                    <a
                        href="{{ route('pemilik.dashboard') }}"
                        class="btn btn-back"
                    >
                        ← Kembali ke Dashboard
                    </a>

                </div>

            </div>
        </div>

    </main>

</body>
</html>
