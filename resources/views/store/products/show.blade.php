<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — VELORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root{--pink:#d9438e;--deep:#c52e7d;--pale:#fff1f7;--soft:#f8dce9;--ink:#342a33;--muted:#81727d;--line:#f0dce6}
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Nunito Sans',sans-serif;color:var(--ink);background:linear-gradient(145deg,#fff4f9,#fbedf4 52%,#fff8fb);min-height:100vh}
        a{text-decoration:none;color:inherit}
        .top{background:linear-gradient(90deg,#df8bad,#e9a3bd,#d984aa);color:white;text-align:center;padding:9px 12px;font-size:11px;font-weight:800;letter-spacing:.5px}
        header{background:rgba(255,250,253,.96);border-bottom:1px solid var(--line);box-shadow:0 4px 18px rgba(94,49,73,.05)}
        .head{max-width:1320px;margin:auto;padding:17px 25px;display:flex;align-items:center;justify-content:space-between;gap:20px}
        .logo{font:700 32px 'Playfair Display',serif;letter-spacing:2px;color:var(--pink)}
        .logo small{display:block;text-align:center;font:800 8px 'Nunito Sans',sans-serif;letter-spacing:4px;color:#a66b89;margin-top:3px}
        .head-links{display:flex;gap:23px;font-size:13px;font-weight:800}
        .head-links a:hover{color:var(--pink)}
        .nav{background:#fff9fc;border-top:1px solid #f7eaf0}
        .nav-inner{max-width:1320px;margin:auto;padding:13px 25px;display:flex;justify-content:center;gap:32px;flex-wrap:wrap}
        .nav a{font-size:12px;font-weight:900}
        .nav a:hover{color:var(--pink)}
        .crumb{max-width:1240px;margin:24px auto 18px;padding:0 20px;font-size:12px;color:#887985}
        .crumb a{color:#bf4b88;font-weight:800}
        .product-shell{max-width:1240px;margin:auto;padding:0 20px}
        .product-layout{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:42px;background:rgba(255,255,255,.78);border:1px solid #f0dce6;border-radius:20px;padding:28px;box-shadow:0 10px 30px rgba(112,65,91,.07)}
        .gallery{min-width:0}
        .main-photo{height:470px;border-radius:16px;background:linear-gradient(145deg,#fff7fb,#f7e6ef);display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative}
        .main-photo img{width:100%;height:100%;object-fit:contain;padding:25px;mix-blend-mode:multiply}
        .photo-label{position:absolute;left:17px;top:17px;background:var(--pink);color:#fff;padding:7px 13px;border-radius:20px;font-size:10px;font-weight:900}
        .thumbs{display:flex;gap:12px;margin-top:13px}
        .thumb{width:76px;height:76px;border:1px solid #efd9e5;border-radius:10px;background:#fff7fb;display:flex;align-items:center;justify-content:center;overflow:hidden}
        .thumb img{width:100%;height:100%;object-fit:cover}
        .details{padding:10px 6px}
        .brand{font-size:12px;letter-spacing:1.4px;text-transform:uppercase;color:#b05283;font-weight:900;margin-bottom:9px}
        h1{font-size:30px;line-height:1.25;font-weight:900;color:#3b2d38;margin-bottom:11px}
        .rating{font-size:13px;color:#dfa52f;font-weight:900}
        .rating span{color:#887985;font-weight:700;margin-left:5px}
        .price-box{margin:23px 0 19px;padding:18px 20px;border-radius:13px;background:linear-gradient(110deg,#fff0f6,#f9e5ef);border:1px solid #f2d8e5}
        .price{font-size:27px;font-weight:900;color:#c93681}
        .old-price{font-size:14px;color:#a99aa4;text-decoration:line-through;margin-left:8px}
        .discount{display:inline-block;margin-left:8px;background:#d9438e;color:white;border-radius:5px;padding:4px 7px;font-size:10px;font-weight:900;vertical-align:middle}
        .stock{font-size:12px;color:#55876a;font-weight:800;margin-top:8px}
        .short-desc{font-size:14px;line-height:1.8;color:#6d5c68;margin:17px 0 20px}
        .meta{display:grid;grid-template-columns:115px 1fr;gap:9px;font-size:13px;padding:13px 0;border-top:1px solid #f1e4eb}
        .meta strong{color:#4c3b48}.meta span{color:#756672}
        .quantity{margin-top:20px}
        .quantity label{display:block;font-size:13px;font-weight:900;margin-bottom:9px}
        .qty-control{display:inline-flex;align-items:center;border:1px solid #e8cbd9;border-radius:8px;overflow:hidden;background:white}
        .qty-control button{width:38px;height:38px;border:0;background:#fff1f7;color:#bd3d81;font-size:20px}
        .qty-control input{width:48px;height:38px;border:0;text-align:center;font-weight:900;color:#493744;outline:none}
        .actions{display:grid;grid-template-columns:1fr 1fr;gap:11px;margin-top:21px}
        .btn{display:flex;align-items:center;justify-content:center;min-height:48px;border-radius:8px;font-size:13px;font-weight:900;transition:.2s}
        .btn-primary{background:linear-gradient(100deg,#df3e8b,#c62c7b);color:#fff;box-shadow:0 6px 15px rgba(202,48,124,.17)}
        .btn-outline{border:1px solid #d85a99;color:#c63883;background:#fff8fc}
        .btn:hover{transform:translateY(-2px)}
        .description{max-width:1240px;margin:24px auto 0;padding:28px 30px;background:rgba(255,255,255,.8);border:1px solid #f0dce6;border-radius:18px}
        .tabs{display:flex;gap:28px;border-bottom:1px solid var(--line);padding-bottom:14px;margin-bottom:17px}
        .tabs strong{font-size:15px;color:#bd3d81}
        .description h2{font-size:21px;margin-bottom:12px;color:#483543}
        .description p{font-size:14px;line-height:1.9;color:#71616c;white-space:pre-line}
        .related{max-width:1240px;margin:35px auto 55px;padding:0 20px}
        .related-head{display:flex;align-items:end;justify-content:space-between;margin-bottom:17px}
        .eyebrow{font-size:10px;letter-spacing:2px;color:#bd4b88;font-weight:900;text-transform:uppercase}
        .related h2{font-size:25px;color:#392e38}
        .related-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px}
        .related-card{background:white;border:1px solid #f0dce6;border-radius:12px;overflow:hidden;box-shadow:0 4px 15px rgba(106,60,86,.045)}
        .related-img{height:170px;background:#fff3f8;display:flex;align-items:center;justify-content:center;padding:12px}
        .related-img img{width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply}
        .related-info{padding:12px}
        .related-info small{font-size:10px;color:#a25c80;font-weight:900;text-transform:uppercase}
        .related-info h3{font-size:12px;line-height:1.5;margin:5px 0 8px;min-height:36px}
        .related-info b{font-size:13px;color:#c93681}
        footer{background:linear-gradient(115deg,#55394e,#493244 65%,#65435a);color:#ead9e3;text-align:center;padding:25px;font-size:11px}
        @media(max-width:850px){.product-layout{grid-template-columns:1fr;gap:22px}.main-photo{height:390px}.related-grid{grid-template-columns:repeat(3,1fr)}}
        @media(max-width:560px){.head{padding:13px 16px}.logo{font-size:27px}.head-links{gap:12px;font-size:11px}.nav-inner{justify-content:flex-start;flex-wrap:nowrap;overflow:auto;padding:12px 16px;gap:20px}.nav a{white-space:nowrap}.crumb{margin:17px auto}.product-layout{padding:15px;border-radius:15px}.main-photo{height:310px}h1{font-size:24px}.price{font-size:23px}.actions{grid-template-columns:1fr}.description{margin:16px 14px;padding:20px}.related-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.related-img{height:145px}.related h2{font-size:21px}}
    </style>
</head>
<body>
    <div class="top">✦ VELORA BEAUTY — DISCOVER YOUR BEAUTY, DEFINE YOUR CONFIDENCE ✦</div>
    <header>
        <div class="head">
            <a href="{{ route('home') }}" class="logo">✦ VELORA<small>BEAUTY & CARE</small></a>
            <div class="head-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('login') }}">♡ Wishlist</a>
                <a href="{{ auth()->check() ? route('cart.index') : route('login') }}">♧ Keranjang</a>
                <a href="{{ route('login') }}">Akun</a>
            </div>
        </div>
        <nav class="nav"><div class="nav-inner">
            <a href="{{ route('home') }}">HOME</a><a href="{{ route('home') }}#kategori">SKINCARE</a>
            <a href="{{ route('home') }}#kategori">MAKEUP</a><a href="{{ route('home') }}#brands">BRANDS</a>
            <a href="{{ route('home') }}#promo">PROMO</a>
        </div></nav>
    </header>

    <div class="crumb"><a href="{{ route('home') }}">Home</a> &nbsp;›&nbsp; <span>{{ $product->category_name ?? 'Beauty' }}</span> &nbsp;›&nbsp; {{ $product->name }}</div>

    <main class="product-shell">
        <section class="product-layout">
            <div class="gallery">
                <div class="main-photo">
                    <span class="photo-label">VELORA BEAUTY PICK</span>
                    <img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1000&q=90" alt="{{ $product->name }}">
                </div>
                <div class="thumbs">
                    <div class="thumb"><img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=220&q=85" alt="Product view"></div>
                    <div class="thumb"><img src="https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?auto=format&fit=crop&w=220&q=85" alt="Beauty product"></div>
                    <div class="thumb"><img src="https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?auto=format&fit=crop&w=220&q=85" alt="Beauty product detail"></div>
                </div>
            </div>

            <div class="details">
                <div class="brand">{{ $product->brand_name ?? 'VELORA BEAUTY' }}</div>
                <h1>{{ $product->name }}</h1>
                <div class="rating">★★★★★ <span>Beauty favorite</span></div>

                <div class="price-box">
                    <div>
                        <span class="price">Rp {{ number_format($product->discount_price ?: $product->price,0,',','.') }}</span>
                        @if($product->discount_price)
                            <span class="old-price">Rp {{ number_format($product->price,0,',','.') }}</span>
                            @if($product->price > 0)
                                <span class="discount">PROMO</span>
                            @endif
                        @endif
                    </div>
                    <div class="stock">✓ Produk tersedia di VELORA</div>
                </div>

                <p class="short-desc">{{ $product->description ?: 'Temukan pilihan beauty essentials dari VELORA untuk melengkapi rutinitas perawatan dan kecantikanmu.' }}</p>

                <div class="meta"><strong>Brand</strong><span>{{ $product->brand_name ?? 'VELORA BEAUTY' }}</span></div>
                <div class="meta"><strong>Kategori</strong><span>{{ $product->category_name ?? 'Beauty & Care' }}</span></div>
                @if(isset($product->sku) && $product->sku)
                    <div class="meta"><strong>SKU</strong><span>{{ $product->sku }}</span></div>
                @endif

                @if($variants->count())
                    <form method="POST" action="{{ route('cart.store') }}" id="add-to-cart-form">
                        @csrf
                        <div class="quantity" style="margin-bottom:14px">
                            <label for="product_variant_id">Pilih varian</label>
                            <select id="product_variant_id" name="product_variant_id" required
                                style="width:100%;max-width:360px;padding:12px;border:1px solid #e8cbd9;border-radius:8px;background:#fff;color:#493744;font:700 13px 'Nunito Sans',sans-serif">
                                @foreach($variants as $variant)
                                    <option value="{{ $variant->id }}" {{ $variant->stock !== null && $variant->stock < 1 ? 'disabled' : '' }}>
                                        {{ $variant->variant_name }} — Rp {{ number_format($variant->price,0,',','.') }}
                                        (Stok: {{ $variant->stock ?? 'Tersedia' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="quantity">
                            <label for="quantity">Jumlah produk</label>
                            <div class="qty-control">
                                <button type="button" id="minus" aria-label="Kurangi">−</button>
                                <input id="quantity" name="quantity" type="number" value="1" min="1" max="99" required>
                                <button type="button" id="plus" aria-label="Tambah">+</button>
                            </div>
                        </div>
                        <div class="actions">
                            <button class="btn btn-primary" type="submit" style="border:0;cursor:pointer;font-family:inherit">TAMBAH KE KERANJANG</button>
                            <a class="btn btn-outline" href="{{ auth()->check() ? route('cart.index') : route('login') }}">♡ LIHAT KERANJANG</a>
                        </div>
                    </form>
                @else
                    <div class="price-box" style="color:#a92f6b;font-size:13px">
                        Varian produk belum tersedia. Silakan hubungi admin toko.
                    </div>
                @endif
            </div>
        </section>

        <section class="description">
            <div class="tabs"><strong>Deskripsi Produk</strong><span>Detail & informasi</span></div>
            <h2>Tentang produk</h2>
            <p>{{ $product->description ?: 'Informasi lengkap produk akan segera tersedia.' }}</p>
            @if(isset($product->ingredients) && $product->ingredients)
                <h2 style="margin-top:22px">Ingredients / Kandungan</h2>
                <p>{{ $product->ingredients }}</p>
            @endif
            @if(isset($product->how_to_use) && $product->how_to_use)
                <h2 style="margin-top:22px">Cara Pemakaian</h2>
                <p>{{ $product->how_to_use }}</p>
            @endif
        </section>
    </main>

    @if($relatedProducts->count())
        <section class="related">
            <div class="related-head"><div><div class="eyebrow">You may also like</div><h2>Produk Serupa</h2></div><a href="{{ route('home') }}" style="color:#bd3d81;font-size:12px;font-weight:900">Lihat semua ›</a></div>
            <div class="related-grid">
                @foreach($relatedProducts as $index => $related)
                    <a href="{{ route('products.show', $related->id) }}" class="related-card">
                        <div class="related-img"><img src="https://images.unsplash.com/{{ ['photo-1608248543803-ba4f8c70ae0b','photo-1556229010-6c3f2c9ca5f8','photo-1598440947619-2c35fc9aa908','photo-1601049541289-9b1b7bbbfe19','photo-1608571423902-eed4a5ad8108'][$index % 5] }}?auto=format&fit=crop&w=500&q=85" alt="{{ $related->name }}" loading="lazy"></div>
                        <div class="related-info"><small>{{ $related->brand_name ?? 'VELORA BEAUTY' }}</small><h3>{{ $related->name }}</h3><b>Rp {{ number_format($related->discount_price ?: $related->price,0,',','.') }}</b></div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <footer>© {{ date('Y') }} VELORA Beauty & Care. Discover your beauty, define your confidence.</footer>
    <script>
        const quantity = document.getElementById('quantity');
        const minus = document.getElementById('minus');
        const plus = document.getElementById('plus');
        if (quantity && minus && plus) {
            minus.addEventListener('click', () => quantity.value = Math.max(1, Number(quantity.value) - 1));
            plus.addEventListener('click', () => quantity.value = Math.min(99, Number(quantity.value) + 1));
        }
    </script>
</body>
</html>
