
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk | DessertBloom</title>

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
            max-width: 900px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 22px;
            color: #EC407A;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .back:hover {
            color: #D81B60;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 8px 30px rgba(236,64,122,.08);
        }

        .heading {
            margin-bottom: 30px;
        }

        .heading h1 {
            color: #EC407A;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .heading p {
            color: #A17E89;
            font-size: 13px;
        }

        .section-title {
            color: #EC407A;
            font-size: 16px;
            font-weight: 700;
            padding-bottom: 12px;
            border-bottom: 2px solid #F8BBD0;
            margin: 25px 0 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input, select, textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #F3B5CA;
            border-radius: 11px;
            background: #FFFAFC;
            outline: none;
            font-size: 13px;
            color: #6D3B48;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #EC407A;
            box-shadow: 0 0 0 3px rgba(236,64,122,.10);
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .current-image {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 15px;
            display: block;
            border: 3px solid #FFF0F5;
        }

        .no-image {
            color: #A17E89;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #FFF7FA;
            padding: 15px;
            border-radius: 12px;
        }

        .checkbox input {
            width: 18px;
            height: 18px;
            accent-color: #EC407A;
            cursor: pointer;
        }

        .checkbox label {
            margin: 0;
            cursor: pointer;
        }

        .help-text {
            display: block;
            color: #A17E89;
            font-size: 11px;
            margin-top: 8px;
        }

        .alert {
            background: #FFEBEE;
            color: #C62828;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 12px;
        }

        .alert ul {
            padding-left: 20px;
            margin-top: 8px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #FCE4EC;
        }

        .btn {
            padding: 13px 22px;
            border-radius: 11px;
            text-decoration: none;
            border: none;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
        }

        .btn-cancel {
            background: #FFF0F5;
            color: #EC407A;
        }

        .btn-cancel:hover {
            background: #FCE4EC;
        }

        .btn-save {
            background: #EC407A;
            color: white;
        }

        .btn-save:hover {
            background: #D81B60;
            transform: translateY(-2px);
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .card {
                padding: 22px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

@include('layouts.pemilik-sidebar')

<main class="main">
    <div class="container">

        <a href="{{ route('pemilik.produk.index') }}" class="back">
            ← Kembali ke Daftar Produk
        </a>

        <div class="card">

            <div class="heading">
                <h1>✏️ Edit Produk Dessert</h1>
                <p>Perbarui informasi produk tokomu agar selalu sesuai.</p>
            </div>

            @if ($errors->any())
                <div class="alert">
                    <strong>Periksa kembali formulir:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pemilik.produk.update', $product->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <h3 class="section-title">Informasi Produk</h3>

                <div class="form-grid">

                    <div class="form-group full">
                        <label>Nama Produk</label>
                        <input type="text"
                               name="product_name"
                               value="{{ old('product_name', $product->product_name) }}"
                               required>
                    </div>

                    <div class="form-group full">
                        <label>Kategori Produk</label>
                        <select name="category_id">
                            <option value="">Pilih kategori (opsional)</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group full">
                        <label>Deskripsi Produk</label>
                        <textarea name="description">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Harga Produk (Rp)</label>
                        <input type="number"
                               name="price"
                               min="0"
                               step="0.01"
                               value="{{ old('price', $product->price) }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Stok Produk</label>
                        <input type="number"
                               name="stock"
                               min="0"
                               value="{{ old('stock', $product->stock) }}"
                               required>
                    </div>

                    <div class="form-group full">
                        <label>Foto Produk Saat Ini</label>

                        @if($product->image)
                            <img
                                src="{{ asset('storage/'.$product->image) }}"
                                class="current-image"
                                alt="{{ $product->product_name }}"
                            >
                        @else
                            <p class="no-image">Belum ada foto produk.</p>
                        @endif

                        <label>Ganti Foto Produk</label>
                        <input type="file"
                               name="image"
                               accept=".jpg,.jpeg,.png,.webp">

                        <small class="help-text">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            Kosongkan jika tidak ingin mengganti foto.
                        </small>
                    </div>

                    <div class="form-group full">
                        <div class="checkbox">
                            <input type="checkbox"
                                   name="is_available"
                                   value="1"
                                   id="is_available"
                                   {{ old('is_available', $product->is_available) ? 'checked' : '' }}>

                            <label for="is_available">
                                Produk tersedia untuk dipesan
                            </label>
                        </div>
                    </div>

                </div>

                <div class="actions">
                    <a href="{{ route('pemilik.produk.index') }}"
                       class="btn btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-save">
                        💾 Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>
</main>

</body>
</html>
