
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | VELORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            color: #171217;
            background:
                radial-gradient(circle at top left, #f8dce8, transparent 38%),
                linear-gradient(135deg, #fff0f5, #f9e5ed, #fceff4);
        }

        .topbar {
            height: 72px;
            background: rgba(255,255,255,.94);
            border-bottom: 1px solid #f0d9e3;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 6%;
            box-shadow: 0 3px 15px rgba(94,35,59,.04);
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: 3px;
            color: #8e1748;
        }

        .admin-label {
            color: #34232c;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .container {
            max-width: 1100px;
            margin: 38px auto;
            padding: 0 22px;
        }

        .breadcrumb {
            color: #66545e;
            margin-bottom: 14px;
            font-weight: 600;
        }

        .breadcrumb a {
            color: #8e1748;
            text-decoration: none;
            font-weight: 700;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            font-size: 26px;
            font-weight: 800;
            color: #171217;
            margin: 0 0 6px;
        }

        .subtitle {
            color: #66545e;
            font-size: 12px;
            font-weight: 500;
        }

        .back-button {
            color: #831b49;
            border: 1px solid #ebcbd9;
            background: #fff;
            padding: 11px 16px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: 700;
            transition: .2s;
        }

        .back-button:hover { background: #fff0f5; }

        .form-card {
            background: #fff;
            border: 1px solid #f0dce5;
            border-radius: 16px;
            padding: 29px;
            margin-bottom: 21px;
            box-shadow: 0 8px 28px rgba(94,35,59,.07);
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 6px;
        }

        .section-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: #f9e5ed;
            color: #8e1748;
            font-size: 17px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            color: #171217;
        }

        .section-description {
            color: #66545e;
            font-size: 11px;
            font-weight: 500;
            margin: 0 0 23px 50px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 19px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full { grid-column: 1 / -1; }

        label {
            font-weight: 700;
            color: #211a1f;
            font-size: 12px;
        }

        .required { color: #c02f63; }

        input, select, textarea {
            width: 100%;
            border: 1px solid #e8d8e0;
            border-radius: 9px;
            padding: 12px 13px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 500;
            color: #171217;
            background: #fffafd;
            outline: none;
        }

        input, select { min-height: 44px; }

        input:focus, select:focus, textarea:focus {
            border-color: #a83f6c;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(168,63,108,.10);
        }

        input::placeholder, textarea::placeholder {
            color: #a4979e;
            font-weight: 400;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .help {
            font-size: 10px;
            color: #76636d;
            font-weight: 500;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 19px;
            background: #fff0f2;
            border: 1px solid #f3ccd7;
            color: #a52c46;
            font-weight: 600;
        }

        .check-row {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            margin-top: 5px;
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 9px;
            background: #fff6f9;
            border: 1px solid #f0dce5;
            padding: 11px 14px;
            border-radius: 9px;
        }

        .check-item input {
            width: 16px;
            min-height: 16px;
            height: 16px;
            accent-color: #8e1748;
        }

        .check-item label {
            font-weight: 600;
            cursor: pointer;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 11px;
            margin: 25px 0 50px;
        }

        .cancel-button, .submit-button {
            border-radius: 9px;
            padding: 13px 21px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: .2s;
        }

        .cancel-button {
            background: white;
            border: 1px solid #e8d8e0;
            color: #34232c;
        }

        .cancel-button:hover { background: #fff4f8; }

        .submit-button {
            border: none;
            color: white;
            background: linear-gradient(135deg, #a83f6c, #831b49);
            box-shadow: 0 5px 14px rgba(132,23,72,.18);
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(132,23,72,.23);
        }

        @media(max-width: 650px) {
            .form-grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .form-card { padding: 20px; }
            .container { padding: 0 14px; }
            .topbar { padding: 0 18px; }
            .admin-label { font-size: 9px; }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="logo">VELORA.</div>
    <div class="admin-label">ADMINISTRATION PANEL</div>
</header>

<main class="container">

    <div class="breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        /
        <a href="{{ route('admin.products.index') }}">Produk</a>
        / Tambah Produk
    </div>

    <div class="page-heading">
        <div>
            <h1>Tambah Produk</h1>
            <p class="subtitle">
                Lengkapi informasi produk baru untuk katalog VELORA.
            </p>
        </div>

        <a href="{{ route('admin.products.index') }}" class="back-button">
            <i class="bi bi-arrow-left"></i> Kembali ke Produk
        </a>
    </div>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul style="padding-left:20px;margin-top:8px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <section class="form-card">
            <div class="section-heading">
                <div class="section-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="section-title">Informasi Produk</div>
            </div>

            <p class="section-description">
                Masukkan identitas dan informasi dasar produk.
            </p>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Nama Produk <span class="required">*</span></label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           placeholder="Contoh: Glow Serum Vitamin C"
                           required>
                </div>

                <div class="form-group">
                    <label>Kategori <span class="required">*</span></label>
                    <select name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Brand</label>
                    <select name="brand_id">
                        <option value="">Pilih brand</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}"
                                @selected(old('brand_id') == $brand->id)>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>SKU Produk</label>
                    <input type="text" name="sku"
                           value="{{ old('sku') }}"
                           placeholder="Contoh: VLR-SRM-001">
                </div>

                <div class="form-group">
                    <label>Berat Produk (gram)</label>
                    <input type="number" name="weight"
                           value="{{ old('weight', 0) }}"
                           min="0" placeholder="Contoh: 100">
                </div>

                <div class="form-group full">
                    <label>Deskripsi Produk</label>
                    <textarea name="description"
                              placeholder="Jelaskan detail produk...">{{ old('description') }}</textarea>
                </div>

                <div class="form-group full">
                    <label>Kandungan / Ingredients</label>
                    <textarea name="ingredients"
                              placeholder="Tuliskan kandungan produk...">{{ old('ingredients') }}</textarea>
                </div>

                <div class="form-group full">
                    <label>Cara Penggunaan</label>
                    <textarea name="how_to_use"
                              placeholder="Tuliskan cara penggunaan produk...">{{ old('how_to_use') }}</textarea>
                </div>

            </div>
        </section>

        <section class="form-card">
            <div class="section-heading">
                <div class="section-icon">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div class="section-title">Harga dan Stok</div>
            </div>

            <p class="section-description">
                Atur harga jual dan varian pertama produk.
            </p>

            <div class="form-grid">

                <div class="form-group">
                    <label>Harga Produk <span class="required">*</span></label>
                    <input type="number" name="price"
                           value="{{ old('price') }}"
                           min="0" step="0.01"
                           placeholder="Contoh: 150000" required>
                </div>

                <div class="form-group">
                    <label>Harga Diskon</label>
                    <input type="number" name="discount_price"
                           value="{{ old('discount_price') }}"
                           min="0" step="0.01"
                           placeholder="Opsional">
                    <span class="help">
                        Kosongkan jika produk tidak memiliki diskon.
                    </span>
                </div>

                <div class="form-group">
                    <label>Nama Varian <span class="required">*</span></label>
                    <input type="text" name="variant_name"
                           value="{{ old('variant_name', 'Default') }}"
                           placeholder="Contoh: 30 ml / Shade 01" required>
                </div>

                <div class="form-group">
                    <label>SKU Varian <span class="required">*</span></label>
                    <input type="text" name="variant_sku"
                           value="{{ old('variant_sku') }}"
                           placeholder="Contoh: VLR-SRM-001-30ML" required>
                </div>

                <div class="form-group">
                    <label>Harga Varian <span class="required">*</span></label>
                    <input type="number" name="variant_price"
                           value="{{ old('variant_price') }}"
                           min="0" step="0.01"
                           placeholder="Contoh: 150000" required>
                </div>

                <div class="form-group">
                    <label>Stok Awal <span class="required">*</span></label>
                    <input type="number" name="stock"
                           value="{{ old('stock', 0) }}"
                           min="0" placeholder="Contoh: 50" required>
                </div>

            </div>
        </section>

        <section class="form-card">
            <div class="section-heading">
                <div class="section-icon">
                    <i class="bi bi-image"></i>
                </div>
                <div class="section-title">Foto dan Status Produk</div>
            </div>

            <p class="section-description">
                Unggah foto utama dan tentukan status produk.
            </p>

            <div class="form-grid">

                <div class="form-group full">
                    <label>Foto Produk</label>
                    <input type="file" name="image"
                           accept=".jpg,.jpeg,.png,.webp">
                    <span class="help">
                        Format JPG, PNG, atau WEBP. Maksimal 2 MB.
                    </span>
                </div>

                <div class="form-group full">
                    <label>Status Produk</label>

                    <div class="check-row">
                        <div class="check-item">
                            <input type="checkbox" name="is_active"
                                   value="1" id="is_active"
                                   @checked(old('is_active', '1') == '1')>
                            <label for="is_active">Produk aktif</label>
                        </div>

                        <div class="check-item">
                            <input type="checkbox" name="is_featured"
                                   value="1" id="is_featured"
                                   @checked(old('is_featured') == '1')>
                            <label for="is_featured">Produk unggulan</label>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <div class="form-actions">
            <a href="{{ route('admin.products.index') }}"
               class="cancel-button">
                Batal
            </a>

            <button type="submit" class="submit-button">
                <i class="bi bi-check2-circle"></i>
                Simpan Produk
            </button>
        </div>

    </form>
</main>

</body>
</html>
