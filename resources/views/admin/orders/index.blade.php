
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan | VELORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family:'Poppins',sans-serif;
            background:#fbeaf1;
            color:#241923;
            font-size:13px;
        }

        .layout { display:flex; min-height:100vh; }

        .sidebar {
            width:245px;
            min-width:245px;
            min-height:100vh;
            background:linear-gradient(180deg,#a21650,#721638);
            padding:27px 17px;
            color:white;
        }

        .logo {
            font-size:26px;
            font-weight:800;
            letter-spacing:3px;
            text-align:center;
            margin-bottom:40px;
        }

        .menu-title {
            font-size:10px;
            letter-spacing:1.5px;
            color:#f4cbdc;
            font-weight:700;
            padding:16px 12px 9px;
        }

        .menu a {
            display:flex;
            align-items:center;
            gap:12px;
            padding:12px;
            margin:4px 0;
            border-radius:9px;
            color:#f9eaf0;
            text-decoration:none;
            font-size:12px;
            font-weight:600;
            transition:.2s;
        }

        .menu a:hover,.menu a.active {
            background:white;
            color:#8e1748;
            font-weight:800;
        }

        .menu a i { font-size:16px; width:19px; }

        .main { flex:1; min-width:0; }

        .topbar {
            height:76px;
            background:white;
            display:flex;
            justify-content:space-between;
            align-items:center;
            padding:0 35px;
            border-bottom:1px solid #f0dce5;
        }

        .topbar-title { font-weight:700; }
        .admin-label { font-size:12px; font-weight:700; }

        .content {
            padding:35px;
            min-height:calc(100vh - 76px);
            background:linear-gradient(135deg,#fbe7ef,#f9eaf0);
        }

        .page-heading { margin-bottom:25px; }
        .page-heading h1 { font-size:25px; font-weight:800; margin-bottom:6px; }
        .page-heading p { color:#66545e; font-size:12px; }

        .stats {
            display:grid;
            grid-template-columns:repeat(4,minmax(0,1fr));
            gap:16px;
            margin-bottom:24px;
        }

        .stat-card {
            background:white;
            padding:20px;
            border-radius:13px;
            border:1px solid #f0dce5;
            box-shadow:0 5px 18px rgba(94,35,59,.04);
        }

        .stat-card p { color:#776571; font-size:11px; font-weight:600; }
        .stat-card h2 { font-size:25px; margin-top:8px; font-weight:800; }
        .stat-icon { color:#92204f; font-size:19px; margin-bottom:12px; }

        .panel {
            background:white;
            border-radius:15px;
            padding:24px;
            border:1px solid #f0dce5;
            box-shadow:0 5px 20px rgba(94,35,59,.05);
        }

        .panel-heading {
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
            margin-bottom:20px;
        }

        .panel-heading h3 { font-size:16px; font-weight:800; }

        .filters {
            display:flex;
            gap:10px;
            flex-wrap:wrap;
            margin-bottom:20px;
        }

        .filters input,.filters select {
            height:42px;
            padding:0 13px;
            border:1px solid #ead6e0;
            border-radius:8px;
            font-family:inherit;
            font-size:11px;
            background:#fffafd;
            color:#382b35;
        }

        .filters input { flex:1; min-width:200px; }

        .btn {
            display:inline-flex;
            justify-content:center;
            align-items:center;
            gap:7px;
            padding:11px 17px;
            border:0;
            border-radius:8px;
            background:#92204f;
            color:white;
            text-decoration:none;
            font-family:inherit;
            font-size:11px;
            font-weight:700;
            cursor:pointer;
        }

        .btn:hover { background:#701438; }

        .table-wrap { overflow-x:auto; }

        table {
            width:100%;
            border-collapse:collapse;
            min-width:800px;
        }

        th {
            background:#fff1f6;
            color:#38212c;
            text-align:left;
            padding:15px 12px;
            font-size:10px;
            font-weight:800;
            white-space:nowrap;
        }

        td {
            padding:15px 12px;
            border-bottom:1px solid #f2edf0;
            font-size:11px;
            color:#493943;
            vertical-align:middle;
        }

        tbody tr:hover { background:#fffafd; }

        .order-number { font-weight:800; color:#92204f; }
        .customer { font-weight:700; color:#30202a; }

        .status {
            display:inline-block;
            padding:6px 10px;
            border-radius:20px;
            font-size:10px;
            font-weight:700;
            white-space:nowrap;
        }

        .status-pending { background:#fff3d9; color:#9a6800; }
        .status-processing { background:#e8efff; color:#365da8; }
        .status-shipped { background:#e9e4ff; color:#6544a5; }
        .status-delivered { background:#e7f6ed; color:#267448; }
        .status-cancelled { background:#fbe9ed; color:#a43b53; }
        .status-other { background:#f1edf0; color:#776a72; }

        .action-link {
            color:#92204f;
            text-decoration:none;
            font-weight:700;
        }

        .empty {
            text-align:center;
            padding:40px;
            color:#887783;
        }

        .pagination { margin-top:20px; }
        .pagination a,.pagination span {
            color:#92204f;
            text-decoration:none;
            padding:5px 9px;
        }

        @media(max-width:1000px) {
            .stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
        }

        @media(max-width:600px) {
            .sidebar { width:70px; min-width:70px; padding:20px 7px; }
            .logo { font-size:12px; letter-spacing:1px; }
            .menu-title,.menu a span { display:none; }
            .menu a { justify-content:center; padding:13px 5px; }
            .content { padding:20px 12px; }
            .topbar { padding:0 14px; }
            .stats { grid-template-columns:1fr 1fr; }
            .panel { padding:14px; }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="logo">VELORA.</div>

        <nav class="menu">
            <div class="menu-title">MAIN MENU</div>

            <a href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid-fill"></i><span>Dashboard</span>
            </a>

            <a href="{{ route('admin.products.index') }}">
                <i class="bi bi-box-seam"></i><span>Manajemen Produk</span>
            </a>

            <a href="{{ route('admin.categories.index') }}">
                <i class="bi bi-tags"></i><span>Kategori</span>
            </a>

            <a href="{{ route('admin.brands.index') }}">
                <i class="bi bi-bookmark"></i><span>Brand</span>
            </a>

            <a href="{{ route('admin.banners.index') }}">
                <i class="bi bi-images"></i><span>Banner</span>
            </a>

            <div class="menu-title">TRANSAKSI</div>

            <a href="{{ route('admin.orders.index') }}"
               class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i><span>Pesanan</span>
            </a>

            <a href="#"><i class="bi bi-credit-card"></i><span>Pembayaran</span></a>
            <a href="#"><i class="bi bi-truck"></i><span>Pengiriman</span></a>
            <a href="#"><i class="bi bi-arrow-counterclockwise"></i><span>Retur</span></a>

            <div class="menu-title">PENGELOLAAN</div>
            <a href="#"><i class="bi bi-people"></i><span>Pelanggan</span></a>
            <a href="#"><i class="bi bi-star"></i><span>Ulasan</span></a>
            <a href="#"><i class="bi bi-boxes"></i><span>Stok</span></a>
            <a href="#"><i class="bi bi-bell"></i><span>Notifikasi</span></a>

            <div class="menu-title">AKUN</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn" style="width:100%;justify-content:flex-start;background:transparent;">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <div class="topbar-title">Manajemen Toko</div>
            <div class="admin-label">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->name }}
            </div>
        </header>

        <div class="content">

            <div class="page-heading">
                <h1>Manajemen Pesanan</h1>
                <p>Pantau dan kelola seluruh transaksi pesanan pelanggan VELORA.</p>
            </div>

            <section class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                    <p>Total Pesanan</p>
                    <h2>{{ number_format($totalOrders) }}</h2>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-clock"></i></div>
                    <p>Menunggu</p>
                    <h2>{{ number_format($pendingOrders) }}</h2>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                    <p>Selesai</p>
                    <h2>{{ number_format($completedOrders) }}</h2>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
                    <p>Dibatalkan</p>
                    <h2>{{ number_format($cancelledOrders) }}</h2>
                </div>
            </section>

            <section class="panel">

                <div class="panel-heading">
                    <h3>Daftar Pesanan</h3>
                </div>

                <form method="GET" action="{{ route('admin.orders.index') }}" class="filters">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nomor pesanan atau nama pelanggan..."
                    >

                    <select name="status">
                        <option value="">Semua Status</option>
                        @foreach(['pending','processing','shipped','delivered','cancelled'] as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn">
                        <i class="bi bi-search"></i> Filter
                    </button>

                    <a href="{{ route('admin.orders.index') }}" class="btn" style="background:#f3e2ea;color:#92204f;">
                        Reset
                    </a>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>NO.</th>
                                <th>NOMOR PESANAN</th>
                                <th>PELANGGAN</th>
                                <th>TANGGAL</th>
                                <th>TOTAL</th>
                                <th>STATUS PESANAN</th>
                                <th>PEMBAYARAN</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($orders as $order)
                                @php
                                    $statusClass = match(strtolower($order->order_status ?? '')) {
                                        'pending' => 'status-pending',
                                        'processing' => 'status-processing',
                                        'shipped' => 'status-shipped',
                                        'delivered' => 'status-delivered',
                                        'cancelled' => 'status-cancelled',
                                        default => 'status-other'
                                    };
                                @endphp

                                <tr>
                                    <td>{{ $orders->firstItem() + $loop->index }}</td>
                                    <td class="order-number">{{ $order->order_number }}</td>
                                    <td>
                                        <div class="customer">{{ $order->customer_name ?? $order->recipient_name }}</div>
                                        <small>{{ $order->recipient_phone }}</small>
                                    </td>
                                    <td>{{ $order->ordered_at ? \Carbon\Carbon::parse($order->ordered_at)->format('d/m/Y') : '-' }}</td>
                                    <td>Rp {{ number_format($order->total_amount,0,',','.') }}</td>
                                    <td>
                                        <span class="status {{ $statusClass }}">
                                            {{ ucfirst($order->order_status) }}
                                        </span>
                                    </td>
                                    <td>{{ ucfirst($order->payment_status) }}</td>
                                    <td>
                                        <a class="action-link" href="{{ route('admin.orders.show',$order->id) }}">
                                            Detail <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="empty">
                                        <i class="bi bi-receipt" style="font-size:28px;display:block;margin-bottom:10px;"></i>
                                        Belum ada pesanan yang tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $orders->links() }}
                </div>

            </section>
        </div>
    </main>
</div>
</body>
</html>
