<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8dce9">
    <title>VELORA — Beauty, Care & Confidence</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --pink:#d9438e;--pink-deep:#c52e7d;--pink-mid:#e879ad;--pink-light:#f9dce9;
            --pink-pale:#fff2f7;--rose:#f4c9dc;--ink:#302630;--muted:#786b75;
            --line:#f0dce6;--white:#fff;--shadow:0 8px 26px rgba(113,58,88,.08);
        }
        *{box-sizing:border-box;margin:0;padding:0}
        html{scroll-behavior:smooth}
        body{
            font-family:'Nunito Sans',sans-serif;color:var(--ink);
            background:
              radial-gradient(ellipse at 5% 14%,rgba(255,211,231,.75),transparent 28%),
              radial-gradient(ellipse at 95% 38%,rgba(242,220,238,.72),transparent 30%),
              linear-gradient(180deg,#fff5f9 0%,#fbedf4 46%,#fff5f9 100%);
            background-attachment:fixed;font-size:14px;
        }
        a{text-decoration:none;color:inherit}button,input{font:inherit}button{cursor:pointer}
        .announcement{height:34px;display:flex;justify-content:center;align-items:center;gap:23px;background:linear-gradient(90deg,#df8bad,#e9a3bd,#d984aa);color:#fff;font-size:11px;font-weight:800;letter-spacing:.35px}
        .announcement span{white-space:nowrap}
        .site-header{position:sticky;top:0;z-index:50;background:rgba(255,250,253,.96);backdrop-filter:blur(14px);box-shadow:0 4px 18px rgba(94,49,73,.06);border-bottom:1px solid #f2e2ea}
        .header-main{max-width:1460px;margin:auto;min-height:78px;padding:12px 34px;display:grid;grid-template-columns:240px minmax(260px,1fr) auto;align-items:center;gap:34px}
        .logo{font-family:'Playfair Display',serif;font-size:36px;letter-spacing:2px;color:#c93681;font-weight:700;line-height:1}
        .logo small{display:block;text-align:center;font-family:'Nunito Sans',sans-serif;font-size:8px;letter-spacing:4px;color:#a66b89;font-weight:800;margin-top:5px}
        .search{position:relative}
        .search input{width:100%;height:44px;border:1px solid #edcada;border-radius:28px;background:#fff;padding:0 48px 0 20px;font-size:14px;color:#594b55;outline:none;box-shadow:0 2px 7px rgba(119,68,94,.035)}
        .search input:focus{border-color:#df81ad;box-shadow:0 0 0 3px rgba(217,67,142,.09)}
        .search input::placeholder{color:#a497a0}
        .search button{position:absolute;right:8px;top:6px;width:32px;height:32px;border:0;background:transparent;color:var(--pink);font-size:20px}
        .header-actions{display:flex;align-items:center;gap:23px;font-size:13px;font-weight:800;white-space:nowrap}
        .header-actions a{display:flex;align-items:center;gap:7px;transition:.2s}
        .header-actions a:hover{color:var(--pink)}
        .header-logout{display:inline-flex;align-items:center}
        .header-logout button{border:0;background:transparent;color:#9b5278;font-size:13px;font-weight:800;cursor:pointer}
        .header-logout button:hover{color:var(--pink)}
        .action-icon{font-size:23px;line-height:1;color:#c93681}
        .cart-count{display:inline-flex;align-items:center;justify-content:center;min-width:17px;height:17px;border-radius:50%;background:var(--pink);color:#fff;font-size:10px;margin-left:-9px;margin-top:-15px}
        .main-nav{background:#fff9fc;border-top:1px solid #f7eaf0}
        .nav-inner{max-width:1460px;margin:auto;padding:0 34px;min-height:47px;display:flex;justify-content:center;align-items:center;gap:clamp(18px,3vw,43px);overflow-x:auto}
        .nav-inner a{font-size:13px;font-weight:800;white-space:nowrap;color:#3e333c;padding:15px 0;position:relative}
        .nav-inner a:after{content:"";position:absolute;left:0;right:100%;bottom:8px;height:2px;background:var(--pink);transition:.2s}
        .nav-inner a:hover,.nav-inner a.active{color:var(--pink)}
        .nav-inner a:hover:after{right:0}
        .hero-wrap{max-width:1500px;margin:0 auto;padding:0 22px}
        .hero{height:360px;margin-top:0;position:relative;overflow:hidden;background:#f8dce9;box-shadow:0 10px 28px rgba(126,62,93,.12)}
        .hero-image{position:absolute;inset:0;background-image:linear-gradient(90deg,rgba(255,226,239,.96) 0%,rgba(255,229,241,.83) 37%,rgba(255,226,239,.05) 69%),url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1800&q=90');background-position:center, right 44%;background-size:cover}
        .hero-content{position:relative;z-index:2;max-width:610px;padding:64px 0 40px 9%}
        .hero-brand{font-size:17px;letter-spacing:2px;color:#45333f;font-weight:900;margin-bottom:12px}
        .hero-kicker{font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#a84d7e;font-weight:900;margin-bottom:10px}
        .hero h1{font-size:43px;line-height:1.12;color:#bd246f;font-weight:900;max-width:570px;margin-bottom:15px}
        .hero p{font-size:16px;line-height:1.55;color:#453741;max-width:420px;margin-bottom:23px;font-weight:700}
        .shop-btn{display:inline-flex;align-items:center;gap:12px;background:linear-gradient(100deg,#df3e8b,#c62c7b);color:#fff;padding:13px 29px;border-radius:28px;font-size:13px;font-weight:900;letter-spacing:.5px;box-shadow:0 6px 15px rgba(202,48,124,.2);transition:.2s}
        .shop-btn:hover{transform:translateY(-2px);box-shadow:0 9px 20px rgba(202,48,124,.28)}
        .hero-badge{position:absolute;right:15%;top:45px;width:105px;height:105px;border:2px solid white;border-radius:50%;background:rgba(217,67,142,.9);color:#fff;display:flex;align-items:center;justify-content:center;text-align:center;font-size:16px;line-height:1.15;font-weight:900;box-shadow:0 0 0 4px rgba(217,67,142,.18)}
        .hero-dots{position:absolute;bottom:16px;left:50%;display:flex;gap:9px;transform:translateX(-50%)}
        .hero-dots i{width:9px;height:9px;border-radius:50%;background:#fff;box-shadow:0 1px 4px #a65d81}
        .hero-dots i:first-child{background:#d93688}
        .service-bar{max-width:1410px;margin:16px auto 0;padding:16px 25px;background:rgba(255,239,247,.9);border:1px solid #f5dce8;border-radius:13px;display:grid;grid-template-columns:repeat(4,1fr);gap:15px}
        .service{display:flex;align-items:center;justify-content:center;gap:13px}
        .service-icon{font-size:28px;color:#d93688}
        .service strong{display:block;font-size:14px;font-weight:900;color:#382c36}
        .service small{display:block;font-size:11px;color:#766873;font-weight:700}
        .page-section{max-width:1410px;margin:35px auto 0;padding:0 25px}
        .category-row{display:grid;grid-template-columns:repeat(10,minmax(0,1fr));gap:14px}
        .category-item{text-align:center;min-width:0}
        .category-circle{width:86px;height:86px;margin:0 auto 8px;border-radius:50%;overflow:hidden;background:linear-gradient(145deg,#ffe5f0,#f4ccdf);display:flex;align-items:center;justify-content:center;border:1px solid #f6d9e7;box-shadow:0 5px 13px rgba(134,69,103,.07);transition:.2s}
        .category-circle img{width:100%;height:100%;object-fit:cover;mix-blend-mode:multiply}
        .category-circle span{font-size:30px;color:#d34b91}
        .category-item:hover .category-circle{transform:translateY(-4px);box-shadow:0 9px 18px rgba(134,69,103,.13)}
        .category-item h3{font-size:13px;line-height:1.25;font-weight:900;color:#3e303a}
        .promo-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-top:34px}
        .promo-card{height:145px;position:relative;overflow:hidden;border-radius:14px;padding:22px 25px;display:flex;align-items:center;box-shadow:0 6px 18px rgba(126,68,98,.07);background:#f3d9ed}
        .promo-card:after{content:"";position:absolute;right:-8px;top:-20px;width:53%;height:145%;background-size:cover;background-position:center;opacity:.88;mask-image:linear-gradient(90deg,transparent,#000 30%)}
        .promo-card.one{background:linear-gradient(105deg,#eadcf2,#f8eaf7)}
        .promo-card.one:after{background-image:url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=700&q=85')}
        .promo-card.two{background:linear-gradient(105deg,#f6e3dc,#fff0e8)}
        .promo-card.two:after{background-image:url('https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=700&q=85')}
        .promo-card.three{background:linear-gradient(105deg,#f8d9e8,#fcebf3)}
        .promo-card.three:after{background-image:url('https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=700&q=85')}
        .promo-copy{position:relative;z-index:2;max-width:62%}
        .promo-brand{font-family:'Playfair Display',serif;font-size:24px;color:#66516d;margin-bottom:4px}
        .promo-copy p{font-size:13px;color:#584655;font-weight:800;line-height:1.3}
        .promo-copy strong{display:block;font-size:30px;line-height:1;color:#d02f80;margin-top:5px;font-weight:900}
        .promo-copy small{font-size:10px;color:#6d5968;font-weight:800}
        .section-heading{display:flex;justify-content:space-between;align-items:end;margin-bottom:17px}
        .section-eyebrow{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#c34b88;font-weight:900;margin-bottom:4px}
        .section-heading h2{font-size:27px;line-height:1.2;font-weight:900;color:#342934}
        .see-all{font-size:13px;color:#c72e7d;font-weight:900}
        .see-all:hover{text-decoration:underline}
        .products{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px}
        .product-card{position:relative;min-width:0;background:#fff;border:1px solid #f0dfe7;border-radius:12px;overflow:hidden;box-shadow:0 4px 15px rgba(106,60,86,.045);transition:.22s}
        .product-card:hover{transform:translateY(-4px);box-shadow:0 12px 25px rgba(106,60,86,.12);border-color:#e9b8d0}
        .product-visual{height:220px;position:relative;padding:9px;background:linear-gradient(145deg,#fff8fb,#f8eaf1);display:flex;align-items:center;justify-content:center}
        .product-visual img{width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply;transition:.3s}
        .product-card:hover .product-visual img{transform:scale(1.045)}
        .product-badge{position:absolute;top:11px;left:10px;background:#d83c88;color:#fff;border-radius:20px;padding:5px 9px;font-size:9px;font-weight:900;letter-spacing:.3px}
        .wishlist-heart{position:absolute;top:9px;right:11px;border:0;background:rgba(255,255,255,.9);color:#d7438d;width:29px;height:29px;border-radius:50%;font-size:19px;line-height:1}
        .product-info{padding:12px 13px 14px}
        .product-brand{font-size:10px;color:#a25c80;text-transform:uppercase;letter-spacing:.7px;font-weight:900;margin-bottom:5px}
        .product-name{font-size:13px;font-weight:800;line-height:1.4;color:#3c303a;min-height:37px}
        .rating{font-size:11px;color:#e4a52f;margin-top:7px}.rating span{color:#91848d;margin-left:3px}
        .price-line{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-top:8px}
        .price{font-size:15px;font-weight:900;color:#302630}
        .old-price{font-size:10px;color:#a99da5;text-decoration:line-through}
        .product-cta{display:block;text-align:center;margin-top:11px;border:1px solid #d95a9b;color:#c63883;border-radius:6px;padding:8px 6px;font-size:10px;font-weight:900;transition:.2s}
        .product-cta:hover{background:#d9438e;color:#fff}
        .wide-promo{margin-top:36px;border-radius:16px;min-height:165px;padding:30px 45px;background:linear-gradient(100deg,#f4d7e7,#f9e9f1 55%,#f0dff0);display:flex;align-items:center;justify-content:space-between;gap:20px;overflow:hidden;position:relative;border:1px solid #efd3e2}
        .wide-promo:after{content:"";position:absolute;right:8%;top:-65px;width:250px;height:250px;border-radius:50%;background:radial-gradient(circle,#fff8fc 0 22%,#edbad3 23% 45%,transparent 46%);opacity:.8}
        .wide-promo-copy{position:relative;z-index:2}
        .wide-promo h2{font-family:'Playfair Display',serif;font-size:30px;color:#a63e78;margin:5px 0}
        .wide-promo p{font-size:13px;color:#6e5968;font-weight:700}
        .wide-promo .shop-btn{position:relative;z-index:3}
        .brand-list{display:grid;grid-template-columns:repeat(6,1fr);gap:12px}
        .brand-pill{padding:19px 8px;text-align:center;border:1px solid #efd8e4;border-radius:10px;background:linear-gradient(145deg,#fffafd,#f9eaf2);font-size:13px;font-weight:900;color:#89516f;letter-spacing:.4px}
        .newsletter{max-width:1410px;margin:45px auto 0;padding:0 25px}
        .newsletter-inner{padding:30px 35px;border-radius:15px;background:linear-gradient(105deg,#f8dce9,#fff0f6);display:flex;align-items:center;justify-content:space-between;gap:20px}
        .newsletter h2{font-size:23px;color:#a63e78;font-weight:900}
        .newsletter p{font-size:12px;color:#755f6d;margin-top:4px}
        .newsletter-note{font-size:11px;color:#8a7180;font-weight:700}
        .footer{margin-top:50px;background:linear-gradient(115deg,#55394e,#493244 65%,#65435a);color:#fff;padding:45px 25px 22px}
        .footer-inner{max-width:1360px;margin:auto;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:38px}
        .footer-logo{font-family:'Playfair Display',serif;font-size:28px;letter-spacing:2px;color:#ffb9d8;margin-bottom:12px}
        .footer h4{font-size:13px;margin-bottom:12px;color:#fff;font-weight:900}
        .footer p,.footer a{font-size:12px;line-height:2;color:#e5d4df}
        .footer a:hover{color:#ffb9d8}
        .copyright{max-width:1360px;margin:28px auto 0;padding-top:17px;border-top:1px solid rgba(255,255,255,.17);font-size:10px;color:#c9b7c3}
        .popup-backdrop{position:fixed;inset:0;z-index:100;display:none;align-items:center;justify-content:center;padding:18px;background:rgba(47,27,40,.48)}
        .popup-backdrop.show{display:flex}
        .popup{position:relative;width:min(540px,100%);min-height:265px;border-radius:18px;overflow:hidden;background:linear-gradient(120deg,#f6d5e5,#fff4f9 72%);box-shadow:0 20px 60px rgba(39,19,32,.25);display:flex;align-items:center}
        .popup-copy{position:relative;z-index:2;padding:34px;max-width:360px}
        .popup-copy small{font-size:10px;letter-spacing:2px;color:#c34b88;font-weight:900;text-transform:uppercase}
        .popup-copy h2{font-family:'Playfair Display',serif;font-size:31px;line-height:1.15;color:#6e3556;margin:10px 0}
        .popup-copy p{font-size:13px;color:#715c69;line-height:1.6;margin-bottom:18px}
        .popup-art{position:absolute;right:-15px;bottom:-30px;width:43%;height:115%;background:linear-gradient(145deg,rgba(239,151,190,.3),rgba(213,76,145,.7)),url('https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=700&q=85') center/cover;clip-path:ellipse(72% 70% at 72% 60%)}
        .popup-close{position:absolute;right:12px;top:10px;z-index:4;border:0;background:#fff;color:#a94b7c;border-radius:50%;width:30px;height:30px;font-size:19px}
        @media(max-width:1050px){
            .header-main{grid-template-columns:190px 1fr auto;gap:18px;padding:12px 22px}
            .logo{font-size:31px}.header-actions{gap:14px}.header-actions .action-label{display:none}
            .category-row{grid-template-columns:repeat(5,1fr);row-gap:18px}
            .products{grid-template-columns:repeat(4,minmax(0,1fr))}
            .nav-inner{justify-content:flex-start}
        }
        @media(max-width:720px){
            .announcement{gap:10px;font-size:9px;overflow:hidden}.announcement span:nth-child(n+3){display:none}
            .header-main{grid-template-columns:1fr auto;gap:12px;padding:12px 15px}
            .logo{font-size:29px}.search{grid-column:1/-1;grid-row:2}
            .header-actions{grid-column:2;grid-row:1;gap:12px}
            .main-nav .nav-inner{padding:0 15px;gap:22px;min-height:43px}
            .nav-inner a{font-size:12px}
            .hero-wrap{padding:0}.hero{height:310px}
            .hero-image{background-image:linear-gradient(90deg,rgba(255,226,239,.97),rgba(255,226,239,.76) 55%,rgba(255,226,239,.1)),url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1100&q=85');background-position:center,right center}
            .hero-content{padding:48px 25px;max-width:78%}.hero h1{font-size:32px}.hero p{font-size:13px}
            .hero-badge{right:5%;top:25px;width:75px;height:75px;font-size:12px}
            .service-bar{margin:12px 12px 0;padding:13px 8px;grid-template-columns:repeat(2,1fr);gap:13px}
            .service{justify-content:flex-start;padding-left:8px}.service-icon{font-size:23px}.service strong{font-size:12px}.service small{font-size:10px}
            .page-section{padding:0 14px;margin-top:28px}
            .category-row{grid-template-columns:repeat(5,minmax(0,1fr));gap:14px 7px}
            .category-circle{width:58px;height:58px}.category-item h3{font-size:10px}
            .promo-grid{grid-template-columns:1fr;gap:10px;margin-top:24px}
            .promo-card{height:115px}
            .section-heading h2{font-size:23px}
            .products{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
            .product-visual{height:175px}.product-info{padding:10px}.product-name{font-size:12px;min-height:35px}
            .price{font-size:13px}
            .wide-promo{padding:25px 22px;display:block}.wide-promo h2{font-size:25px}.wide-promo .shop-btn{margin-top:16px}
            .brand-list{grid-template-columns:repeat(3,1fr)}
            .newsletter-inner{padding:23px;display:block}.newsletter h2{font-size:20px}.newsletter-note{display:block;margin-top:12px}
            .footer-inner{grid-template-columns:1fr 1fr;gap:25px}
        }
        @media(max-width:420px){
            .hero{height:290px}.hero-content{padding:40px 20px;max-width:83%}.hero h1{font-size:28px}.hero-brand{font-size:14px}
            .category-circle{width:52px;height:52px}
            .product-visual{height:155px}
            .footer-inner{grid-template-columns:1fr}
            .popup-copy{padding:27px;max-width:78%}.popup-copy h2{font-size:25px}.popup-art{width:35%}
        }

        /* VELORA refresh: clean white storefront + vivid beauty-pink accents */
        body{background:#fff;font-size:14px;color:#29232a}
        .announcement{height:38px;background:#fff3f7;color:#d93678;font-size:12px}
        .site-header{background:#fff;box-shadow:0 2px 12px rgba(50,25,40,.07);border-bottom:1px solid #f3e9ee}
        .header-main{max-width:1320px;min-height:76px;grid-template-columns:220px minmax(260px,1fr) auto;gap:28px}
        .logo{color:#30242e;font-size:35px}
        .logo small{color:#ad7a91}
        .search input{border-radius:5px;background:#fff;height:43px;border-color:#e8e1e5}
        .search button{color:#777}
        .header-actions{gap:20px}
        .main-nav{background:#fff;border-top:0}
        .nav-inner{max-width:1320px;min-height:52px;gap:clamp(18px,2.6vw,36px)}
        .nav-inner a{padding:15px 0;color:#332c32}
        .nav-inner a:after{background:#e72e78}
        .hero-wrap{max-width:1320px;padding:0 22px}
        .hero{height:300px;margin-top:12px;border-radius:4px;box-shadow:none}
        .hero-image{background-image:linear-gradient(90deg,rgba(255,235,243,.95),rgba(255,235,243,.7) 40%,rgba(255,235,243,.04) 72%),url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1800&q=90')}
        .hero h1{color:#c92269}
        .service-bar{background:#fff;border:1px solid #f1e6eb;border-radius:6px;box-shadow:0 3px 14px rgba(50,25,40,.04)}
        .page-section{max-width:1320px}
        .category-circle{border-radius:50%;background:#fff0f5}
        .promo-card{border-radius:6px}
        .section-heading h2{font-size:25px}
        .products{grid-template-columns:repeat(5,minmax(0,1fr));gap:16px}
        .product-card{border:1px solid #eee7eb;border-radius:7px;box-shadow:0 2px 9px rgba(30,20,28,.05)}
        .product-visual{height:235px;background:#fff;padding:12px}
        .product-badge{background:#e72e78;border-radius:2px}
        .wishlist-heart{border:1px solid #eee;border-radius:50%}
        .product-cta{background:#fff;border-color:#e32d76;color:#d32670;border-radius:4px}
        .product-cta:hover{background:#e32d76}
        .flash-sale{max-width:1320px;margin:28px auto 0;padding:0 22px}
        .flash-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
        .flash-title{font-size:27px;font-weight:900;color:#30242e}
        .flash-title span{color:#e72e78}
        .flash-timer{background:#e72e78;color:#fff;border-radius:4px;padding:8px 13px;font-size:13px;font-weight:900}
        .flash-track{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:14px;background:linear-gradient(110deg,#9b1763,#d52b82 55%,#9e1a68);padding:18px;border-radius:5px}
        .flash-track .product-card{border:0}
        .flash-track .product-visual{height:190px}
        .flash-track .product-info{padding:10px}
        .flash-track .product-cta{font-size:10px}
        .flash-tag{position:absolute;top:0;left:0;background:#e72e78;color:#fff;padding:5px 8px;font-size:10px;font-weight:900;z-index:2}
        .wide-promo{border-radius:7px}
        .brand-pill{border-radius:5px;background:#fff;border-color:#eee1e8}
        .newsletter-inner{border-radius:7px}
        .footer{background:#342630}
        @media(max-width:1050px){
            .header-main{grid-template-columns:180px 1fr auto;gap:15px}
            .flash-track{grid-template-columns:repeat(3,minmax(0,1fr))}
        }
        @media(max-width:720px){
            .announcement{font-size:9px;gap:9px}
            .header-main{grid-template-columns:1fr auto}
            .hero-wrap{padding:0}.hero{height:270px}
            .hero-content{padding:40px 22px;max-width:78%}
            .flash-sale{padding:0 12px}
            .flash-track{grid-template-columns:repeat(2,minmax(0,1fr));padding:10px;gap:9px}
            .flash-track .product-visual{height:155px}
            .products{grid-template-columns:repeat(2,minmax(0,1fr))}
            .product-visual{height:180px}
        }


        /* Final alignment and spacing refinements */
        .header-main,.nav-inner,.hero-wrap,.service-bar,.page-section,.flash-sale,.newsletter-inner,.footer-inner{
            width:100%;
        }
        .header-main{max-width:1320px;padding-left:28px;padding-right:28px}
        .nav-inner{max-width:1320px;padding-left:28px;padding-right:28px}
        .hero-wrap{max-width:1320px;padding:0 28px}
        .hero{height:315px;border-radius:8px;overflow:hidden}
        .hero-content{padding-top:68px;padding-left:7%;max-width:650px}
        .hero h1{font-family:'Playfair Display',serif;font-size:clamp(34px,3.5vw,48px);max-width:540px}
        .hero p{max-width:440px}
        .hero-badge{right:9%;top:38px;width:92px;height:92px;font-size:13px}
        .service-bar,.page-section,.flash-sale,.newsletter{max-width:1320px;padding-left:28px;padding-right:28px}
        .service-bar{margin-top:18px;border-radius:8px}
        .page-section{margin-top:38px}
        .category-row{grid-template-columns:repeat(10,minmax(0,1fr));align-items:start;justify-items:center;gap:16px}
        .category-item{width:100%;max-width:112px}
        .category-circle{width:78px;height:78px}
        .promo-grid{gap:18px;margin-top:38px}
        .promo-card{height:150px;border-radius:8px}
        .section-heading{min-height:42px;margin-bottom:18px}
        .products{grid-template-columns:repeat(auto-fit,minmax(205px,230px));justify-content:center;align-items:stretch;gap:18px}
        .product-card{width:100%;border-radius:8px}
        .product-visual{height:215px;padding:12px;background:#fff}
        .product-info{min-height:150px;display:flex;flex-direction:column}
        .product-name{min-height:38px}
        .price-line{margin-top:auto;padding-top:9px}
        .product-cta{margin-top:12px;padding:9px 8px;font-size:11px}
        .flash-sale{margin-top:36px}
        .flash-top{margin-bottom:16px}
        .flash-title{font-size:25px}
        .flash-track{grid-template-columns:repeat(auto-fit,minmax(195px,220px));justify-content:center;gap:16px;padding:20px;border-radius:8px}
        .flash-track .product-visual{height:180px}
        .flash-track .product-info{min-height:142px}
        .brand-list{grid-template-columns:repeat(auto-fit,minmax(150px,1fr));justify-items:stretch;gap:14px}
        .brand-pill{min-height:58px;display:flex;align-items:center;justify-content:center}
        .wide-promo{min-height:170px;border-radius:8px}
        .newsletter-inner{max-width:1264px;margin:auto;border-radius:8px}
        .footer-inner{max-width:1264px}
        .cart-count{min-width:16px;height:16px;font-size:9px}
        .action-icon{font-size:20px}
        @media(max-width:1050px){
            .header-main{padding-left:20px;padding-right:20px}
            .hero-wrap,.service-bar,.page-section,.flash-sale,.newsletter{padding-left:20px;padding-right:20px}
            .category-row{grid-template-columns:repeat(5,minmax(0,1fr))}
            .products{grid-template-columns:repeat(auto-fit,minmax(190px,220px))}
            .flash-track{grid-template-columns:repeat(auto-fit,minmax(180px,210px))}
        }
        @media(max-width:720px){
            .hero-wrap{padding:0}.hero{height:270px;border-radius:0}
            .hero-content{padding:38px 20px;max-width:82%}
            .hero h1{font-size:31px}
            .hero-badge{width:68px;height:68px;font-size:10px;right:5%;top:20px}
            .service-bar,.page-section,.flash-sale,.newsletter{padding-left:14px;padding-right:14px}
            .category-row{grid-template-columns:repeat(5,minmax(0,1fr));gap:16px 8px}
            .category-circle{width:58px;height:58px}
            .promo-grid{grid-template-columns:1fr}
            .products{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
            .product-visual{height:165px}
            .product-info{min-height:145px;padding:10px}
            .flash-track{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;padding:10px}
            .flash-track .product-visual{height:150px}
            .brand-list{grid-template-columns:repeat(2,minmax(0,1fr))}
        }


        /* Hero carousel: 3 clickable slides */
        .hero-carousel{position:relative;isolation:isolate;background:#f8dce9}
        .hero-slide{position:absolute;inset:0;opacity:0;visibility:hidden;transition:opacity .55s ease;pointer-events:none}
        .hero-slide.active{opacity:1;visibility:visible;pointer-events:auto;z-index:1}
        .hero-slide .hero-image{position:absolute;inset:0;background-image:linear-gradient(90deg,rgba(255,235,243,.96) 0%,rgba(255,229,241,.82) 39%,rgba(255,226,239,.04) 74%),var(--hero-photo);background-size:cover;background-position:center,right 45%}
        .hero-slide .hero-content{position:relative;z-index:2}
        .hero-arrow{position:absolute;z-index:5;top:50%;transform:translateY(-50%);width:38px;height:38px;border:1px solid rgba(255,255,255,.85);border-radius:50%;background:rgba(255,255,255,.88);color:#cf2d78;font-size:27px;line-height:1;box-shadow:0 3px 12px rgba(70,30,50,.12)}
        .hero-arrow.prev{left:16px}.hero-arrow.next{right:16px}
        .hero-dots{z-index:6;left:50%;bottom:15px;display:flex;gap:8px}
        .hero-dots button{width:9px;height:9px;border:0;border-radius:50%;background:rgba(255,255,255,.85);box-shadow:0 1px 5px #8c5571;padding:0}
        .hero-dots button.active{width:24px;border-radius:8px;background:#d93688}
        /* Product shelves align from the left, with consistent card sizing */
        .products{grid-template-columns:repeat(5,minmax(0,1fr));justify-content:start;align-items:stretch}
        .product-card{min-width:0}
        .product-info{display:flex;flex-direction:column;min-height:148px}
        .product-cta{margin-top:auto}
        .demo-product{position:relative}
        .demo-product .product-badge{background:#8e7b88}
        .demo-note{display:block;margin-top:5px;color:#9a8993;font-size:9px;font-weight:700}
        @media(max-width:1050px){.products{grid-template-columns:repeat(4,minmax(0,1fr))}}
        @media(max-width:720px){.products{grid-template-columns:repeat(2,minmax(0,1fr))}.hero-arrow{width:31px;height:31px;font-size:22px}.hero-arrow.prev{left:8px}.hero-arrow.next{right:8px}}


        /* Rich lower-page editorial sections */
        .flash-sale{margin-top:40px}
        .flash-track{grid-template-columns:repeat(5,minmax(0,1fr));align-items:stretch;justify-content:stretch;gap:15px;padding:20px}
        .flash-track .product-card{min-width:0}
        .flash-track .product-info{min-height:155px;display:flex;flex-direction:column}
        .flash-track .price-line{margin-top:auto;padding-top:8px}
        .demo-note{display:block;margin-top:7px;color:#a28c98;font-size:9px;line-height:1.4}
        .demo-cta{display:block;text-align:center;margin-top:10px;border:1px solid #efc8d9;border-radius:4px;padding:8px;color:#bd7896;background:#fff7fa;font-size:10px;font-weight:900}
        .velora-benefits{margin-top:52px}
        .benefit-heading{text-align:center;margin-bottom:23px}
        .benefit-heading h2{font:700 30px 'Playfair Display',serif;color:#392b35;margin:5px 0 7px}
        .benefit-heading p{font-size:13px;color:#8a7882}
        .benefit-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
        .benefit-card{min-height:170px;text-align:center;padding:24px 18px;background:linear-gradient(145deg,#fff,#fff4f8);border:1px solid #f1dfe8;border-radius:10px;box-shadow:0 5px 18px rgba(112,59,87,.045)}
        .benefit-card>span{display:grid;place-items:center;width:42px;height:42px;margin:0 auto 12px;border-radius:50%;background:#fbe1ec;color:#d33b83;font-size:22px}
        .benefit-card h3{font-size:14px;color:#493542;margin-bottom:7px}
        .benefit-card p{font-size:11px;line-height:1.65;color:#8a7882}
        .beauty-editorial{display:grid;grid-template-columns:1fr 1fr;min-height:280px;margin-top:45px;border-radius:12px;overflow:hidden;background:#f9e4ed;border:1px solid #f1d8e4}
        .editorial-image{min-height:280px;background:url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1000&q=88') center/cover}
        .editorial-copy{padding:40px 42px;display:flex;flex-direction:column;align-items:flex-start;justify-content:center}
        .editorial-copy h2{font:700 30px/1.2 'Playfair Display',serif;color:#873b63;margin:7px 0 12px;max-width:440px}
        .editorial-copy p{font-size:13px;line-height:1.8;color:#765e6d;max-width:450px;margin-bottom:20px}
        .popup-backdrop{backdrop-filter:blur(5px);background:rgba(48,25,40,.58)}
        .popup.popup-wide{width:min(760px,100%);min-height:0;display:block;padding:35px;background:linear-gradient(135deg,#fff8fb,#f8dce9 55%,#f2c5dc);border:1px solid rgba(255,255,255,.8);border-radius:22px}
        .popup-head{text-align:center;padding:6px 25px 20px}
        .popup-kicker{font-size:10px;letter-spacing:3px;font-weight:900;color:#c03b7d}
        .popup-head h2{font:700 34px 'Playfair Display',serif;color:#713653;margin:9px 0}
        .popup-head p{font-size:13px;color:#826b79}
        .popup-offers{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
        .popup-offer{min-height:155px;border-radius:13px;padding:18px 15px;display:flex;flex-direction:column;justify-content:flex-end;color:#fff;position:relative;overflow:hidden;box-shadow:0 8px 18px rgba(116,48,83,.12)}
        .popup-offer:before{content:"";position:absolute;inset:0;opacity:.96;z-index:0}
        .offer-one:before{background:linear-gradient(145deg,rgba(177,35,104,.42),rgba(130,24,83,.93)),url('https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=500&q=80') center/cover}
        .offer-two:before{background:linear-gradient(145deg,rgba(209,93,139,.25),rgba(158,53,105,.9)),url('https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=500&q=80') center/cover}
        .offer-three:before{background:linear-gradient(145deg,rgba(179,116,151,.28),rgba(105,67,113,.9)),url('https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=500&q=80') center/cover}
        .popup-offer>*{position:relative;z-index:1}
        .popup-offer .offer-icon{font-size:22px;margin-bottom:auto}
        .popup-offer small{font-size:8px;letter-spacing:1.3px;font-weight:900;margin:14px 0 5px}
        .popup-offer strong{font:700 18px 'Playfair Display',serif}
        .popup-offer>span:last-child{font-size:10px;margin-top:4px;color:#fff0f6}
        .popup-main-cta{display:flex;justify-content:center;align-items:center;gap:10px;width:max-content;margin:23px auto 0;padding:13px 28px;border-radius:30px;background:linear-gradient(100deg,#e63d8c,#c72c78);color:#fff;font-size:12px;font-weight:900;box-shadow:0 7px 17px rgba(199,44,120,.22)}
        .popup-footnote{text-align:center;color:#a77b91;font-size:9px;letter-spacing:2px;font-weight:900;margin-top:15px}
        .popup-close{background:#fff;box-shadow:0 2px 9px rgba(90,40,65,.1)}
        @media(max-width:1050px){.flash-track{grid-template-columns:repeat(4,minmax(0,1fr))}.benefit-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:720px){
            .flash-track{grid-template-columns:repeat(2,minmax(0,1fr));padding:11px;gap:10px}
            .benefit-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
            .benefit-card{padding:18px 12px;min-height:155px}
            .benefit-heading h2{font-size:24px}
            .beauty-editorial{grid-template-columns:1fr}
            .editorial-image{min-height:180px}
            .editorial-copy{padding:25px}
            .editorial-copy h2{font-size:25px}
            .popup.popup-wide{padding:27px 17px 22px}
            .popup-head{padding:8px 15px 17px}
            .popup-head h2{font-size:26px}
            .popup-offers{gap:8px}
            .popup-offer{min-height:135px;padding:12px 10px}
            .popup-offer strong{font-size:15px}
            .popup-offer small{font-size:7px}
        }


        .newsletter{margin-top:48px;margin-bottom:0}
        .newsletter-inner{position:relative;overflow:hidden;min-height:126px;padding:30px 36px;background:linear-gradient(105deg,#f7d7e5 0%,#fff0f6 52%,#f9e2ed 100%);border:1px solid #f0d4e1;box-shadow:0 7px 22px rgba(126,62,93,.06)}
        .newsletter-inner:after{content:"✧";position:absolute;right:25%;top:-36px;font-size:145px;line-height:1;color:rgba(213,73,139,.09);pointer-events:none}
        .newsletter h2{font:700 25px 'Playfair Display',serif;color:#a63e78}
        .newsletter p{font-size:13px;line-height:1.6}
        .newsletter-note{position:relative;z-index:1;letter-spacing:1px}
        .footer{margin-top:42px}
        @media(max-width:720px){.newsletter-inner{padding:23px 20px;min-height:0}.newsletter h2{font-size:21px}.newsletter-inner:after{right:4%;font-size:100px}}

    </style>
</head>
<body>
    @auth
        @php
            $veloraUnreadNotifications = \Illuminate\Support\Facades\DB::table('notifications')
                ->where('user_id', Auth::id())
                ->where('is_read', 0)
                ->count();
        @endphp
        <a href="{{ route('notifications.index') }}" aria-label="Notifikasi"
           style="position:fixed;right:22px;bottom:24px;z-index:9998;width:54px;height:54px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#e978ad,#c83d87);color:white;font-size:23px;box-shadow:0 7px 22px rgba(160,55,110,.28);text-decoration:none;">
            ♧
            @if($veloraUnreadNotifications > 0)
                <span style="position:absolute;top:-4px;right:-4px;min-width:20px;height:20px;padding:0 5px;border-radius:20px;background:#6d3159;color:#fff;font:800 10px/20px Arial;text-align:center;">{{ $veloraUnreadNotifications > 99 ? '99+' : $veloraUnreadNotifications }}</span>
            @endif
        </a>
    @endauth

    @if(session('success') || session('error'))
        <div id="velora-notification"
             style="position:fixed;top:22px;right:22px;z-index:10000;max-width:min(420px,calc(100vw - 32px));padding:17px 21px;border-radius:13px;background:{{ session('success') ? '#f0fff5' : '#fff0f1' }};color:{{ session('success') ? '#247747' : '#bd3458' }};border:1px solid {{ session('success') ? '#b9e8c9' : '#f2c5ce' }};box-shadow:0 10px 30px rgba(70,30,55,.16);font-size:13px;font-weight:800;line-height:1.6;">
            {{ session('success') ?? session('error') }}
            <button type="button" onclick="this.parentElement.remove()" aria-label="Tutup" style="float:right;margin-left:12px;border:0;background:transparent;color:inherit;font-size:18px;cursor:pointer;">×</button>
        </div>
        <script>
            setTimeout(() => {
                const notice = document.getElementById('velora-notification');
                if (notice) {
                    notice.style.transition = 'opacity .4s ease';
                    notice.style.opacity = '0';
                    setTimeout(() => notice.remove(), 400);
                }
            }, 6000);
        </script>
    @endif

    <div class="announcement">
        <span>✓ 100% Original</span><span>|</span>
        <span>♧ Gratis Ongkir Min. Belanja Rp199.000</span><span>|</span>
        <span>◇ Banyak Promo</span><span>|</span>
        <span>✧ Beauty Rewards</span>
    </div>

    <header class="site-header">
        <div class="header-main">
            <a href="{{ route('home') }}" class="logo">✦ VELORA<small>BEAUTY & CARE</small></a>
            <form class="search" action="{{ route('home') }}" method="GET">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk, brand, atau kategori...">
                <button type="submit" aria-label="Cari">⌕</button>
            </form>
            <div class="header-actions">
                @guest
                    <a href="{{ route('login') }}"><span class="action-icon">♙</span><span class="action-label">Masuk / Daftar</span></a>
                    <a href="{{ route('login') }}"><span class="action-icon">♡</span><span class="action-label">Wishlist</span></a>
                    <a href="{{ route('login') }}"><span class="action-icon">🛒</span><span class="action-label">Keranjang</span></a>
                @else
                    <a href="{{ route('home') }}"><span class="action-icon">♙</span><span class="action-label">{{ Auth::user()->name }}</span></a>
                    <a href="#featured"><span class="action-icon">♡</span><span class="action-label">Wishlist</span></a>
                    <a href="{{ route('cart.index') }}"><span class="action-icon">🛒</span><span class="action-label">Keranjang</span></a>
                    <form class="header-logout" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>
        <nav class="main-nav">
            <div class="nav-inner">
                <a href="#brands">Brands</a><a href="#kategori">Makeup</a><a href="#kategori">Skincare</a>
                <a href="#kategori">Haircare</a><a href="#kategori">Bodycare</a><a href="#kategori">Fragrance</a>
                <a href="#kategori">Tools & Accessories</a><a href="#kategori">Men</a>
                <a href="#new">New Arrivals</a><a href="#featured">Best Sellers</a><a class="active" href="#promo">Promo</a>
            </div>
        </nav>
    </header>

    <main>
        @php
            $heroSlides = [];
            if (isset($banners) && $banners->count()) {
                foreach ($banners->take(3) as $banner) {
                    $title = trim((string) $banner->title);
                    if ($title === '' || preg_match('/^banner\s*\d*$/i', $title)) {
                        $title = 'Your glow, your way.';
                    }
                    $heroSlides[] = [
                        'title' => $title,
                        'subtitle' => $banner->subtitle ?: 'Temukan beauty essentials pilihan untuk merawat dan mengekspresikan dirimu.',
                        'image' => asset('storage/'.$banner->image),
                        'link' => $banner->link ?: '#featured',
                        'kicker' => 'YOUR BEAUTY, YOUR WAY',
                    ];
                }
            }
            $fallbackSlides = [
                ['title'=>'Glow beautifully, every day.','subtitle'=>'Temukan skincare dan makeup favorit untuk menemani setiap versi terbaik dirimu.','image'=>'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=1800&q=90','link'=>'#featured','kicker'=>'DISCOVER YOUR GLOW'],
                ['title'=>'A little care, a lot of confidence.','subtitle'=>'Rawat dirimu dengan pilihan beauty essentials dari VELORA.','image'=>'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1800&q=90','link'=>'#kategori','kicker'=>'LOVE YOURSELF MORE'],
                ['title'=>'Find your beauty favorites.','subtitle'=>'Jelajahi koleksi skincare, makeup, haircare, dan banyak lagi.','image'=>'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=1800&q=90','link'=>'#new','kicker'=>'BEAUTY STARTS HERE'],
            ];
            foreach ($fallbackSlides as $fallback) {
                if (count($heroSlides) >= 3) break;
                $heroSlides[] = $fallback;
            }
        @endphp
        <div class="hero-wrap">
            <section class="hero hero-carousel" id="veloraHero">
                @foreach($heroSlides as $index => $slide)
                    <article class="hero-slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}" style="--hero-photo:url('{{ $slide['image'] }}')">
                        <div class="hero-image"></div>
                        <div class="hero-content">
                            <div class="hero-brand">VELORA BEAUTY PICKS</div>
                            <div class="hero-kicker">{{ $slide['kicker'] }}</div>
                            <h1>{{ $slide['title'] }}</h1>
                            <p>{{ $slide['subtitle'] }}</p>
                            <a class="shop-btn" href="{{ $slide['link'] }}">SHOP NOW <span>›</span></a>
                        </div>
                        <div class="hero-badge">BEAUTY<br>FAVORITES</div>
                    </article>
                @endforeach
                <button class="hero-arrow prev" type="button" aria-label="Banner sebelumnya">‹</button>
                <button class="hero-arrow next" type="button" aria-label="Banner berikutnya">›</button>
                <div class="hero-dots" aria-label="Pilih banner">
                    @foreach($heroSlides as $index => $slide)
                        <button type="button" class="{{ $index === 0 ? 'active' : '' }}" data-go-slide="{{ $index }}" aria-label="Banner {{ $index + 1 }}"></button>
                    @endforeach
                </div>
            </section>
        </div>

        <section class="service-bar" aria-label="Keunggulan VELORA">
            <div class="service"><span class="service-icon">♧</span><div><strong>100% Original</strong><small>Produk asli & resmi</small></div></div>
            <div class="service"><span class="service-icon">♧</span><div><strong>Gratis Ongkir</strong><small>Min. belanja Rp199.000</small></div></div>
            <div class="service"><span class="service-icon">◇</span><div><strong>Banyak Promo</strong><small>Temukan penawaran menarik</small></div></div>
            <div class="service"><span class="service-icon">♕</span><div><strong>Beauty Rewards</strong><small>Belanja makin menyenangkan</small></div></div>
        </section>


            @php
                $productPhotos = [
                    'photo-1608248543803-ba4f8c70ae0b','photo-1556229010-6c3f2c9ca5f8',
                    'photo-1598440947619-2c35fc9aa908','photo-1601049541289-9b1b7bbbfe19',
                    'photo-1608571423902-eed4a5ad8108','photo-1611930022073-b7a4ba5fcccd',
                    'photo-1571781926291-c477ebfd024b','photo-1596462502278-27bfdc403348',
                    'photo-1600185365483-26d7a4cc7519','photo-1612817288484-6f916006741a',
                    'photo-1556228720-195a672e8a03','photo-1570194065650-d99fb4bedf0a'
                ];
            @endphp

        <section class="flash-sale" id="flash-sale">
            <div class="flash-top">
                <div class="flash-title">⚡ <span>FLASH SALE</span> VELORA</div>
                <div class="flash-timer">PROMO HARI INI</div>
            </div>
            <div class="flash-track">
                @foreach($featuredProducts->take(5) as $index => $product)
                    <article class="product-card">
                        <div class="product-visual">
                            <span class="flash-tag">SPECIAL DEAL</span>
                            <img src="https://images.unsplash.com/{{ $productPhotos[$index % count($productPhotos)] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $product->name }}" loading="lazy">
                            <button class="wishlist-heart" type="button" aria-label="Wishlist" onclick="window.location.href='{{ route('login') }}'">♡</button>
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $product->brand_name ?? 'VELORA BEAUTY' }}</div>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="price-line">
                                <span class="price">Rp {{ number_format($product->discount_price ?: $product->price,0,',','.') }}</span>
                                @if($product->discount_price)<span class="old-price">Rp {{ number_format($product->price,0,',','.') }}</span>@endif
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="product-cta">BELI SEKARANG</a>
                        </div>
                    </article>
                @endforeach
                @php
                    $flashDemo = [
                        ['brand'=>'VELORA BEAUTY','name'=>'Hydrating Glow Serum','price'=>'89.000','old'=>'119.000','photo'=>'photo-1608248543803-ba4f8c70ae0b'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Daily Gentle Cleanser','price'=>'65.000','old'=>'85.000','photo'=>'photo-1556229010-6c3f2c9ca5f8'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Brightening Essence','price'=>'79.000','old'=>'99.000','photo'=>'photo-1598440947619-2c35fc9aa908'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Nourishing Body Lotion','price'=>'55.000','old'=>'75.000','photo'=>'photo-1601049541289-9b1b7bbbfe19'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Soft Matte Lip Cream','price'=>'49.000','old'=>'69.000','photo'=>'photo-1596462502278-27bfdc403348'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Daily UV Sunscreen','price'=>'59.000','old'=>'79.000','photo'=>'photo-1608571423902-eed4a5ad8108'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Rose Petal Face Mist','price'=>'45.000','old'=>'60.000','photo'=>'photo-1611930022073-b7a4ba5fcccd'],
                    ];
                    $flashDemoCount = max(0, 10 - $featuredProducts->take(5)->count());
                @endphp
                @for($flashIndex = 0; $flashIndex < $flashDemoCount; $flashIndex++)
                    @php $demoFlash = $flashDemo[$flashIndex % count($flashDemo)]; @endphp
                    <article class="product-card demo-product">
                        <div class="product-visual">
                            <span class="flash-tag">PREVIEW DEAL</span>
                            <img src="https://images.unsplash.com/{{ $demoFlash['photo'] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $demoFlash['name'] }}" loading="lazy">
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $demoFlash['brand'] }}</div>
                            <div class="product-name">{{ $demoFlash['name'] }}</div>
                            <div class="price-line"><span class="price">Rp {{ $demoFlash['price'] }}</span><span class="old-price">Rp {{ $demoFlash['old'] }}</span></div>
                            <span class="product-cta demo-cta">SEGERA HADIR</span>
                            <small class="demo-note">Produk contoh — belum bisa dibeli</small>
                        </div>
                    </article>
                @endfor
            </div>
        </section>

        <section class="page-section" id="kategori">
            <div class="category-row">
                @php
                    $categoryVisuals = [
                        ['Makeup','https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=240&q=85'],
                        ['Skincare','https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?auto=format&fit=crop&w=240&q=85'],
                        ['Haircare','https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?auto=format&fit=crop&w=240&q=85'],
                        ['Bodycare','https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=240&q=85'],
                        ['Fragrance','https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=240&q=85'],
                        ['Tools & Accessories','https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=240&q=85'],
                        ['Men','https://images.unsplash.com/photo-1547887538-e3a2f32cb1cc?auto=format&fit=crop&w=240&q=85'],
                        ['New Arrivals',''],
                        ['Best Sellers',''],
                        ['Promo','']
                    ];
                @endphp
                @foreach($categoryVisuals as $visual)
                    <a class="category-item" href="#featured">
                        <div class="category-circle">
                            @if($visual[1])
                                <img src="{{ $visual[1] }}" alt="{{ $visual[0] }}" loading="lazy">
                            @else
                                <span>{{ $visual[0] === 'Promo' ? '%' : ($visual[0] === 'Best Sellers' ? '♕' : '☆') }}</span>
                            @endif
                        </div>
                        <h3>{{ $visual[0] }}</h3>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="page-section promo-grid" id="promo">
            <a href="#featured" class="promo-card one"><div class="promo-copy"><div class="promo-brand">SOMETHINC</div><p>Discover your daily essentials</p><strong>BEAUTY PICKS</strong><small>Explore the collection</small></div></a>
            <a href="#featured" class="promo-card two"><div class="promo-copy"><div class="promo-brand">Wardah</div><p>Your everyday beauty companion</p><strong>GLOW ON</strong><small>Find your favorites</small></div></a>
            <a href="#featured" class="promo-card three"><div class="promo-copy"><div class="promo-brand">emina</div><p>Make every day lovely</p><strong>LOVE YOUR LOOK</strong><small>Explore more at VELORA</small></div></a>
        </section>

        <section class="page-section" id="featured">
            <div class="section-heading">
                <div><div class="section-eyebrow">Customer favorites</div><h2>Best Sellers</h2></div>
                <a href="#new" class="see-all">Lihat Semua ›</a>
            </div>
            <div class="products">
                @foreach($featuredProducts as $index => $product)
                    <article class="product-card">
                        <div class="product-visual">
                            <img src="https://images.unsplash.com/{{ $productPhotos[$index % count($productPhotos)] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $product->name }}" loading="lazy">
                            <span class="product-badge">BEST SELLER</span>
                            <button class="wishlist-heart" type="button" aria-label="Wishlist" onclick="window.location.href='{{ route('login') }}'">♡</button>
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $product->brand_name ?? 'VELORA BEAUTY' }}</div>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="rating">★★★★★ <span>Beauty pick</span></div>
                            <div class="price-line">
                                <span class="price">Rp {{ number_format($product->discount_price ?: $product->price,0,',','.') }}</span>
                                @if($product->discount_price)<span class="old-price">Rp {{ number_format($product->price,0,',','.') }}</span>@endif
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="product-cta">LIHAT PRODUK</a>
                        </div>
                    </article>
                @endforeach
                @php
                    $demoProducts = [
                        ['brand'=>'VELORA BEAUTY','name'=>'Hydrating Glow Serum','price'=>'89.000','photo'=>'photo-1608248543803-ba4f8c70ae0b'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Daily Gentle Facial Cleanser','price'=>'65.000','photo'=>'photo-1556229010-6c3f2c9ca5f8'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Brightening Essence','price'=>'79.000','photo'=>'photo-1598440947619-2c35fc9aa908'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Nourishing Body Lotion','price'=>'55.000','photo'=>'photo-1601049541289-9b1b7bbbfe19'],
                        ['brand'=>'VELORA BEAUTY','name'=>'Soft Matte Lip Cream','price'=>'49.000','photo'=>'photo-1596462502278-27bfdc403348'],
                    ];
                    $demoCount = max(0, 5 - $featuredProducts->count());
                @endphp
                @for($demoIndex = 0; $demoIndex < $demoCount; $demoIndex++)
                    @php $demo = $demoProducts[$demoIndex]; @endphp
                    <article class="product-card demo-product">
                        <div class="product-visual">
                            <img src="https://images.unsplash.com/{{ $demo['photo'] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $demo['name'] }}" loading="lazy">
                            <span class="product-badge">COMING SOON</span>
                            <span class="wishlist-heart" aria-hidden="true">♡</span>
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $demo['brand'] }}</div>
                            <div class="product-name">{{ $demo['name'] }}</div>
                            <div class="rating">★★★★★ <span>Preview</span></div>
                            <div class="price-line"><span class="price">Rp {{ $demo['price'] }}</span></div>
                            <span class="product-cta" style="opacity:.65;cursor:default">SEGERA HADIR</span>
                            <small class="demo-note">Produk contoh — belum tersedia</small>
                        </div>
                    </article>
                @endfor
            </div>
        </section>

        <section class="page-section wide-promo">
            <div class="wide-promo-copy">
                <div class="section-eyebrow">A little beauty moment</div>
                <h2>Your beauty journey starts here.</h2>
                <p>Temukan produk yang cocok untuk ritual cantikmu setiap hari.</p>
            </div>
            <a href="#new" class="shop-btn">EXPLORE MORE <span>›</span></a>
        </section>

        <section class="page-section" id="brands">
            <div class="section-heading"><div><div class="section-eyebrow">Find your favorites</div><h2>Popular Beauty Brands</h2></div></div>
            <div class="brand-list">
                @forelse($featuredProducts->pluck('brand_name')->filter()->unique()->take(6) as $brandName)
                    <div class="brand-pill">{{ $brandName }}</div>
                @empty
                    <div class="brand-pill">SOMETHINC</div><div class="brand-pill">WARDAH</div><div class="brand-pill">EMINA</div>
                    <div class="brand-pill">SKINTIFIC</div><div class="brand-pill">AZARINE</div><div class="brand-pill">HA美</div>
                @endforelse
            </div>
        </section>

        <section class="page-section" id="new">
            <div class="section-heading"><div><div class="section-eyebrow">Fresh from VELORA</div><h2>New Arrivals</h2></div><a href="#new" class="see-all">Lihat Semua ›</a></div>
            <div class="products">
                @forelse($newProducts as $index => $product)
                    <article class="product-card">
                        <div class="product-visual">
                            <img src="https://images.unsplash.com/{{ $productPhotos[($index + 4) % count($productPhotos)] }}?auto=format&fit=crop&w=650&q=88" alt="{{ $product->name }}" loading="lazy">
                            <span class="product-badge">NEW</span>
                            <button class="wishlist-heart" type="button" aria-label="Wishlist" onclick="window.location.href='{{ route('login') }}'">♡</button>
                        </div>
                        <div class="product-info">
                            <div class="product-brand">{{ $product->brand_name ?? 'VELORA BEAUTY' }}</div>
                            <div class="product-name">{{ $product->name }}</div>
                            <div class="rating">★★★★★ <span>Beauty pick</span></div>
                            <div class="price-line">
                                <span class="price">Rp {{ number_format($product->discount_price ?: $product->price,0,',','.') }}</span>
                                @if($product->discount_price)<span class="old-price">Rp {{ number_format($product->price,0,',','.') }}</span>@endif
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="product-cta">LIHAT PRODUK</a>
                        </div>
                    </article>
                @empty
                    <div style="grid-column:1/-1;text-align:center;padding:35px;background:#fff7fb;border-radius:12px;color:#806b79">Produk terbaru akan tampil di sini.</div>
                @endforelse
            </div>
        </section>

        <section class="velora-benefits page-section">
            <div class="benefit-heading">
                <div class="section-eyebrow">The VELORA experience</div>
                <h2>Beauty shopping, made lovely.</h2>
                <p>Detail kecil yang membuat pengalaman belanjamu lebih nyaman.</p>
            </div>
            <div class="benefit-grid">
                <article class="benefit-card"><span>✦</span><h3>Beauty Finds</h3><p>Temukan pilihan skincare dan makeup untuk rutinitas harianmu.</p></article>
                <article class="benefit-card"><span>♡</span><h3>Curated for You</h3><p>Koleksi pilihan yang mudah dijelajahi dalam satu tempat.</p></article>
                <article class="benefit-card"><span>✧</span><h3>Lovely Offers</h3><p>Pantau promo dan penawaran menarik dari VELORA.</p></article>
                <article class="benefit-card"><span>♕</span><h3>Feel-Good Care</h3><p>Belanja kebutuhan beauty dengan pengalaman yang menyenangkan.</p></article>
            </div>
        </section>

        <section class="beauty-editorial page-section">
            <div class="editorial-image"></div>
            <div class="editorial-copy">
                <div class="section-eyebrow">A little ritual, a lot of glow</div>
                <h2>Your everyday beauty ritual starts here.</h2>
                <p>Luangkan waktu untuk merawat diri. Jelajahi pilihan beauty essentials dan temukan produk yang cocok untuk menemani harimu.</p>
                <a href="#featured" class="shop-btn">EXPLORE BEAUTY PICKS ›</a>
            </div>
        </section>

        <section class="newsletter">
            <div class="newsletter-inner">
                <div><h2>A little more beauty in your inbox.</h2><p>Ikuti kabar terbaru dan inspirasi beauty dari VELORA.</p></div>
                <span class="newsletter-note">DISCOVER • CARE • GLOW</span>
            </div>
        </section>
    </main>

    <footer class="footer" id="footer">
        <div class="footer-inner">
            <div><div class="footer-logo">✦ VELORA</div><p>Beauty is not about perfection. It is about feeling confident in your own skin.</p><p>Discover your beauty, define your confidence.</p></div>
            <div><h4>EXPLORE</h4><p><a href="#kategori">Shop by Category</a></p><p><a href="#featured">Best Sellers</a></p><p><a href="#new">New Arrivals</a></p><p><a href="#promo">Promotions</a></p></div>
            <div><h4>MY ACCOUNT</h4>
                @guest
                    <p><a href="{{ route('login') }}">Login</a></p>
                    <p><a href="{{ route('register') }}">Create Account</a></p>
                @else
                    <p>Halo, {{ Auth::user()->name }}</p>
                    <p><a href="{{ route('cart.index') }}">Keranjang Saya</a></p>
                @endguest
                <p><a href="#featured">Wishlist</a></p>
            </div>
            <div><h4>NEED HELP?</h4><p>Customer Care</p><p>Shipping Information</p><p>Terms & Conditions</p><p>Privacy Policy</p></div>
        </div>
        <div class="copyright">© {{ date('Y') }} VELORA Beauty & Care. All rights reserved.</div>
    </footer>

    <div class="popup-backdrop" id="veloraPopup" aria-hidden="true">
        <section class="popup popup-wide" role="dialog" aria-modal="true" aria-labelledby="popupTitle">
            <button type="button" class="popup-close" id="popupClose" aria-label="Tutup">&times;</button>
            <div class="popup-head">
                <span class="popup-kicker">WELCOME TO VELORA</span>
                <h2 id="popupTitle">A little beauty treat for you.</h2>
                <p>Temukan beauty favorites dan penawaran spesial dari VELORA.</p>
            </div>
            <div class="popup-offers">
                <a href="#flash-sale" class="popup-offer offer-one">
                    <span class="offer-icon">✦</span><small>BEAUTY DEALS</small><strong>Flash Sale Picks</strong><span>Jelajahi pilihan promo</span>
                </a>
                <a href="#featured" class="popup-offer offer-two">
                    <span class="offer-icon">♡</span><small>COMMUNITY FAVORITES</small><strong>Best Sellers</strong><span>Produk pilihan pelanggan</span>
                </a>
                <a href="#new" class="popup-offer offer-three">
                    <span class="offer-icon">✧</span><small>FRESH FINDS</small><strong>New Arrivals</strong><span>Temukan koleksi terbaru</span>
                </a>
            </div>
            <a href="#flash-sale" class="popup-main-cta" id="popupShop">EXPLORE VELORA <span>›</span></a>
            <div class="popup-footnote">DISCOVER • CARE • GLOW</div>
        </section>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const hero = document.getElementById('veloraHero');
            if (hero) {
                const slides = Array.from(hero.querySelectorAll('.hero-slide'));
                const dots = Array.from(hero.querySelectorAll('[data-go-slide]'));
                let current = 0;
                let timer;
                const show = (index) => {
                    current = (index + slides.length) % slides.length;
                    slides.forEach((slide, i) => slide.classList.toggle('active', i === current));
                    dots.forEach((dot, i) => dot.classList.toggle('active', i === current));
                };
                const restart = () => {
                    window.clearInterval(timer);
                    timer = window.setInterval(() => show(current + 1), 5500);
                };
                hero.querySelector('.hero-arrow.prev')?.addEventListener('click', () => { show(current - 1); restart(); });
                hero.querySelector('.hero-arrow.next')?.addEventListener('click', () => { show(current + 1); restart(); });
                dots.forEach(dot => dot.addEventListener('click', () => { show(Number(dot.dataset.goSlide)); restart(); }));
                show(0);
                restart();
            }
            const popup = document.getElementById('veloraPopup');
            const close = document.getElementById('popupClose');
            const shop = document.getElementById('popupShop');
            if (!popup || !close) return;
            const hide = () => { popup.classList.remove('show'); popup.setAttribute('aria-hidden', 'true'); };
            if (!sessionStorage.getItem('veloraPromoSeen')) {
                window.setTimeout(() => {
                    popup.classList.add('show');
                    popup.setAttribute('aria-hidden', 'false');
                    sessionStorage.setItem('veloraPromoSeen', '1');
                }, 2200);
            }
            close.addEventListener('click', hide);
            popup.addEventListener('click', e => { if (e.target === popup) hide(); });
            if (shop) shop.addEventListener('click', hide);
            document.addEventListener('keydown', e => { if (e.key === 'Escape') hide(); });
        });
    </script>
</body>
</html>
