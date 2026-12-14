
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Produk | DessertBloom</title>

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
            max-width: 1400px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 800;
            color: #6D3B48;
        }

        .topbar p {
            color: #AA8995;
            font-size: 12px;
            margin-top: 5px;
        }

        .profile {
            background: white;
            padding: 10px 17px;
            border-radius: 30px;
            color: #EC407A;
            font-weight: 600;
            font-size: 12px;
            box-shadow: 0 4px 15px #E9B8CA25;
        }

        .welcome {
            background: linear-gradient(120deg, #F48FB1, #EC407A);
            color: white;
            border-radius: 22px;
            padding: 28px 30px;
            margin-bottom: 25px;
            box-shadow: 0 12px 25px #EC407A30;
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: "🍰";
            position: absolute;
            right: 35px;
            top: 5px;
            font-size: 75px;
            opacity: .2;
            transform: rotate(15deg);
        }

        .welcome h2 {
            font-size: 20px;
            margin-bottom: 7px;
        }

        .welcome p {
            font-size: 12px;
            opacity: .95;
            max-width: 75%;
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

        .error ul {
            padding-left: 20px;
            margin-top: 7px;
        }

        .content {
            display: grid;
            grid-template-columns: minmax(280px, .9fr) minmax(350px, 1.5fr);
            gap: 22px;
            align-items: start;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 7px 25px #E9B8CA25;
        }

        .card h3 {
            font-size: 16px;
            color: #6D3B48;
            margin-bottom: 7px;
        }

        .subtitle {
            color: #B096A0;
            font-size: 11px;
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin: 15px 0 8px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #F1D5DF;
            border-radius: 11px;
            outline: none;
            font-size: 12px;
            color: #593C48;
            background: #FFFAFC;
        }

        input:focus, textarea:focus {
            border-color: #EC407A;
            box-shadow: 0 0 0 3px #EC407A15;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        button {
            border: none;
            background: #EC407A;
            color: white;
            padding: 11px 17px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 11px;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #D81B60;
            transform: translateY(-1px);
        }

        .submit {
            width: 100%;
            margin-top: 20px;
            padding: 13px;
        }

        .category-list {
            display: grid;
            gap: 13px;
        }

        .category-item {
            border: 1px solid #F7E3EB;
            background: #FFFCFD;
            border-radius: 15px;
            padding: 17px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            transition: .2s;
        }

        .category-item:hover {
            border-color: #F4A8C2;
            box-shadow: 0 5px 15px #E9B8CA20;
        }

        .category-info {
            min-width: 0;
        }

        .category-item h4 {
            font-size: 13px;
            color: #6D3B48;
            margin-bottom: 5px;
        }

        .category-item p {
            color: #B096A0;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .count {
            display: inline-block;
            background: #FFF0F5;
            color: #EC407A;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
            margin-top: 9px;
        }

        .actions {
            display: flex;
            gap: 7px;
            flex-shrink: 0;
        }

        .edit-btn {
            background: #F6A7C1;
            color: white;
        }

        .edit-btn:hover {
            background: #EC407A;
        }

        .delete-btn {
            background: #FFF0F0;
            color: #D9534F;
        }

        .delete-btn:hover {
            background: #FADADA;
            color: #C0392B;
        }

        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #B096A0;
            font-size: 12px;
        }

        .empty .emoji {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .empty strong {
            display: block;
            color: #6D3B48;
            margin-bottom: 7px;
        }

        @media(max-width: 1050px) {
            .content {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 700px) {
            .main {
                margin-left: 75px;
                padding: 22px 15px;
            }

            .topbar {
                align-items: flex-start;
            }

            .topbar h1 {
                font-size: 19px;
            }

            .profile {
                font-size: 10px;
                padding: 9px 12px;
            }

            .welcome {
                padding: 23px 20px;
            }

            .welcome::after {
                font-size: 50px;
                right: 12px;
                top: 15px;
            }

            .welcome p {
                max-width: 80%;
            }

            .card {
                padding: 20px;
            }

            .category-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .actions {
                width: 100%;
            }

            .actions button,
            .actions form {
                flex: 1;
            }

            .actions form button {
                width: 100%;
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
                <h1>Kategori Produk 🍰</h1>
                <p>Atur dan kelompokkan produk dessert di tokomu.</p>
            </div>

            <div class="profile">👤 Pemilik Toko</div>
        </div>

        <div class="welcome">
            <h2>Kelola Kategori Dessert 💗</h2>
            <p>
                Buat kategori agar pelanggan lebih mudah menemukan
                produk dessert yang mereka inginkan.
            </p>
        </div>

        @if(session('success'))
            <div class="alert success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <strong>Periksa kembali data yang kamu masukkan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="content">

            <!-- FORM TAMBAH KATEGORI -->
            <section class="card">
                <h3>✨ Tambah Kategori</h3>
                <p class="subtitle">
                    Masukkan kategori baru untuk tokomu.
                </p>

                <form action="{{ route('pemilik.kategori.store') }}" method="POST">
                    @csrf

                    <label>Nama Kategori</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Dessert Box"
                        required
                    >

                    <label>Deskripsi Kategori</label>
                    <textarea
                        name="description"
                        placeholder="Jelaskan kategori produk ini..."
                    >{{ old('description') }}</textarea>

                    <button type="submit" class="submit">
                        + Simpan Kategori
                    </button>
                </form>
            </section>

            <!-- DAFTAR KATEGORI -->
            <section class="card">
                <h3>📋 Daftar Kategori</h3>
                <p class="subtitle">
                    Semua kategori produk yang sudah dibuat.
                </p>

                <div class="category-list">

                    @forelse($categories as $category)

                        <div class="category-item">

                            <div class="category-info">
                                <h4>{{ $category->name }}</h4>

                                <p>
                                    {{ $category->description ?: 'Tidak ada deskripsi' }}
                                </p>

                                <span class="count">
                                    {{ $category->products_count }} Produk
                                </span>
                            </div>

                            <div class="actions">

                                <button
                                    type="button"
                                    class="edit-btn"
                                    onclick="editCategory(
                                        {{ $category->id }},
                                        {{ Js::from($category->name) }},
                                        {{ Js::from($category->description ?? '') }}
                                    )"
                                >
                                    ✏️ Edit
                                </button>

                                <form
                                    action="{{ route('pemilik.kategori.destroy', $category->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="delete-btn">
                                        🗑 Hapus
                                    </button>
                                </form>

                            </div>
                        </div>

                    @empty

                        <div class="empty">
                            <div class="emoji">🍓</div>
                            <strong>Belum ada kategori</strong>
                            <p>
                                Tambahkan kategori pertamamu melalui
                                formulir di samping.
                            </p>
                        </div>

                    @endforelse

                </div>
            </section>

        </div>
    </div>
</main>

<script>
    function editCategory(id, name, description) {
        const newName = prompt('Ubah nama kategori:', name);

        if (newName === null) return;

        if (!newName.trim()) {
            alert('Nama kategori tidak boleh kosong.');
            return;
        }

        const newDescription = prompt(
            'Ubah deskripsi kategori:',
            description
        );

        if (newDescription === null) return;

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/pemilik/kategori/${id}`;

        const fields = {
            _token: '{{ csrf_token() }}',
            _method: 'PUT',
            name: newName.trim(),
            description: newDescription
        };

        for (const key in fields) {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = fields[key];
            form.appendChild(input);
        }

        document.body.appendChild(form);
        form.submit();
    }
</script>

</body>
</html>
