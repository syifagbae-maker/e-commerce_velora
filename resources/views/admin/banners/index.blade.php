
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Banner | VELORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fbeaf1;
            color: #241923;
            font-size: 13px;
        }

        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 245px;
            min-width: 245px;
            min-height: 100vh;
            background: linear-gradient(180deg, #a21650 0%, #721638 100%);
            padding: 27px 17px;
            color: white;
        }

        .logo {
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 3px;
            text-align: center;
            margin-bottom: 40px;
        }

        .menu-title {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #f4cbdc;
            font-weight: 700;
            padding: 16px 12px 9px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin: 4px 0;
            border-radius: 9px;
            color: #f9eaf0;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: .2s;
        }

        .menu a:hover, .menu a.active {
            background: white;
            color: #8e1748;
            font-weight: 800;
        }

        .menu a i { font-size: 16px; width: 19px; }

        .main { flex: 1; min-width: 0; }

        .topbar {
            height: 76px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
            border-bottom: 1px solid #f0dce5;
        }

        .topbar-title { font-weight: 700; font-size: 13px; }

        .admin-label {
            font-size: 12px;
            font-weight: 700;
        }

        .content {
            padding: 35px;
            min-height: calc(100vh - 76px);
            background: linear-gradient(135deg, #fbe7ef, #f9eaf0);
        }

        .page-heading { margin-bottom: 25px; }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .page-heading p { color: #66545e; font-size: 12px; }

        .panel {
            background: white;
            border-radius: 17px;
            padding: 25px;
            border: 1px solid #f0dce5;
            box-shadow: 0 5px 20px rgba(94,35,59,.05);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .panel-header h3 { font-size: 16px; font-weight: 800; }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border: none;
            border-radius: 9px;
            background: #92204f;
            color: white;
            text-decoration: none;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn:hover { background: #701438; }

        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filters input, .filters select {
            height: 42px;
            padding: 0 13px;
            border: 1px solid #ead6e0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 11px;
            background: #fffafd;
            color: #382b35;
            outline: none;
        }

        .filters input { flex: 1; min-width: 180px; }

        .filters button {
            height: 42px;
            padding: 0 17px;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            text-align: left;
            background: #fff1f6;
            color: #38212c;
            font-size: 11px;
            font-weight: 800;
            padding: 15px 13px;
        }

        td {
            padding: 14px 13px;
            border-bottom: 1px solid #f2edf0;
            font-size: 11px;
            color: #382b35;
            vertical-align: middle;
        }

        .banner-image {
            width: 105px;
            height: 62px;
            object-fit: cover;
            border-radius: 7px;
            border: 1px solid #f0dce5;
            background: #fff7fa;
        }

        .no-image {
            width: 105px;
            height: 62px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f8e8ef;
            color: #92204f;
            border-radius: 7px;
            font-size: 20px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status.active {
            background: #e7f6ed;
            color: #267448;
        }

        .status.inactive {
            background: #f1edf0;
            color: #776a72;
        }

        .action-buttons { display: flex; gap: 7px; }

        .action-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            border: none;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .edit-btn { background: #fce8f0; color: #92204f; }
        .delete-btn { background: #fff0f0; color: #bd3434; }

        .empty {
            text-align: center;
            padding: 40px 15px;
            color: #887783;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .alert-success { background: #e7f6ed; color: #267448; }
        .alert-error { background: #fff0f0; color: #a52c37; }

        .pagination { margin-top: 20px; }
        .pagination nav > div:first-child { font-size: 11px; color: #776a72; }
        .pagination nav > div:last-child { margin-top: 10px; }

        .pagination a, .pagination span {
            display: inline-block;
            padding: 7px 11px;
            border: 1px solid #ead6e0;
            border-radius: 6px;
            text-decoration: none;
            color: #92204f;
            font-size: 11px;
            margin-right: 3px;
        }

        .pagination [aria-current="page"] span {
            background: #92204f;
            color: white;
            border-color: #92204f;
        }

        @media(max-width: 900px) {
            .sidebar { width: 205px; min-width: 205px; }
            .content { padding: 23px 18px; }
        }

        @media(max-width: 600px) {
            .sidebar { width: 70px; min-width: 70px; padding: 20px 7px; }
            .logo { font-size: 12px; letter-spacing: 1px; }
            .menu-title, .menu a span { display: none; }
            .menu a { justify-content: center; padding: 13px 5px; }
            .menu a i { font-size: 18px; }
            .topbar { padding: 0 15px; }
            .content { padding: 20px 12px; }
            .panel { padding: 16px; }
            .page-heading h1 { font-size: 21px; }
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

            <a href="{{ route('admin.brands.index') }}" class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
                <i class="bi bi-bookmark"></i><span>Brand</span>
            </a>

            <a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i><span>Banner</span>
            </a>

            <div class="menu-title">TRANSAKSI</div>
            <a href="#"><i class="bi bi-receipt"></i><span>Pesanan</span></a>
            <a href="#"><i class="bi bi-credit-card"></i><span>Pembayaran</span></a>
            <a href="#"><i class="bi bi-truck"></i><span>Pengiriman</span></a>
            <a href="#"><i class="bi bi-arrow-counterclockwise"></i><span>Retur</span></a>

            <div class="menu-title">PENGELOLAAN</div>
            <a href="#"><i class="bi bi-people"></i><span>Pelanggan</span></a>
            <a href="#"><i class="bi bi-star"></i><span>Ulasan</span></a>
            <a href="#"><i class="bi bi-boxes"></i><span>Stok</span></a>
            <a href="#"><i class="bi bi-bell"></i><span>Notifikasi</span></a>

            <div class="menu-title">PENGATURAN</div>
            <a href="#"><i class="bi bi-person-gear"></i><span>Pengguna</span></a>
            <a href="#"><i class="bi bi-shield-lock"></i><span>Role & Hak Akses</span></a>
            <a href="#"><i class="bi bi-clock-history"></i><span>Log Aktivitas</span></a>

            <div class="menu-title">AKUN</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu logout-link">
                    <i class="bi bi-box-arrow-left"></i><span>Keluar</span>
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
                <h1>Manajemen Banner</h1>
                <p>Kelola banner promosi dan tampilan utama toko VELORA.</p>
            </div>

            <section class="panel">

                <div class="panel-header">
                    <h3>Daftar Banner</h3>

                    <a href="{{ route('admin.banners.create') }}" class="btn">
                        <i class="bi bi-plus-lg"></i> Tambah Banner
                    </a>
                </div>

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

                <form method="GET" action="{{ route('admin.banners.index') }}" class="filters">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari judul atau subtitle banner..."
                    >

                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>

                    <button type="submit" class="btn">
                        <i class="bi bi-search"></i> Cari
                    </button>
                </form>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Gambar Banner</th>
                                <th>Judul Banner</th>
                                <th>Periode</th>
                                <th>Urutan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($banners as $banner)
                                <tr>
                                    <td>{{ $banners->firstItem() + $loop->index }}</td>

                                    <td>
                                        @if($banner->image)
                                            <img
                                                src="{{ asset('storage/' . $banner->image) }}"
                                                class="banner-image"
                                                alt="{{ $banner->title }}"
                                            >
                                        @else
                                            <div class="no-image">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <strong>{{ $banner->title }}</strong>
                                        <div style="color:#887783; font-size:10px; margin-top:4px;">
                                            {{ $banner->subtitle ?: 'Tidak ada subtitle' }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $banner->start_date ? $banner->start_date->format('d/m/Y') : '-' }}
                                        <br>
                                        sampai
                                        <br>
                                        {{ $banner->end_date ? $banner->end_date->format('d/m/Y') : '-' }}
                                    </td>

                                    <td>{{ $banner->sort_order }}</td>

                                    <td>
                                        @if($banner->is_active)
                                            <span class="status active">Aktif</span>
                                        @else
                                            <span class="status inactive">Tidak Aktif</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="action-buttons">
                                            <a
                                                href="{{ route('admin.banners.edit', $banner->id) }}"
                                                class="action-btn edit-btn"
                                                title="Edit Banner"
                                            >
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <form
                                                action="{{ route('admin.banners.destroy', $banner->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus banner ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete-btn" title="Hapus Banner">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty">
                                        <i class="bi bi-images" style="font-size:30px; display:block; margin-bottom:10px;"></i>
                                        Belum ada banner. Silakan tambahkan banner pertama VELORA.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    {{ $banners->links() }}
                </div>

            </section>
        </div>
    </main>
</div>
</body>
</html>
