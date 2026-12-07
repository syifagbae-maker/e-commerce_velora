
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | VELORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito Sans', sans-serif;
            color: #40313d;
            background: linear-gradient(145deg, #fff3f8, #fbedf4, #fff8fb);
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        .top-bar {
            background: linear-gradient(90deg, #df8bad, #e9a3bd);
            color: white;
            text-align: center;
            padding: 10px;
            font-size: 11px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .header {
            background: #fffafdee;
            border-bottom: 1px solid #f0dce6;
        }

        .header-content {
            max-width: 1150px;
            margin: auto;
            padding: 18px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            font-weight: 700;
            color: #d9438e;
            letter-spacing: 2px;
        }

        .logo small {
            display: block;
            text-align: center;
            font-family: 'Nunito Sans', sans-serif;
            font-size: 8px;
            letter-spacing: 4px;
            color: #a66b89;
        }

        .back-link {
            color: #bd3d81;
            font-size: 13px;
            font-weight: 900;
        }

        .container {
            max-width: 1150px;
            margin: 38px auto 65px;
            padding: 0 20px;
        }

        .eyebrow {
            color: #bd4b88;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2px;
        }

        h1 {
            font-size: 30px;
            margin: 7px 0 25px;
            color: #3c2e39;
        }

        .alert {
            padding: 13px 16px;
            margin-bottom: 16px;
            border-radius: 9px;
            background: #fff0f5;
            color: #a92f6b;
            font-size: 13px;
        }

        .velora-toast {
            position: fixed;
            top: 22px;
            right: 22px;
            z-index: 99999;
            width: min(390px, calc(100vw - 32px));
            padding: 16px 19px;
            border-radius: 13px;
            background: #fff;
            border: 1px solid #f0c9dc;
            box-shadow: 0 12px 35px rgba(105, 47, 79, .18);
            color: #9f2865;
            font-size: 13px;
            font-weight: 800;
            line-height: 1.55;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            animation: veloraToastIn .25s ease-out;
        }

        .velora-toast.error {
            color: #a83245;
            border-color: #f0c3ca;
            background: #fff8f8;
        }

        .velora-toast .toast-icon {
            font-size: 18px;
            line-height: 1;
        }

        .velora-toast .toast-close {
            margin-left: auto;
            border: 0;
            background: transparent;
            color: inherit;
            font-size: 18px;
            cursor: pointer;
            line-height: 1;
        }

        @keyframes veloraToastIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 520px) {
            .velora-toast {
                top: 12px;
                right: 12px;
                width: calc(100vw - 24px);
            }
        }

        .cart-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            gap: 22px;
            align-items: start;
        }

        .panel {
            background: #ffffffed;
            border: 1px solid #f0dce6;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 24px #70415b0d;
        }

        .panel-title {
            padding: 19px 21px;
            border-bottom: 1px solid #f3e5ec;
            font-size: 15px;
            font-weight: 900;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 95px minmax(0, 1fr) auto;
            gap: 16px;
            align-items: center;
            padding: 18px 20px;
            border-bottom: 1px solid #f4e8ee;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .product-image {
            width: 95px;
            height: 105px;
            border-radius: 11px;
            background: linear-gradient(145deg, #fff4f9, #f7e5ef);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #dc80ad;
            font-size: 30px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 7px;
        }

        .product-name {
            font-size: 14px;
            font-weight: 900;
            color: #423440;
            margin: 5px 0;
        }

        .product-variant {
            color: #897a85;
            font-size: 12px;
        }

        .product-price {
            color: #c93681;
            font-size: 15px;
            font-weight: 900;
            margin-top: 7px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            margin-top: 11px;
            width: fit-content;
            border: 1px solid #e9cada;
            border-radius: 7px;
            overflow: hidden;
            background: white;
        }

        .quantity-control form {
            display: flex;
            margin: 0;
        }

        .quantity-control button {
            width: 31px;
            height: 30px;
            border: none;
            background: #fff0f6;
            color: #bd3d81;
            font-size: 18px;
            cursor: pointer;
        }

        .quantity-control button:hover {
            background: #f9dce9;
        }

        .quantity-control input {
            width: 38px;
            height: 30px;
            border: none;
            text-align: center;
            font-weight: 900;
            color: #493744;
            background: #fff;
        }

        .remove-button {
            border: none;
            background: none;
            color: #b17c96;
            font-size: 11px;
            font-weight: 800;
            margin-top: 9px;
            cursor: pointer;
        }

        .remove-button:hover {
            color: #d9438e;
        }

        .item-total {
            text-align: right;
            font-size: 14px;
            font-weight: 900;
            white-space: nowrap;
        }

        .summary {
            padding: 21px;
        }

        .summary h2 {
            font-size: 17px;
            margin-bottom: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 14px 0;
            font-size: 13px;
            color: #796b76;
        }

        .summary-total {
            border-top: 1px solid #f0dce6;
            padding-top: 17px;
            margin-top: 18px;
            font-size: 16px;
            font-weight: 900;
            color: #3c2e39;
        }

        .summary-total strong {
            color: #c93681;
        }

        /* CHECKOUT BUTTON */
        .checkout-button {
            display: block;
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            text-align: center;
            border: none;
            border-radius: 9px;
            background: linear-gradient(100deg, #df3e8b, #c62c7b);
            color: white;
            font-size: 13px;
            font-weight: 900;
            cursor: pointer;
            transition: .2s ease;
        }

        .checkout-button:hover {
            background: linear-gradient(100deg, #c93681, #ad236b);
            transform: translateY(-1px);
            box-shadow: 0 5px 14px #c9368133;
        }

        .continue-link {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #bd3d81;
            font-size: 12px;
            font-weight: 900;
        }

        .continue-link:hover {
            color: #d9438e;
            text-decoration: underline;
        }

        .summary-note {
            margin-top: 13px;
            color: #9a8994;
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
        }

        .empty-cart {
            padding: 60px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 48px;
            color: #dc80ad;
        }

        .empty-cart h2 {
            margin: 14px 0 7px;
            font-size: 21px;
        }

        .empty-cart p {
            margin-bottom: 22px;
            color: #81727d;
            font-size: 13px;
        }

        .shop-button {
            display: inline-block;
            padding: 12px 25px;
            border-radius: 25px;
            background: #d9438e;
            color: white;
            font-size: 12px;
            font-weight: 900;
        }

        footer {
            background: #55394e;
            color: #ead9e3;
            text-align: center;
            padding: 22px;
            font-size: 11px;
        }

        @media (max-width: 800px) {
            .cart-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 520px) {
            .container {
                margin-top: 25px;
                padding: 0 13px;
            }

            h1 {
                font-size: 25px;
            }

            .cart-item {
                grid-template-columns: 75px minmax(0, 1fr);
                gap: 12px;
                padding: 14px;
            }

            .product-image {
                width: 75px;
                height: 88px;
            }

            .item-total {
                grid-column: 2;
                text-align: left;
            }

            .logo {
                font-size: 25px;
            }

            .header-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- TOP BAR -->
    <div class="top-bar">
        ✦ VELORA BEAUTY — YOUR BEAUTY, YOUR WAY ✦
    </div>

    <!-- HEADER -->
    <header class="header">
        <div class="header-content">

            <a href="{{ route('home') }}" class="logo">
                ✦ VELORA
                <small>BEAUTY & CARE</small>
            </a>

            <a href="{{ route('home') }}" class="back-link">
                ← Lanjut Belanja
            </a>

        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="container">

        <div class="eyebrow">YOUR SHOPPING BAG</div>

        <h1>Keranjang Belanja ♡</h1>

        <!-- PESAN BERHASIL / GAGAL -->
        @php
            $cartSuccessMessage = session('success') ?? session('cart_success');
            $cartErrorMessage = session('error') ?? session('cart_error');
        @endphp

        @if($cartSuccessMessage)
            <div class="alert" role="status">
                {{ $cartSuccessMessage }}
            </div>

            <div class="velora-toast" id="velora-cart-toast" role="status" aria-live="polite">
                <span class="toast-icon">♡</span>
                <span>{{ $cartSuccessMessage }}</span>
                <button type="button" class="toast-close" aria-label="Tutup notifikasi"
                    onclick="document.getElementById('velora-cart-toast')?.remove()">×</button>
            </div>
        @endif

        @if($cartErrorMessage)
            <div class="alert" role="alert">
                {{ $cartErrorMessage }}
            </div>

            <div class="velora-toast error" id="velora-cart-toast" role="alert" aria-live="assertive">
                <span class="toast-icon">!</span>
                <span>{{ $cartErrorMessage }}</span>
                <button type="button" class="toast-close" aria-label="Tutup notifikasi"
                    onclick="document.getElementById('velora-cart-toast')?.remove()">×</button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>

            <div class="velora-toast error" id="velora-cart-toast" role="alert" aria-live="assertive">
                <span class="toast-icon">!</span>
                <span>
                    @foreach($errors->all() as $error)
                        {{ $error }}@if(!$loop->last) · @endif
                    @endforeach
                </span>
                <button type="button" class="toast-close" aria-label="Tutup notifikasi"
                    onclick="document.getElementById('velora-cart-toast')?.remove()">×</button>
            </div>
        @endif

        @if($cartItems->count() > 0)

            <div class="cart-layout">

                <!-- PRODUCT LIST -->
                <section class="panel">

                    <div class="panel-title">
                        Produk Pilihanmu ({{ $cartItems->count() }})
                    </div>

                    @foreach($cartItems as $item)

                        <article class="cart-item">

                            <!-- PRODUCT IMAGE -->
                            <div class="product-image">

                                @if($item->image)
                                    <img
                                        src="{{ asset('storage/' . $item->image) }}"
                                        alt="{{ $item->name }}"
                                    >
                                @else
                                    ♡
                                @endif

                            </div>

                            <!-- PRODUCT INFORMATION -->
                            <div>

                                <div class="product-name">
                                    {{ $item->name }}
                                </div>

                                <div class="product-variant">
                                    {{ $item->variant_name }}
                                    · SKU {{ $item->sku }}
                                </div>

                                <div class="product-price">
                                    Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                </div>

                                <!-- QUANTITY -->
                                <div class="quantity-control">

                                    <!-- DECREASE -->
                                    <form
                                        method="POST"
                                        action="{{ route('cart.update', $item->cart_item_id) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="quantity"
                                            value="{{ max(1, (int)$item->quantity - 1) }}"
                                        >

                                        <button type="submit" aria-label="Kurangi jumlah">−</button>
                                    </form>

                                    <input
                                        type="text"
                                        value="{{ $item->quantity }}"
                                        readonly
                                        aria-label="Jumlah produk"
                                    >

                                    <!-- INCREASE -->
                                    <form
                                        method="POST"
                                        action="{{ route('cart.update', $item->cart_item_id) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="hidden"
                                            name="quantity"
                                            value="{{ (int)$item->quantity + 1 }}"
                                        >

                                        <button type="submit" aria-label="Tambah jumlah">+</button>
                                    </form>

                                </div>

                                <!-- REMOVE PRODUCT -->
                                <form
                                    method="POST"
                                    action="{{ route('cart.remove', $item->cart_item_id) }}"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="remove-button"
                                        onclick="return confirm('Hapus produk ini dari keranjang?')"
                                    >
                                        Hapus produk
                                    </button>
                                </form>

                            </div>

                            <!-- TOTAL PRICE -->
                            <div class="item-total">
                                Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}
                            </div>

                        </article>

                    @endforeach

                </section>

                <!-- ORDER SUMMARY -->
                <aside class="panel">

                    <div class="summary">

                        <h2>Ringkasan Belanja</h2>

                        <div class="summary-row">
                            <span>Subtotal produk</span>

                            <strong>
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </strong>
                        </div>

                        <div class="summary-row">
                            <span>Ongkos kirim</span>
                            <span>Dihitung saat checkout</span>
                        </div>

                        <div class="summary-row summary-total">
                            <span>Total sementara</span>

                            <strong>
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </strong>
                        </div>

                        <!-- CHECKOUT BUTTON -->
                        <a
                            href="{{ route('checkout.index') }}"
                            class="checkout-button"
                        >
                            CHECKOUT
                        </a>

                        <!-- CONTINUE SHOPPING -->
                        <a
                            href="{{ route('home') }}"
                            class="continue-link"
                        >
                            ← LANJUT BELANJA
                        </a>

                        <p class="summary-note">
                            Lanjutkan ke checkout untuk mengisi alamat
                            dan informasi pengiriman pesananmu.
                        </p>

                    </div>

                </aside>

            </div>

        @else

            <!-- EMPTY CART -->
            <section class="panel empty-cart">

                <div class="empty-icon">♡</div>

                <h2>Keranjangmu masih kosong</h2>

                <p>
                    Yuk, temukan beauty essentials favoritmu di VELORA.
                </p>

                <a href="{{ route('home') }}" class="shop-button">
                    MULAI BELANJA
                </a>

            </section>

        @endif

    </main>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} VELORA Beauty & Care.
        Discover your beauty, define your confidence.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toast = document.getElementById('velora-cart-toast');

            if (toast) {
                window.setTimeout(function () {
                    toast.style.transition = 'opacity .35s ease, transform .35s ease';
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateY(-8px)';

                    window.setTimeout(function () {
                        toast.remove();
                    }, 380);
                }, 4500);
            }
        });
    </script>

</body>
</html>
