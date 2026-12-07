
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Brand | VELORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fbeaf1;
            color: #241923;
        }

        .layout { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: 263px;
            min-width: 263px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            background: linear-gradient(180deg, #a21650 0%, #721638 100%);
            padding: 27px 19px;
            color: white;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 0 12px;
            margin-bottom: 47px;
        }

        .menu-label {
            color: #f4cbdc;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 27px 13px 12px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: white;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .menu a:hover { background: rgba(255,255,255,.15); }

        .menu a.active {
            background: white;
            color: #941849;
        }

        .menu-icon {
            width: 18px;
            text-align: center;
            font-size: 16px;
        }

        /* MAIN */
        .main { flex: 1; min-width: 0; }

        .topbar {
            height: 76px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 37px;
            border-bottom: 1px solid #f2e6ec;
        }

        .topbar-title { font-size: 14px; font-weight: 700; }
        .admin-name { font-size: 13px; font-weight: 700; }

        .content {
            min-height: calc(100vh - 76px);
            padding: 40px 37px;
            background: linear-gradient(135deg, #fbe7ef 0%, #f9eaf0 100%);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .page-heading p { font-size: 13px; color: #574653; }

        /* NOTIFICATION */
        .alert {
            padding: 13px 17px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success { background: #e8f6ed; color: #267346; }
        .alert-error { background: #fbe9ed; color: #a43b53; }

        /* PANEL */
        .panel {
            background: white;
            border-radius: 17px;
            padding: 27px;
            box-shadow: 0 8px 25px rgba(110,35,70,.07);
            border: 1px solid #f2dce6;
        }

        .panel-heading { margin-bottom: 22px; }

        .panel-heading h3 { font-size: 16px; font-weight: 700; }

        .panel-heading p {
            font-size: 11px;
            color: #887783;
            margin-top: 5px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 23px;
            flex-wrap: wrap;
        }

        .filters {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        input, select {
            height: 47px;
            border: 1px solid #ead6e0;
            border-radius: 9px;
            padding: 0 15px;
            background: #fffafd;
            color: #29202a;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        input:focus, select:focus { border-color: #a42a60; }

        .search-input { width: 260px; }

        .btn {
            height: 47px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 20px;
            border: 0;
            border-radius: 9px;
            background: #92204f;
            color: white;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn:hover { background: #701438; }

        .btn-filter {
            background: #f6e1eb;
            border: 1px solid #efd0df;
            color: #8f1c4d;
        }

        .btn-filter:hover { background: #efd1df; }

        /* TABLE */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead { background: #fff1f6; }

        th {
            text-align: left;
            padding: 18px 15px;
            font-size: 11px;
            font-weight: 800;
            color: #30202a;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            font-size: 12px;
            border-bottom: 1px solid #f3e8ed;
            color: #4d3b47;
            vertical-align: middle;
        }

        tbody tr:hover { background: #fffafd; }

        .brand-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 9px;
            object-fit: contain;
            border: 1px solid #f0e5eb;
            padding: 4px;
            background: white;
        }

        .logo-placeholder {
            width: 43px;
            height: 43px;
            border-radius: 9px;
            background: #f8e8ef;
            color: #92204f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: 800;
        }

        .brand-name { font-weight: 700; color: #30202a; }
        .muted { color: #8c7c86; }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-active { background: #e7f6ed; color: #237746; }
        .status-inactive { background: #fbe9ed; color: #a43b53; }

        .action { white-space: nowrap; }

        .action a {
            color: #982052;
            text-decoration: none;
            font-weight: 700;
            margin-right: 10px;
        }

        .delete-btn {
            border: 0;
            background: transparent;
            color: #bd405b;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 70px 15px;
            color: #756473;
            font-size: 13px;
        }

        .empty strong {
            display: block;
            color: #47323f;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .pagination { margin-top: 22px; font-size: 12px; }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination a, .pagination span {
            color: #92204f;
            text-decoration: none;
            padding: 5px 9px;
        }

        .pagination svg { width: 16px; }

        @media(max-width: 900px) {
            .sidebar { width: 220px; min-width: 220px; }
            .content { padding: 28px 20px; }
            .topbar { padding: 0 20px; }
        }

        @media(max-width: 600px) {
            .sidebar { width: 75px; min-width: 75px; padding: 20px 8px; }
            .logo { font-size: 14px; padding: 0 3px; letter-spacing: 0; }
            .menu-label { font-size: 8px; margin-left: 3px; }
            .menu a { justify-content: center; padding: 13px 3px; font-size: 0; }
            .menu-icon { font-size: 16px; }
            .content { padding: 25px 13px; }
            .topbar { padding: 0 13px; }
            .page-heading h1 { font-size: 20px; }
            .panel { padding: 15px; }
            .search-input { width: 100%; }
            .toolbar { align-items: stretch; flex-direction: column; }
            .filters { flex-direction: column; align-items: stretch; }
            .filters input, .filters select, .filters button { width: 100%; }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="logo">VELORA.</div>

        <nav class="menu">
            <div class="menu-label">MAIN MENU</div>

            <a href="{{ route('admin.dashboard') }}">
                <span class="menu-icon">▦</span>Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}">
                <span class="menu-icon">◇</span>Manajemen Produk
            </a>

            <a href="{{ route('admin.categories.index') }}">
                <span class="menu-icon">♧</span>Kategori
            </a>

            <a href="{{ route('admin.brands.index') }}" class="active">
                <span class="menu-icon">♧</span>Brand
            </a>

            <a href="#"><span class="menu-icon">▣</span>Banner</a>

            <div class="menu-label">TRANSAKSI</div>
            <a href="#"><span class="menu-icon">▤</span>Pesanan</a>
            <a href="#"><span class="menu-icon">▱</span>Pembayaran</a>
            <a href="#"><span class="menu-icon">♧</span>Pengiriman</a>
            <a href="#"><span class="menu-icon">↻</span>Retur</a>

            <div class="menu-label">PENGELOLAAN</div>
            <a href="#"><span class="menu-icon">♙</span>Pelanggan</a>
            <a href="#"><span class="menu-icon">☆</span>Ulasan</a>
            <a href="#"><span class="menu-icon">▤</span>Stok</a>
            <a href="#"><span class="menu-icon">♧</span>Notifikasi</a>

            <div class="menu-label">PENGATURAN</div>
            <a href="#"><span class="menu-icon">♙</span>Pengguna</a>
            <a href="#"><span class="menu-icon">⚙</span>Role & Hak Akses</a>
            <a href="#"><span class="menu-icon">▤</span>Log Aktivitas</a>
        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <div class="topbar-title">Manajemen Toko</div>
            <div class="admin-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
        </header>

        <div class="content">

            <div class="page-heading">
                <div>
                    <h1>Manajemen Brand</h1>
                    <p>Kelola merek produk kecantikan yang tersedia di VELORA.</p>
                </div>

                <a href="{{ route('admin.brands.create') }}" class="btn">
                    + Tambah Brand
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <section class="panel">

                <div class="panel-heading">
                    <h3>Daftar Brand</h3>
                    <p>Informasi seluruh merek yang terdaftar di toko VELORA.</p>
                </div>

                <div class="toolbar">

                    <form class="filters" method="GET" action="{{ route('admin.brands.index') }}">

                        <input
                            class="search-input"
                            type="text"
                            name="search"
                            placeholder="Cari nama brand..."
                            value="{{ request('search') }}"
                        >

                        <select name="status">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>

                        <button type="submit" class="btn btn-filter">Filter</button>

                    </form>

                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>BRAND</th>
                                <th>SLUG</th>
                                <th>DESKRIPSI</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($brands as $brand)

                                <tr>
                                    <td>
                                        <div class="brand-info">

                                            @if($brand->logo)
                                                <img
                                                    src="{{ asset('storage/' . $brand->logo) }}"
                                                    class="brand-logo"
                                                    alt="{{ $brand->name }}"
                                                >
                                            @else
                                                <div class="logo-placeholder">
                                                    {{ strtoupper(substr($brand->name, 0, 1)) }}
                                                </div>
                                
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Brand | VELORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fbeaf1;
            color: #241923;
        }

        .layout { display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: 263px;
            min-width: 263px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            background: linear-gradient(180deg, #a21650 0%, #721638 100%);
            padding: 27px 19px;
            color: white;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 0 12px;
            margin-bottom: 47px;
        }

        .menu-label {
            color: #f4cbdc;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 27px 13px 12px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: white;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: .2s;
        }

        .menu a:hover { background: rgba(255,255,255,.15); }

        .menu a.active {
            background: white;
            color: #941849;
        }

        .menu-icon {
            width: 18px;
            text-align: center;
            font-size: 16px;
        }

        /* MAIN */
        .main { flex: 1; min-width: 0; }

        .topbar {
            height: 76px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 37px;
            border-bottom: 1px solid #f2e6ec;
        }

        .topbar-title { font-size: 14px; font-weight: 700; }
        .admin-name { font-size: 13px; font-weight: 700; }

        .content {
            min-height: calc(100vh - 76px);
            padding: 40px 37px;
            background: linear-gradient(135deg, #fbe7ef 0%, #f9eaf0 100%);
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 27px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .page-heading p { font-size: 13px; color: #574653; }

        /* NOTIFICATION */
        .alert {
            padding: 13px 17px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success { background: #e8f6ed; color: #267346; }
        .alert-error { background: #fbe9ed; color: #a43b53; }

        /* PANEL */
        .panel {
            background: white;
            border-radius: 17px;
            padding: 27px;
            box-shadow: 0 8px 25px rgba(110,35,70,.07);
            border: 1px solid #f2dce6;
        }

        .panel-heading { margin-bottom: 22px; }

        .panel-heading h3 { font-size: 16px; font-weight: 700; }

        .panel-heading p {
            font-size: 11px;
            color: #887783;
            margin-top: 5px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 23px;
            flex-wrap: wrap;
        }

        .filters {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        input, select {
            height: 47px;
            border: 1px solid #ead6e0;
            border-radius: 9px;
            padding: 0 15px;
            background: #fffafd;
            color: #29202a;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        input:focus, select:focus { border-color: #a42a60; }

        .search-input { width: 260px; }

        .btn {
            height: 47px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 20px;
            border: 0;
            border-radius: 9px;
            background: #92204f;
            color: white;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn:hover { background: #701438; }

        .btn-filter {
            background: #f6e1eb;
            border: 1px solid #efd0df;
            color: #8f1c4d;
        }

        .btn-filter:hover { background: #efd1df; }

        /* TABLE */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead { background: #fff1f6; }

        th {
            text-align: left;
            padding: 18px 15px;
            font-size: 11px;
            font-weight: 800;
            color: #30202a;
            white-space: nowrap;
        }

        td {
            padding: 15px;
            font-size: 12px;
            border-bottom: 1px solid #f3e8ed;
            color: #4d3b47;
            vertical-align: middle;
        }

        tbody tr:hover { background: #fffafd; }

        .brand-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 9px;
            object-fit: contain;
            border: 1px solid #f0e5eb;
            padding: 4px;
            background: white;
        }

        .logo-placeholder {
            width: 43px;
            height: 43px;
            border-radius: 9px;
            background: #f8e8ef;
            color: #92204f;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: 800;
        }

        .brand-name { font-weight: 700; color: #30202a; }
        .muted { color: #8c7c86; }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-active { background: #e7f6ed; color: #237746; }
        .status-inactive { background: #fbe9ed; color: #a43b53; }

        .action { white-space: nowrap; }

        .action a {
            color: #982052;
            text-decoration: none;
            font-weight: 700;
            margin-right: 10px;
        }

        .delete-btn {
            border: 0;
            background: transparent;
            color: #bd405b;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .empty {
            text-align: center;
            padding: 70px 15px;
            color: #756473;
            font-size: 13px;
        }

        .empty strong {
            display: block;
            color: #47323f;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .pagination { margin-top: 22px; font-size: 12px; }

        .pagination nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pagination a, .pagination span {
            color: #92204f;
            text-decoration: none;
            padding: 5px 9px;
        }

        .pagination svg { width: 16px; }

        @media(max-width: 900px) {
            .sidebar { width: 220px; min-width: 220px; }
            .content { padding: 28px 20px; }
            .topbar { padding: 0 20px; }
        }

        @media(max-width: 600px) {
            .sidebar { width: 75px; min-width: 75px; padding: 20px 8px; }
            .logo { font-size: 14px; padding: 0 3px; letter-spacing: 0; }
            .menu-label { font-size: 8px; margin-left: 3px; }
            .menu a { justify-content: center; padding: 13px 3px; font-size: 0; }
            .menu-icon { font-size: 16px; }
            .content { padding: 25px 13px; }
            .topbar { padding: 0 13px; }
            .page-heading h1 { font-size: 20px; }
            .panel { padding: 15px; }
            .search-input { width: 100%; }
            .toolbar { align-items: stretch; flex-direction: column; }
            .filters { flex-direction: column; align-items: stretch; }
            .filters input, .filters select, .filters button { width: 100%; }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="logo">VELORA.</div>

        <nav class="menu">
            <div class="menu-label">MAIN MENU</div>

            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>Dashboard
            </a>

            <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <span class="menu-icon">◇</span>Manajemen Produk
            </a>

            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <span class="menu-icon">♧</span>Kategori
            </a>

            <a href="{{ route('admin.brands.index') }}" class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                <span class="menu-icon">♧</span>Brand
            </a>

            <a href="{{ route('admin.banners.index') }}"
               class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <span class="menu-icon">▣</span>Banner
            </a>

            <div class="menu-label">TRANSAKSI</div>
            <a href="#"><span class="menu-icon">▤</span>Pesanan</a>
            <a href="#"><span class="menu-icon">▱</span>Pembayaran</a>
            <a href="#"><span class="menu-icon">♧</span>Pengiriman</a>
            <a href="#"><span class="menu-icon">↻</span>Retur</a>

            <div class="menu-label">PENGELOLAAN</div>
            <a href="#"><span class="menu-icon">♙</span>Pelanggan</a>
            <a href="#"><span class="menu-icon">☆</span>Ulasan</a>
            <a href="#"><span class="menu-icon">▤</span>Stok</a>
            <a href="#"><span class="menu-icon">♧</span>Notifikasi</a>

            <div class="menu-label">PENGATURAN</div>
            <a href="#"><span class="menu-icon">♙</span>Pengguna</a>
            <a href="#"><span class="menu-icon">⚙</span>Role & Hak Akses</a>
            <a href="#"><span class="menu-icon">▤</span>Log Aktivitas</a>
        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <div class="topbar-title">Manajemen Toko</div>
            <div class="admin-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
        </header>

        <div class="content">

            <div class="page-heading">
                <div>
                    <h1>Manajemen Brand</h1>
                    <p>Kelola merek produk kecantikan yang tersedia di VELORA.</p>
                </div>

                <a href="{{ route('admin.brands.create') }}" class="btn">
                    + Tambah Brand
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <section class="panel">

                <div class="panel-heading">
                    <h3>Daftar Brand</h3>
                    <p>Informasi seluruh merek yang terdaftar di toko VELORA.</p>
                </div>

                <div class="toolbar">

                    <form class="filters" method="GET" action="{{ route('admin.brands.index') }}">

                        <input
                            class="search-input"
                            type="text"
                            name="search"
                            placeholder="Cari nama brand..."
                            value="{{ request('search') }}"
                        >

                        <select name="status">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                        </select>

                        <button type="submit" class="btn btn-filter">Filter</button>

                    </form>

                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>BRAND</th>
                                <th>SLUG</th>
                                <th>DESKRIPSI</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($brands as $brand)

                                <tr>
                                    <td>
                                        <div class="brand-info">

                                            @if($brand->logo)
                                                <img
                                                    src="{{ asset('storage/' . $brand->logo) }}"
                                                    class="brand-logo"
                                                    alt="{{ $brand->name }}"
                                                >
                                            @else
                                                <div class="logo-placeholder">
                                                    {{ strtoupper(substr($brand->name, 0, 1)) }}
                                                </div>
                                            @endif

                                            <span class="brand-name">{{ $brand->name }}</span>
                                        </div>
                                    </td>

                                    <td class="muted">{{ $brand->slug }}</td>

                                    <td>
                                        {{ $brand->description ?: 'Belum ada deskripsi' }}
                                    </td>

                                    <td>
                                        @if($brand->is_active)
                                            <span class="status status-active">Aktif</span>
                                        @else
                                            <span class="status status-inactive">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td class="action">
                                        <a href="{{ route('admin.brands.edit', $brand->id) }}">Edit</a>

                                        <form
                                            action="{{ route('admin.brands.destroy', $brand->id) }}"
                                            method="POST"
                                            style="display:inline"
                                            onsubmit="return confirm('Yakin ingin menghapus brand ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-btn">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="empty">
                                        <strong>Belum Ada Brand</strong>
                                        Belum ada merek yang ditambahkan ke VELORA.
                                        <br><br>
                                        <a href="{{ route('admin.brands.create') }}" class="btn">
                                            + Tambah Brand Pertama
                                        </a>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $brands->links() }}
                </div>

            </section>

        </div>
    </main>
</div>
</body>
</html>
        @endif

                                            <span class="brand-name">{{ $brand->name }}</span>
                                        </div>
                                    </td>

                                    <td class="muted">{{ $brand->slug }}</td>

                                    <td>
                                        {{ $brand->description ?: 'Belum ada deskripsi' }}
                                    </td>

                                    <td>
                                        @if($brand->is_active)
                                            <span class="status status-active">Aktif</span>
                                        @else
                                            <span class="status status-inactive">Nonaktif</span>
                                        @endif
                                    </td>

                                    <td class="action">
                                        <a href="{{ route('admin.brands.edit', $brand->id) }}">Edit</a>

                                        <form
                                            action="{{ route('admin.brands.destroy', $brand->id) }}"
                                            method="POST"
                                            style="display:inline"
                                            onsubmit="return confirm('Yakin ingin menghapus brand ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="delete-btn">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="empty">
                                        <strong>Belum Ada Brand</strong>
                                        Belum ada merek yang ditambahkan ke VELORA.
                                        <br><br>
                                        <a href="{{ route('admin.brands.create') }}" class="btn">
                                            + Tambah Brand Pertama
                                        </a>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $brands->links() }}
                </div>

            </section>

        </div>
    </main>
</div>
</body>
</html>
