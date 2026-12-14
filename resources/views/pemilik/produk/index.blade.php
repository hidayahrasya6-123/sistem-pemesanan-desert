
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | DessertBloom</title>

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

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 700;
            color: #ec407a;
        }

        .subtitle {
            color: #ad8995;
            font-size: 12px;
            margin-top: 7px;
        }

        .btn-add {
            background: #ec407a;
            color: white;
            padding: 13px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            box-shadow: 0 5px 15px #ec407a25;
            transition: .2s;
        }

        .btn-add:hover {
            background: #d92e69;
            transform: translateY(-2px);
        }

        .alert {
            padding: 15px 18px;
            background: #e8f8ed;
            color: #287b45;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 7px 25px #e9b8ca20;
        }

        .card-heading {
            margin-bottom: 22px;
        }

        .card-heading h2 {
            font-size: 16px;
            font-weight: 700;
            color: #6d3b48;
        }

        .card-heading p {
            font-size: 11px;
            color: #ad8995;
            margin-top: 5px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        th {
            text-align: left;
            padding: 15px 12px;
            background: #fff0f5;
            color: #ec407a;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        th:first-child {
            border-radius: 10px 0 0 10px;
        }

        th:last-child {
            border-radius: 0 10px 10px 0;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f9e8ee;
            font-size: 11px;
            color: #76515e;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fffafd;
        }

        .product-image {
            width: 62px;
            height: 62px;
            object-fit: cover;
            border-radius: 12px;
            background: #fff0f5;
            display: block;
        }

        .no-image {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .product-name {
            font-weight: 600;
            color: #6d3b48;
        }

        .price {
            color: #ec407a;
            font-weight: 600;
            white-space: nowrap;
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .available {
            background: #e8f8ed;
            color: #287b45;
        }

        .unavailable {
            background: #fff0f0;
            color: #c03939;
        }

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .actions form {
            margin: 0;
        }

        .btn-edit,
        .btn-delete {
            padding: 8px 12px;
            border: none;
            border-radius: 9px;
            text-decoration: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 10px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-edit {
            background: #fff0f5;
            color: #ec407a;
        }

        .btn-edit:hover {
            background: #fce0eb;
        }

        .btn-delete {
            background: #fff0f0;
            color: #c03939;
        }

        .btn-delete:hover {
            background: #ffdede;
        }

        .empty {
            text-align: center;
            padding: 65px 20px;
        }

        .empty-icon {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .empty h3 {
            color: #ec407a;
            font-size: 17px;
            margin-bottom: 9px;
        }

        .empty p {
            color: #ad8995;
            font-size: 12px;
            margin-bottom: 22px;
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 21px;
            }

            .product-card {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR BERSAMA --}}
    @include('layouts.pemilik-sidebar')

    <main class="main">

        <div class="topbar">
            <div>
                <h1>🧁 Kelola Produk Dessert</h1>
                <p class="subtitle">
                    Atur dan kelola semua produk toko dessert kamu.
                </p>
            </div>

            <a href="{{ route('pemilik.produk.create') }}" class="btn-add">
                + Tambah Produk
            </a>
        </div>

        @if(session('success'))
            <div class="alert">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="product-card">

            <div class="card-heading">
                <h2>Daftar Produk</h2>
                <p>Semua produk yang dikelola oleh tokomu.</p>
            </div>

            @if($products->count() > 0)

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        @if($product->image)
                                            <img
                                                src="{{ asset('storage/'.$product->image) }}"
                                                class="product-image"
                                                alt="{{ $product->product_name }}"
                                            >
                                        @else
                                            <div class="product-image no-image">
                                                🍰
                                            </div>
                                        @endif
                                    </td>

                                    <td class="product-name">
                                        {{ $product->product_name }}
                                    </td>

                                    <td class="price">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </td>

                                    <td>{{ $product->stock }}</td>

                                    <td>
                                        @if($product->is_available)
                                            <span class="badge available">
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="badge unavailable">
                                                Tidak Tersedia
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="actions">

                                            <a
                                                href="{{ route('pemilik.produk.edit', $product->id) }}"
                                                class="btn-edit"
                                            >
                                                ✏️ Edit
                                            </a>

                                            <form
                                                action="{{ route('pemilik.produk.destroy', $product->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-delete">
                                                    🗑 Hapus
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @else

                <div class="empty">
                    <div class="empty-icon">🧁</div>
                    <h3>Belum Ada Produk</h3>
                    <p>
                        Yuk, tambahkan produk dessert pertama dari tokomu!
                    </p>

                    <a
                        href="{{ route('pemilik.produk.create') }}"
                        class="btn-add"
                    >
                        + Tambah Produk Pertama
                    </a>
                </div>

            @endif

        </div>

    </main>

</body>
</html>
