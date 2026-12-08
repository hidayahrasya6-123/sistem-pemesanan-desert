<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - DessertBloom</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff7fa;
            color: #593c48;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background: white;
            padding: 30px 20px;
            box-shadow: 4px 0 20px #e9b8ca30;
            position: fixed;
            height: 100vh;
        }
        .brand {
            color: #ec407a;
            font-size: 23px;
            font-weight: 800;
            margin: 0 0 38px 10px;
        }
        .brand span { color: #a66b7e; }
        .menu-title {
            color: #b99ba6;
            font-size: 11px;
            font-weight: 700;
            margin: 22px 10px 12px;
            letter-spacing: 1px;
        }
        .menu a {
            display: block;
            text-decoration: none;
            color: #987783;
            padding: 13px 15px;
            border-radius: 12px;
            margin-bottom: 7px;
            font-size: 13px;
            transition: .2s;
        }
        .menu a:hover, .menu a.active {
            background: #fff0f5;
            color: #ec407a;
            font-weight: 700;
        }
        .main {
            margin-left: 250px;
            padding: 38px 45px;
            width: calc(100% - 250px);
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .topbar h1 { font-size: 25px; }
        .topbar p { color: #aa8995; font-size: 13px; margin-top: 5px; }
        .profile {
            background: white;
            padding: 10px 17px;
            border-radius: 30px;
            color: #ec407a;
            font-weight: 600;
            font-size: 13px;
        }
        .welcome {
            background: linear-gradient(120deg, #f48fb1, #ec407a);
            color: white;
            border-radius: 22px;
            padding: 27px 30px;
            margin-bottom: 27px;
            box-shadow: 0 12px 25px #ec407a30;
        }
        .welcome h2 { font-size: 20px; margin-bottom: 7px; }
        .welcome p { font-size: 13px; opacity: .95; }
        .content {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 22px;
            align-items: start;
        }
        .card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 7px 25px #e9b8ca25;
        }
        .card h3 { font-size: 17px; margin-bottom: 7px; }
        .card .subtitle {
            color: #b096a0;
            font-size: 12px;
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
            border: 1px solid #f1d5df;
            border-radius: 11px;
            outline: none;
            font-family: inherit;
            font-size: 12px;
            color: #593c48;
        }
        input:focus, textarea:focus { border-color: #ec407a; }
        textarea { resize: vertical; min-height: 95px; }
        button {
            border: none;
            background: #ec407a;
            color: white;
            padding: 12px 20px;
            border-radius: 11px;
            font-family: inherit;
            font-weight: 600;
            font-size: 12px;
            cursor: pointer;
        }
        button:hover { background: #d92e69; }
        .submit { width: 100%; margin-top: 20px; }
        .alert {
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 12px;
        }
        .success { background: #e8f8ed; color: #287b45; }
        .error { background: #fff0f0; color: #c0392b; }
        .error ul { padding-left: 18px; }
        .category-list { display: grid; gap: 12px; }
        .category-item {
            border: 1px solid #f7e3eb;
            border-radius: 14px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .category-item h4 { font-size: 13px; margin-bottom: 4px; }
        .category-item p { color: #b096a0; font-size: 11px; }
        .count {
            display: inline-block;
            background: #fff0f5;
            color: #ec407a;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            margin-top: 7px;
        }
        .actions { display: flex; gap: 7px; }
        .edit-btn { background: #f6a7c1; }
        .delete-btn { background: #fff0f0; color: #d9534f; }
        .empty {
            text-align: center;
            padding: 35px 10px;
            color: #b096a0;
            font-size: 12px;
        }
        .empty .emoji { font-size: 35px; margin-bottom: 10px; }
        @media(max-width: 900px) {
            .sidebar { width: 190px; }
            .main { margin-left: 190px; width: calc(100% - 190px); padding: 25px; }
            .content { grid-template-columns: 1fr; }
        }
        @media(max-width: 600px) {
            .sidebar { display: none; }
            .main { margin: 0; width: 100%; padding: 20px; }
            .topbar { align-items: flex-start; gap: 10px; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">Dessert<span>Bloom.</span></div>
        <div class="menu-title">MENU UTAMA</div>
        <nav class="menu">
            <a href="#">Dashboard</a>
            <a href="#">Informasi Toko</a>
            <a href="{{ route('pemilik.produk.index') }}">Kelola Produk</a>
            <a href="{{ route('pemilik.kategori.index') }}" class="active">Kategori Produk</a>
            <a href="#">Pesanan Masuk</a>
            <a href="#">Profil Saya</a>
        </nav>
    </aside>

    <main class="main">
        <div class="topbar">
            <div>
                <h1>Kategori Produk 🍰</h1>
                <p>Atur dan kelompokkan produk dessert di tokomu.</p>
            </div>
            <div class="profile">Pemilik Toko</div>
        </div>

        <div class="welcome">
            <h2>Kelola Kategori Dessert 💗</h2>
            <p>Buat kategori agar pelanggan lebih mudah menemukan produk yang mereka inginkan.</p>
        </div>

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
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
            <section class="card">
                <h3>✨ Tambah Kategori</h3>
                <p class="subtitle">Masukkan kategori baru untuk tokomu.</p>

                <form action="{{ route('pemilik.kategori.store') }}" method="POST">
                    @csrf

                    <label>Nama Kategori</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        placeholder="Contoh: Dessert Box" required>

                    <label>Deskripsi Kategori</label>
                    <textarea name="description"
                        placeholder="Jelaskan kategori produk ini...">{{ old('description') }}</textarea>

                    <button type="submit" class="submit">+ Simpan Kategori</button>
                </form>
            </section>

            <section class="card">
                <h3>📋 Daftar Kategori</h3>
                <p class="subtitle">Semua kategori produk yang sudah dibuat.</p>

                <div class="category-list">
                    @forelse($categories as $category)
                        <div class="category-item">
                            <div>
                                <h4>{{ $category->name }}</h4>
                                <p>{{ $category->description ?: 'Tidak ada deskripsi' }}</p>
                                <span class="count">{{ $category->products_count }} Produk</span>
                            </div>

                            <div class="actions">
                                <button type="button" class="edit-btn"
                                    onclick="editCategory({{ $category->id }}, {{ Js::from($category->name) }}, {{ Js::from($category->description ?? '') }})">
                                    Edit
                                </button>

                                <form action="{{ route('pemilik.kategori.destroy', $category->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-btn">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="empty">
                            <div class="emoji">🍓</div>
                            <strong>Belum ada kategori</strong>
                            <p>Tambahkan kategori pertamamu melalui formulir di samping.</p>
                        </div>
                    @endforelse
                </div>
            </section>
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

            const newDescription = prompt('Ubah deskripsi kategori:', description);
            if (newDescription === null) return;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/pemilik/kategori/${id}`;

            const fields = {
                _token: '{{ csrf_token() }}',
                _method: 'PUT',
                name: newName,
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
