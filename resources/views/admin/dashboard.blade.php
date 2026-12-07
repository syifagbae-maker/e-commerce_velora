<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELORA Admin Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at top left, #f8dce8, transparent 38%),
                linear-gradient(135deg, #fff0f5, #f9e5ed, #fceff4);
            color: #171217;
            font-size: 13px;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 245px;
            height: 100vh;
            background: linear-gradient(180deg, #8e1748, #681b3b);
            color: white;
            padding: 25px 17px;
            overflow-y: auto;
            z-index: 100;
            scrollbar-width: thin;
            scrollbar-color: #d58aa9 transparent;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 3px;
            text-align: center;
            padding: 8px 0 5px;
        }

        .brand small {
            display: block;
            font-size: 9px;
            letter-spacing: 4px;
            font-weight: 500;
            margin-top: 5px;
        }

        .admin-profile {
            text-align: center;
            padding: 20px 10px;
            margin: 18px 0;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 13px;
        }

        .admin-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #e91e63;
            display: grid;
            place-items: center;
            font-size: 21px;
            margin: auto auto 10px;
        }

        .admin-profile strong {
            font-size: 12px;
            font-weight: 700;
        }

        .admin-profile p {
            font-size: 10px;
            opacity: .8;
            margin-top: 4px;
            text-transform: capitalize;
        }

        .menu-title {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #f2cbd9;
            font-weight: 700;
            padding: 16px 12px 9px;
        }

        .menu a,
        .menu button {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            margin: 4px 0;
            border-radius: 9px;
            color: #f9eaf0;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: white;
            color: #8e1748;
            font-weight: 800;
        }

        .menu a i,
        .menu button i {
            font-size: 16px;
            width: 19px;
            flex-shrink: 0;
        }

        .logout-link {
            border: none;
            background: transparent;
            width: 100%;
            font-family: inherit;
            cursor: pointer;
            text-align: left;
        }

        .logout-link:hover {
            background: rgba(255,255,255,.12);
        }

        .main {
            margin-left: 245px;
            padding: 30px 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 27px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 800;
            color: #171217;
        }

        .topbar p {
            color: #66545e;
            font-size: 12px;
            font-weight: 500;
            margin-top: 5px;
        }

        .admin-label {
            background: white;
            padding: 11px 17px;
            border: 1px solid #f0dce5;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(94,35,59,.05);
        }

        .welcome {
            background: linear-gradient(110deg, #8e1748, #c43d70);
            color: white;
            padding: 27px 30px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 8px 22px rgba(132,23,72,.15);
        }

        .welcome h2 {
            font-size: 21px;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .welcome p {
            font-size: 12px;
            opacity: .92;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 21px;
            box-shadow: 0 5px 20px rgba(94,35,59,.05);
            border: 1px solid #f0dce5;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: #fce4ec;
            color: #8e1748;
            font-size: 20px;
        }

        .stat-card p {
            font-size: 12px;
            color: #66545e;
            font-weight: 600;
            margin-top: 17px;
        }

        .stat-card h3 {
            font-size: 24px;
            margin-top: 5px;
            color: #171217;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 23px;
            box-shadow: 0 5px 20px rgba(94,35,59,.05);
            border: 1px solid #f0dce5;
            overflow-x: auto;
        }

        .content-card h3 {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 20px;
            color: #171217;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th {
            text-align: left;
            background: #fff2f6;
            color: #38212c;
            font-size: 11px;
            font-weight: 800;
            padding: 14px;
        }

        td {
            padding: 15px 14px;
            font-size: 12px;
            color: #211a1f;
            font-weight: 500;
            border-bottom: 1px solid #f2edf0;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #66545e;
            font-weight: 600;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 76px;
                padding: 20px 9px;
            }

            .brand {
                font-size: 12px;
                letter-spacing: 1px;
            }

            .brand small,
            .admin-profile,
            .menu-title,
            .menu span {
                display: none;
            }

            .menu a,
            .menu button {
                justify-content: center;
                padding: 13px 5px;
                font-size: 0;
            }

            .menu a i,
            .menu button i {
                font-size: 19px;
            }

            .main {
                margin-left: 76px;
                padding: 20px 14px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .topbar h1 {
                font-size: 19px;
            }

            .admin-label {
                font-size: 10px;
                padding: 9px;
            }

            .welcome {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        VELORA
        <small>BEAUTY ADMIN</small>
    </div>

    <div class="admin-profile">
        <div class="admin-avatar">
            <i class="bi bi-person-fill"></i>
        </div>
        <strong>{{ auth()->user()->name }}</strong>
        <p>{{ auth()->user()->role->name }}</p>
    </div>

    <nav class="menu">

        <div class="menu-title">MAIN MENU</div>

        <a href="{{ route('admin.dashboard') }}"
           class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.products.index') }}"
           class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span>Manajemen Produk</span>
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i>
            <span>Kategori</span>
        </a>

        <a href="{{ route('admin.brands.index') }}"
           class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
            <i class="bi bi-bookmark"></i>
            <span>Brand</span>
        </a>

        <a href="{{ route('admin.banners.index') }}"
           class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
            <i class="bi bi-images"></i>
            <span>Banner</span>
        </a>

        <div class="menu-title">TRANSAKSI</div>

        <a href="{{ route('admin.orders.index') }}"
           class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i>
            <span>Pesanan</span>
        </a>

        <a href="{{ route('admin.payments.index') }}"
           class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <i class="bi bi-credit-card"></i>
            <span>Pembayaran</span>
        </a>

        <a href="#">
            <i class="bi bi-truck"></i>
            <span>Pengiriman</span>
        </a>

        <a href="#">
            <i class="bi bi-arrow-counterclockwise"></i>
            <span>Retur</span>
        </a>

        <div class="menu-title">PENGELOLAAN</div>

        <a href="#">
            <i class="bi bi-people"></i>
            <span>Pelanggan</span>
        </a>

        <a href="#">
            <i class="bi bi-star"></i>
            <span>Ulasan</span>
        </a>

        <a href="#">
            <i class="bi bi-boxes"></i>
            <span>Stok</span>
        </a>

        <a href="#">
            <i class="bi bi-bell"></i>
            <span>Notifikasi</span>
        </a>

        <div class="menu-title">MARKETING</div>

        <a href="#">
            <i class="bi bi-ticket-perforated"></i>
            <span>Kupon & Promo</span>
        </a>

        <div class="menu-title">PENGATURAN</div>

        <a href="#">
            <i class="bi bi-person-gear"></i>
            <span>Pengguna</span>
        </a>

        <a href="#">
            <i class="bi bi-shield-lock"></i>
            <span>Role & Hak Akses</span>
        </a>

        <a href="#">
            <i class="bi bi-clock-history"></i>
            <span>Log Aktivitas</span>
        </a>

        <div class="menu-title">AKUN</div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="menu logout-link">
                <i class="bi bi-box-arrow-left"></i>
                <span>Keluar</span>
            </button>
        </form>

    </nav>

</aside>

<!-- MAIN CONTENT -->
<main class="main">

    <header class="topbar">
        <div>
            <h1>Dashboard Overview</h1>
            <p>Selamat datang di pusat pengelolaan VELORA.</p>
        </div>

        <div class="admin-label">
            <i class="bi bi-person-circle"></i>
            {{ auth()->user()->name }}
        </div>
    </header>

    <section class="welcome">
        <h2>Welcome Back, {{ auth()->user()->name }}</h2>
        <p>Pantau dan kelola seluruh aktivitas toko VELORA dari satu tempat.</p>
    </section>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
            <p>Total Produk</p>
            <h3>{{ number_format($totalProducts) }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <p>Total Pelanggan</p>
            <h3>{{ number_format($totalCustomers) }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-cart-check"></i></div>
            <p>Total Pesanan</p>
            <h3>{{ number_format($totalOrders) }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
            <p>Total Pendapatan</p>
            <h3>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
            <p>Pesanan Menunggu</p>
            <h3>{{ number_format($pendingOrders) }}</h3>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
            <p>Varian Stok Menipis</p>
            <h3>{{ number_format($lowStock) }}</h3>
        </div>

    </section>

    <section class="content-card">

        <h3>Pesanan Terbaru</h3>

        <table>
            <thead>
                <tr>
                    <th>Nomor Pesanan</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status Pesanan</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->user?->name ?? $order->recipient_name }}</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td>{{ $order->order_status }}</td>
                        <td>{{ $order->payment_status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Belum ada pesanan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </section>

</main>

</body>
</html>
