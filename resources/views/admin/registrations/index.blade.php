<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Toko - DessertBloom</title>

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
            transition: .3s;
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

        .welcome {
            background: linear-gradient(120deg,#f48fb1,#ec407a);
            color: white;
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 10px;
        }

        .table-container {
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180,90,120,.07);
            overflow-x: auto;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .table-header p {
            color: #a17c89;
            font-size: 13px;
            margin-top: 7px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #fff0f5;
            color: #a44d6c;
            text-align: left;
            padding: 15px;
            font-size: 13px;
        }

        td {
            padding: 16px 15px;
            border-bottom: 1px solid #f8e5ec;
            font-size: 13px;
        }

        tr:hover td {
            background: #fffafd;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .pending {
            background: #fff3cd;
            color: #a87900;
        }

        .approved {
            background: #e1f5e8;
            color: #26834a;
        }

        .rejected {
            background: #ffe3e3;
            color: #c43b3b;
        }

        .btn-detail {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 9px;
            text-decoration: none;
            color: white;
            background: #ec407a;
            font-size: 12px;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #a17c89;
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
        .alert {
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: bold;
}

.alert-success {
    background: #e1f5e8;
    color: #26834a;
    border: 1px solid #b8e5c7;
}

.alert-error {
    background: #ffe3e3;
    color: #c43b3b;
    border: 1px solid #f5baba;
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
        <a href="{{ route('admin.registrations.index') }}" class="active">📝 Pendaftaran Toko</a>
        <a href="{{ route('admin.owners.index') }}">👥 Akun Pemilik Toko</a>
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
{{-- Notifikasi Berhasil --}}
@if (session('success'))
    <div class="alert alert-success">
        ✓ {{ session('success') }}
    </div>
@endif

{{-- Notifikasi Gagal --}}
@if (session('error'))
    <div class="alert alert-error">
        ⚠ {{ session('error') }}
    </div>
@endif
    <header class="header">
        <div>
            <h1>Pendaftaran Toko</h1>
            <p>Kelola permohonan pendaftaran toko dessert.</p>
        </div>

        <div class="admin-badge">
    👤 {{ auth()->user()->name }}
</div>
    </header>

    <section class="welcome">
        <h2>Kelola Pendaftaran Toko 🏪</h2>
        <p>Periksa informasi toko sebelum memberikan persetujuan.</p>
    </section>

    <section class="table-container">

        <div class="table-header">
            <div>
                <h2>Daftar Permohonan</h2>
                <p>Seluruh data pendaftaran pemilik toko.</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Toko</th>
                    <th>Nama Pemilik</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($registrations as $registration)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $registration->store_name }}</td>
                        <td>{{ $registration->owner_name }}</td>
                        <td>{{ $registration->user->email ?? '-' }}</td>
                        <td>{{ $registration->phone }}</td>
                        <td>
                            <span class="status {{ $registration->status }}">
                                {{ ucfirst($registration->status) }}
                            </span>
                        </td>
                        <td>
                            <a
                                href="{{ route('admin.registrations.show', $registration->id) }}"
                                class="btn-detail"
                            >
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada pendaftaran toko.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </section>

</main>

</body>
</html>
