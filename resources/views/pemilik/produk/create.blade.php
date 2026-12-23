
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | DessertBloom</title>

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
            margin-top: 7px;
        }

        .form-card {
            max-width: 950px;
            background: white;
            padding: 30px;
            border-radius: 22px;
            box-shadow: 0 7px 25px #e9b8ca20;
        }

        .form-intro {
            background: #fff0f5;
            padding: 17px 20px;
            border-radius: 13px;
            color: #987783;
            font-size: 12px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .section-title {
            color: #ec407a;
            font-size: 15px;
            font-weight: 700;
            padding-bottom: 13px;
            border-bottom: 1px solid #f7e7ed;
            margin: 25px 0 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0 20px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        .full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #76515e;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #f1d5e0;
            border-radius: 12px;
            background: #fffafd;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: #6d3b48;
            transition: .2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #ec407a;
            box-shadow: 0 0 0 3px #ec407a15;
            background: white;
        }

        .form-group textarea {
            min-height: 115px;
            resize: vertical;
        }

        .form-group input[type="file"] {
            background: #fff0f5;
            cursor: pointer;
        }

        .form-hint {
            display: block;
            color: #ad8995;
            font-size: 10px;
            margin-top: 8px;
            line-height: 1.7;
        }

        .checkbox-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: #fff8fa;
            border: 1px solid #f7e3eb;
            border-radius: 13px;
        }

        .checkbox-box input {
            width: 19px;
            height: 19px;
            accent-color: #ec407a;
            cursor: pointer;
        }

        .checkbox-box label {
            margin: 0;
            cursor: pointer;
        }

        .error-box {
            background: #fff0f0;
            border: 1px solid #ffd4d4;
            color: #c03939;
            padding: 16px 20px;
            border-radius: 13px;
            margin-bottom: 22px;
            font-size: 12px;
        }

        .error-box strong {
            display: block;
            margin-bottom: 8px;
        }

        .error-box ul {
            padding-left: 20px;
            line-height: 1.9;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid #f7e7ed;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 13px 22px;
            border-radius: 12px;
            border: none;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-cancel {
            background: #fff0f5;
            color: #ec407a;
        }

        .btn-cancel:hover {
            background: #fce0eb;
        }

        .btn-save {
            background: #ec407a;
            color: white;
            box-shadow: 0 5px 12px #ec407a25;
        }

        .btn-save:hover {
            background: #d92e69;
            transform: translateY(-2px);
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .form-card {
                padding: 20px 16px;
            }

            .page-header h1 {
                font-size: 21px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR BERSAMA --}}
    @include('layouts.pemilik-sidebar')

    <main class="main">

        <div class="page-header">
            <h1>🧁 Tambah Produk Baru</h1>
            <p>Masukkan informasi dessert yang ingin kamu jual.</p>
        </div>

        <div class="form-card">

            <div class="form-intro">
                💗 Lengkapi informasi produk dengan benar agar pelanggan
                dapat mengetahui detail dessert yang kamu tawarkan.
            </div>

            {{-- PESAN VALIDASI --}}
            @if ($errors->any())
                <div class="error-box">
                    <strong>⚠️ Periksa kembali formulir:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pemilik.produk.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <h3 class="section-title">📋 Informasi Produk</h3>

                <div class="form-grid">

                    <div class="form-group full">
                        <label for="product_name">Nama Produk</label>
                        <input
                            type="text"
                            id="product_name"
                            name="product_name"
                            value="{{ old('product_name') }}"
                            placeholder="Contoh: Chocolate Dessert Box"
                            required
                        >
                    </div>

                    <div class="form-group full">
                        <label for="category_id">Kategori Produk</label>
                        <select id="category_id" name="category_id">
                            <option value="">Pilih kategori (opsional)</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group full">
                        <label for="description">Deskripsi Produk</label>
                        <textarea
                            id="description"
                            name="description"
                            placeholder="Ceritakan rasa, ukuran, dan keunggulan produk..."
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="price">Harga Produk (Rp)</label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            min="0"
                            step="0.01"
                            value="{{ old('price') }}"
                            placeholder="Contoh: 25000"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="stock">Stok Produk</label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            min="0"
                            value="{{ old('stock', 0) }}"
                            placeholder="Jumlah stok"
                            required
                        >
                    </div>

                    <div class="form-group full">
                        <label for="image">Foto Produk</label>
                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <span class="form-hint">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </span>
                    </div>

                    <div class="form-group full">
                        <div class="checkbox-box">
                            <input
                                type="checkbox"
                                name="is_available"
                                value="1"
                                id="is_available"
                                {{ old('is_available', '1') ? 'checked' : '' }}
                            >
                            <label for="is_available">
                                Produk tersedia untuk dipesan
                            </label>
                        </div>
                    </div>

                </div>

                <div class="form-actions">

                    <a
                        href="{{ route('pemilik.produk.index') }}"
                        class="btn btn-cancel"
                    >
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        💾 Simpan Produk
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
