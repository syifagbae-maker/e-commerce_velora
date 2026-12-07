<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pembayaran | VELORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{margin:0;font-family:'Poppins',sans-serif;color:#28202a;background:#fbeaf1}
        .sidebar{position:fixed;inset:0 auto 0 0;width:263px;height:100vh;overflow-y:auto;background:linear-gradient(180deg,#a41455 0%,#78143f 100%);padding:25px 18px;z-index:1000}
        .logo{color:#fff;font-size:27px;font-weight:800;letter-spacing:3px;padding:3px 23px 48px}
        .menu-label{color:rgba(255,255,255,.75);font-size:10px;font-weight:700;letter-spacing:1.4px;padding:0 13px 13px;margin-top:13px}
        .menu a{display:flex;align-items:center;gap:15px;min-height:49px;padding:12px 14px;margin:4px 0;border-radius:11px;color:#fff;text-decoration:none;font-size:12px;font-weight:600;transition:.18s ease;cursor:pointer}
        .menu a i{width:19px;font-size:17px}
        .menu a:hover{background:rgba(255,255,255,.14)}
        .menu a.active{color:#97164f;background:#fff}
        .main{margin-left:263px;min-height:100vh}
        .topbar{height:81px;background:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 38px;border-bottom:1px solid #f0e5eb}
        .topbar-title{font-size:13px;font-weight:700}
        .admin{font-size:12px;font-weight:600;color:#302631}
        .content{padding:38px 38px 55px;min-height:calc(100vh - 81px);background:#fbeaf1}
        .page-heading{margin-bottom:22px}
        .page-heading h1{margin:0;font-size:25px;font-weight:800;letter-spacing:-.5px}
        .page-heading p{margin:7px 0 0;color:#675768;font-size:12px}
        .back{display:inline-flex;align-items:center;gap:8px;color:#97164f;text-decoration:none;font-size:11px;font-weight:700;margin:0 0 20px}
        .back:hover{text-decoration:underline}
        .alert{background:#e6f5eb;color:#247448;border:1px solid #cdebd8;padding:12px 15px;border-radius:10px;font-size:12px;margin-bottom:18px}
        .error{background:#fde8eb;color:#b33245;padding:10px 12px;border-radius:8px;font-size:11px;margin-top:8px}
        .layout{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(280px,.85fr);gap:20px;align-items:start}
        .panel{background:#fff;border:1px solid #f0dce6;border-radius:18px;padding:25px;margin-bottom:20px}
        .panel-title{font-size:15px;font-weight:800;margin:0 0 20px}
        .info-row{display:flex;justify-content:space-between;align-items:flex-start;gap:22px;padding:14px 0;border-bottom:1px solid #f1e8ed;font-size:11px}
        .info-row:last-child{border-bottom:0}
        .info-label{color:#806f7d;flex:0 0 38%}
        .info-value{text-align:right;font-weight:600;overflow-wrap:anywhere}
        .amount{font-size:23px;font-weight:800;color:#94164f}
        .status{display:inline-flex;align-items:center;padding:6px 11px;border-radius:30px;font-size:9px;font-weight:700;text-transform:capitalize;white-space:nowrap}
        .pending{color:#a66a00;background:#fff2d7}
        .paid{color:#247448;background:#e4f5eb}
        .failed{color:#b33245;background:#fde8eb}
        .refunded{color:#7050a0;background:#f0eafb}
        .form-label{display:block;font-size:11px;font-weight:700;margin:20px 0 8px}
        select{width:100%;height:45px;border:1px solid #efd5e1;border-radius:10px;background:#fffafd;padding:0 13px;font-family:inherit;font-size:11px;color:#493d49;outline:none}
        select:focus{border-color:#a41455}
        .btn{width:100%;height:45px;margin-top:15px;border:0;border-radius:10px;background:#94164f;color:#fff;font-family:inherit;font-size:11px;font-weight:700;cursor:pointer}
        .btn:hover{background:#78123f}
        .hint{font-size:10px;color:#8b7b89;line-height:1.8;margin:14px 0 0}
        .order-chip{display:inline-block;background:#fff0f6;color:#94164f;padding:7px 11px;border-radius:8px;font-size:11px;font-weight:800;margin-bottom:12px}
        @media(max-width:1050px){.layout{grid-template-columns:1fr}.content{padding:30px 24px}}
        @media(max-width:760px){.sidebar{position:relative;width:100%;height:auto;padding:17px}.logo{padding:5px 10px 18px}.menu{display:flex;flex-wrap:wrap;gap:3px}.menu-label{width:100%;margin-top:8px}.menu a{min-height:40px;padding:9px 11px}.main{margin-left:0}.topbar{height:auto;min-height:65px;padding:15px 20px}.content{padding:25px 16px 40px}.page-heading h1{font-size:21px}.panel{padding:20px 16px}}
        @media(max-width:420px){.admin{font-size:10px}.info-row{gap:10px}.info-label{flex-basis:34%}}
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="logo">VELORA.</div>
    <nav class="menu">
        <div class="menu-label">MAIN MENU</div>
        <a href="{{ route('admin.dashboard') }}"><i class="bi bi-grid-fill"></i> Dashboard</a>
        <a href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i> Manajemen Produk</a>
        <a href="{{ route('admin.categories.index') }}"><i class="bi bi-tags"></i> Kategori</a>
        <a href="{{ route('admin.brands.index') }}"><i class="bi bi-bookmark"></i> Brand</a>
        <a href="{{ route('admin.banners.index') }}"><i class="bi bi-images"></i> Banner</a>
        <div class="menu-label">TRANSAKSI</div>
        <a href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i> Pesanan</a>
        <a href="{{ route('admin.payments.index') }}" class="active" aria-current="page"><i class="bi bi-credit-card"></i> Pembayaran</a>
        <div class="menu-label">PENGELOLAAN</div>
    </nav>
</aside>

<main class="main">
    <header class="topbar">
        <div class="topbar-title">Manajemen Toko</div>
        <div class="admin"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</div>
    </header>

    <div class="content">
        <div class="page-heading">
            <h1>Detail Pembayaran</h1>
            <p>Periksa informasi transaksi dan kelola status pembayaran pelanggan VELORA.</p>
        </div>

        <a class="back" href="{{ route('admin.payments.index') }}"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Pembayaran</a>

        @if(session('success'))
            <div class="alert"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
        @endif

        <div class="layout">
            <section>
                <div class="panel">
                    <div class="order-chip"><i class="bi bi-receipt"></i> {{ $payment->order_number }}</div>
                    <h2 class="panel-title">Informasi Transaksi</h2>

                    <div class="info-row"><span class="info-label">ID Transaksi</span><span class="info-value">{{ $payment->transaction_id ?: '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Payment Gateway</span><span class="info-value">{{ $payment->payment_gateway ?: '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Metode Pembayaran</span><span class="info-value">{{ $payment->payment_method ?: '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Tanggal Transaksi</span><span class="info-value">{{ $payment->created_at ? \Carbon\Carbon::parse($payment->created_at)->format('d/m/Y H:i') : '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Tanggal Dibayar</span><span class="info-value">{{ $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->format('d/m/Y H:i') : 'Belum dibayar' }}</span></div>
                    <div class="info-row"><span class="info-label">Jumlah Pembayaran</span><span class="info-value amount">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span></div>
                    <div class="info-row">
                        <span class="info-label">Status Pembayaran</span>
                        <span class="info-value"><span class="status {{ strtolower($payment->payment_status) }}">{{ $payment->payment_status }}</span></span>
                    </div>
                </div>

                <div class="panel">
                    <h2 class="panel-title">Informasi Pelanggan dan Pesanan</h2>
                    <div class="info-row"><span class="info-label">Nama Pelanggan</span><span class="info-value">{{ $payment->customer_name ?: $payment->recipient_name }}</span></div>
                    <div class="info-row"><span class="info-label">Email</span><span class="info-value">{{ $payment->customer_email ?: '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Nomor Telepon</span><span class="info-value">{{ $payment->recipient_phone ?: '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Alamat Pengiriman</span><span class="info-value">{{ $payment->shipping_address ?: '-' }}</span></div>
                    <div class="info-row"><span class="info-label">Status Pesanan</span><span class="info-value">{{ ucfirst($payment->order_status ?: '-') }}</span></div>
                    <div class="info-row"><span class="info-label">Total Pesanan</span><span class="info-value">Rp {{ number_format($payment->total_amount, 0, ',', '.') }}</span></div>
                </div>
            </section>

            <aside class="panel">
                <h2 class="panel-title">Perbarui Status Pembayaran</h2>
                <div class="info-row">
                    <span class="info-label">Status Saat Ini</span>
                    <span class="info-value"><span class="status {{ strtolower($payment->payment_status) }}">{{ $payment->payment_status }}</span></span>
                </div>

                <form method="POST" action="{{ route('admin.payments.updateStatus', $payment->id) }}">
                    @csrf
                    @method('PATCH')
                    <label class="form-label" for="payment_status">Pilih Status Baru</label>
                    <select name="payment_status" id="payment_status" required>
                        <option value="pending" @selected(old('payment_status', $payment->payment_status) === 'pending')>Menunggu</option>
                        <option value="paid" @selected(old('payment_status', $payment->payment_status) === 'paid')>Berhasil / Dibayar</option>
                        <option value="failed" @selected(old('payment_status', $payment->payment_status) === 'failed')>Gagal</option>
                        <option value="refunded" @selected(old('payment_status', $payment->payment_status) === 'refunded')>Dikembalikan</option>
                    </select>
                    @error('payment_status')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    <button class="btn" type="submit"><i class="bi bi-check2-circle"></i> Simpan Perubahan</button>
                </form>

                <p class="hint">Pastikan pembayaran sudah diverifikasi sebelum mengubah status menjadi Berhasil. Perubahan akan memperbarui status pada data pembayaran dan pesanan terkait.</p>
            </aside>
        </div>
    </div>
</main>
</body>
</html>
