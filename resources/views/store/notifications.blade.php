<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi | VELORA</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}body{font-family:'Nunito Sans',sans-serif;background:linear-gradient(145deg,#fff3f8,#fbedf4,#fff8fb);color:#40313d;min-height:100vh}a{text-decoration:none;color:inherit}.top{background:linear-gradient(90deg,#df8bad,#e9a3bd);color:#fff;text-align:center;padding:10px;font-size:11px;font-weight:900;letter-spacing:1px}.header{background:#fffafdee;border-bottom:1px solid #f0dce6}.head{max-width:1000px;margin:auto;padding:18px 22px;display:flex;justify-content:space-between;align-items:center}.logo{font:700 30px 'Playfair Display',serif;color:#d9438e;letter-spacing:2px}.back{font-size:13px;font-weight:900;color:#bd3d81}.wrap{max-width:900px;margin:40px auto;padding:0 20px 60px}.eyebrow{font-size:10px;font-weight:900;letter-spacing:2px;color:#bd4b88}h1{font-size:30px;margin:8px 0 7px}.sub{font-size:13px;color:#897a85;margin-bottom:22px}.panel{background:#ffffffed;border:1px solid #f0dce6;border-radius:15px;overflow:hidden;box-shadow:0 8px 24px #70415b0d}.panel-head{padding:19px 22px;border-bottom:1px solid #f3e5ec;display:flex;justify-content:space-between;align-items:center;gap:12px}.panel-head strong{font-size:15px}.read-all{border:0;background:#fff0f6;color:#bd3d81;padding:9px 13px;border-radius:8px;font:800 11px 'Nunito Sans',sans-serif;cursor:pointer}.notice{display:flex;gap:14px;padding:19px 22px;border-bottom:1px solid #f4e8ee}.notice:last-child{border-bottom:0}.bubble{flex:0 0 42px;height:42px;border-radius:50%;background:#fff0f6;color:#d9438e;display:grid;place-items:center;font-size:19px}.body{flex:1;min-width:0}.body h2{font-size:14px;margin:1px 0 5px}.body p{font-size:13px;line-height:1.6;color:#756875;overflow-wrap:anywhere}.date{font-size:10px;color:#a18e9b;margin-top:7px}.unread{background:#fff9fc}.unread .body h2:after{content:'BARU';display:inline-block;margin-left:8px;padding:3px 6px;border-radius:20px;background:#fce3ef;color:#bf397c;font-size:9px;vertical-align:middle}.mark{margin-top:8px;border:0;background:none;color:#c93681;font:800 11px 'Nunito Sans',sans-serif;cursor:pointer}.empty{padding:55px 20px;text-align:center;color:#897a85;font-size:13px}.success{background:#f0fff5;color:#247747;padding:13px 16px;border-radius:9px;margin-bottom:15px;font-size:13px}footer{text-align:center;padding:22px;background:#55394e;color:#ead9e3;font-size:11px}@media(max-width:560px){.wrap{margin-top:25px;padding:0 13px 40px}h1{font-size:25px}.head{padding:15px}.logo{font-size:25px}.panel-head{align-items:flex-start;flex-direction:column}}
    </style>
</head>
<body>
    <div class="top">✦ VELORA BEAUTY — YOUR BEAUTY, YOUR WAY ✦</div>
    <header class="header"><div class="head"><a href="{{ route('home') }}" class="logo">✦ VELORA</a><a href="{{ route('home') }}" class="back">← Kembali Belanja</a></div></header>
    <main class="wrap">
        <div class="eyebrow">YOUR UPDATES</div>
        <h1>Notifikasi ♡</h1>
        <p class="sub">Semua kabar terbaru tentang aktivitas akun dan pesananmu.</p>
        <p style="margin:0 0 18px"><a href="{{ route('customer.orders.index') }}" style="display:inline-block;background:linear-gradient(100deg,#df3e8b,#c62c7b);color:#fff;padding:10px 16px;border-radius:8px;font-size:11px;font-weight:900">LIHAT PESANAN SAYA →</a></p>
        @if(session('success'))<div class="success">{{ session('success') }}</div>@endif
        <section class="panel">
            <div class="panel-head"><strong>{{ $unreadCount }} notifikasi belum dibaca</strong>
                @if($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="read-all" type="submit">Tandai semua dibaca</button></form>
                @endif
            </div>
            @forelse($notifications as $notification)
                <article class="notice {{ !$notification->is_read ? 'unread' : '' }}">
                    <div class="bubble">{{ $notification->type === 'cart' ? '♡' : '✦' }}</div>
                    <div class="body">
                        <h2>{{ $notification->title }}</h2>
                        <p>{{ $notification->message }}</p>
                        <div class="date">{{ $notification->created_at ? \Carbon\Carbon::parse($notification->created_at)->format('d M Y, H:i') : '' }}</div>
                        @if(!$notification->is_read)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">@csrf<button class="mark" type="submit">Tandai sudah dibaca</button></form>
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty">♡<br><br>Belum ada notifikasi. Aktivitas belanjamu akan muncul di sini.</div>
            @endforelse
        </section>
        <div style="margin-top:18px">{{ $notifications->links() }}</div>
    </main>
    <footer>© {{ date('Y') }} VELORA Beauty & Care. Discover your beauty, define your confidence.</footer>
</body>
</html>
