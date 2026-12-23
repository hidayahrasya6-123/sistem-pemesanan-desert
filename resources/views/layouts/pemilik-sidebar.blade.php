
<style>
    * {
        box-sizing: border-box;
    }

    .owner-sidebar {
        width: 255px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        background: #FFFFFF;
        padding: 28px 20px;
        box-shadow: 4px 0 20px #E9B8CA30;
        display: flex;
        flex-direction: column;
        z-index: 1000;
        font-family: 'Poppins', sans-serif;
    }

    .owner-brand {
        font-size: 23px;
        font-weight: 800;
        color: #EC407A;
        margin: 0 0 35px 10px;
        text-decoration: none;
    }

    .owner-brand span {
        color: #A66B7E;
    }

    .owner-menu-title {
        font-size: 10px;
        font-weight: 700;
        color: #B99BA6;
        letter-spacing: 1.5px;
        margin: 15px 10px;
    }

    .owner-menu {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .owner-menu a {
        display: block;
        text-decoration: none;
        color: #987783;
        padding: 13px 14px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
        transition: .2s;
    }

    .owner-menu a:hover,
    .owner-menu a.active {
        background: #FFF0F5;
        color: #EC407A;
        font-weight: 700;
    }

    .owner-logout {
        margin-top: auto;
    }

    .owner-logout button {
        width: 100%;
        padding: 13px;
        border: none;
        background: #FFF0F0;
        color: #D9534F;
        border-radius: 12px;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .owner-logout button:hover {
        background: #FFE1E1;
    }

    @media(max-width: 700px) {
        .owner-sidebar {
            width: 75px;
            padding: 20px 10px;
        }

        .owner-brand {
            font-size: 0;
            margin: 10px auto 30px;
        }

        .owner-brand:first-letter {
            font-size: 23px;
        }

        .owner-menu-title {
            display: none;
        }

        .owner-menu a {
            font-size: 0;
            text-align: center;
            padding: 14px 5px;
        }

        .owner-menu a::first-letter {
            font-size: 17px;
        }

        .owner-logout button {
            font-size: 0;
        }

        .owner-logout button::first-letter {
            font-size: 17px;
        }
    }
</style>

<aside class="owner-sidebar">

    <a href="{{ route('pemilik.dashboard') }}" class="owner-brand">
        🍰 Dessert<span>Bloom.</span>
    </a>

    <div class="owner-menu-title">MENU UTAMA</div>

    <nav class="owner-menu">

        <a href="{{ route('pemilik.dashboard') }}"
           class="{{ request()->routeIs('pemilik.dashboard') ? 'active' : '' }}">
            🏠 Dashboard
        </a>

        <a href="{{ route('pemilik.toko.index') }}"
           class="{{ request()->routeIs('pemilik.toko.*') ? 'active' : '' }}">
            🏪 Informasi Toko
        </a>

        <a href="{{ route('pemilik.produk.index') }}"
           class="{{ request()->routeIs('pemilik.produk.*') ? 'active' : '' }}">
            🧁 Kelola Produk
        </a>

        <a href="{{ route('pemilik.kategori.index') }}"
           class="{{ request()->routeIs('pemilik.kategori.*') ? 'active' : '' }}">
            📂 Kategori Produk
        </a>

        <a href="{{ route('pemilik.pesanan.index') }}"
           class="{{ request()->routeIs('pemilik.pesanan.*') ? 'active' : '' }}">
            📦 Pesanan Masuk
        </a>

        <a href="{{ route('pemilik.laporan.index') }}"
           class="{{ request()->routeIs('pemilik.laporan.*') ? 'active' : '' }}">
            📊 Laporan Penjualan
        </a>

        <a href="{{ route('pemilik.profil.index') }}"
           class="{{ request()->routeIs('pemilik.profil.*') ? 'active' : '' }}">
            👤 Profil Saya
        </a>

    </nav>

    <div class="owner-logout">
        <form action="{{ route('pemilik.logout') }}" method="POST">
            @csrf
            <button type="submit">↪ Keluar</button>
        </form>
    </div>

</aside>