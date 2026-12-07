
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | VELORA Beauty</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Nunito Sans', sans-serif;
            background: #fff5f9;
            color: #493744;
        }

        a { text-decoration: none; color: inherit; }

        .topbar {
            background: linear-gradient(90deg,#dc83aa,#e9a4bf);
            padding: 10px;
            color: white;
            text-align: center;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1.5px;
        }

        header {
            background: white;
            border-bottom: 1px solid #f2e2e9;
        }

        .header-inner {
            max-width: 1160px;
            margin: auto;
            padding: 17px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-family: 'Playfair Display',serif;
            color: #d9438e;
            font-size: 31px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .logo small {
            display: block;
            text-align: center;
            color: #a77a91;
            font-family: 'Nunito Sans',sans-serif;
            font-size: 8px;
            letter-spacing: 4px;
        }

        .back-link {
            font-size: 13px;
            color: #bd3d81;
            font-weight: 900;
        }

        .container {
            max-width: 1160px;
            margin: 38px auto 65px;
            padding: 0 20px;
        }

        .eyebrow {
            color: #c34c88;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        h1 {
            font-size: 30px;
            margin: 7px 0 10px;
            color: #42323f;
        }

        .subtitle {
            color: #988592;
            font-size: 13px;
            margin-bottom: 27px;
        }

        .steps {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 28px;
            font-size: 12px;
            font-weight: 800;
            color: #bd3d81;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .step-number {
            width: 27px;
            height: 27px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #d9438e;
            color: white;
        }

        .step-line {
            width: 45px;
            height: 1px;
            background: #e7c6d6;
        }

        .layout {
            display: grid;
            grid-template-columns: minmax(0,1fr) 365px;
            gap: 23px;
            align-items: start;
        }

        .left-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .card {
            background: white;
            border: 1px solid #f0dce6;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(110,55,82,.045);
            overflow: hidden;
        }

        .card-heading {
            padding: 19px 22px;
            border-bottom: 1px solid #f4e7ed;
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 15px;
            font-weight: 900;
        }

        .heading-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            background: #fff0f6;
            border-radius: 10px;
            color: #d9438e;
            font-size: 17px;
        }

        .card-body { padding: 22px; }

        .form-group { margin-bottom: 16px; }

        label {
            display: block;
            font-size: 12px;
            font-weight: 900;
            margin-bottom: 8px;
            color: #604b59;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #ead8e2;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            color: #493744;
            background: #fffdfd;
            outline: none;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #d9438e;
            box-shadow: 0 0 0 3px rgba(217,67,142,.09);
        }

        textarea { min-height: 85px; resize: vertical; }

        .address-note {
            padding: 12px 14px;
            border-radius: 9px;
            background: #fff5f9;
            color: #a2768e;
            font-size: 11px;
            line-height: 1.7;
        }

        .address-option {
            border: 1px solid #eddae4;
            border-radius: 11px;
            padding: 15px;
            margin-bottom: 11px;
            cursor: pointer;
        }

        .address-option:has(input:checked) {
            border-color: #d9438e;
            background: #fff6fa;
        }

        .address-option label {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin: 0;
            cursor: pointer;
        }

        .address-option input {
            width: 16px;
            height: 16px;
            margin-top: 3px;
            accent-color: #d9438e;
        }

        .address-details { flex: 1; line-height: 1.7; }

        .address-details strong {
            font-size: 13px;
        }

        .address-details small {
            display: block;
            font-size: 11px;
            color: #988592;
            font-weight: 500;
        }

        .default-badge {
            display: inline-block;
            color: #d9438e;
            background: #fff0f6;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 9px;
            margin-left: 5px;
        }

        .add-address {
            display: block;
            width: 100%;
            padding: 12px;
            border: 1px dashed #d9438e;
            border-radius: 10px;
            background: #fff8fb;
            color: #c43b82;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            margin-top: 14px;
        }

        .new-address {
            display: none;
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid #f0dce6;
        }

        .new-address.show { display: block; }

        .choice-list {
            display: grid;
            gap: 11px;
        }

        .choice {
            border: 1px solid #eddae4;
            border-radius: 11px;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .choice:has(input:checked) {
            border-color: #d9438e;
            background: #fff6fa;
        }

        .choice input {
            width: 16px;
            height: 16px;
            accent-color: #d9438e;
        }

        .choice-icon {
            width: 37px;
            height: 37px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            background: #fff0f6;
            color: #d9438e;
            font-size: 18px;
            flex-shrink: 0;
        }

        .choice-info { flex: 1; }

        .choice-info strong {
            display: block;
            font-size: 13px;
        }

        .choice-info small {
            color: #988592;
            font-size: 11px;
        }

        .summary { padding: 21px; }

        .summary h2 {
            font-size: 17px;
            margin-bottom: 17px;
        }

        .product {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #f3e7ed;
        }

        .product-image {
            width: 57px;
            height: 62px;
            border-radius: 9px;
            background: #fff0f6;
            display: grid;
            place-items: center;
            color: #d77da7;
            font-size: 23px;
            flex-shrink: 0;
        }

        .product-info { flex: 1; min-width: 0; }

        .product-info strong {
            display: block;
            font-size: 12px;
            line-height: 1.5;
        }

        .product-info small {
            display: block;
            color: #988592;
            font-size: 10px;
            margin-top: 4px;
        }

        .product-price {
            font-size: 12px;
            font-weight: 900;
            white-space: nowrap;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 15px 0;
            font-size: 12px;
            color: #8d7b87;
        }

        .summary-row strong { color: #493744; }

        .total-row {
            padding-top: 17px;
            border-top: 1px solid #eedde6;
            font-size: 15px;
            font-weight: 900;
        }

        .total-row strong {
            color: #d13d87;
            font-size: 19px;
        }

        .place-order {
            width: 100%;
            border: 0;
            border-radius: 9px;
            padding: 15px;
            margin-top: 20px;
            background: linear-gradient(100deg,#e34593,#c72d7e);
            color: white;
            font-size: 13px;
            font-weight: 900;
            cursor: pointer;
        }

        .place-order:hover {
            background: linear-gradient(100deg,#ca367e,#ae246b);
        }

        .secure-note {
            text-align: center;
            color: #a18c98;
            font-size: 10px;
            line-height: 1.7;
            margin-top: 13px;
        }

        .back-cart {
            display: block;
            text-align: center;
            color: #bd3d81;
            font-size: 12px;
            font-weight: 900;
            margin-top: 16px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.7;
        }

        .alert-error {
            background: #fff0f1;
            color: #bd3458;
        }

        .alert-success {
            background: #f0fff5;
            color: #247747;
        }

        .error-message {
            color: #bd3458;
            font-size: 11px;
            margin-top: 5px;
        }

        footer {
            background: #55394e;
            color: #ead9e3;
            text-align: center;
            padding: 22px;
            font-size: 11px;
        }

        @media(max-width:850px) {
            .layout { grid-template-columns: 1fr; }
        }

        @media(max-width:520px) {
            .container { padding: 0 13px; margin-top: 25px; }
            h1 { font-size: 25px; }
            .steps { gap: 6px; font-size: 10px; }
            .step-line { width: 15px; }
            .header-inner { padding: 15px; }
            .logo { font-size: 26px; }
            .choice { flex-wrap: wrap; }
        }
    </style>
</head>

<body>

<div class="topbar">
    ✦ VELORA BEAUTY — YOUR BEAUTY, YOUR WAY ✦
</div>

<header>
    <div class="header-inner">
        <a href="{{ route('home') }}" class="logo">
            ✦ VELORA
            <small>BEAUTY & CARE</small>
        </a>

        <a href="{{ route('cart.index') }}" class="back-link">
            ← Kembali ke Keranjang
        </a>
    </div>
</header>

<main class="container">

    <div class="eyebrow">SECURE CHECKOUT</div>
    <h1>Selesaikan Pesananmu ♡</h1>
    <p class="subtitle">
        Sedikit lagi, beauty essentials favoritmu siap dikirim!
    </p>

    <div class="steps">
        <div class="step">
            <span class="step-number">1</span> Keranjang
        </div>
        <span class="step-line"></span>
        <div class="step">
            <span class="step-number">2</span> Checkout
        </div>
        <span class="step-line"></span>
        <div class="step">
            <span class="step-number" style="background:#ead9e3;color:#98788b;">3</span>
            Selesai
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali data checkout:</strong>
            <ul style="padding-left:18px;margin-top:7px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $hasAddress = isset($addresses) && $addresses->isNotEmpty();
        $hasItems = isset($cartItems) && $cartItems->isNotEmpty();

        $defaultAddress = $hasAddress
            ? ($addresses->firstWhere('is_default', 1) ?? $addresses->first())
            : null;
    @endphp

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf

        <div class="layout">

            <div class="left-column">

                <!-- ALAMAT PENGIRIMAN -->

                <section class="card">

                    <div class="card-heading">
                        <span class="heading-icon">⌖</span>
                        Alamat Pengiriman
                    </div>

                    <div class="card-body">

                        <p class="address-note" style="margin-bottom:17px;">
                            Pilih alamat tersimpan atau tambahkan alamat pengiriman baru.
                        </p>

                        @if($hasAddress)

                            @foreach($addresses as $address)

                                <div class="address-option">
                                    <label>
                                        <input
                                            type="radio"
                                            name="address_id"
                                            value="{{ $address->id }}"
                                            {{ (string) old('address_id', $defaultAddress->id) === (string) $address->id ? 'checked' : '' }}
                                            class="saved-address"
                                        >

                                        <span class="address-details">
                                            <strong>
                                                {{ $address->recipient_name }}

                                                @if($address->is_default)
                                                    <span class="default-badge">Alamat utama</span>
                                                @endif
                                            </strong>

                                            <small>{{ $address->phone }}</small>

                                            <small>
                                                {{ $address->full_address }},
                                                {{ $address->district }},
                                                {{ $address->city }},
                                                {{ $address->province }},
                                                {{ $address->postal_code }}
                                            </small>
                                        </span>
                                    </label>
                                </div>

                            @endforeach

                        @else

                            <div class="address-note">
                                Belum ada alamat tersimpan. Tambahkan alamat baru di bawah.
                            </div>

                        @endif

                        <button type="button" class="add-address" id="showAddress">
                            + TAMBAHKAN ALAMAT BARU
                        </button>

                        <div class="new-address" id="newAddress">

                            <div class="form-group">
                                <label for="new_recipient_name">Nama Penerima *</label>
                                <input
                                    type="text"
                                    name="new_recipient_name"
                                    id="new_recipient_name"
                                    value="{{ old('new_recipient_name') }}"
                                    placeholder="Nama lengkap penerima"
                                >
                            </div>

                            <div class="form-group">
                                <label for="new_phone">Nomor Telepon *</label>
                                <input
                                    type="tel"
                                    name="new_phone"
                                    id="new_phone"
                                    value="{{ old('new_phone') }}"
                                    placeholder="08xxxxxxxxxx"
                                >
                            </div>

                            <div class="form-group">
                                <label for="new_province">Provinsi *</label>
                                <input
                                    type="text"
                                    name="new_province"
                                    id="new_province"
                                    value="{{ old('new_province') }}"
                                    placeholder="Nama provinsi"
                                >
                            </div>

                            <div class="form-group">
                                <label for="new_city">Kota / Kabupaten *</label>
                                <input
                                    type="text"
                                    name="new_city"
                                    id="new_city"
                                    value="{{ old('new_city') }}"
                                    placeholder="Nama kota atau kabupaten"
                                >
                            </div>

                            <div class="form-group">
                                <label for="new_district">Kecamatan *</label>
                                <input
                                    type="text"
                                    name="new_district"
                                    id="new_district"
                                    value="{{ old('new_district') }}"
                                    placeholder="Nama kecamatan"
                                >
                            </div>

                            <div class="form-group">
                                <label for="new_postal_code">Kode Pos *</label>
                                <input
                                    type="text"
                                    name="new_postal_code"
                                    id="new_postal_code"
                                    value="{{ old('new_postal_code') }}"
                                    placeholder="Kode pos"
                                >
                            </div>

                            <div class="form-group">
                                <label for="new_full_address">Alamat Lengkap *</label>
                                <textarea
                                    name="new_full_address"
                                    id="new_full_address"
                                    placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, dan detail lainnya"
                                >{{ old('new_full_address') }}</textarea>
                            </div>

                            <div class="address-note">
                                Alamat baru akan disimpan ke akun VELORA kamu saat pesanan berhasil dibuat.
                            </div>

                        </div>

                    </div>
                </section>

                <!-- PENGIRIMAN -->

                <section class="card">

                    <div class="card-heading">
                        <span class="heading-icon">♧</span>
                        Metode Pengiriman
                    </div>

                    <div class="card-body">

                        <div class="choice-list">

                            <label class="choice">
                                <input type="radio" name="courier" value="JNE"
                                    {{ old('courier', 'JNE') === 'JNE' ? 'checked' : '' }} required>
                                <span class="choice-icon">♧</span>
                                <span class="choice-info">
                                    <strong>JNE</strong>
                                    <small>Kurir pengiriman JNE</small>
                                </span>
                            </label>

                            <label class="choice">
                                <input type="radio" name="courier" value="J&T Express"
                                    {{ old('courier') === 'J&T Express' ? 'checked' : '' }}>
                                <span class="choice-icon">✦</span>
                                <span class="choice-info">
                                    <strong>J&T Express</strong>
                                    <small>Kurir pengiriman J&T</small>
                                </span>
                            </label>

                            <label class="choice">
                                <input type="radio" name="courier" value="SiCepat"
                                    {{ old('courier') === 'SiCepat' ? 'checked' : '' }}>
                                <span class="choice-icon">♡</span>
                                <span class="choice-info">
                                    <strong>SiCepat</strong>
                                    <small>Kurir pengiriman SiCepat</small>
                                </span>
                            </label>

                        </div>

                        <div class="form-group" style="margin-top:18px;">
                            <label for="service">Layanan Pengiriman *</label>

                            <select name="service" id="service" required>
                                <option value="Regular" {{ old('service', 'Regular') === 'Regular' ? 'selected' : '' }}>
                                    Regular Delivery
                                </option>
                                <option value="Express" {{ old('service') === 'Express' ? 'selected' : '' }}>
                                    Express Delivery
                                </option>
                            </select>
                        </div>

                        <p class="address-note">
                            Ongkos kirim sementara Rp10.000. Tarif belum dihitung berdasarkan lokasi atau layanan kurir sebenarnya.
                        </p>

                    </div>
                </section>

                <!-- PEMBAYARAN -->

                <section class="card">

                    <div class="card-heading">
                        <span class="heading-icon">♡</span>
                        Metode Pembayaran
                    </div>

                    <div class="card-body">

                        <div class="choice-list">

                            <label class="choice">
                                <input type="radio" name="payment_method" value="bank_transfer"
                                    {{ old('payment_method', 'bank_transfer') === 'bank_transfer' ? 'checked' : '' }} required>
                                <span class="choice-icon">▤</span>
                                <span class="choice-info">
                                    <strong>Transfer Bank</strong>
                                    <small>Pembayaran melalui transfer bank</small>
                                </span>
                            </label>

                            <label class="choice">
                                <input type="radio" name="payment_method" value="ewallet"
                                    {{ old('payment_method') === 'ewallet' ? 'checked' : '' }}>
                                <span class="choice-icon">▣</span>
                                <span class="choice-info">
                                    <strong>E-Wallet</strong>
                                    <small>Pembayaran melalui dompet digital</small>
                                </span>
                            </label>

                            <label class="choice">
                                <input type="radio" name="payment_method" value="midtrans"
                                    {{ old('payment_method') === 'midtrans' ? 'checked' : '' }}>
                                <span class="choice-icon">✧</span>
                                <span class="choice-info">
                                    <strong>Midtrans</strong>
                                    <small>Gateway pembayaran belum diaktifkan</small>
                                </span>
                            </label>

                        </div>

                        <p class="address-note" style="margin-top:15px;">
                            Pilihan pembayaran akan dicatat dengan status pending. Pembayaran otomatis membutuhkan integrasi gateway.
                        </p>

                    </div>
                </section>

                <!-- CATATAN PESANAN -->

                <section class="card">

                    <div class="card-heading">
                        <span class="heading-icon">✎</span>
                        Catatan Pesanan
                    </div>

                    <div class="card-body">
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="notes">Catatan tambahan (opsional)</label>
                            <textarea
                                name="notes"
                                id="notes"
                                placeholder="Contoh: Mohon dikemas dengan rapi."
                            >{{ old('notes') }}</textarea>
                        </div>
                    </div>

                </section>

            </div>

            <!-- RINGKASAN PESANAN -->

            <aside class="card">

                <div class="summary">

                    <h2>Ringkasan Pesanan</h2>

                    @forelse($cartItems as $item)

                        <div class="product">

                            <div class="product-image">♡</div>

                            <div class="product-info">
                                <strong>{{ $item->name }}</strong>
                                <small>
                                    {{ $item->variant_name }}
                                    · {{ $item->quantity }} item
                                </small>
                            </div>

                            <div class="product-price">
                                Rp {{ number_format(
                                    $item->unit_price * $item->quantity,
                                    0, ',', '.'
                                ) }}
                            </div>

                        </div>

                    @empty

                        <div class="empty">
                            Keranjang masih kosong.
                        </div>

                    @endforelse

                    @if($hasItems)

                        <div class="summary-row">
                            <span>Subtotal Produk</span>
                            <strong>
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="summary-row">
                            <span>Diskon</span>
                            <strong>Rp 0</strong>
                        </div>

                        <div class="summary-row">
                            <span>Ongkos Kirim</span>
                            <strong>Rp 10.000</strong>
                        </div>

                        <div class="summary-row total-row">
                            <span>Total Pembayaran</span>
                            <strong>
                                Rp {{ number_format($subtotal + 10000, 0, ',', '.') }}
                            </strong>
                        </div>

                        <button
                            type="submit"
                            class="place-order"
                            onclick="return confirm('Apakah kamu yakin ingin membuat pesanan ini?')"
                        >
                            BUAT PESANAN
                        </button>

                        <p class="secure-note">
                            ♡ Pastikan alamat dan pesanan sudah benar sebelum melanjutkan.
                        </p>

                    @endif

                    <a href="{{ route('cart.index') }}" class="back-cart">
                        ← KEMBALI KE KERANJANG
                    </a>

                </div>

            </aside>

        </div>

    </form>

</main>

<footer>
    © {{ date('Y') }} VELORA Beauty & Care.
    Discover your beauty, define your confidence.
</footer>

<script>
    const addressButton = document.getElementById('showAddress');
    const addressForm = document.getElementById('newAddress');

    addressButton.addEventListener('click', function () {
        addressForm.classList.toggle('show');

        if (addressForm.classList.contains('show')) {
            addressButton.textContent = '− TUTUP FORM ALAMAT BARU';

            document.querySelectorAll('.saved-address').forEach(function (radio) {
                radio.checked = false;
                radio.required = false;
            });

            document.getElementById('new_recipient_name').required = true;
            document.getElementById('new_phone').required = true;
            document.getElementById('new_province').required = true;
            document.getElementById('new_city').required = true;
            document.getElementById('new_district').required = true;
            document.getElementById('new_postal_code').required = true;
            document.getElementById('new_full_address').required = true;
        } else {
            addressButton.textContent = '+ TAMBAHKAN ALAMAT BARU';

            document.querySelectorAll('.saved-address').forEach(function (radio) {
                radio.required = true;
            });

            [
                'new_recipient_name',
                'new_phone',
                'new_province',
                'new_city',
                'new_district',
                'new_postal_code',
                'new_full_address'
            ].forEach(function (id) {
                document.getElementById(id).required = false;
            });
        }
    });

    @if(old('new_recipient_name'))
        addressButton.click();
    @endif
</script>

</body>
</html>
