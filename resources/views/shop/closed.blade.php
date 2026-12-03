<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f7f0e7">
    <title>Toko Sedang Libur — Benny Loves Coffee</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        *{box-sizing:border-box}
        html,body{margin:0;min-height:100%;background:#f7f0e7}
        body{font-family:Arial,sans-serif}
        .closure-page{position:relative;width:min(100%,1586px);margin:0 auto;line-height:0}
        .closure-art{display:block;width:100%;height:auto}
        .closure-link{position:absolute;top:76.9%;height:max(5.7%,44px);transform:translateY(-50%);z-index:1;border-radius:999px;background:transparent;touch-action:manipulation;-webkit-tap-highlight-color:rgba(100,58,28,.16)}
        .closure-link:hover{background:rgba(100,58,28,.08)}
        .closure-link:focus-visible{outline:3px solid #60391f;outline-offset:3px;background:rgba(255,255,255,.2)}
        .closure-home{left:15.1%;width:15.1%}
        .closure-products{left:31.7%;width:12%}
        @media(max-width:600px){
            .closure-page{width:100%}
            .closure-home{left:14.7%;width:16.2%}
            .closure-products{left:31.3%;width:12.8%}
        }
        @media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important}}
    </style>
</head>
<body>
    <main class="closure-page" aria-label="Informasi toko sedang libur">
        <img class="closure-art" src="{{ asset('images/shop-closed.png') }}" alt="Toko sedang libur untuk sementara waktu. Terima kasih atas pengertiannya, sampai jumpa lagi. Kembali ke beranda atau lihat produk.">
        <a class="closure-link closure-home" href="{{ route('home') }}" aria-label="Kembali ke beranda"></a>
        <a class="closure-link closure-products" href="{{ route('products.index') }}" aria-label="Lihat produk"></a>
    </main>
</body>
</html>
