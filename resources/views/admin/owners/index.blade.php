<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Pemilik Toko - DessertBloom</title>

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
            display: block;
            text-decoration: none;
            color: #765b64;
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 9px;
        }

        .menu a:hover,
        .menu a.active {
            background: #fce0eb;
            color: #d63370;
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
        }

        .header p {
            color: #a17c89;
            margin-top: 8px;
        }

        .admin {
            background: white;
            padding: 13px 20px;
            border-radius: 14px;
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
            padding: 11px 15px;
            border: 1px solid #f0cbd9;
            border-radius: 10px;
            outline: none;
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

        .empty {
            text-align: center;
            padding: 35px;
            color: #a17c89;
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
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">🍰 DessertBloom</div>

    <nav class="menu">
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('admin.registrations.index') }}">📝 Pendaftaran Toko</a>
        <a href="{{ route('admin.owners.index') }}" class="active">👥 Akun Pemilik Toko</a>
        <a href="{{ route('admin.stores.index') }}">🏪 Data Toko</a>
        <a href="{{ route('admin.orders.index') }}">📦 Seluruh Pesanan</a>
        <a href="{{ route('admin.profile.index') }}">👤 Profil Admin</a>
    </nav>
    <form action="{{ route('logout') }}" method="POST" class="logout-form">
    @csrf

    <button type="submit" class="logout-button">
        🚪 Logout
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
    👤 {{ auth()->user()->name }}
</div>
    </header>

    @if (session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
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

                <input type="text"
                       name="search"
                       placeholder="Cari nama atau email..."
                       value="{{ request('search') }}">

                <button type="submit" class="btn btn-search">
                    Cari
                </button>
            </form>
        </div>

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
                    @forelse ($owners as $owner)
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
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada akun pemilik toko.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $owners->links() }}
        </div>

    </section>

</main>

</body>
</html>
