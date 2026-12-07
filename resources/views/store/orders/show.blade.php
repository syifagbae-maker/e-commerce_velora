
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | VELORA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff7fb;
            color: #40333b;
            font-family: Arial, sans-serif;
        }

        header {
            background: white;
            padding: 20px 7%;
            border-bottom: 1px solid #f4dce8;
        }

        .logo {
            color: #c0447d;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 4px;
        }

        main {
            max-width: 1050px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .back {
            color: #bd477c;
            text-decoration: none;
            font-weight: bold;
        }

        h1 {
            color: #a9366e;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #927e89;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            border: 1px solid #f2dce7;
            border-radius: 17px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(180, 90, 130, .05);
        }

        .card h2 {
            font-size: 18px;
            color: #a9366e;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            border-bottom: 1px solid #f7edf2;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .muted {
            color: #927e89;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #fce5ef;
            color: #ad3970;
            font-size: 13px;
            font-weight: bold;
        }

        .product {
            padding: 15px 0;
            border-bottom: 1px solid #f5e9ef;
        }

        .product:last-child {
            border-bottom: none;
        }

        .product-name {
            font-weight: bold;
            margin-bottom: 7px;
        }

        .total {
            color: #b53573;
            font-size: 23px;
            font-weight: bold;
        }

        .history {
            border-left: 3px solid #e9a7c5;
            padding: 2px 0 18px 18px;
            margin-left: 7px;
        }

        .history:last-child {
            padding-bottom: 0;
        }

        .history strong {
            color: #a9366e;
        }

        .empty {
            color: #927e89;
            font-style: italic;
        }

        .button {
            display: inline-block;
            background: #c0447d;
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
        }

        footer {
            text-align: center;
            color: #a18d98;
            padding: 30px 15px;
        }

        @media(max-width: 600px) {
            .card {
                padding: 18px;
            }

            .info-row {
                flex-direction: column;
                gap: 5px;
            }

            .total {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">VELORA</div>
</header>

<main>

    <a href="{{ url('/pesanan-saya') }}" class="back">
        ← Kembali ke Pesanan Saya
    </a>

    <h1>Detail Pesananmu ♡</h1>
    <p class="subtitle">
        Terima kasih sudah berbelanja di VELORA Beauty & Care.
    </p>

    <section class="card">
        <h2>Informasi Pesanan</h2>

        <div class="info-row">
            <span class="muted">Nomor Pesanan</span>
            <strong>{{ $order->order_number }}</strong>
        </div>

        <div class="info-row">
            <span class="muted">Tanggal Pesanan</span>
            <strong>
                {{ $order->ordered_at
                    ? \Carbon\Carbon::parse($order->ordered_at)->format('d M Y, H:i')
                    : '-' }}
            </strong>
        </div>

        <div class="info-row">
            <span class="muted">Status Pesanan</span>
            <span class="status">
                {{ ucfirst(str_replace('_', ' ', $order->order_status ?? 'pending')) }}
            </span>
        </div>

        <div class="info-row">
            <span class="muted">Status Pembayaran</span>
            <span class="status">
                {{ ucfirst(str_replace('_', ' ', $order->payment_status ?? 'unpaid')) }}
            </span>
        </div>
    </section>

    <section class="card">
        <h2>Alamat Pengiriman</h2>

        <div class="info-row">
            <span class="muted">Penerima</span>
            <strong>{{ $order->recipient_name }}</strong>
        </div>

        <div class="info-row">
            <span class="muted">Nomor Telepon</span>
            <strong>{{ $order->recipient_phone }}</strong>
        </div>

        <div class="info-row">
            <span class="muted">Alamat</span>
            <strong>{{ $order->shipping_address }}</strong>
        </div>
    </section>

    <section class="card">
        <h2>Produk yang Dipesan</h2>

        @forelse($items as $item)
            <div class="product">
                <div class="product-name">
                    {{ $item->product_name }}
                </div>

                <div class="muted">
                    Varian: {{ $item->variant_name ?: '-' }}
                    · SKU: {{ $item->sku ?: '-' }}
                </div>

                <div class="info-row">
                    <span>
                        {{ $item->quantity }} ×
                        Rp {{ number_format($item->price, 0, ',', '.') }}
                    </span>

                    <strong>
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        @empty
            <p class="empty">Belum ada detail produk.</p>
        @endforelse
    </section>

    <section class="card">
        <h2>Ringkasan Pembayaran</h2>

        <div class="info-row">
            <span class="muted">Subtotal</span>
            <strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
        </div>

        <div class="info-row">
            <span class="muted">Diskon</span>
            <strong>Rp {{ number_format($order->discount_amount ?? 0, 0, ',', '.') }}</strong>
        </div>

        <div class="info-row">
            <span class="muted">Ongkos Kirim</span>
            <strong>Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</strong>
        </div>

        <div class="info-row">
            <strong>Total Pembayaran</strong>
            <span class="total">
                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
            </span>
        </div>

        @if($payment)
            <div class="info-row">
                <span class="muted">Metode Pembayaran</span>
                <strong>{{ $payment->payment_method }}</strong>
            </div>

            <div class="info-row">
                <span class="muted">Status Pembayaran</span>
                <strong>{{ ucfirst($payment->payment_status) }}</strong>
            </div>
        @endif
    </section>

    <section class="card">
        <h2>Informasi Pengiriman</h2>

        @if($shipment)
            <div class="info-row">
                <span class="muted">Kurir</span>
                <strong>{{ $shipment->courier }}</strong>
            </div>

            <div class="info-row">
                <span class="muted">Layanan</span>
                <strong>{{ $shipment->service ?: '-' }}</strong>
            </div>

            <div class="info-row">
                <span class="muted">Nomor Resi</span>
                <strong>{{ $shipment->tracking_number ?: 'Belum tersedia' }}</strong>
            </div>

            <div class="info-row">
                <span class="muted">Status Pengiriman</span>
                <span class="status">
                    {{ ucfirst(str_replace('_', ' ', $shipment->shipping_status ?? 'waiting')) }}
                </span>
            </div>
        @else
            <p class="empty">Informasi pengiriman belum tersedia.</p>
        @endif
    </section>

    <section class="card">
        <h2>Riwayat Status Pesanan</h2>

        @forelse($histories as $history)
            <div class="history">
                <strong>
                    {{ ucfirst(str_replace('_', ' ', $history->status)) }}
                </strong>

                <p>{{ $history->note ?: 'Status pesanan diperbarui.' }}</p>

                <small class="muted">
                    {{ \Carbon\Carbon::parse($history->created_at)->format('d M Y, H:i') }}
                </small>
            </div>
        @empty
            <p class="empty">Belum ada riwayat perubahan status.</p>
        @endforelse
    </section>

    <a href="{{ url('/pesanan-saya') }}" class="button">
        Lihat Semua Pesanan
    </a>

</main>

<footer>
    © {{ date('Y') }} VELORA Beauty & Care. Discover your beauty.
</footer>

</body>
</html>
