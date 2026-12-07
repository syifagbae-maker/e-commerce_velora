
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Banner | VELORA</title>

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
            padding: 28px;
            border: 1px solid #f0dce5;
            box-shadow: 0 5px 20px rgba(94,35,59,.05);
        }

        .panel h3 { font-size: 16px; font-weight: 800; }

        .panel-description {
            font-size: 11px;
            color: #887783;
            margin: 6px 0 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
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
            min-height: 100px;
            resize: vertical;
        }

        input:focus, textarea:focus { border-color: #a42a60; }

        input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: #92204f;
        }

        .help {
            font-size: 10px;
            color: #988994;
            margin-top: 7px;
        }

        .current-image {
            display: block;
            width: 100%;
            max-width: 500px;
            max-height: 220px;
            object-fit: contain;
            object-position: left center;
            background: #fff7fa;
            border: 1px solid #f0dce5;
            border-radius: 10px;
            padding: 8px;
            margin-bottom: 13px;
        }

        .preview-box {
            display: none;
            width: 100%;
            max-width: 500px;
            min-height: 150px;
            border: 1px dashed #d9b6c7;
            border-radius: 10px;
            background: #fff7fa;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin-top: 12px;
        }

        .preview-box img {
            width: 100%;
            max-height: 220px;
            object-fit: contain;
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

        .error {
            color: #b3265e;
            font-size: 10px;
            margin-top: 6px;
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
            gap: 8px;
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
            .content { padding: 20px 12px; }
            .panel { padding: 18px; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: auto; }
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
            <a href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-fill"></i><span>Dashboard</span></a>
            <a href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i><span>Manajemen Produk</span></a>
            <a href="{{ route('admin.categories.index') }}"><i class="bi bi-tags"></i><span>Kategori</span></a>
            <a href="{{ route('admin.brands.index') }}"><i class="bi bi-bookmark"></i><span>Brand</span></a>
            <a href="{{ route('admin.banners.index') }}" class="active"><i class="bi bi-images"></i><span>Banner</span></a>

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
                <button type="submit" class="btn btn-light" style="width:100%">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <div class="topbar-title">Manajemen Toko</div>
            <div style="font-size:12px;font-weight:700;">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->name }}
            </div>
        </header>

        <div class="content">

            <div class="page-heading">
                <h1>Edit Banner</h1>
                <p>Perbarui informasi banner promosi toko VELORA.</p>
            </div>

            <section class="panel">
                <h3>Informasi Banner</h3>
                <p class="panel-description">Ubah informasi banner sesuai kebutuhan.</p>

                @if($errors->any())
                    <div style="background:#fff0f0;color:#a52c37;padding:13px;border-radius:9px;margin-bottom:20px;font-size:12px;">
                        <strong>Periksa kembali data berikut:</strong>
                        <ul style="margin:8px 0 0 18px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('admin.banners.update', $banner->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @method('PUT')

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Judul Banner <span class="required">*</span></label>
                            <input
                                type="text"
                                name="title"
                                value="{{ old('title', $banner->title) }}"
                                required
                            >
                            @error('title')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Subtitle</label>
                            <input
                                type="text"
                                name="subtitle"
                                value="{{ old('subtitle', $banner->subtitle) }}"
                            >
                            @error('subtitle')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label>Gambar Banner Saat Ini</label>

                            @if($banner->image)
                                <img
                                    src="{{ asset('storage/' . $banner->image) }}"
                                    class="current-image"
                                    alt="{{ $banner->title }}"
                                >
                            @else
                                <p class="help">Belum ada gambar tersimpan.</p>
                            @endif

                            <label>Ganti Gambar Banner</label>
                            <input
                                type="file"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                onchange="previewImage(event)"
                            >

                            <div class="help">Kosongkan jika tidak ingin mengganti gambar. Format JPG, JPEG, PNG, WEBP, maksimal 4 MB.</div>

                            <div class="preview-box" id="previewBox">
                                <img id="imagePreview" alt="Preview gambar baru">
                            </div>

                            @error('image')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group full">
                            <label>Link Tujuan</label>
                            <input
                                type="url"
                                name="link"
                                value="{{ old('link', $banner->link) }}"
                                placeholder="https://contoh.com/promo"
                            >
                            @error('link')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Tanggal Mulai</label>
                            <input
                                type="date"
                                name="start_date"
                                value="{{ old('start_date', $banner->start_date?->format('Y-m-d')) }}"
                            >
                            @error('start_date')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Tanggal Berakhir</label>
                            <input
                                type="date"
                                name="end_date"
                                value="{{ old('end_date', $banner->end_date?->format('Y-m-d')) }}"
                            >
                            @error('end_date')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Urutan Banner</label>
                            <input
                                type="number"
                                name="sort_order"
                                min="0"
                                value="{{ old('sort_order', $banner->sort_order ?? 0) }}"
                            >
                            @error('sort_order')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Status Banner</label>
                            <div class="status-box">
                                <label>
                                    <input
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        {{ old('is_active', $banner->is_active) ? 'checked' : '' }}
                                    >
                                    Aktifkan banner
                                </label>
                                <div class="help">Banner aktif dapat ditampilkan sesuai periode yang ditentukan.</div>
                            </div>
                        </div>

                    </div>

                    <div class="actions">
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-light">
                            Batal
                        </a>

                        <button type="submit" class="btn">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</div>

<script>
    function previewImage(event) {
        const file = event.target.files[0];
        const previewBox = document.getElementById('previewBox');
        const preview = document.getElementById('imagePreview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            previewBox.style.display = 'flex';
        } else {
            previewBox.style.display = 'none';
        }
    }
</script>

</body>
</html>
