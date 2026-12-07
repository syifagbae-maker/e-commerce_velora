
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | VELORA</title>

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
        }

        .menu a:hover,.menu a.active {
            background:white;
            color:#8e1748;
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

        .content {
            padding:35px;
            min-height:calc(100vh - 76px);
        }

        .heading {
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:15px;
            margin-bottom:25px;
        }

        .heading h1 { font-size:24px; font-weight:800; }
        .heading p { color:#776571; font-size:12px; margin-top:5px; }

        .btn {
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:11px 17px;
            border-radius:8px;
            background:#92204f;
            color:white;
            text-decoration:none;
            border:0;
            font-family:inherit;
            font-size:11px;
            font-weight:700;
            cursor:pointer;
        }

        .btn:hover { background:#701438; }

        .grid {
            display:grid;
            grid-template-columns:1.3fr .7fr;
            gap:20px;
            align-items:start;
        }

        .panel {
            background:white;
            padding:23px;
            border:1px solid #f0dce5;
            border-radius:14px;
            box-shadow:0 5px 20px rgba(94,35,59,.04);
            margin-bottom:20px;
        }

        .panel h3 {
            font-size:15px;
            font-weight:800;
            margin-bottom:20px;
        }

        .info-grid {
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
        }

        .info-label {
            font-size:10px;
            color:#887783;
            margin-bottom:6px;
        }

        .info-value {
            font-size:12px;
            font-weight:700;
            color:#30202a;
            overflow-wrap:anywhere;
        }

        .table-wrap { overflow-x:auto; }

        table {
            width:100%;
            border-collapse:collapse;
            min-width:450px;
        }

        th {
            background:#fff1f6;
            text-align:left;
            padding:13px 10px;
            font-size:10px;
            color:#38212c;
        }

        td {
            padding:14px 10px;
            border-bottom:1px solid #f2edf0;
            font-size:11px;
        }

        .status {
            display:inline-block;
            padding:6px 10px;
            border-radius:20px;
            background:#fce8f0;
            color:#92204f;
            font-size:10px;
            font-weight:700;
        }

        .total-row {
            display:flex;
            justify-content:space-between;
            gap:10px;
            padding:9px 0;
            font-size:12px;
        }

        .grand-total {
            border-top:1px solid #f0dce5;
            margin-top:10px;
            padding-top:16px;
            font-size:15px;
            font-weight:800;
            color:#92204f;
        }

        .muted { color:#887783; }

        .alert {
            padding:13px 16px;
            border-radius:9px;
            margin-bottom:18px;
            font-size:12px;
            font-weight:600;
        }
        .alert-success {
            background:#e8f7ee;
            color:#216b3a;
            border:1px solid #c8ead3;
        }
        .alert-danger {
            background:#fff0f0;
            color:#a12a35;
            border:1px solid #f3caca;
        }
        .status-form {
            display:flex;
            flex-direction:column;
            gap:12px;
        }
        .status-form label {
            font-size:11px;
            font-weight:700;
            color:#776571;
        }
        .status-form select {
            width:100%;
            padding:12px 13px;
            border:1px solid #ead5df;
            border-radius:8px;
            background:#fff;
            color:#30202a;
            font-family:inherit;
            font-size:12px;
            outline:none;
        }
        .status-form select:focus {
            border-color:#92204f;
            box-shadow:0 0 0 3px rgba(146,32,79,.09);
        }
        .status-form .btn {
            justify-content:center;
            width:100%;
        }

        @media(max-width:900px) {
            .grid { grid-template-columns:1fr; }
            .content { padding:22px 16px; }
            .topbar { padding:0 16px; }
        }

        @media(max-width:600px) {
            .sidebar { width:70px; min-width:70px; padding:20px 7px; }
            .logo { font-size:12px; letter-spacing:1px; }
            .menu-title,.menu a span { display:none; }
            .menu a { justify-content:center; }
            .content { padding:18px 12px; }
            .info-grid { grid-template-columns:1fr; }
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
            <a href="{{ route('admin.orders.index') }}" class="active">
                <i class="bi bi-receipt"></i><span>Pesanan</span>
            </a>
            <a href="#"><i class="bi bi-credit-card"></i><span>Pembayaran</span></a>
            <a href="#"><i class="bi bi-truck"></i><span>Pengiriman</span></a>
            <a href="#"><i class="bi bi-arrow-counterclockwise"></i><span>Retur</span></a>

            <div class="menu-title">AKUN</div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn" style="width:100%">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
        </nav>
    </aside>

    <main class="main">

        <header class="topbar">
            <strong>Manajemen Toko</strong>
            <strong>{{ auth()->user()->name }}</strong>
        </header>

        <div class="content">

            <div class="heading">
                <div>
                    <h1>Detail Pesanan</h1>
                    <p>Informasi lengkap transaksi pelanggan VELORA.</p>
                </div>

                <a href="{{ route('admin.orders.index') }}" class="btn">
                    <i class="bi bi-arrow-left"></i> Kembali ke Pesanan
                </a>
            </div>

            <div class="grid">

                <div>
                    <section class="panel">
                        <h3><i class="bi bi-receipt"></i> Informasi Pesanan</h3>

                        <div class="info-grid">
                            <div>
                                <div class="info-label">Nomor Pesanan</div>
                                <div class="info-value">{{ $order->order_number }}</div>
                            </div>

                            <div>
                                <div class="info-label">Tanggal Pesanan</div>
                                <div class="info-value">
                                    {{ $order->ordered_at ? \Carbon\Carbon::parse($order->ordered_at)->format('d F Y, H:i') : '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="info-label">Status Pesanan</div>
                                <div class="info-value">
                                    <span class="status">{{ ucfirst($order->order_status) }}</span>
                                </div>
                            </div>

                            <div>
                                <div class="info-label">Status Pembayaran</div>
                                <div class="info-value">
                                    <span class="status">{{ ucfirst($order->payment_status) }}</span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="panel">
                        <h3><i class="bi bi-arrow-repeat"></i> Ubah Status Pesanan</h3>

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form
                            action="{{ route('admin.orders.updateStatus', $order->id) }}"
                            method="POST"
                            class="status-form"
                        >
                            @csrf
                            @method('PATCH')

                            <label for="order_status">Pilih status pesanan</label>
                            <select name="order_status" id="order_status" required>
                                <option value="pending" {{ old('order_status', $order->order_status) == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="processing" {{ old('order_status', $order->order_status) == 'processing' ? 'selected' : '' }}>
                                    Processing
                                </option>
                                <option value="shipped" {{ old('order_status', $order->order_status) == 'shipped' ? 'selected' : '' }}>
                                    Shipped
                                </option>
                                <option value="delivered" {{ old('order_status', $order->order_status) == 'delivered' ? 'selected' : '' }}>
                                    Delivered
                                </option>
                                <option value="cancelled" {{ old('order_status', $order->order_status) == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>
                            </select>

                            <button type="submit" class="btn">
                                <i class="bi bi-check2-circle"></i>
                                Simpan Perubahan
                            </button>
                        </form>
                    </section>

                    <section class="panel">
                        <h3><i class="bi bi-bag"></i> Produk yang Dibeli</h3>

                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>PRODUK</th>
                                        <th>VARIAN</th>
                                        <th>HARGA</th>
                                        <th>JUMLAH</th>
                                        <th>SUBTOTAL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orderItems as $item)
                                        <tr>
                                            <td>
                                                <strong>{{ $item->product_name }}</strong>
                                                <div class="muted">{{ $item->sku }}</div>
                                            </td>
                                            <td>{{ $item->variant_name ?: '-' }}</td>
                                            <td>Rp {{ number_format($item->price,0,',','.') }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" style="text-align:center">
                                                Tidak ada item pesanan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section class="panel">
                        <h3><i class="bi bi-geo-alt"></i> Alamat Pengiriman</h3>

                        <div class="info-grid">
                            <div>
                                <div class="info-label">Nama Penerima</div>
                                <div class="info-value">{{ $order->recipient_name }}</div>
                            </div>
                            <div>
                                <div class="info-label">Nomor Telepon</div>
                                <div class="info-value">{{ $order->recipient_phone }}</div>
                            </div>
                        </div>

                        <div style="margin-top:18px">
                            <div class="info-label">Alamat Lengkap</div>
                            <div class="info-value">{{ $order->shipping_address }}</div>
                        </div>

                        @if($order->notes)
                            <div style="margin-top:18px">
                                <div class="info-label">Catatan Pesanan</div>
                                <div class="info-value">{{ $order->notes }}</div>
                            </div>
                        @endif
                    </section>
                </div>

                <div>
                    <section class="panel">
                        <h3><i class="bi bi-person"></i> Informasi Pelanggan</h3>

                        <div class="info-label">Nama Pelanggan</div>
                        <div class="info-value">{{ $order->customer_name ?? $order->recipient_name }}</div>

                        <div style="margin-top:17px">
                            <div class="info-label">Email</div>
                            <div class="info-value">{{ $order->customer_email ?? '-' }}</div>
                        </div>
                    </section>

                    <section class="panel">
                        <h3><i class="bi bi-calculator"></i> Ringkasan Pembayaran</h3>

                        <div class="total-row">
                            <span class="muted">Subtotal</span>
                            <strong>Rp {{ number_format($order->subtotal,0,',','.') }}</strong>
                        </div>

                        <div class="total-row">
                            <span class="muted">Diskon</span>
                            <strong>Rp {{ number_format($order->discount_amount,0,',','.') }}</strong>
                        </div>

                        <div class="total-row">
                            <span class="muted">Ongkos Kirim</span>
                            <strong>Rp {{ number_format($order->shipping_cost,0,',','.') }}</strong>
                        </div>

                        <div class="total-row grand-total">
                            <span>Total</span>
                            <span>Rp {{ number_format($order->total_amount,0,',','.') }}</span>
                        </div>
                    </section>

                    <section class="panel">
                        <h3><i class="bi bi-credit-card"></i> Informasi Pembayaran</h3>

                        @if($payment)
                            <div class="info-label">Metode Pembayaran</div>
                            <div class="info-value">{{ $payment->payment_method ?: '-' }}</div>

                            <div style="margin-top:15px">
                                <div class="info-label">Gateway</div>
                                <div class="info-value">{{ $payment->payment_gateway ?: '-' }}</div>
                            </div>

                            <div style="margin-top:15px">
                                <div class="info-label">Status</div>
                                <div class="info-value">{{ ucfirst($payment->payment_status) }}</div>
                            </div>

                            <div style="margin-top:15px">
                                <div class="info-label">Tanggal Pembayaran</div>
                                <div class="info-value">
                                    {{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y H:i') : '-' }}
                                </div>
                            </div>
                        @else
                            <p class="muted">Belum ada informasi pembayaran.</p>
                        @endif
                    </section>

                    <section class="panel">
                        <h3><i class="bi bi-truck"></i> Informasi Pengiriman</h3>

                        @if($shipment)
                            <div class="info-label">Kurir</div>
                            <div class="info-value">{{ $shipment->courier ?: '-' }}</div>

                            <div style="margin-top:15px">
                                <div class="info-label">Layanan</div>
                                <div class="info-value">{{ $shipment->service ?: '-' }}</div>
                            </div>

                            <div style="margin-top:15px">
                                <div class="info-label">Nomor Resi</div>
                                <div class="info-value">{{ $shipment->tracking_number ?: '-' }}</div>
                            </div>

                            <div style="margin-top:15px">
                                <div class="info-label">Status Pengiriman</div>
                                <div class="info-value">{{ ucfirst($shipment->shipping_status) }}</div>
                            </div>
                        @else
                            <p class="muted">Belum ada informasi pengiriman.</p>
                        @endif
                    </section>

                    <section class="panel">
                        <h3><i class="bi bi-arrow-counterclockwise"></i> Pengajuan Retur</h3>

                        @forelse($returnRequests as $return)
                            <div style="padding-bottom:13px;margin-bottom:13px;border-bottom:1px solid #f2edf0">
                                <div class="info-label">Alasan</div>
                                <div class="info-value">{{ $return->reason }}</div>

                                <div class="info-label" style="margin-top:10px">Status</div>
                                <div class="info-value">{{ ucfirst($return->request_status) }}</div>

                                <div class="info-label" style="margin-top:10px">Pengembalian Dana</div>
                                <div class="info-value">{{ ucfirst($return->refund_status) }}</div>

                                @if($return->admin_note)
                                    <div class="info-label" style="margin-top:10px">Catatan Admin</div>
                                    <div class="info-value">{{ $return->admin_note }}</div>
                                @endif
                            </div>
                        @empty
                            <p class="muted">Belum ada pengajuan retur.</p>
                        @endforelse
                    </section>
                </div>

            </div>
        </div>
    </main>
</div>
</body>
</html>
