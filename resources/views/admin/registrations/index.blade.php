<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pendaftaran Toko | DessertBloom</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #faf7f8;
            color: #49323b;
        }

        /* SIDEBAR */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: #ffffff;
            border-right: 1px solid #f0e3e8;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px;
            margin-bottom: 42px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: linear-gradient(135deg, #df6793, #bd416f);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .brand-name {
            font-size: 21px;
            font-weight: 700;
            color: #bd416f;
            letter-spacing: -0.8px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #9c8790;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 600;
            color: #a18b94;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin: 0 14px 15px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 16px;
            border-radius: 12px;
            text-decoration: none;
            color: #69545d;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s;
        }

        .menu a i {
            width: 20px;
            text-align: center;
            font-size: 17px;
            color: #a88c98;
        }

        .menu a:hover {
            background: #fff0f5;
            color: #bd416f;
        }

        .menu a.active {
            background: #fce6ee;
            color: #bd416f;
            font-weight: 600;
        }

        .menu a.active i {
            color: #bd416f;
        }

        /* LOGOUT */

        .logout-form {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #f0e3e8;
        }

        .logout-button {
            width: 100%;
            border: none;
            background: #fff0f5;
            color: #bd416f;
            padding: 14px 16px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .logout-button:hover {
            background: #bd416f;
            color: white;
        }

        /* MAIN CONTENT */

        .main {
            margin-left: 255px;
            padding: 35px;
            min-height: 100vh;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #49323b;
        }

        .header p {
            font-size: 14px;
            color: #927b85;
            margin-top: 5px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* ADMIN PROFILE */

        .admin-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border: 1px solid #f0e3e8;
            padding: 9px 16px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(73, 50, 59, 0.04);
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #fce6ee;
            color: #bd416f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .admin-name {
            font-size: 14px;
            font-weight: 600;
        }

        .admin-role {
            font-size: 11px;
            color: #927b85;
        }

        /* WELCOME SECTION */

        .welcome {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #df6793, #bd416f);
            color: white;
            padding: 35px;
            border-radius: 22px;
            margin-bottom: 28px;
            box-shadow: 0 8px 24px rgba(189, 65, 111, 0.16);
        }

        .welcome::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            right: -50px;
            top: -80px;
        }

        .welcome h2 {
            position: relative;
            z-index: 1;
            font-size: 25px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .welcome p {
            position: relative;
            z-index: 1;
            font-size: 14px;
            line-height: 1.7;
            color: #fff5f8;
        }

        /* ALERT */

        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            border-radius: 14px;
            margin-bottom: 20px;
            font-size: 14px;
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

        /* TABLE CONTENT */

        .content-box {
            background: white;
            padding: 25px;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }

        .table-header h2 {
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .table-header p {
            color: #927b85;
            font-size: 13px;
        }

        /* SEARCH */

        .search-box {
            position: relative;
            width: 320px;
            max-width: 100%;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #bd416f;
            font-size: 14px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 40px 12px 42px;
            border: 1px solid #f0dce4;
            border-radius: 11px;
            outline: none;
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            color: #49323b;
            background: #fff;
            transition: 0.2s;
        }

        .search-box input:focus {
            border-color: #df6793;
            box-shadow: 0 0 0 3px rgba(223, 103, 147, 0.12);
        }

        .search-box input::placeholder {
            color: #ad9ba2;
        }

        .clear-search {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #a88c98;
            cursor: pointer;
            display: none;
            font-size: 13px;
        }

        .clear-search:hover {
            color: #bd416f;
        }

        .search-info {
            font-size: 12px;
            color: #927b85;
            margin-top: 10px;
            display: none;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #f0e3e8;
            border-radius: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            background: #fff0f5;
            color: #bd416f;
            text-align: left;
            padding: 16px 15px;
            font-size: 13px;
            font-weight: 600;
        }

        td {
            padding: 17px 15px;
            border-bottom: 1px solid #f0e3e8;
            font-size: 13px;
            color: #69545d;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover td {
            background: #fff8fa;
        }

        .store-name {
            font-weight: 600;
            color: #49323b;
        }

        /* STATUS */

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .pending {
            background: #fff3e4;
            color: #c98225;
        }

        .approved {
            background: #e1f5e8;
            color: #26834a;
        }

        .rejected {
            background: #ffe3e3;
            color: #c43b3b;
        }

        /* DETAIL BUTTON */

        .btn-detail {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 15px;
            border: 1px solid #f5d5e1;
            border-radius: 10px;
            text-decoration: none;
            color: #c45b82;
            background: #fff4f7;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-detail:hover {
            background: #bd416f;
            border-color: #bd416f;
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(189, 65, 111, 0.18);
            transform: translateY(-2px);
        }

        .btn-detail:active {
            background: #a93260;
            border-color: #a93260;
            transform: translateY(0);
        }

        /* EMPTY STATE */

        .empty {
            text-align: center;
            padding: 35px 20px;
            color: #927b85;
        }

        .empty i {
            display: block;
            font-size: 30px;
            color: #bd416f;
            margin-bottom: 12px;
        }

        .no-results {
            display: none;
            text-align: center;
            padding: 35px 20px;
            color: #927b85;
        }

        .no-results i {
            display: block;
            font-size: 30px;
            color: #bd416f;
            margin-bottom: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px;
            }

            .brand-name {
                font-size: 18px;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 20px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .logout-form {
                margin-top: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .welcome {
                padding: 25px;
            }

            .content-box {
                padding: 18px;
            }

            .table-header {
                align-items: stretch;
                flex-direction: column;
            }

            .search-box {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR ADMIN --}}

    <aside class="sidebar">

        <div class="brand">

            <div class="brand-icon">
                <i class="fa-solid fa-cake-candles"></i>
            </div>

            <div>
                <div class="brand-name">DessertBloom</div>
                <div class="brand-subtitle">Admin Panel</div>
            </div>

        </div>

        <div class="menu-label">Menu Utama</div>

        <nav class="menu">

            <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.registrations.index') }}"
               class="active">
                <i class="fa-solid fa-file-circle-check"></i>
                <span>Pendaftaran Toko</span>
            </a>

            <a href="{{ route('admin.owners.index') }}">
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

        <form action="{{ route('logout') }}"
              method="POST"
              class="logout-form">

            @csrf

            <button type="submit" class="logout-button">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </button>

        </form>

    </aside>

    {{-- MAIN CONTENT --}}

    <main class="main">

        {{-- HEADER --}}

        <header class="header">

            <div>
                <h1>Pendaftaran Toko</h1>

                <p>
                    Kelola permohonan pendaftaran toko dessert.
                </p>
            </div>

            {{-- ADMIN PROFILE --}}

            <div class="header-right">

                <div class="admin-badge">

                    <div class="admin-avatar">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>

                    <div>

                        <div class="admin-name">
                            {{ auth()->user()->name }}
                        </div>

                        <div class="admin-role">
                            Administrator
                        </div>

                    </div>

                </div>

            </div>

        </header>

        {{-- NOTIFIKASI BERHASIL --}}

        @if(session('success'))

            <div class="alert alert-success">

                <i class="fa-solid fa-circle-check"></i>

                {{ session('success') }}

            </div>

        @endif

        {{-- NOTIFIKASI GAGAL --}}

        @if(session('error'))

            <div class="alert alert-error">

                <i class="fa-solid fa-circle-exclamation"></i>

                {{ session('error') }}

            </div>

        @endif

        {{-- WELCOME SECTION --}}

        <section class="welcome">

            <h2>Kelola Pendaftaran Toko</h2>

            <p>
                Periksa informasi toko sebelum memberikan
                persetujuan kepada pemilik toko.
            </p>

        </section>

        {{-- DAFTAR PENDAFTARAN --}}

        <section class="content-box">

            <div class="table-header">

                <div>

                    <h2>Daftar Permohonan</h2>

                    <p>
                        Seluruh data pendaftaran pemilik toko.
                    </p>

                </div>

                {{-- FITUR PENCARIAN --}}

                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input
                        type="text"
                        id="searchRegistration"
                        placeholder="Cari nama toko, pemilik, email..."
                        autocomplete="off"
                    >

                    <button
                        type="button"
                        class="clear-search"
                        id="clearSearch"
                        title="Hapus pencarian"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                </div>

            </div>

            <div class="search-info" id="searchInfo"></div>

            <div class="table-wrapper">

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

                    <tbody id="registrationTable">

                        @forelse($registrations as $registration)

                            <tr class="registration-row">

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td class="store-name">
                                    {{ $registration->store_name }}
                                </td>

                                <td>
                                    {{ $registration->owner_name }}
                                </td>

                                <td>
                                    {{ $registration->user->email ?? '-' }}
                                </td>

                                <td>
                                    {{ $registration->phone }}
                                </td>

                                <td>

                                    <span class="status {{ $registration->status }}">

                                        @if($registration->status == 'pending')
                                            <i class="fa-solid fa-clock"></i>
                                        @elseif($registration->status == 'approved')
                                            <i class="fa-solid fa-circle-check"></i>
                                        @elseif($registration->status == 'rejected')
                                            <i class="fa-solid fa-circle-xmark"></i>
                                        @endif

                                        {{ ucfirst($registration->status) }}

                                    </span>

                                </td>

                                <td>

                                    <a href="{{ route('admin.registrations.show', $registration->id) }}"
                                       class="btn-detail">

                                        <i class="fa-solid fa-eye"></i>
                                        Detail

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr class="empty-row">

                                <td colspan="7" class="empty">

                                    <i class="fa-solid fa-folder-open"></i>

                                    Belum ada pendaftaran toko.

                                </td>

                            </tr>

                        @endforelse

                        {{-- HASIL PENCARIAN KOSONG --}}

                        <tr id="noSearchResults" style="display: none;">

                            <td colspan="7" class="no-results">

                                <i class="fa-solid fa-magnifying-glass"></i>

                                Data pendaftaran yang dicari tidak ditemukan.

                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    {{-- JAVASCRIPT PENCARIAN --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('searchRegistration');
            const clearButton = document.getElementById('clearSearch');
            const searchInfo = document.getElementById('searchInfo');
            const noResults = document.getElementById('noSearchResults');

            const registrationRows = document.querySelectorAll('.registration-row');

            const totalRows = registrationRows.length;

            function searchRegistration() {

                const keyword = searchInput.value
                    .toLowerCase()
                    .trim();

                let visibleCount = 0;

                registrationRows.forEach(function (row) {

                    const rowText = row.textContent.toLowerCase();

                    const isMatch = rowText.includes(keyword);

                    row.style.display = isMatch ? '' : 'none';

                    if (isMatch) {
                        visibleCount++;
                    }

                });

                if (keyword !== '') {

                    searchInfo.style.display = 'block';

                    searchInfo.textContent =
                        'Menampilkan ' + visibleCount +
                        ' dari ' + totalRows + ' data pendaftaran.';

                    clearButton.style.display = 'block';

                } else {

                    searchInfo.style.display = 'none';

                    clearButton.style.display = 'none';

                }

                if (visibleCount === 0 && totalRows > 0) {

                    noResults.style.display = 'table-row';

                    noResults.querySelector('td').style.display = 'table-cell';

                } else {

                    noResults.style.display = 'none';

                }

            }

            searchInput.addEventListener('input', searchRegistration);

            clearButton.addEventListener('click', function () {

                searchInput.value = '';

                searchRegistration();

                searchInput.focus();

            });

        });

    </script>

</body>
</html>