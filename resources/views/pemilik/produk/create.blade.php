
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | DessertBloom</title>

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
            padding: 35px 20px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #EC407A;
            text-decoration: none;
            font-weight: 600;
        }

        .card {
            background: white;
            border-radius: 22px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(236,64,122,.09);
        }

        .heading {
            margin-bottom: 30px;
        }

        .heading h1 {
            color: #EC407A;
            font-size: 28px;
            margin-bottom: 8px;
        }

        .heading p {
            color: #A17E89;
        }

        .section-title {
            color: #EC407A;
            font-size: 18px;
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
            margin-bottom: 20px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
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
            font-size: 14px;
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

        input[type="file"] {
            background: #FFF0F5;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox input {
            width: 18px;
            height: 18px;
            accent-color: #EC407A;
        }

        .checkbox label {
            margin: 0;
        }

        .error {
            color: #C62828;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            background: #FFEBEE;
            color: #C62828;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
        }

        .btn {
            padding: 13px 22px;
            border-radius: 11px;
            text-decoration: none;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-cancel {
            background: #FFF0F5;
            color: #EC407A;
        }

        .btn-save {
            background: #EC407A;
            color: white;
        }

        .btn-save:hover {
            background: #D81B60;
        }

        @media(max-width: 600px) {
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
                text-align: center;
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <a href="{{ route('pemilik.produk.index') }}" class="back">
        ← Kembali ke Daftar Produk
    </a>

    <div class="card">

        <div class="heading">
            <h1>🧁 Tambah Produk Baru</h1>
            <p>Masukkan informasi dessert yang ingin kamu jual.</p>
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

        <form action="{{ route('pemilik.produk.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <h3 class="section-title">Informasi Produk</h3>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Nama Produk</label>
                    <input type="text"
                           name="product_name"
                           value="{{ old('product_name') }}"
                           placeholder="Contoh: Chocolate Dessert Box"
                           required>
                </div>

                <div class="form-group full">
                    <label>Kategori Produk</label>
                    <select name="category_id">
                        <option value="">Pilih kategori (opsional)</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group full">
                    <label>Deskripsi Produk</label>
                    <textarea name="description"
                              placeholder="Ceritakan rasa, ukuran, dan keunggulan produk...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group">
                    <label>Harga Produk (Rp)</label>
                    <input type="number"
                           name="price"
                           min="0"
                           step="0.01"
                           value="{{ old('price') }}"
                           placeholder="Contoh: 25000"
                           required>
                </div>

                <div class="form-group">
                    <label>Stok Produk</label>
                    <input type="number"
                           name="stock"
                           min="0"
                           value="{{ old('stock', 0) }}"
                           placeholder="Jumlah stok"
                           required>
                </div>

                <div class="form-group full">
                    <label>Foto Produk</label>
                    <input type="file"
                           name="image"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
                </div>

                <div class="form-group full">
                    <div class="checkbox">
                        <input type="checkbox"
                               name="is_available"
                               value="1"
                               id="is_available"
                               checked>
                        <label for="is_available">Produk tersedia untuk dipesan</label>
                    </div>
                </div>

            </div>

            <div class="actions">
                <a href="{{ route('pemilik.produk.index') }}"
                   class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn btn-save">
                    Simpan Produk
                </button>
            </div>

        </form>
    </div>

</div>

</body>
</html>
