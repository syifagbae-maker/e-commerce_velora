<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8cddd">
    <title>Masuk | VELORA Beauty</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{min-height:100vh;font-family:'DM Sans',sans-serif;color:#382d35;background:linear-gradient(115deg,#f9d9e5 0%,#f7c4d8 48%,#f7a8ca 100%);overflow-x:hidden}
        .page{min-height:100vh;display:grid;grid-template-columns:minmax(0,1.15fr) minmax(420px,.85fr);align-items:center;gap:clamp(30px,6vw,100px);padding:42px clamp(24px,6vw,100px) 58px;position:relative;isolation:isolate}
        .page:before{content:"";position:absolute;inset:0;background:radial-gradient(circle at 72% 30%,rgba(255,255,255,.34),transparent 28%),linear-gradient(90deg,rgba(255,255,255,.08),transparent);z-index:-1}
        .top-tools{position:absolute;top:38px;left:clamp(24px,6vw,100px);display:flex;gap:12px;z-index:3}
        .tool-pill{border:1px solid rgba(255,255,255,.65);background:rgba(255,255,255,.22);color:#493844;border-radius:30px;padding:12px 18px;font-size:13px;font-weight:700}
        .visual{align-self:end;min-height:650px;display:flex;align-items:flex-end;position:relative}
        .visual-photo{position:absolute;inset:100px 0 0 0;border-radius:30px 30px 0 0;background:linear-gradient(0deg,rgba(120,43,83,.18),transparent 45%),url('https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=1500&q=90') center/cover no-repeat;box-shadow:0 20px 55px rgba(130,56,91,.12)}
        .visual-copy{position:relative;z-index:1;padding:0 0 42px 22px;color:#713b58;text-shadow:0 1px 12px rgba(255,255,255,.55);max-width:600px}
        .visual-copy .eyebrow{font-size:12px;letter-spacing:3px;font-weight:800;margin-bottom:14px}
        .visual-copy h1{font:700 clamp(38px,5vw,66px)/1.05 'Playfair Display',serif;margin-bottom:16px}
        .visual-copy p{font-size:15px;line-height:1.8;font-weight:600;max-width:440px}
        .login-side{display:flex;justify-content:center;align-items:center;padding-top:48px}
        .login-card{width:min(100%,470px);background:rgba(255,255,255,.78);border:1px solid rgba(255,255,255,.75);border-radius:24px;overflow:hidden;box-shadow:0 22px 65px rgba(122,54,86,.13);backdrop-filter:blur(15px)}
        .card-inner{padding:42px 42px 32px}
        .brand{text-align:center;font:700 43px 'Playfair Display',serif;letter-spacing:3px;color:#29212a}
        .brand-sub{text-align:center;font-size:10px;letter-spacing:4px;color:#9c6d83;font-weight:800;margin-top:3px}
        .welcome{text-align:center;margin:31px 0 25px}
        .welcome h2{font:700 27px 'Playfair Display',serif;color:#493441;margin-bottom:7px}
        .welcome p{font-size:13px;color:#806c78}
        .errors{background:#fff0f2;border:1px solid #f1c8d3;color:#a83b59;border-radius:10px;padding:12px 14px;font-size:12px;line-height:1.6;margin-bottom:17px}
        .field{margin-bottom:17px}
        .field label{display:block;font-size:12px;font-weight:800;color:#624b59;margin-bottom:8px}
        .field input{width:100%;height:48px;border:1px solid #ead3df;border-radius:10px;background:rgba(255,255,255,.9);padding:0 15px;font:14px 'DM Sans',sans-serif;color:#40313b;outline:none;transition:.2s}
        .field input:focus{border-color:#d9438e;box-shadow:0 0 0 3px rgba(217,67,142,.10)}
        .remember{display:flex;align-items:center;gap:8px;font-size:12px;color:#7d6975;margin:4px 0 21px}
        .remember input{accent-color:#d9438e}
        .submit{width:100%;height:51px;border:0;border-radius:28px;background:linear-gradient(100deg,#e62d72,#ce245e);color:white;font-size:13px;font-weight:900;letter-spacing:.3px;cursor:pointer;box-shadow:0 7px 17px rgba(207,38,96,.2);transition:.2s}
        .submit:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(207,38,96,.27)}
        .register{text-align:center;font-size:12px;color:#806d78;margin-top:22px}
        .register a{color:#ce2d68;font-weight:900;text-decoration:none}
        .card-foot{text-align:center;padding:17px 20px 20px;background:rgba(255,245,249,.7);border-top:1px solid rgba(236,208,222,.7);font-size:11px;color:#907987}
        .card-foot a{display:block;color:#c52e70;font-weight:800;text-decoration:none;margin-top:5px}
        .copyright{position:absolute;bottom:19px;left:clamp(24px,6vw,100px);color:#fff;font-size:11px;font-weight:700;text-shadow:0 1px 4px rgba(80,35,57,.3)}
        @media(max-width:900px){.page{grid-template-columns:1fr;padding:85px 20px 45px;gap:25px}.visual{min-height:240px;align-items:center}.visual-photo{inset:0;border-radius:22px;background-position:center 42%}.visual-copy{padding:35px 25px}.visual-copy h1{font-size:38px}.visual-copy p{font-size:13px;max-width:330px}.login-side{padding-top:0}.login-card{max-width:480px}.top-tools{top:20px;left:20px}.copyright{position:static;text-align:center;color:#fff;margin-top:8px}}
        @media(max-width:520px){.page{padding:75px 14px 24px}.visual{min-height:190px}.visual-copy{padding:25px 18px}.visual-copy h1{font-size:30px}.visual-copy p{font-size:11px}.card-inner{padding:32px 24px 25px}.brand{font-size:37px}.welcome{margin:24px 0 21px}.tool-pill{padding:9px 14px}.copyright{font-size:10px}}
    </style>
</head>
<body>
<div class="page">
    <div class="top-tools">
        <span class="tool-pill">ID</span>
        <span class="tool-pill">BEAUTY & CARE</span>
    </div>

    <section class="visual" aria-label="Selamat datang di VELORA">
        <div class="visual-photo"></div>
        <div class="visual-copy">
            <div class="eyebrow">DISCOVER • CARE • GLOW</div>
            <h1>Pretty things<br>for your beauty.</h1>
            <p>Temukan skincare, makeup, dan beauty essentials favoritmu. Rayakan versi terbaik dirimu bersama VELORA.</p>
        </div>
    </section>

    <section class="login-side">
        <div class="login-card">
            <div class="card-inner">
                <div class="brand">VELORA</div>
                <div class="brand-sub">BEAUTY & CARE</div>

                <div class="welcome">
                    <h2>Selamat Datang!</h2>
                    <p>Masuk ke akun VELORA untuk mulai belanja.</p>
                </div>

                @if ($errors->any())
                    <div class="errors">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="field">
                        <label for="email">ALAMAT EMAIL</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email kamu" autocomplete="username" required autofocus>
                    </div>
                    <div class="field">
                        <label for="password">PASSWORD</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required>
                    </div>
                    <label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                    <button type="submit" class="submit">MASUK KE VELORA</button>
                </form>

                <div class="register">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></div>
            </div>
            <div class="card-foot">
                Login khusus pelanggan VELORA
                <a href="{{ route('admin.login') }}">Login Admin / Staff →</a>
            </div>
        </div>
    </section>

    <div class="copyright">© {{ date('Y') }} VELORA Beauty & Care. All rights reserved.</div>
</div>
</body>
</html>
