<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product['title'] }} - Shopee</title>
    <style>
        body{margin:0;background:#f5f5f5;color:#333;font-family:ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial}
        
        /* Header Shopee Style */
        .shop-header{width:100%;background:linear-gradient(-180deg,#f53d2d,#f63);color:#fff;position:relative}
        .shop-container{max-width:1200px;margin:0 auto;padding:0 20px}
        
        /* Top Navigation Bar */
        .shop-topbar{display:flex;align-items:center;justify-content:space-between;padding:8px 0;font-size:12px;border-bottom:1px solid rgba(255,255,255,.2)}
        .shop-topnav-left{display:none;align-items:center;gap:15px}
        .shop-topnav-right{display:flex;align-items:center;gap:8px}
        .shop-topnav a{color:#fff;text-decoration:none;opacity:.9;transition:opacity .2s;font-size:11px}
        .shop-topnav a:hover{opacity:1}
        .shop-divider{width:1px;height:12px;background:rgba(255,255,255,.4);display:none}
        @media(min-width:768px){
            .shop-topnav-left{display:flex}
            .shop-topnav-right{gap:15px}
            .shop-topnav a{font-size:12px}
            .shop-divider{display:block}
        }
        
        /* Main Header */
        .shop-main-header{display:flex;align-items:center;padding:12px 0;gap:12px}
        .shop-logo{display:flex;align-items:center;gap:6px;text-decoration:none;color:#fff}
        .shop-logo-text{font-size:20px;font-weight:600;letter-spacing:-0.5px}
        @media(min-width:768px){
            .shop-main-header{gap:20px}
            .shop-logo{gap:8px}
            .shop-logo-text{font-size:24px}
        }
        
        /* Search Bar */
        .shop-search{flex:1;max-width:840px;position:relative}
        .shop-search-wrapper{display:flex;background:#fff;border-radius:2px;overflow:hidden;box-shadow:0 1px 1px rgba(0,0,0,.09)}
        .shop-search-input{flex:1;padding:8px 12px;border:none;outline:none;font-size:13px;color:#222}
        .shop-search-input::placeholder{color:#bbb}
        .shop-search-btn{background:#fb5533;border:none;padding:8px 16px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s}
        .shop-search-btn:hover{background:#e8471f}
        .shop-search-btn svg{width:14px;height:14px}
        @media(min-width:768px){
            .shop-search-input{padding:10px 16px;font-size:14px}
            .shop-search-btn{padding:10px 20px}
            .shop-search-btn svg{width:16px;height:16px}
        }
        
        /* Right Icons */
        .shop-header-icons{display:flex;align-items:center;gap:12px}
        .shop-icon{color:#fff;cursor:pointer;transition:opacity .2s}
        .shop-icon:hover{opacity:.8}
        .shop-icon svg{width:20px;height:20px}
        @media(min-width:768px){
            .shop-header-icons{gap:20px}
            .shop-icon svg{width:24px;height:24px}
        }
        
        /* Content */
        .content{padding:20px 0}
        .breadcrumb{background:#fff;padding:12px 0;margin-bottom:16px;border-bottom:1px solid #ebebeb}
        .breadcrumb-nav{font-size:12px;color:#999}
        .breadcrumb-nav a{color:#05a;text-decoration:none}
        .breadcrumb-nav a:hover{text-decoration:underline}
        
        .product-container{background:#fff;border-radius:4px;overflow:hidden;box-shadow:0 1px 1px rgba(0,0,0,.05)}
        .product-grid{display:grid;grid-template-columns:1fr;gap:0}
        @media(min-width:768px){.product-grid{grid-template-columns:400px 1fr}}
        
        /* Gallery */
        .gallery{padding:20px}
        .hero-img{width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:4px;border:1px solid #ebebeb}
        .thumbs{display:flex;gap:8px;margin-top:12px;overflow:auto}
        .thumbs img{width:60px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #ebebeb;cursor:pointer;opacity:.7;transition:opacity .2s}
        .thumbs img:hover,.thumbs img.active{opacity:1;border-color:#ee4d2d}
        
        /* Product Info */
        .product-info{padding:20px;border-left:1px solid #ebebeb}
        .product-title{font-size:20px;font-weight:400;color:rgba(0,0,0,.8);line-height:1.4;margin-bottom:12px}
        
        .rating-section{display:flex;align-items:center;gap:8px;margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid #ebebeb}
        .rating-stars{display:flex;gap:2px}
        .star{font-size:14px;color:#ddd}
        .star.filled{color:#ffa500}
        .rating-text{font-size:14px;color:#ee4d2d;text-decoration:underline;cursor:pointer}
        .sold-count{font-size:14px;color:#757575}
        
        .price-section{margin-bottom:20px}
        .price-current{color:#ee4d2d;font-size:30px;font-weight:500}
        .price-old{color:#929292;font-size:16px;text-decoration:line-through;margin-left:8px}
        .discount-badge{background:#ee4d2d;color:#fff;font-size:12px;padding:2px 4px;border-radius:2px;margin-left:8px}
        
        .shipping-section{background:#fafafa;padding:16px;border-radius:4px;margin-bottom:20px}
        .shipping-title{font-size:14px;color:#757575;margin-bottom:8px}
        .shipping-info{font-size:14px;color:#222}
        
        .quantity-section{margin-bottom:20px}
        .quantity-label{font-size:14px;color:#757575;margin-bottom:8px}
        .quantity-controls{display:flex;align-items:center;gap:0}
        .qty-btn{width:32px;height:32px;border:1px solid #e5e7eb;background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center}
        .qty-input{width:50px;height:32px;border:1px solid #e5e7eb;border-left:0;border-right:0;text-align:center;outline:none}
        
        .actions{display:flex;gap:12px;margin-top:24px}
        .btn{padding:12px 24px;border:none;border-radius:2px;font-size:14px;font-weight:500;cursor:pointer;transition:all .2s}
        .btn-cart{background:#ffeee8;color:#ee4d2d;border:1px solid #ee4d2d}
        .btn-cart:hover{background:#ee4d2d;color:#fff}
        .btn-buy{background:#ee4d2d;color:#fff}
        .btn-buy:hover{background:#d73527}
        
        a{color:inherit;text-decoration:none}
    </style>
</head>
<body>
<header class="shop-header">
    <!-- Top Navigation -->
    <div class="shop-container">
        <div class="shop-topbar">
            <div class="shop-topnav-left">
                <a href="#">Seller Centre</a>
                <span class="shop-divider"></span>
                <a href="#">Download</a>
                <span class="shop-divider"></span>
                <a href="#">Ikuti kami di</a>
            </div>
            <div class="shop-topnav-right">
                <a href="#">🔔 Notifikasi</a>
                <a href="#">❓ Bantuan</a>
                <a href="#">🌐 Bahasa Indonesia</a>
                <span class="shop-divider"></span>
                <a href="{{ route('userinfo.index') }}">Admin</a>
            </div>
        </div>
    </div>
    
    <!-- Main Header -->
    <div class="shop-container">
        <div class="shop-main-header">
            <a href="{{ route('home') }}" class="shop-logo">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="white">
                    <path fill='white' fill-rule='evenodd' d='M21.4 23.95a4.19 4.19 0 0 1-2.64 3.4c-.83.35-1.94.54-2.82.48a9.3 9.3 0 0 1-3.84-.97 9.6 9.6 0 0 1-1.55-1.03c-.1-.1-.16-.17-.06-.32l.63-.89c.09-.14.24-.15.39-.04l.19.15a7.53 7.53 0 0 0 4.25 1.58C18 26.3 19.5 25.4 19.78 24c.3-1.54-.96-2.86-3.37-3.6-.77-.23-2.7-.98-3.05-1.19-1.68-.96-2.46-2.22-2.35-3.77.17-2.14 2.21-3.75 4.8-3.77a8.94 8.94 0 0 1 4.76 1.4c.17.13.16.27.1.37l-.54.83c-.09.13-.2.15-.36.05a7.3 7.3 0 0 0-3.92-1.18c-1.77.03-3.1 1.06-3.2 2.46-.01 1.27.98 2.2 3.08 2.9 4.34 1.36 5.99 2.96 5.67 5.46zM16.05 1.87c2.8 0 5.1 2.6 5.2 5.85H10.84c.1-3.25 2.4-5.85 5.2-5.85zm13.92 5.85h-6.75C23.05 3.42 19.9 0 16.05 0s-7 3.43-7.17 7.72H2.1a.62.62 0 0 0-.6.66l.96 20.7.01.18v.08A2.86 2.86 0 0 0 5.16 32h21.55a2.93 2.93 0 0 0 2.82-2.68v-.02a2 2 0 0 0 0-.15L30.6 8.36v-.03a.62.62 0 0 0-.62-.6z' clip-rule='evenodd'/>
                </svg>
                <span class="shop-logo-text">Shopee</span>
            </a>
            
            <div class="shop-search">
                <div class="shop-search-wrapper">
                    <input type="text" placeholder="hp android murah" class="shop-search-input">
                    <button class="shop-search-btn">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" fill="white"/>
                        </svg>
                    </button>
                </div>
            </div>
            
            <div class="shop-header-icons">
                <div class="shop-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M7 4V2C7 1.45 7.45 1 8 1H16C16.55 1 17 1.45 17 2V4H20C20.55 4 21 4.45 21 5S20.55 6 20 6H19V19C19 20.1 18.1 21 17 21H7C5.9 21 5 20.1 5 19V6H4C3.45 6 3 5.55 3 5S3.45 4 4 4H7ZM9 3V4H15V3H9ZM7 6V19H17V6H7Z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</header>
<main class="shop-container content">
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="breadcrumb-nav">
            <a href="{{ route('home') }}">Shopee</a> > 
            <a href="{{ route('home') }}">Elektronik</a> > 
            <span>{{ $product['title'] }}</span>
        </div>
    </div>
    
    <!-- Product Container -->
    <div class="product-container">
        <div class="product-grid">
            <!-- Gallery Section -->
            <div class="gallery">
                <img id="hero" class="hero-img" src="{{ $product['images'][0] ?? $product['image'] }}" alt="{{ $product['title'] }}">
                <div class="thumbs">
                    <img src="{{ $product['image'] }}" alt="thumb" class="active" onclick="changeImage(this)">
                    @foreach(($product['images'] ?? []) as $img)
                        <img src="{{ $img }}" alt="thumb" onclick="changeImage(this)">
                    @endforeach
                </div>
            </div>
            
            <!-- Product Info Section -->
            <div class="product-info">
                <h1 class="product-title">{{ $product['title'] }}</h1>
                
                <!-- Rating Section -->
                <div class="rating-section">
                    <div class="rating-stars">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="star {{ $i <= floor($product['rating']) ? 'filled' : '' }}">★</span>
                        @endfor
                    </div>
                    <span class="rating-text">{{ number_format($product['rating'], 1) }}</span>
                    <span class="sold-count">{{ number_format($product['sold']) }} Terjual</span>
                </div>
                
                <!-- Price Section -->
                <div class="price-section">
                    <span class="price-current">Rp{{ number_format($product['price'], 0, ',', '.') }}</span>
                    @if(!empty($product['original_price']))
                        <span class="price-old">Rp{{ number_format($product['original_price'], 0, ',', '.') }}</span>
                        @if(!empty($product['discount']))
                            <span class="discount-badge">{{ $product['discount'] }}% OFF</span>
                        @endif
                    @endif
                </div>
                
                <!-- Shipping Section -->
                <div class="shipping-section">
                    <div class="shipping-title">Pengiriman</div>
                    <div class="shipping-info">
                        <div>📍 Dikirim dari Jakarta Utara</div>
                        <div style="margin-top:4px">🚚 Ongkir mulai dari Rp0 • Estimasi tiba besok</div>
                    </div>
                </div>
                
                <!-- Quantity Section -->
                <div class="quantity-section">
                    <div class="quantity-label">Kuantitas</div>
                    <div class="quantity-controls">
                        <button class="qty-btn" onclick="decreaseQty()">-</button>
                        <input type="number" value="1" min="1" max="99" class="qty-input" id="quantity">
                        <button class="qty-btn" onclick="increaseQty()">+</button>
                        <span style="margin-left:12px;font-size:14px;color:#757575">99 pieces tersedia</span>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="actions">
                    <button class="btn btn-cart">🛒 Tambah ke Keranjang</button>
                    <button class="btn btn-buy">Beli Sekarang</button>
                </div>
                
                <!-- Product Description -->
                <div style="margin-top:24px;padding-top:24px;border-top:1px solid #ebebeb">
                    <h3 style="font-size:16px;margin-bottom:12px;color:#222">Deskripsi Produk</h3>
                    <p style="line-height:1.6;color:#555;font-size:14px">{{ $product['description'] }}</p>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function changeImage(thumb) {
    document.getElementById('hero').src = thumb.src;
    document.querySelectorAll('.thumbs img').forEach(img => img.classList.remove('active'));
    thumb.classList.add('active');
}

function increaseQty() {
    const input = document.getElementById('quantity');
    const current = parseInt(input.value);
    if (current < 99) {
        input.value = current + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('quantity');
    const current = parseInt(input.value);
    if (current > 1) {
        input.value = current - 1;
    }
}
</script>
</body>
</html>
