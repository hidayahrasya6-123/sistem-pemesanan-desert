
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Pemilik Toko - DessertBloom</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff5f8;
            color: #593b45;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: white;
            padding: 30px 20px;
            box-shadow: 4px 0 20px rgba(180,90,120,.08);
        }

        .logo {
            color: #ec407a;
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: #765b64;
            padding: 14px 16px;
            margin-bottom: 9px;
            border-radius: 12px;
            transition: 0.3s;
            font-size: 14px;
            font-weight: 600;
        }

        .menu a i {
            width: 20px;
            text-align: center;
            font-size: 17px;
            color: #d889a6;
        }

        .menu a:hover,
        .menu a.active {
            background: #fce0eb;
            color: #d63370;
        }

        .menu a:hover i,
        .menu a.active i {
            color: #ec407a;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .header p {
            color: #a17c89;
            margin-top: 8px;
        }

        .admin-badge {
            background: white;
            padding: 12px 20px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
            font-weight: bold;
            color: #593b45;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180,90,120,.07);
        }

        .top-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-form input {
            width: 260px;
            padding: 11px 15px;
            border: 1px solid #f0cbd9;
            border-radius: 10px;
            outline: none;
        }

        .search-form input:focus {
            border-color: #ec407a;
            box-shadow: 0 0 0 3px rgba(236,64,122,.10);
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 11px 17px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-search {
            background: #ec407a;
            color: white;
        }

        .btn-search:hover {
            background: #d63370;
        }

        .btn-reset {
            background: #fff0f5;
            color: #d63370;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #fff0f5;
            color: #d63370;
            padding: 15px;
            text-align: left;
            font-size: 13px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f8e5ec;
            font-size: 13px;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .active-status {
            background: #e1f5e8;
            color: #26834a;
        }

        .inactive-status {
            background: #ffe3e3;
            color: #c43b3b;
        }

        .btn-detail {
            background: #fce0eb;
            color: #d63370;
        }

        .btn-detail:hover {
            background: #f8c9dc;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #a17c89;
        }

        /* Tampilan data tidak ditemukan */
        .no-results {
            padding: 55px 20px;
            text-align: center;
            background: #fff9fb;
            border: 1px dashed #f0bfd1;
            border-radius: 16px;
            margin-top: 10px;
        }

        .no-results-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            background: #fce0eb;
            color: #ec407a;
            border-radius: 50%;
            font-size: 30px;
        }

        .no-results h3 {
            color: #593b45;
            font-size: 20px;
            margin-bottom: 10px;
        }

        .no-results p {
            color: #a17c89;
            font-size: 14px;
            line-height: 1.7;
            max-width: 420px;
            margin: 0 auto 20px;
        }

        .no-results strong {
            color: #d63370;
        }

        .btn-reset-empty {
            display: inline-block;
            background: #ec407a;
            color: white;
            padding: 11px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .btn-reset-empty:hover {
            background: #d63370;
        }

        .pagination {
            margin-top: 20px;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #e1f5e8;
            color: #26834a;
        }

        .logout-form {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #f3dce5;
        }

        .logout-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: #fff0f5;
            color: #d63370;
            font-size: 15px;
            font-weight: bold;
            text-align: left;
            cursor: pointer;
            transition: 0.3s;
        }

        .logout-button:hover {
            background: #ec407a;
            color: white;
        }

        @media(max-width: 700px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .search-form {
                width: 100%;
                flex-wrap: wrap;
            }

            .search-form input {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🍰 DessertBloom</div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-house"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.registrations.index') }}">
            <i class="fa-solid fa-file-circle-check"></i>
            <span>Pendaftaran Toko</span>
        </a>

        <a href="{{ route('admin.owners.index') }}" class="active">
            <i class="fa-solid fa-users"></i>
            <span>Akun Pemilik Toko</span>
        </a>

        <a href="{{ route('admin.stores.index') }}">
            <i class="fa-solid fa-store"></i>
            <span>Data Toko</span>
        </a>

        <a href="{{ route('admin.profile.index') }}">
            <i class="fa-solid fa-user-circle"></i>
            <span>Profil Admin</span>
        </a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="logout-button">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </button>
    </form>
</aside>

<main class="main">

    <header class="header">
        <div>
            <h1>Kelola Akun Pemilik Toko</h1>
            <p>Kelola seluruh akun pemilik toko yang terdaftar di DessertBloom.</p>
        </div>

        <div class="admin-badge">
            <i class="fa-solid fa-user"></i>
            {{ auth()->user()->name }}
        </div>
    </header>

    @if (session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <section class="content">

        <div class="top-content">
            <div>
                <h3>Daftar Akun Pemilik Toko</h3>
                <p style="color:#a17c89; margin-top:7px;">
                    Total akun: {{ $owners->total() }}
                </p>
            </div>

            <form action="{{ route('admin.owners.index') }}"
                  method="GET"
                  class="search-form">

                <input
                    type="text"
                    name="search"
                    placeholder="Cari nama atau email..."
                    value="{{ $search ?? request('search') }}"
                >

                <button type="submit" class="btn btn-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Cari
                </button>

                @if(!empty($search))
                    <a href="{{ route('admin.owners.index') }}" class="btn btn-reset">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        @if($owners->count() > 0)

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pemilik</th>
                            <th>Email</th>
                            <th>Status Akun</th>
                            <th>Tanggal Bergabung</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($owners as $owner)
                            <tr>
                                <td>{{ $owners->firstItem() + $loop->index }}</td>
                                <td>{{ $owner->name }}</td>
                                <td>{{ $owner->email }}</td>

                                <td>
                                    @if ($owner->is_active)
                                        <span class="status active-status">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="status inactive-status">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $owner->created_at->format('d-m-Y') }}</td>

                                <td>
                                    <a href="{{ route('admin.owners.show', $owner->id) }}"
                                       class="btn btn-detail">
                                        <i class="fa-solid fa-eye"></i>
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $owners->links() }}
            </div>

        @else

            @if(!empty($search))
                <div class="no-results">
                    <div class="no-results-icon">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>

                    <h3>Data Tidak Ditemukan</h3>

                    <p>
                        Maaf, akun pemilik toko dengan kata kunci
                        <strong>"{{ $search }}"</strong>
                        tidak ditemukan. Silakan periksa kembali nama atau email yang kamu masukkan.
                    </p>

                    <a href="{{ route('admin.owners.index') }}" class="btn-reset-empty">
                        <i class="fa-solid fa-rotate-left"></i>
                        Tampilkan Semua Akun
                    </a>
                </div>
            @else
                <div class="no-results">
                    <div class="no-results-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <h3>Belum Ada Akun Pemilik Toko</h3>

                    <p>
                        Saat ini belum ada akun pemilik toko yang terdaftar di DessertBloom.
                    </p>
                </div>
            @endif

        @endif

    </section>

</main>

</body>
</html>
