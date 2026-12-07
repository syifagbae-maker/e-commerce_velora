<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | VELORA</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{min-height:100vh;display:grid;place-items:center;padding:24px;background:linear-gradient(135deg,#f5edf4,#eee9f5);font-family:'DM Sans',sans-serif;color:#342b39}
        .panel{width:min(440px,100%);background:#fff;border:1px solid #e9dfeb;border-radius:20px;padding:42px;box-shadow:0 18px 55px rgba(56,39,63,.10)}
        .brand{font:700 30px 'Playfair Display',serif;letter-spacing:3px;color:#72547d}
        .tag{font-size:10px;letter-spacing:2px;color:#a18ba8;margin:5px 0 32px}
        h1{font:600 27px 'Playfair Display',serif;margin-bottom:8px}
        .desc{font-size:13px;color:#817786;margin-bottom:26px}
        label{display:block;font-size:13px;font-weight:700;margin:17px 0 8px}
        input{width:100%;padding:14px;border:1px solid #e4dce7;border-radius:9px;font:14px inherit;outline:none}
        input:focus{border-color:#9676a2;box-shadow:0 0 0 3px #9676a21a}
        .remember{display:flex;align-items:center;gap:8px;font-size:12px;color:#786e7d;margin:17px 0}
        .remember input{width:auto}
        button{width:100%;border:0;border-radius:9px;padding:15px;background:#72547d;color:#fff;font-weight:800;letter-spacing:.5px;cursor:pointer}
        button:hover{background:#60446b}
        .errors{background:#fff0f1;border:1px solid #f0cbd2;color:#a43b52;padding:12px;border-radius:8px;font-size:12px;margin-bottom:16px}
        .back{display:block;text-align:center;margin-top:22px;color:#806a89;font-size:12px;text-decoration:none}
    </style>
</head>
<body>
    <main class="panel">
        <div class="brand">VELORA</div>
        <div class="tag">ADMINISTRATION PANEL</div>
        <h1>Admin Sign In</h1>
        <p class="desc">Masuk khusus Super Admin, Admin, dan Staff.</p>
        @if ($errors->any())
            <div class="errors">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
        @endif
        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf
            <label for="email">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Email admin" required autofocus>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" placeholder="Password" required>
            <label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button type="submit">MASUK KE DASHBOARD</button>
        </form>
        <a class="back" href="{{ route('home') }}">← Kembali ke website VELORA</a>
    </main>
</body>
</html>
