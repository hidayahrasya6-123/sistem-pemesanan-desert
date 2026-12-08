
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | DessertBloom</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #FFF5F8;
            color: #6D3B48;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: white;
            padding: 30px 20px;
            box-shadow: 4px 0 20px rgba(236,64,122,.08);
        }

        .brand {
            color: #EC407A;
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .menu a {
            display: block;
            text-decoration: none;
            color: #805967;
            padding: 14px 15px;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: .3s;
        }

        .menu a:hover,
        .menu .active {
            background: #FCE4EC;
            color: #EC407A;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 27px;
            color: #6D3B48;
        }

        .subtitle {
            color: #A17E89;
            margin-top: 7px;
        }

        .btn-add {
            background: #EC407A;
            color: white;
            padding: 13px 20px;
            border-radius: 11px;
            text-decoration: none;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(236,64,122,.2);
        }

        .btn-add:hover {
            background: #D81B60;
        }

        .alert {
            padding: 15px;
            background: #E8F5E9;
            color: #2E7D32;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .product-card {
            background: white;
            border-radius: 17px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(109,59,72,.06);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th {
            text-align: left;
            padding: 16px 12px;
            background: #FFF0F5;
            color: #EC407A;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #F9E4EC;
        }

        .product-image {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border-radius: 12px;
            background: #FFF0F5;
        }

        .badge {
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .available {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .unavailable {
            background: #FFEBEE;
            color: #C62828;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .btn-edit, .btn-delete {
            padding: 8px 12px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-edit {
            background: #FFF0F5;
            color: #EC407A;
        }

        .btn-delete {
            background: #FFEBEE;
            color: #C62828;
        }

        .empty {
            text-align: center;
            padding: 55px 20px;
        }

        .empty h3 {
            color: #EC407A;
            margin-bottom: 10px;
        }

        @media(max-width: 850px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .brand {
                margin-bottom: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">🍰 DessertBloom</div>

    <nav class="menu">
        <a href="#">🏠 Dashboard</a>
        <a href="#">🏪 Informasi Toko</a>
        <a href="#" class="active">🧁 Kelola Produk</a>
        <a href="#">📦 Pesanan Masuk</a>
        <a href="#">👤 Profil Saya</a>
    </nav>
</aside>

<main class="main">

    <div class="topbar">
        <div>
            <h1>Kelola Produk Dessert</h1>
            <p class="subtitle">Atur dan kelola semua produk toko dessert kamu.</p>
        </div>

        <a href="{{ route('pemilik.produk.create') }}" class="btn-add">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="product-card">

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
                                        <div class="product-image"></div>
                                    @endif
                                </td>

                                <td>{{ $product->product_name }}</td>

                                <td>
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </td>

                                <td>{{ $product->stock }}</td>

                                <td>
                                    @if($product->is_available)
                                        <span class="badge available">Tersedia</span>
                                    @else
                                        <span class="badge unavailable">Tidak Tersedia</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="actions">
                                        <a
                                            href="{{ route('pemilik.produk.edit', $product->id) }}"
                                            class="btn-edit"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('pemilik.produk.destroy', $product->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-delete">
                                                Hapus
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
                <h3>🧁 Belum Ada Produk</h3>
                <p>Yuk, tambahkan produk dessert pertama dari tokomu!</p>
            </div>

        @endif

    </div>

</main>

</body>
</html>
