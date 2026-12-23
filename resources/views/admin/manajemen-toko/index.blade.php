<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manajemen Toko | DessertBloom</title>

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

        /* ================= SIDEBAR ================= */

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: white;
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
            flex-shrink: 0;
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
        }

        .menu a i {
            width: 20px;
            text-align: center;
            font-size: 17px;
            color: #a88c98;
        }

        .menu a:hover,
        .menu a.active {
            background: #fce6ee;
            color: #bd416f;
        }

        .menu a.active {
            font-weight: 600;
        }

        .menu a.active i {
            color: #bd416f;
        }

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
        }

        .logout-button:hover {
            background: #bd416f;
            color: white;
        }

        /* ================= MAIN CONTENT ================= */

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
            margin-bottom: 28px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .header p {
            font-size: 14px;
            color: #927b85;
            margin-top: 5px;
        }

        .admin-badge {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border: 1px solid #f0e3e8;
            padding: 9px 16px;
            border-radius: 15px;
            flex-shrink: 0;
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
        }

        .admin-name {
            font-size: 14px;
            font-weight: 600;
        }

        .admin-role {
            font-size: 11px;
            color: #927b85;
        }

        /* ================= BANNER ================= */

        .welcome {
            background: linear-gradient(120deg, #df6793, #bd416f);
            color: white;
            padding: 30px 35px;
            border-radius: 22px;
            margin-bottom: 25px;
            box-shadow: 0 8px 24px rgba(189, 65, 111, 0.16);
        }

        .welcome h2 {
            font-size: 23px;
            margin-bottom: 8px;
        }

        .welcome p {
            font-size: 13px;
            line-height: 1.7;
            color: #fff5f8;
        }

        /* ================= TAB MENU ================= */

        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        .tab {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 12px 17px;
            background: white;
            color: #69545d;
            border: 1px solid #f0e3e8;
            border-radius: 12px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }

        .tab.active,
        .tab:hover {
            background: #fce6ee;
            color: #bd416f;
            border-color: #e9b8cb;
        }

        .count {
            background: #fff0f5;
            color: #bd416f;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
        }

        /* ================= CONTENT ================= */

        .content {
            background: white;
            border: 1px solid #f0e3e8;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(73, 50, 59, 0.05);
        }

        .section-title {
            font-size: 19px;
            margin-bottom: 5px;
        }

        .section-description {
            font-size: 13px;
            color: #927b85;
            margin-bottom: 20px;
        }

        /* ================= LIVE SEARCH ================= */

        .search-form {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .search-box {
            position: relative;
            flex: 1;
        }

        .search-box > i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #bd416f;
            pointer-events: none;
        }

        .search-box input {
            width: 100%;
            padding: 13px 16px 13px 43px;
            border: 1px solid #ead9e0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            background: #fffafb;
            color: #49323b;
            transition: 0.2s;
        }

        .search-box input:focus {
            border-color: #bd416f;
            background: white;
            box-shadow: 0 0 0 3px rgba(189, 65, 111, 0.08);
        }

        .search-info {
            font-size: 11px;
            color: #927b85;
            margin-bottom: 18px;
            min-height: 18px;
        }

        .search-info i {
            color: #bd416f;
            margin-right: 4px;
        }

        #resetSearch[hidden] {
            display: none;
        }

        #searchResults {
            transition: opacity 0.15s ease;
        }

        #searchResults.loading {
            opacity: 0.5;
            pointer-events: none;
        }

        /* ================= TABLE ================= */

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            background: #fff0f5;
            color: #a93260;
            text-align: left;
            padding: 15px;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f0e3e8;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #fffafb;
        }

        /* ================= STATUS ================= */

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .approved {
            background: #dff5e7;
            color: #247443;
        }

        .rejected {
            background: #ffe3e3;
            color: #b43434;
        }

        .archived {
            background: #eee9ec;
            color: #69545d;
        }

        /* ================= ACTION BUTTONS ================= */

        .actions {
            display: flex;
            align-items: center;
            gap: 7px;
            flex-wrap: wrap;
        }

        .actions form {
            margin: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 13px;
            border: none;
            border-radius: 9px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            transition: 0.2s;
        }

        .btn-primary {
            background: #bd416f;
            color: white;
        }

        .btn-primary:hover {
            background: #a93260;
        }

        .btn-success {
            background: #dff5e7;
            color: #247443;
        }

        .btn-success:hover {
            background: #bde8cd;
        }

        .btn-secondary {
            background: #f5edf0;
            color: #765b64;
        }

        .btn-secondary:hover {
            background: #eadce2;
        }

        .btn-archive {
            background: #fff3cd;
            color: #856404;
        }

        .btn-archive:hover {
            background: #f5d77b;
            color: #684d00;
        }

        /* ================= ALERT ================= */

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: #dff5e7;
            color: #247443;
        }

        .alert-error {
            background: #ffe3e3;
            color: #b43434;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #927b85;
        }

        .pagination {
            margin-top: 20px;
        }

        /* ================= RESPONSIVE ================= */

        @media (max-width: 1000px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .brand {
                margin-bottom: 20px;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .logout-form {
                margin-top: 20px;
            }

            .content {
                padding: 16px;
            }

            .welcome {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    {{-- ================= SIDEBAR ADMIN ================= --}}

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

            <a href="{{ route('admin.manajemen-toko.index') }}"
               class="active">

                <i class="fa-solid fa-store"></i>
                <span>Manajemen Toko</span>
            </a>

            <a href="{{ route('admin.pesanan.index') }}"
   class="{{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">

    <i class="fa-solid fa-receipt"></i>
    <span>Pesanan</span>

</a>

<a href="{{ route('admin.ranking.index') }}"
   class="{{ request()->routeIs('admin.ranking.*') ? 'active' : '' }}">
    <i class="fas fa-trophy"></i>
    <span>Ranking</span>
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
                Logout
            </button>

        </form>

    </aside>

    {{-- ================= MAIN CONTENT ================= --}}

    <main class="main">

        <header class="header">

            <div>
                <h1>Manajemen Toko</h1>
                <p>Kelola pendaftaran dan data toko DessertBloom.</p>
            </div>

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

        </header>

        {{-- ================= NOTIFIKASI ================= --}}

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- ================= WELCOME ================= --}}

        <section class="welcome">

            <h2>Manajemen Toko DessertBloom</h2>

            <p>
                Kelola pendaftaran toko, informasi toko,
                dan data pemilik toko dalam satu halaman.
            </p>

        </section>

        {{-- ================= TAB MENU ================= --}}

        <div class="tabs">

            <a href="{{ route('admin.manajemen-toko.index', ['tab' => 'pending']) }}"
               class="tab {{ $tab === 'pending' ? 'active' : '' }}">

                <i class="fa-solid fa-clock"></i>
                Pendaftaran Pending

                <span class="count">{{ $pendingCount }}</span>

            </a>

            <a href="{{ route('admin.manajemen-toko.index', ['tab' => 'stores']) }}"
               class="tab {{ $tab === 'stores' ? 'active' : '' }}">

                <i class="fa-solid fa-store"></i>
                Data Toko

                <span class="count">{{ $storeCount }}</span>

            </a>

            <a href="{{ route('admin.manajemen-toko.index', ['tab' => 'rejected']) }}"
               class="tab {{ $tab === 'rejected' ? 'active' : '' }}">

                <i class="fa-solid fa-circle-xmark"></i>
                Ditolak

                <span class="count">{{ $rejectedCount }}</span>

            </a>

            <a href="{{ route('admin.manajemen-toko.index', ['tab' => 'archived']) }}"
               class="tab {{ $tab === 'archived' ? 'active' : '' }}">

                <i class="fa-solid fa-box-archive"></i>
                Arsip

                <span class="count">{{ $archivedCount }}</span>

            </a>

        </div>

        {{-- ================= CONTENT ================= --}}

        <section class="content">

            @if($tab === 'pending')

                <h2 class="section-title">
                    Pendaftaran Toko
                </h2>

                <p class="section-description">
                    Periksa pendaftaran toko yang menunggu persetujuan.
                </p>

            @elseif($tab === 'stores')

                <h2 class="section-title">
                    Data Toko
                </h2>

                <p class="section-description">
                    Kelola informasi toko yang sudah disetujui.
                </p>

            @elseif($tab === 'rejected')

                <h2 class="section-title">
                    Pendaftaran Ditolak
                </h2>

                <p class="section-description">
                    Daftar pendaftaran toko yang ditolak.
                </p>

            @else

                <h2 class="section-title">
                    Arsip Toko
                </h2>

                <p class="section-description">
                    Daftar toko yang telah diarsipkan.
                    Pulihkan toko untuk mengembalikannya ke Data Toko.
                </p>

            @endif

            {{-- ================= LIVE SEARCH ================= --}}

            <form action="{{ route('admin.manajemen-toko.index') }}"
                  method="GET"
                  class="search-form"
                  id="searchForm">

                <input type="hidden"
                       name="tab"
                       value="{{ $tab }}">

                <div class="search-box">

                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="text"
                           name="search"
                           id="liveSearch"
                           value="{{ $search }}"
                           placeholder="Cari nama toko, pemilik, telepon, atau email..."
                           autocomplete="off">

                </div>

                <button type="button"
                        id="resetSearch"
                        class="btn btn-secondary"
                        {{ $search === '' ? 'hidden' : '' }}>

                    <i class="fa-solid fa-xmark"></i>
                    Reset

                </button>

            </form>

            {{-- ================= HASIL PENCARIAN ================= --}}

            <div id="searchResults">

                @if(in_array($tab, ['pending', 'rejected']))

                    {{-- PENDAFTARAN PENDING DAN DITOLAK --}}

                    <div class="table-wrap">

                        <table>

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Toko</th>
                                    <th>Nama Pemilik</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($registrations as $registration)

                                    <tr>

                                        <td>
                                            {{ $registrations->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            {{ $registration->store_name }}
                                        </td>

                                        <td>
                                            {{ $registration->owner_name }}
                                        </td>

                                        <td>
                                            {{ $registration->user?->email ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $registration->phone }}
                                        </td>

                                        <td>

                                            @if($registration->status === 'pending')

                                                <span class="status pending">
                                                    Menunggu
                                                </span>

                                            @else

                                                <span class="status rejected">
                                                    Ditolak
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <div class="actions">

                                                <a href="{{ route('admin.manajemen-toko.show', $registration->id) }}"
                                                   class="btn btn-secondary">

                                                    <i class="fa-solid fa-eye"></i>
                                                    Detail

                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="empty">

                                            @if($search !== '')
                                                Data yang dicari tidak ditemukan.
                                            @else
                                                Tidak ada data pendaftaran.
                                            @endif

                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="pagination">
                        {{ $registrations->appends(request()->query())->links() }}
                    </div>

                @else

                    {{-- DATA TOKO DAN ARSIP --}}

                    <div class="table-wrap">

                        <table>

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Toko</th>
                                    <th>Nama Pemilik</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($stores as $store)

                                    <tr>

                                        <td>
                                            {{ $stores->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            {{ $store->store_name }}
                                        </td>

                                        <td>
                                            {{ $store->owner_name }}
                                        </td>

                                        <td>
                                            {{ $store->user?->email ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $store->phone }}
                                        </td>

                                        <td>

                                            @if($tab === 'archived')

                                                <span class="status archived">
                                                    Diarsipkan
                                                </span>

                                            @else

                                                <span class="status approved">
                                                    Disetujui
                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            <div class="actions">

                                                @if($tab === 'stores')

                                                    {{-- TOMBOL DETAIL --}}

                                                    <a href="{{ route('admin.manajemen-toko.show', $store->id) }}"
                                                       class="btn btn-secondary">

                                                        <i class="fa-solid fa-eye"></i>
                                                        Detail

                                                    </a>

                                                    {{-- TOMBOL EDIT --}}

                                                    <a href="{{ route('admin.manajemen-toko.edit', $store->id) }}"
                                                       class="btn btn-primary">

                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                        Edit

                                                    </a>

                                                    {{-- TOMBOL ARSIPKAN --}}

                                                    <form action="{{ route('admin.manajemen-toko.archive', $store->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin mengarsipkan toko ini? Data toko tidak akan dihapus permanen.')">

                                                        @csrf

                                                        <button type="submit"
                                                                class="btn btn-archive">

                                                            <i class="fa-solid fa-box-archive"></i>
                                                            Arsipkan

                                                        </button>

                                                    </form>

                                                @else

                                                    {{-- TOMBOL PULIHKAN --}}

                                                    <form action="{{ route('admin.manajemen-toko.restore', $store->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin mengembalikan toko ini dari arsip?')">

                                                        @csrf

                                                        <button type="submit"
                                                                class="btn btn-success">

                                                            <i class="fa-solid fa-rotate-left"></i>
                                                            Pulihkan

                                                        </button>

                                                    </form>

                                                @endif

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7" class="empty">

                                            @if($search !== '')
                                                Data yang dicari tidak ditemukan.
                                            @elseif($tab === 'archived')
                                                Tidak ada toko dalam arsip.
                                            @else
                                                Tidak ada data toko.
                                            @endif

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="pagination">
                        {{ $stores->appends(request()->query())->links() }}
                    </div>

                @endif

            </div>

        </section>

    </main>

    {{-- ================= JAVASCRIPT LIVE SEARCH ================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById('searchForm');
            const input = document.getElementById('liveSearch');
            const reset = document.getElementById('resetSearch');
            const results = document.getElementById('searchResults');
            const info = document.createElement('div');

            let timer;
            let controller = null;
            let requestVersion = 0;

            function updateResetButton() {
                reset.hidden = input.value.trim() === '';
            }

            function showSearchInfo() {
                if (input.value.trim() === '') {
                    info.innerHTML =
                        '<i class="fa-solid fa-bolt"></i> Pencarian otomatis saat mengetik';
                } else {
                    info.innerHTML =
                        '<i class="fa-solid fa-circle-check"></i> Hasil pencarian diperbarui';
                }
            }

            async function searchData() {

                if (controller) {
                    controller.abort();
                }

                controller = new AbortController();

                const currentVersion = ++requestVersion;

                const url = new URL(form.action);

                const formData = new FormData(form);

                url.search = new URLSearchParams(formData).toString();

                results.classList.add('loading');

                info.innerHTML =
                    '<i class="fa-solid fa-spinner fa-spin"></i> Mencari data...';

                try {

                    const response = await fetch(url.toString(), {
                        method: 'GET',
                        signal: controller.signal,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Pencarian gagal.');
                    }

                    const html = await response.text();

                    if (currentVersion !== requestVersion) {
                        return;
                    }

                    const parser = new DOMParser();

                    const doc = parser.parseFromString(
                        html,
                        'text/html'
                    );

                    const newResults = doc.getElementById('searchResults');

                    if (!newResults) {
                        throw new Error('Hasil pencarian tidak tersedia.');
                    }

                    results.innerHTML = newResults.innerHTML;

                    window.history.replaceState(
                        {},
                        '',
                        url.toString()
                    );

                    showSearchInfo();

                } catch (error) {

                    if (
                        error.name !== 'AbortError' &&
                        currentVersion === requestVersion
                    ) {
                        info.textContent =
                            'Pencarian gagal. Silakan coba kembali.';
                    }

                } finally {

                    if (currentVersion === requestVersion) {
                        results.classList.remove('loading');
                    }

                }

            }

            // Otomatis mencari saat admin mengetik.
            input.addEventListener('input', function () {

                clearTimeout(timer);

                requestVersion++;

                if (controller) {
                    controller.abort();
                }

                updateResetButton();

                timer = setTimeout(function () {
                    searchData();
                }, 300);

            });

            // Mencegah refresh ketika menekan Enter.
            form.addEventListener('submit', function (event) {

                event.preventDefault();

                clearTimeout(timer);

                searchData();

            });

            // Mengembalikan seluruh data.
            reset.addEventListener('click', function () {

                clearTimeout(timer);

                input.value = '';

                updateResetButton();

                searchData();

                input.focus();

            });

            updateResetButton();

        });
    </script>

</body>
</html>