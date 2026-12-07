
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Brand | VELORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fbeaf1;
            color: #241923;
        }

        .layout { display: flex; min-height: 100vh; }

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

        .page-heading { margin-bottom: 27px; }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .page-heading p { font-size: 13px; color: #574653; }

        .panel {
            background: white;
            border-radius: 17px;
            padding: 28px;
            box-shadow: 0 8px 25px rgba(110,35,70,.07);
            border: 1px solid #f2dce6;
        }

        .panel-title { font-size: 16px; font-weight: 700; }

        .panel-description {
            font-size: 11px;
            color: #887783;
            margin: 5px 0 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 21px;
        }

        .form-group { margin-bottom: 20px; }
        .form-group.full { grid-column: 1 / -1; }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #382b35;
        }

        .required { color: #b3265e; }

        input, textarea {
            width: 100%;
            border: 1px solid #ead6e0;
            border-radius: 9px;
            padding: 13px 14px;
            background: #fffafd;
            color: #29202a;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        input { height: 47px; }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus, textarea:focus { border-color: #a42a60; }

        .help {
            font-size: 10px;
            color: #988994;
            margin-top: 7px;
        }

        .current-logo {
            width: 115px;
            height: 100px;
            border: 1px solid #f0e5eb;
            border-radius: 10px;
            padding: 8px;
            object-fit: contain;
            background: white;
            display: block;
            margin-bottom: 13px;
        }

        .no-logo {
            width: 115px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #f0e5eb;
            border-radius: 10px;
            background: #f8e8ef;
            color: #92204f;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .logo-preview {
            display: none;
            width: 115px;
            height: 100px;
            margin-top: 13px;
            border: 1px solid #f0e5eb;
            border-radius: 10px;
            padding: 8px;
            object-fit: contain;
            background: white;
        }

        .status-box {
            background: #fff7fa;
            border: 1px solid #f1dce6;
            border-radius: 10px;
            padding: 16px;
        }

        .status-box label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        .status-box input {
            width: 17px;
            height: 17px;
            accent-color: #92204f;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #f1e6ec;
            padding-top: 23px;
            margin-top: 8px;
        }

        .btn {
            height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 22px;
            border: 0;
            border-radius: 9px;
            background: #92204f;
            color: white;
            text-decoration: none;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn:hover { background: #701438; }

        .btn-light {
            background: #f6e1eb;
            color: #8f1c4d;
        }

        .btn-light:hover { background: #efd1df; }

        .error {
            color: #b3265e;
            font-size: 10px;
            margin-top: 6px;
        }

        @media(max-width: 900px) {
            .sidebar { width: 220px; min-width: 220px; }
            .content { padding: 28px 20px; }
            .topbar { padding: 0 20px; }
        }

        @media(max-width: 600px) {
            .sidebar { width: 75px; min-width: 75px; padding: 20px 8px; }
            .logo { font-size: 14px; padding: 0 3px; }
            .menu-label { font-size: 8px; margin-left: 3px; }
            .menu a { justify-content: center; padding: 13px 3px; font-size: 0; }
            .menu-icon { font-size: 16px; }
            .content { padding: 25px 13px; }
            .topbar { padding: 0 13px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
            .panel { padding: 18px; }
            .page-heading h1 { font-size: 21px; }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="logo">VELORA.</div>

        <nav class="menu">
            <div class="menu-label">MAIN MENU</div>
            <a href="{{ route('admin.dashboard') }}"><span class="menu-icon">▦</span>Dashboard</a>
            <a href="{{ route('admin.products.index') }}"><span class="menu-icon">◇</span>Manajemen Produk</a>
            <a href="{{ route('admin.categories.index') }}"><span class="menu-icon">♧</span>Kategori</a>
            <a href="{{ route('admin.brands.index') }}" class="active"><span class="menu-icon">♧</span>Brand</a>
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
                <h1>Edit Brand</h1>
                <p>Perbarui informasi merek yang terdaftar di VELORA.</p>
            </div>

            <section class="panel">

                <h3 class="panel-title">Informasi Brand</h3>
                <p class="panel-description">Ubah informasi brand sesuai kebutuhan.</p>

                <form
                    action="{{ route('admin.brands.update', $brand->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Nama Brand <span class="required">*</span></label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $brand->name) }}"
                                placeholder="Contoh: Wardah"
                                required
                            >
                            @error('name')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Logo Brand</label>

                            @if($brand->logo)
                                <img
                                    src="{{ asset('storage/' . $brand->logo) }}"
                                    class="current-logo"
                                    alt="{{ $brand->name }}"
                                >
                            @else
                                <div class="no-logo">
                                    {{ strtoupper(substr($brand->name, 0, 1)) }}
                                </div>
                            @endif

                            <input
                                type="file"
                                name="logo"
                                accept="image/jpeg,image/png,image/webp"
                                onchange="previewLogo(event)"
                            >

                            <div class="help">Kosongkan jika tidak ingin mengganti logo. Maksimal 2 MB.</div>

                            <img id="logoPreview" class="logo-preview" alt="Preview logo baru">

                            @error('logo')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label>Deskripsi Brand</label>
                            <textarea
                                name="description"
                                placeholder="Tuliskan deskripsi singkat tentang brand..."
                            >{{ old('description', $brand->description) }}</textarea>

                            @error('description')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <div class="status-box">
                                <label>
                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', $brand->is_active) ? 'checked' : '' }}
                                    >
                                    Aktifkan brand
                                </label>

                                <div class="help">
                                    Brand aktif dapat dipilih ketika admin menambahkan produk.
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="actions">
                        <a href="{{ route('admin.brands.index') }}" class="btn btn-light">
                            Batal
                        </a>

                        <button type="submit" class="btn">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </section>
        </div>
    </main>
</div>

<script>
    function previewLogo(event) {
        const preview = document.getElementById('logoPreview');
        const file = event.target.files[0];

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    }
</script>

</body>
</html>
