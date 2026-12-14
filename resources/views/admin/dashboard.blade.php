<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - DessertBloom</title>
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
            background: #fff;
            position: fixed;
            left: 0;
            top: 0;
            padding: 30px 20px;
            box-shadow: 4px 0 20px rgba(180, 90, 120, 0.08);
        }

        .logo {
            color: #ec407a;
            font-size: 23px;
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
        }

        .header h1 {
            font-size: 28px;
        }

        .header p {
            color: #a17c89;
            margin-top: 7px;
        }

        .admin-badge {
            background: white;
            padding: 12px 20px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
        }


.header-right {
    display: flex;
    align-items: center;
    gap: 15px;
}

.notification-wrapper {
    position: relative;
}

.notification-button {
    position: relative;
    width: 48px;
    height: 48px;
    border: none;
    border-radius: 14px;
    background: white;
    color: #ec407a;
    font-size: 20px;
    cursor: pointer;
    box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
}

.notification-button:hover {
    background: #fff0f5;
}

.notification-count {
    position: absolute;
    top: -6px;
    right: -6px;
    min-width: 21px;
    height: 21px;
    padding: 0 5px;
    border-radius: 20px;
    background: #ec407a;
    color: white;
    font-size: 11px;
    font-weight: bold;
    display: flex;
    align-items: center;
    justify-content: center;
}

.notification-dropdown {
    display: none;
    position: absolute;
    top: 58px;
    right: 0;
    width: 340px;
    max-height: 400px;
    overflow-y: auto;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(180, 90, 120, 0.15);
    z-index: 1000;
}

.notification-dropdown.show {
    display: block;
}

.notification-heading {
    padding: 18px;
    border-bottom: 1px solid #f3dce5;
    font-weight: bold;
    color: #593b45;
}

.notification-item {
    display: block;
    padding: 15px 18px;
    text-decoration: none;
    color: #593b45;
    border-bottom: 1px solid #fff0f5;
    transition: 0.2s;
}

.notification-item:hover {
    background: #fff5f8;
}

.notification-item strong {
    display: block;
    margin-bottom: 5px;
}

.notification-item small {
    color: #a17c89;
}

.notification-empty {
    padding: 25px 18px;
    text-align: center;
    color: #a17c89;
}

        .welcome {
            background: linear-gradient(120deg, #f48fb1, #ec407a);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
        }

        .card .icon {
            font-size: 28px;
            margin-bottom: 15px;
        }

        .card h3 {
            font-size: 14px;
            color: #a17c89;
            margin-bottom: 12px;
        }

        .card .number {
            font-size: 30px;
            font-weight: bold;
            color: #ec407a;
        }

        .content-box {
            margin-top: 30px;
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 20px rgba(180, 90, 120, 0.07);
        }

        .content-box h2 {
            margin-bottom: 12px;
        }

        .content-box p {
            color: #a17c89;
            line-height: 1.7;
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

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">🍰 DessertBloom</div>

        
<nav class="menu">
    <a href="{{ route('admin.dashboard') }}" class="active">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('admin.registrations.index') }}">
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
        <h1>Dashboard Admin</h1>
        <p>Selamat datang di halaman pengelolaan DessertBloom.</p>
    </div>

    <div class="header-right">

        <div class="notification-wrapper">
            <button type="button"
                    class="notification-button"
                    onclick="toggleNotifications()"
                    aria-label="Notifikasi pendaftaran toko">

                <i class="fa-solid fa-bell"></i>

                @if($pendingRegistrations > 0)
                    <span class="notification-count">
                        {{ $pendingRegistrations }}
                    </span>
                @endif
            </button>

            <div class="notification-dropdown" id="notificationDropdown">

                <div class="notification-heading">
                    <i class="fa-solid fa-bell"></i>
                    Notifikasi Pendaftaran
                </div>

                @forelse($notifications as $notification)
                    <a href="{{ route('admin.registrations.show', $notification->id) }}"
                       class="notification-item">

                        <strong>
                            {{ $notification->store_name }}
                        </strong>

                        <small>
                            Menunggu persetujuan Admin
                        </small>
                    </a>
                @empty
                    <div class="notification-empty">
                        <i class="fa-solid fa-circle-check"></i>
                        <p>Tidak ada pendaftaran yang menunggu.</p>
                    </div>
                @endforelse

            </div>
        </div>

        <div class="admin-badge">
            👤 {{ auth()->user()->name }}
        </div>

    </div>
</header>

        <section class="welcome">
            <h2>Halo, Admin! 👋</h2>
            <p>Kelola seluruh aktivitas toko dessert dengan mudah melalui satu dashboard.</p>
        </section>

        <section class="cards">

            <div class="card">
                <div class="icon">🏪</div>
                <h3>Total Toko</h3>
                <div class="number">{{ $totalStores }}</div>
            </div>

            <div class="card">
                <div class="icon">📝</div>
                <h3>Pendaftaran Menunggu</h3>
                <div class="number">{{ $pendingRegistrations }}</div>
            </div>

            <div class="card">
                <div class="icon">👥</div>
                <h3>Total Pemilik Toko</h3>
                <div class="number">{{ $totalOwners }}</div>
            </div>

        </section>

        <section class="content-box">
            <h2>Informasi Dashboard</h2>
            <p>
                Melalui dashboard ini, Admin Utama dapat memantau pendaftaran
                toko dessert, mengelola akun pemilik toko, serta mengelola
                data toko yang terdaftar di platform DessertBloom.
            </p>
        </section>

    </main>

<script>
    function toggleNotifications() {
        const dropdown = document.getElementById('notificationDropdown');

        dropdown.classList.toggle('show');
    }

    document.addEventListener('click', function(event) {
        const wrapper = document.querySelector('.notification-wrapper');
        const dropdown = document.getElementById('notificationDropdown');

        if (!wrapper.contains(event.target)) {
            dropdown.classList.remove('show');
        }
    });
</script>

</body>
</html>
