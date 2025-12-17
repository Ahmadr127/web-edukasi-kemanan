@props(['product'])
@php
    $p = $product;
@endphp
<a href="{{ route('product.show', $p['slug']) }}" class="shopee-card" title="{{ $p['title'] }}">
    <div class="shopee-card-img">
        <img src="{{ $p['image'] }}" alt="{{ $p['title'] }}" loading="lazy">
        
        <!-- Discount Badge (top right) -->
        @if (!empty($p['discount']))
            <div class="shopee-discount">{{ $p['discount'] }}%</div>
        @endif
        
        <!-- Mall Badge (bottom left) -->
        <div class="shopee-mall-badge">
            <span class="mall-text">Mall</span>
            <span class="ori-text">ORI</span>
        </div>
    </div>
    
    <div class="shopee-card-body">
        <!-- Product Title -->
        <div class="shopee-title">{{ $p['title'] }}</div>
        
        <!-- Price Section -->
        <div class="shopee-price-section">
            <div class="shopee-price-row">
                <span class="shopee-price">Rp{{ number_format($p['price'], 0, ',', '.') }}</span>
                @if (!empty($p['original_price']))
                    <span class="shopee-price-old">Rp{{ number_format($p['original_price'], 0, ',', '.') }}</span>
                @endif
            </div>
        </div>
        
        <!-- Rating and Sold -->
        <div class="shopee-rating-row">
            <div class="shopee-stars">
                @for($i = 1; $i <= 5; $i++)
                    <span class="star {{ $i <= floor($p['rating']) ? 'filled' : '' }}">★</span>
                @endfor
            </div>
            <span class="shopee-sold">({{ number_format($p['sold']) }})</span>
        </div>
        
        <!-- Location -->
        <div class="shopee-location">
            <svg class="location-icon" width="10" height="10" viewBox="0 0 12 12" fill="none">
                <path d="M6 1C3.79 1 2 2.79 2 5c0 2.5 4 6 4 6s4-3.5 4-6c0-2.21-1.79-4-4-4zm0 5.5c-.83 0-1.5-.67-1.5-1.5S5.17 3.5 6 3.5 7.5 4.17 7.5 5 6.83 6.5 6 6.5z" fill="#757575"/>
            </svg>
            <span>Jakarta Utara</span>
        </div>
    </div>
</a>

<style>
.shopee-card {
    display: block;
    background: #fff;
    border-radius: 2px;
    overflow: hidden;
    border: 1px solid #ebebeb;
    transition: box-shadow 0.1s ease;
    text-decoration: none;
    color: inherit;
    position: relative;
}
.shopee-card:hover {
    box-shadow: 0 1px 20px 0 rgba(0,0,0,.05);
    transform: translateY(-1px);
}

/* Image Container */
.shopee-card-img {
    position: relative;
    aspect-ratio: 1/1;
    background: #f8f9fa;
    overflow: hidden;
}
.shopee-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Discount Badge (Top Right) */
.shopee-discount {
    position: absolute;
    top: 0;
    right: 0;
    background: #ee4d2d;
    color: #fff;
    font-size: 10px;
    font-weight: 600;
    padding: 2px 4px;
    border-radius: 0 0 0 2px;
    z-index: 2;
}

/* Mall Badge (Bottom Left) */
.shopee-mall-badge {
    position: absolute;
    bottom: 4px;
    left: 4px;
    background: #ee4d2d;
    border-radius: 2px;
    padding: 1px 4px;
    font-size: 8px;
    font-weight: 600;
    z-index: 2;
}
.mall-text {
    color: #fff;
}
.ori-text {
    color: #fff;
    margin-left: 2px;
}

/* Card Body */
.shopee-card-body {
    padding: 8px 8px 12px 8px;
}

/* Product Title */
.shopee-title {
    font-size: 12px;
    line-height: 16px;
    height: 32px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    color: rgba(0,0,0,.8);
    margin-bottom: 4px;
    font-weight: 400;
}

/* Price Section */
.shopee-price-section {
    margin-bottom: 4px;
}
.shopee-price-row {
    display: flex;
    align-items: baseline;
    gap: 4px;
}
.shopee-price {
    color: #ee4d2d;
    font-weight: 600;
    font-size: 14px;
}
.shopee-price-old {
    color: #929292;
    text-decoration: line-through;
    font-size: 10px;
}

/* Rating and Sold */
.shopee-rating-row {
    display: flex;
    align-items: center;
    gap: 4px;
    margin-bottom: 4px;
}
.shopee-stars {
    display: flex;
    gap: 1px;
}
.star {
    font-size: 9px;
    color: #ddd;
    line-height: 1;
}
.star.filled {
    color: #ffa500;
}
.shopee-sold {
    font-size: 10px;
    color: #929292;
}

/* Location */
.shopee-location {
    display: flex;
    align-items: center;
    gap: 2px;
    font-size: 10px;
    color: #929292;
}
.location-icon {
    flex-shrink: 0;
}
</style>
