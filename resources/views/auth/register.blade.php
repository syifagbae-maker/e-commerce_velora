
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | VELORA Beauty</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --pink: #ed5b91;
            --pink-dark: #d9437c;
            --pink-light: #fff0f6;
            --ink: #211820;
            --muted: #81747c;
            --border: #f0dce5;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 10% 10%, #ffdce9 0, transparent 30%),
                radial-gradient(circle at 90% 85%, #f0ddff 0, transparent 28%),
                #fff8fb;
            min-height: 100vh;
            padding: 38px 18px;
        }

        .page {
            max-width: 1120px;
            margin: auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .brand {
            font-size: 30px;
            font-weight: 800;
            letter-spacing: 5px;
            color: var(--pink-dark);
        }

        .brand span {
            display: block;
            color: #8e7b85;
            font-size: 9px;
            letter-spacing: 4px;
            margin-top: 2px;
        }

        .top-link {
            font-size: 13px;
            color: var(--muted);
        }

        .top-link a {
            color: var(--pink-dark);
            font-weight: 800;
            text-decoration: none;
        }

        .register-card {
            display: grid;
            grid-template-columns: 340px 1fr;
            background: var(--white);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 22px 70px rgba(143, 64, 97, .12);
            border: 1px solid rgba(237, 91, 145, .10);
        }

        .visual {
            background: linear-gradient(155deg, #ffb8d2, #ed79a6 55%, #dba9e9);
            padding: 40px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .visual::before,
        .visual::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.16);
        }

        .visual::before {
            width: 240px;
            height: 240px;
            top: -90px;
            right: -90px;
        }

        .visual::after {
            width: 180px;
            height: 180px;
            bottom: -70px;
            left: -70px;
        }

        .visual-content {
            position: relative;
            z-index: 1;
        }

        .visual-label {
            display: inline-block;
            color: white;
            background: rgba(255,255,255,.23);
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 30px;
            padding: 8px 13px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 25px;
        }

        .visual h1 {
            color: #321c28;
            font-size: 36px;
            line-height: 1.18;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .visual p {
            color: #583342;
            line-height: 1.8;
            font-size: 13px;
        }

        .visual img {
            width: 100%;
            height: 245px;
            object-fit: cover;
            border-radius: 18px;
            margin-top: 35px;
            border: 5px solid rgba(255,255,255,.5);
            box-shadow: 0 15px 35px rgba(92, 36, 59, .15);
            position: relative;
            z-index: 1;
        }

        .visual-footer {
            position: relative;
            z-index: 1;
            color: #63384b;
            font-size: 11px;
            font-weight: 700;
            margin-top: 22px;
        }

        .form-area {
            padding: 42px 48px;
        }

        .form-heading {
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -.8px;
            margin-bottom: 8px;
        }

        .form-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 25px 0 18px;
        }

        .section-number {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            background: var(--pink-light);
            color: var(--pink-dark);
            display: grid;
            place-items: center;
            font-size: 13px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .section-heading h2 {
            font-size: 14px;
            font-weight: 800;
        }

        .section-heading p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #342831;
        }

        .required {
            color: var(--pink-dark);
        }

        input, textarea {
            width: 100%;
            border: 1px solid var(--border);
            background: #fffdfd;
            border-radius: 11px;
            padding: 13px 14px;
            font-family: inherit;
            font-size: 13px;
            color: var(--ink);
            outline: none;
            transition: .2s;
        }

        textarea {
            min-height: 95px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            border-color: var(--pink);
            background: white;
            box-shadow: 0 0 0 4px rgba(237,91,145,.10);
        }

        input::placeholder, textarea::placeholder {
            color: #b7aab1;
        }

        .password-note {
            font-size: 10px;
            color: var(--muted);
            margin-top: 6px;
        }

        .error-message {
            background: #fff0f1;
            border: 1px solid #f5cbd5;
            color: #b42f55;
            border-radius: 12px;
            padding: 14px 17px;
            margin-bottom: 20px;
            font-size: 12px;
            line-height: 1.8;
        }

        .info-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #fff4f8;
            border: 1px solid #f8dce8;
            border-radius: 12px;
            padding: 13px;
            color: #795366;
            font-size: 11px;
            line-height: 1.7;
            margin: 18px 0;
        }

        .info-icon {
            color: var(--pink-dark);
            font-size: 16px;
            font-weight: 800;
        }

        .register-button {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 16px;
            color: white;
            background: linear-gradient(100deg, #f0649a, #dc4381);
            font-family: inherit;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .5px;
            cursor: pointer;
            box-shadow: 0 9px 20px rgba(220,67,129,.22);
            transition: .2s;
        }

        .register-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 13px 25px rgba(220,67,129,.3);
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            color: var(--muted);
            font-size: 12px;
        }

        .login-link a {
            color: var(--pink-dark);
            font-weight: 800;
            text-decoration: none;
        }

        .bottom-note {
            text-align: center;
            color: #a6979e;
            font-size: 10px;
            margin-top: 22px;
        }

        @media(max-width: 850px) {
            .register-card {
                grid-template-columns: 1fr;
                max-width: 650px;
                margin: auto;
            }

            .visual {
                display: none;
            }

            .form-area {
                padding: 35px 30px;
            }
        }

        @media(max-width: 520px) {
            body {
                padding: 20px 12px;
            }

            .topbar {
                margin-bottom: 18px;
            }

            .brand {
                font-size: 25px;
            }

            .top-link {
                font-size: 11px;
            }

            .form-area {
                padding: 28px 20px;
            }

            .form-heading {
                font-size: 25px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group.full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <div class="topbar">
        <div class="brand">
            VELORA
            <span>BEAUTY & SKINCARE</span>
        </div>

        <div class="top-link">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk</a>
        </div>
    </div>

    <div class="register-card">

        <aside class="visual">
            <div class="visual-content">
                <div class="visual-label">WELCOME TO VELORA</div>

                <h1>Your Beauty Journey Starts Here.</h1>

                <p>
                    Temukan produk kecantikan favoritmu dan nikmati
                    pengalaman belanja yang lebih mudah bersama VELORA.
                </p>

                <img
                    src="https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?w=800"
                    alt="Beauty skincare products"
                >
            </div>

            <div class="visual-footer">
                BEAUTY, CARE & CONFIDENCE — VELORA
            </div>
        </aside>


        <main class="form-area">

            <h1 class="form-heading">Buat Akun Baru</h1>

            <p class="form-description">
                Daftar sekarang dan lengkapi alamat pengirimanmu
                agar belanja berikutnya lebih praktis.
            </p>

            @if ($errors->any())
                <div class="error-message">
                    <strong>Periksa kembali data kamu:</strong>

                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif


            <form action="{{ route('register') }}" method="POST">
                @csrf

                <!-- DATA AKUN -->
                <div class="section-heading">
                    <div class="section-number">01</div>
                    <div>
                        <h2>Informasi Akun</h2>
                        <p>Data untuk masuk ke akun VELORA</p>
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-group full">
                        <label for="name">
                            Nama Lengkap <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">
                            Alamat Email <span class="required">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="email"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="phone">
                            Nomor WhatsApp <span class="required">*</span>
                        </label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="08xxxxxxxxxx"
                            autocomplete="tel"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">
                            Password <span class="required">*</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                        <div class="password-note">
                            Minimal 8 karakter.
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">
                            Konfirmasi Password <span class="required">*</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            minlength="8"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                </div>


                <!-- DATA ALAMAT -->
                <div class="section-heading">
                    <div class="section-number">02</div>
                    <div>
                        <h2>Alamat Pengiriman</h2>
                        <p>Alamat utama untuk menerima pesanan</p>
                    </div>
                </div>

                <div class="form-grid">

                    <div class="form-group">
                        <label for="recipient_name">
                            Nama Penerima <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="recipient_name"
                            name="recipient_name"
                            value="{{ old('recipient_name', old('name')) }}"
                            placeholder="Nama penerima paket"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="address_phone">
                            Nomor HP Penerima <span class="required">*</span>
                        </label>
                        <input
                            type="tel"
                            id="address_phone"
                            name="address_phone"
                            value="{{ old('address_phone', old('phone')) }}"
                            placeholder="08xxxxxxxxxx"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="province">
                            Provinsi <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="province"
                            name="province"
                            value="{{ old('province') }}"
                            placeholder="Contoh: Jawa Barat"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="city">
                            Kota / Kabupaten <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="city"
                            name="city"
                            value="{{ old('city') }}"
                            placeholder="Masukkan kota atau kabupaten"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="district">
                            Kecamatan <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="district"
                            name="district"
                            value="{{ old('district') }}"
                            placeholder="Masukkan kecamatan"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="postal_code">
                            Kode Pos <span class="required">*</span>
                        </label>
                        <input
                            type="text"
                            id="postal_code"
                            name="postal_code"
                            value="{{ old('postal_code') }}"
                            placeholder="Contoh: 15560"
                            required
                        >
                    </div>

                    <div class="form-group full">
                        <label for="full_address">
                            Alamat Lengkap <span class="required">*</span>
                        </label>
                        <textarea
                            id="full_address"
                            name="full_address"
                            placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, patokan rumah, dan detail lainnya"
                            required
                        >{{ old('full_address') }}</textarea>
                    </div>

                </div>


                <div class="info-box">
                    <div class="info-icon">✓</div>
                    <div>
                        Alamat ini akan otomatis disimpan sebagai alamat
                        utama akun VELORA kamu. Kamu dapat mengelola alamat
                        lainnya setelah fitur pengaturan alamat tersedia.
                    </div>
                </div>


                <button type="submit" class="register-button">
                    BUAT AKUN & MULAI BELANJA
                </button>

            </form>

            <div class="login-link">
                Sudah punya akun VELORA?
                <a href="{{ route('login') }}">Masuk sekarang</a>
            </div>

            <div class="bottom-note">
                © {{ date('Y') }} VELORA Beauty. All rights reserved.
            </div>

        </main>

    </div>

</div>

<script>
    // Otomatis isi nama penerima dari nama akun,
    // jika nama penerima belum diisi.
    const nameInput = document.getElementById('name');
    const recipientInput = document.getElementById('recipient_name');

    nameInput.addEventListener('input', function () {
        if (!recipientInput.value) {
            recipientInput.value = this.value;
        }
    });

    // Otomatis isi nomor penerima dari nomor WhatsApp akun.
    const phoneInput = document.getElementById('phone');
    const addressPhoneInput = document.getElementById('address_phone');

    phoneInput.addEventListener('input', function () {
        if (!addressPhoneInput.value) {
            addressPhoneInput.value = this.value;
        }
    });
</script>

</body>
</html>
