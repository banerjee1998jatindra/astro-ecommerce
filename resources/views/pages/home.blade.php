@extends('app')
@section('title','home')

@section('style')
<style>
    .category-card img {
        width: 120px;
        /* same width */
        height: 120px;
        /* same height */
        object-fit: contain;
        object-position: center;
        /* crop image without distortion */
        border-radius: 8px;
        /* optional */
    }

    .wishlist:hover {
        background-color: #ffe6e6;
    }

    .wishlist:hover i {
        color: red;
    }

    /* ===== Product Card Fixed Layout ===== */
.gem-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: #fff;
    border-radius: 12px;
    padding: 12px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
    height: 100%; /* make all cards equal height */
}

.gem-card:hover {
    transform: translateY(-4px);
}

.gem-img-box {
    width: 100%;
    height: 180px;
    margin-bottom: 10px;
    overflow: hidden;
    border-radius: 8px;
}

.gem-img-box img {
        width: 100%;       
        height: 100%;      /* Ensure it uses the container's full height */
        object-fit: contain; 
        object-position: center; /* Aligns image to the top if there's extra space */
    }

.gem-banner img {
        width:100%;
        height:100%;
        object-fit: contain;
        object-position: center;
    }

.gem-card h3 {
    font-size: 16px;
    font-weight: 600;
    margin: 5px 0;
    min-height: 48px; /* fix title height for alignment */
}

.gem-desc {
    font-size: 13px;
    color: #666;
    margin-bottom: 10px;
    min-height: 40px; /* fix description height */
}

.product-meta {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 5px;
    margin-bottom: 8px;
}

.product-meta span {
    font-size: 12px;
    color: #555;
    display: flex;
    align-items: center;
    gap: 3px;
}

.price {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 10px;
}

.per-carat {
    font-size: 12px;
    font-weight: 400;
    color: #888;
}

.gem-footer {
    display: flex;
    justify-content: space-between;
    gap: 5px;
}

.gem-footer button {
    flex: 1;
    padding: 6px 8px;
    font-size: 13px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.add-to-cart.buy-btn {
    background: #ff9a35;
    color: #fff;
    border: none;
}

.add-to-cart.buy-btn:hover {
    background: #ff9a35;
}

.add-to-wishlist.icon-btn {
    background: #fff;
    border: 1px solid #ccc;
    color: #ff9a35;
    margin-top: 2.6px;
}

.add-to-wishlist.icon-btn:hover {
    background: #ff9a35;
    color: #fff;
}

/* ===== Swiper Buttons Fix ===== */
.products-filter .swiper-button-next,
.products-filter .swiper-button-prev {
    color: #ff9a35;
}

/* ===== Responsive Cards ===== */

/* Tablets */
@media (max-width: 992px) {
    .gem-img-box {
        height: 150px;
    }
    .gem-card h3 {
        font-size: 15px;
        min-height: 44px;
    }
    .gem-desc {
        font-size: 12px;
        min-height: 38px;
    }
    .price {
        font-size: 14px;
    }
}

/* Mobile */
@media (max-width: 768px) {
    .gem-img-box {
        height: 130px;
    }
    .gem-card h3 {
        font-size: 14px;
        min-height: 40px;
    }
    .gem-desc {
        font-size: 11px;
        min-height: 36px;
    }
    .price {
        font-size: 13px;
    }
    .gem-footer button {
        font-size: 12px;
        padding: 5px 6px;
    }
}

/* Small Mobile */
@media (max-width: 480px) {
    .gem-img-box {
        height: 110px;
    }
    .gem-card h3 {
        font-size: 13px;
        min-height: 36px;
    }
    .gem-desc {
        font-size: 10px;
        min-height: 32px;
    }
    .price {
        font-size: 12px;
    }
}

    /* Top category */
   /* ===== Beautiful Modern Category Section ===== */

/* 1. The Main Card Container */
.category-card-fixed {
    width: 160px;
    height: 210px; /* Slightly taller for breathing room */
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    border-radius: 20px; /* Softer, modern rounded corners */
    padding: 15px;
    text-align: center;
    text-decoration: none;
    
    /* Subtle, multi-layered shadow for a "floating" look */
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.04), 0 2px 6px rgba(0, 0, 0, 0.04);
    border: 1px solid rgba(0, 0, 0, 0.03); 
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    position: relative;
    overflow: hidden;
}

/* 2. Sophisticated Hover Effect */
.category-card-fixed:hover {
    transform: translateY(-8px);
    background: #fff;
    /* Brand-colored glow on hover */
    box-shadow: 0 15px 30px rgba(255, 154, 53, 0.15);
    border-color: rgba(255, 154, 53, 0.3);
}

/* 3. Image Styling - Adding a subtle background "halo" */
.category-card-fixed img {
    width: 100%;
    height: 110px;
    object-fit: contain;
    object-position: center;
    border-radius: 12px;
    margin-bottom: 15px;
    transition: transform 0.4s ease;
    
    /* Makes the product pop */
    filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1));
}

.category-card-fixed:hover img {
    transform: scale(1.1); /* Zoom effect on the product */
}

/* 4. Typography Improvement */
.category-card-fixed h4 {
    font-size: 15px;
    font-weight: 700;
    color: #2d3436; /* Deep charcoal instead of pure black */
    margin: 0;
    line-height: 1.2;
    transition: color 0.3s ease;
}

.category-card-fixed:hover h4 {
    color: #ff9a35; /* Changes to brand color on hover */
}

/* 5. Small Indicator (Optional Visual Flair) */
.category-card-fixed::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    width: 0;
    height: 3px;
    background: #ff9a35;
    transition: all 0.3s ease;
    transform: translateX(-50%);
}

.category-card-fixed:hover::after {
    width: 40px; /* Small underline appears on hover */
}

/* ===== Responsive Adjustments (Keeping it consistent) ===== */

@media (max-width: 992px) {
    .category-card-fixed {
        width: 140px;
        height: 190px;
    }
    .category-card-fixed img { height: 95px; }
}

@media (max-width: 768px) {
    .category-card-fixed {
        width: 125px;
        height: 175px;
        border-radius: 15px;
    }
    .category-card-fixed img { height: 85px; }
    .category-card-fixed h4 { font-size: 13px; }
}

@media (max-width: 480px) {
    .category-card-fixed {
        width: 110px;
        height: 160px;
        padding: 10px;
    }
    .category-card-fixed img { height: 75px; }
    .category-card-fixed h4 { font-size: 11.5px; }
}

@media (max-width: 1024px) {
    .banner.product {
        min-height: 85vh;
    }

    .banner.product .banner-content {
        text-align: center;
        align-items: center;
    }

    .banner.product .banner-content p {
        padding: 0 10px;
    }

    .banner.product .banner-content .btn {
        align-self: center;
        margin-bottom: 25px;
    }

    /* ================= BANNER FIX ================= */
.banner.product {
    position: relative;
    width: 100%;
    min-height: 50vh;
    overflow: hidden;
}

/* ================= SLIDER ================= */
.banner.product .slider {
    width: 100%;
    height: 100%;
}

.banner.product .slider img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* ================= CONTENT ================= */
.banner.product .banner-content {
    position: absolute;
    inset: 0;
    z-index: 2;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 16px;
    max-width: 100%;
    color: #fff;
}

/* Heading */
.banner.product .banner-content h1 {
    font-size: clamp(22px, 6vw, 42px);
    line-height: 1.2;
    margin-bottom: 12px;
}

/* Paragraph */
.banner.product .banner-content p {
    font-size: clamp(14px, 4vw, 18px);
    line-height: 1.6;
    margin-bottom: 20px;
    max-width: 100%;
}

/* Button */
.banner.product .banner-content .btn {
    align-self: flex-start;
    padding: 8px 20px;
    font-size: 15px;
    white-space: nowrap;
}
}
/* ================= MOBILE CENTER FIX ================= */
@media (max-width: 768px) {
    .banner.product {
        min-height: 85vh;
    }

    .banner.product .banner-content {
        text-align: center;
        align-items: center;
    }

    .banner.product .banner-content p {
        padding: 0 10px;
    }

    .banner.product .banner-content .btn {
        align-self: center;
        margin-bottom: 25px;
    }

    /* ================= BANNER FIX ================= */
.banner.product {
    position: relative;
    width: 100%;
    min-height: 50vh;
    overflow: hidden;
}

/* ================= SLIDER ================= */
.banner.product .slider {
    width: 100%;
    height: 100%;
}

.banner.product .slider img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* ================= CONTENT ================= */
.banner.product .banner-content {
    position: absolute;
    inset: 0;
    z-index: 2;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 16px;
    max-width: 100%;
    color: #fff;
}

/* Heading */
.banner.product .banner-content h1 {
    font-size: clamp(22px, 6vw, 42px);
    line-height: 1.2;
    margin-bottom: 12px;
}

/* Paragraph */
.banner.product .banner-content p {
    font-size: clamp(14px, 4vw, 18px);
    line-height: 1.6;
    margin-bottom: 20px;
    max-width: 100%;
}

/* Button */
.banner.product .banner-content .btn {
    align-self: flex-start;
    padding: 8px 20px;
    font-size: 15px;
    white-space: nowrap;
}
}

/* ================= SMALL MOBILE (320px) ================= */
@media (max-width: 480px) {
    .banner.product {
        min-height: 75vh;
    }

    .banner.product .banner-content h1 {
        font-size: 20px;
    }

    .banner.product .banner-content p {
        font-size: 14px;
    }

    /* ================= BANNER FIX ================= */
.banner.product {
    position: relative;
    width: 100%;
    min-height: 40vh;
    overflow: hidden;
}

/* ================= SLIDER ================= */
.banner.product .slider {
    width: 100%;
    height: 100%;
}

.banner.product .slider img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* ================= CONTENT ================= */
.banner.product .banner-content {
    position: absolute;
    inset: 0;
    z-index: 2;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 16px;
    max-width: 100%;
    color: #fff;
}

/* Heading */
.banner.product .banner-content h1 {
    font-size: clamp(22px, 6vw, 42px);
    line-height: 1.2;
    margin-bottom: 12px;
}

/* Paragraph */
.banner.product .banner-content p {
    font-size: clamp(14px, 4vw, 18px);
    line-height: 1.6;
    margin-bottom: 20px;
    max-width: 100%;
}

/* Button */
.banner.product .banner-content .btn {
    align-self: flex-start;
    padding: 8px 20px;
    font-size: 15px;
    white-space: nowrap;
}
}

.section-title.hgt {
    display: flex;
    flex-wrap: wrap; /* Allows items to move to the next line */
    align-items: center;
    gap: 20px;
    margin-bottom: 30px;
}

/* On mobile devices (max-width: 768px) */
@media (max-width: 768px) {
    .section-title.hgt {
        flex-direction: column; /* Stacks H2 and P vertically */
        text-align: center;      /* Centers text for better mobile aesthetics */
        align-items: center;
    }

    .section-title.hgt h2 {
        font-size: 24px;         /* Scales down the large font for small screens */
        line-height: 1.2;
    }

    .section-title.hgt p {
        font-size: 16px;
        border-left: none;       /* Remove any side borders if they exist */
        padding-left: 0;
    }
}
</style>
@endsection

@section('content')
<section class="banner product">
    <div class="slider">
        <img src="{{asset('assets/images/banner/product_1.png')}}" alt="">
        <img src="{{asset('assets/images/banner/product_2.png')}}" alt="">
        <img src="{{asset('assets/images/banner/product_1.png')}}" alt="">
    </div>

    <div class="banner-content">
        <h1>Shop Authentic Astrology Products with Guaranteed Results</h1>
        <p>Explore certified gemstones, yantras, and spiritual solutions recommended by experienced astrologers. Energized. Trusted. Delivered to your door.</p>
        <a href="{{route('products')}}" class="btn">Shop Now</a>
    </div>
</section>

<section class="category-slider-section">
    <div class="container">
        <h2 class="section-title">Shop by Category</h2>

        <div class="swiper categorySwiper">
            <div class="swiper-wrapper">

                @foreach($categories['data'] as $row)
                <div class="swiper-slide">
                    <a href="#" class="category-card category-card-fixed">
                        <img src="{{ $row['image_url'] }}" alt="{{ $row['slug'] }}">
                        <h4>{{ $row['name'] }}</h4>
                    </a>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        <div class="products-filter swiper categorySwiper">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <button data-slug="all" class="filter-btn active category-search">All Products</button>
                </div>

                @foreach($categories['data'] as $row)
                <div class="swiper-slide">
                    <button data-slug="{{$row['slug']}}" class="filter-btn category-search">
                        {{ $row['name'] }}
                    </button>
                </div>
                @endforeach

            </div>

            <!-- Optional navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <div class="gemstones-grid" id="productGrid">

            @foreach($products['data']['data'] as $row)
            @php
                $variationOptionIds = [];
                $variationTotalPrice = 0;

                if (!empty($row['variations'])) {
                    foreach ($row['variations'] as $variation) {
                        if (!empty($variation['options'][0])) {
                            $firstOption = $variation['options'][0];

                            $variationOptionIds[] = $firstOption['id'];
                            $variationTotalPrice += (float) $firstOption['price'];
                        }
                    }
                }
            @endphp
            <div class="gem-card">
                <div class="gem-img-box">
                    <a href="{{route('product.details',$row['slug'])}}"><img src="{{$row['image_url'] ?? asset('assets/images/product_4.png') }}" alt="{{$row['name']}}"></a>
                </div>
                <h3>{{$row['name']}}</h3>
                <p class="gem-desc"> {{ \Illuminate\Support\Str::words(strip_tags($row['sort_description']), 10, '.') }}</p>
                <div class="product-meta">
                    <span><i class="fas fa-certificate"></i> Certified</span>
                    @foreach($row['categories'] as $category)
                    <span><i class="fas fa-gem"></i> {{$category['name']}}</span>
                    @endforeach
                </div>
                <div class="price">Rs.
                    @if( empty($row['variations']))
                        {{ $row['total_price']}}/-
                        @if($row['product_type'] == 'gems')
                            <span class="per-carat">Per {{ $row['carat'] }} Carat</span>
                        @endif
                    @else
                        {{ number_format($variationTotalPrice, 2) }}/-
                        
                    @endif
                </div>
                <div class="gem-footer">
                    <button class="icon-btn add-to-wishlist" data-id="{{$row['id']}}" data-variation-id="@json($variationOptionIds)" data-carat="{{$row['carat']}}">
                        <i class="far fa-heart"></i>
                    </button>

                    <button class="buy-btn add-to-cart" data-id="{{$row['id']}}" data-variation-id="@json($variationOptionIds)" data-carat="{{$row['carat']}}">
                        Add to Cart
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        <div id="paginationWrapper"></div>
        @php
        $pagination = $products['data'];
        $currentPage = $pagination['current_page'];
        $lastPage = $pagination['last_page'];
        $queryString = request()->query();
        @endphp

        @if($lastPage > 1)
        <div class="pagination-wrapper">
            <ul class="pagination">

                {{-- Previous --}}
                <li class="page-item {{ $currentPage > 1 ? '' : 'disabled' }}">
                    <a class="page-link"
                        href="{{ $currentPage > 1 ? url()->current() . '?' . http_build_query(array_merge($queryString, ['page' => $currentPage - 1])) : '#' }}">
                        <i class="fas fa-angle-left"></i>
                    </a>
                </li>

                {{-- First Page --}}
                @if($currentPage > 2)
                <li class="page-item">
                    <a class="page-link"
                        href="{{ url()->current() . '?' . http_build_query(array_merge($queryString, ['page' => 1])) }}">
                        1
                    </a>
                </li>
                <li class="page-item dots"><span>…</span></li>
                @endif

                {{-- Page Numbers --}}
                @for($i = max(1, $currentPage - 1); $i <= min($lastPage, $currentPage + 1); $i++)
                    <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                    <a class="page-link"
                        href="{{ url()->current() . '?' . http_build_query(array_merge($queryString, ['page' => $i])) }}">
                        {{ $i }}
                    </a>
                    </li>
                    @endfor

                    {{-- Last Page --}}
                    @if($currentPage < $lastPage - 1)
                        <li class="page-item dots"><span>…</span></li>
                        <li class="page-item">
                            <a class="page-link"
                                href="{{ url()->current() . '?' . http_build_query(array_merge($queryString, ['page' => $lastPage])) }}">
                                {{ $lastPage }}
                            </a>
                        </li>
                        @endif

                        {{-- Next --}}
                        <li class="page-item {{ $currentPage < $lastPage ? '' : 'disabled' }}">
                            <a class="page-link"
                                href="{{ $currentPage < $lastPage ? url()->current() . '?' . http_build_query(array_merge($queryString, ['page' => $currentPage + 1])) : '#' }}">
                                <i class="fas fa-angle-right"></i>
                            </a>
                        </li>

            </ul>
        </div>
        @endif
</section>

<section class="sale-banner-wrapper">
    <div class="container">
        <div class="sale-banner-placeholder">
            <div class="banner-content">
                <h2>20% OFF <br> SUPER SALE</h2>
                <a href="{{route('products')}}" class="btn">ORDER NOW</a>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container">

        <h2 class="section-title">New Collection</h2>

        <div class="gemstones-grid">
            @foreach($specialProducts['data']['data'] as $row)
            @php
                    $variationOptionIds = [];
                    $variationTotalPrice = 0;

                    if (!empty($row['variations'])) {
                        foreach ($row['variations'] as $variation) {
                            if (!empty($variation['options'][0])) {
                                $firstOption = $variation['options'][0];

                                $variationOptionIds[] = $firstOption['id'];
                                $variationTotalPrice += (float) $firstOption['price'];
                            }
                        }
                    }
                @endphp
            <div class="gem-card">
                <!-- <div class="badge-off">20% Off</div> -->
                <div class="gem-img-box">
                    <a href="{{route('product.details',$row['slug'])}}"><img src="{{$row['image_url'] ?? asset('assets/images/product_4.png') }}" alt="{{$row['name']}}"></a>
                </div>
                <h3>{{$row['name']}}</h3>
                <p class="gem-desc">{{ \Illuminate\Support\Str::words(strip_tags($row['sort_description']), 10, '.') }}</p>
                <div class="product-meta">
                    <span><i class="fas fa-certificate"></i> Certified</span>
                    @foreach($row['categories'] as $category)
                    <span><i class="fas fa-gem"></i> {{$category['name']}}</span>
                    @endforeach
                </div>
                <div class="price">Rs.
                    @if( empty($row['variations']))
                        {{ $row['total_price']}}/-
                        @if($row['product_type'] == 'gems')
                            <span class="per-carat">Per {{ $row['carat'] }} Carat</span>
                        @endif
                    @else
                        {{ number_format($variationTotalPrice, 2) }}/-
                        
                    @endif 
                </div>
                <div class="gem-footer">
                    <button class="icon-btn add-to-wishlist" data-id="{{$row['id']}}" data-variation-id="@json($variationOptionIds)" data-carat="{{$row['carat']}}">
                        <i class="far fa-heart"></i>
                    </button>

                    <button class="buy-btn add-to-cart" data-id="{{$row['id']}}" data-variation-id="@json($variationOptionIds)" data-carat="{{$row['carat']}}">
                        Add to Cart
                    </button>
                </div>
            </div>
            @endforeach

        </div>
    </div>
</section>
<section class="section-padding drew">
    <div class="container">
        <div class="header-text">
            <h2>Best Selling Products</h2>
            <p class="sub-heading">Products Of Trusted Excellence</p>
        </div>

        <div class="owl-carousel gemstones-carousel owl-theme">

            @foreach($bestSellingProducts['data'] as $row)
                @php
                    $variationOptionIds = [];
                    $variationTotalPrice = 0;

                    if (!empty($row['variations'])) {
                        foreach ($row['variations'] as $variation) {
                            if (!empty($variation['options'][0])) {
                                $firstOption = $variation['options'][0];

                                $variationOptionIds[] = $firstOption['id'];
                                $variationTotalPrice += (float) $firstOption['price'];
                            }
                        }
                    }
                @endphp
            <div class="item">
                <div class="gem-card" data-aos="fade-up">
                    <div class="gem-img-box">
                        <img src="{{$row['image_url'] ?? asset('assets/images/product_4.png') }}" alt="Yellow Sapphire">
                    </div>
                    <h3>{{$row['name']}}</h3>
                    <p class="gem-desc">{{ \Illuminate\Support\Str::words(strip_tags($row['sort_description']), 10, '.') }}</p>
                    <div class="price">Rs.
                        @if( empty($row['variations']))
                            {{ $row['total_price']}}/-
                            @if($row['product_type'] == 'gems')
                                <span class="per-carat">Per {{ $row['carat'] }} Carat</span>
                            @endif
                        @else
                            {{ number_format($variationTotalPrice, 2) }}/-
                            
                        @endif
                    </div>
                    <div class="gem-footer">
                        <button class="icon-btn add-to-wishlist" data-id="{{$row['id']}}" data-variation-id="@json($variationOptionIds)" data-carat="{{$row['carat']}}">
                            <i class="far fa-heart"></i>
                        </button>

                        <button class="buy-btn add-to-cart" data-id="{{$row['id']}}" data-variation-id="@json($variationOptionIds)" data-carat="{{$row['carat']}}">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
</section>
<section class="trending-gems">
    <div class="container">

        <div class="section-title hgt">
            <h2>Popular & Trending Gemstones in 2026</h2>
            <p>Discover the most powerful gemstones chosen for luck, prosperity & energy</p>
        </div>

        <div class="gems-grid">
            @foreach($specialProducts['data']['data'] as $row)
            <a href="{{route('product.details',$row['slug'])}}" class="gem-banner">
                <img src="{{$row['image_url'] ?? asset('assets/images/product_4.png') }}" alt="{{$row['name']}}">
                <div class="banner-overlay">
                    <h3>{{$row['name']}}</h3>
                    <span>{{ \Illuminate\Support\Str::words(strip_tags($row['sort_description']), 5, '.......') }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding drew">
    <div class="container">
        <div class="section-header">
            <div class="header-text">
                <h2>Buy Gemstones <span class="highlight-text">Online</span></h2>
                <p class="sub-heading">Products Of Trusted Excellence</p>
            </div>
            <a href="{{route('products')}}" class="view-all-btn">View All</a>
        </div>


        <div class="owl-carousel gemstones-carousel owl-theme">

            @foreach($products['data']['data'] as $row)
                @php
                    $variationOptionIds = [];
                    $variationTotalPrice = 0;

                    if (!empty($row['variations'])) {
                        foreach ($row['variations'] as $variation) {
                            if (!empty($variation['options'][0])) {
                                $firstOption = $variation['options'][0];

                                $variationOptionIds[] = $firstOption['id'];
                                $variationTotalPrice += (float) $firstOption['price'];
                            }
                        }
                    }
                @endphp
            <div class="item">
                <div class="gem-card" data-aos="fade-up">
                    <!-- <div class="badge-off">20% Off</div> -->
                    <div class="gem-img-box">
                        <a href="{{route('product.details',$row['slug'])}}"><img src="{{$row['image_url'] ?? asset('assets/images/product_4.png') }}" alt="Yellow Sapphire"></a>
                    </div>
                    <h3>{{$row['name']}}</h3>
                    <p class="gem-desc">{{ \Illuminate\Support\Str::words(strip_tags($row['sort_description']), 10, '.') }}</p>
                    <div class="price">Rs.
                        @if( empty($row['variations']))
                            {{ $row['total_price']}}/-
                            @if($row['product_type'] == 'gems')
                                <span class="per-carat">Per {{ $row['carat'] }} Carat</span>
                            @endif
                        @else
                            {{ number_format($variationTotalPrice, 2) }}/-
                            
                        @endif 
                    </div>
                    <div class="gem-footer">
                        <button class="icon-btn add-to-wishlist" data-id="{{$row['id']}}" data-variation-id="@json($variationOptionIds)" data-carat="{{$row['carat']}}">
                            <i class="far fa-heart"></i>
                        </button>

                        <button class="buy-btn add-to-cart" data-id="{{$row['id']}}" data-variation-id="@json($variationOptionIds)" data-carat="{{$row['carat']}}">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
</section>

<section class="ecom-benefits">
    <div class="container">
        <div class="benefits-grid">

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>100% Authentic Products</h3>
                <p>
                    All gemstones are certified and lab-tested to ensure
                    genuine quality and complete authenticity.
                </p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Secure Payments</h3>
                <p>
                    Encrypted and trusted payment gateways supporting
                    UPI, cards, and net banking.
                </p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3>Fast & Safe Delivery</h3>
                <p>
                    Reliable shipping with careful packaging and
                    doorstep delivery across India.
                </p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-undo"></i>
                </div>
                <h3>Easy Returns</h3>
                <p>
                    Hassle-free 7-day return policy for a smooth
                    and worry-free shopping experience.
                </p>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')
@include('scripts.product')
<script>
    $(document).ready(function() {

        function loadProducts(slug, page = 1) {
            let url = "{{ route('categories.wise.products', ':slug') }}";
            url = url.replace(':slug', slug);
            $.ajax({
                url: url,
                type: "GET",
                data: {
                    page: page,
                    _token: "{{ csrf_token() }}"
                },
                beforeSend: function() {
                    $('#productGrid').html('<p>Loading...</p>');
                },
                success: function(res) {

                    if (!res.status) {
                        $('#productGrid').html('<p>No products found</p>');
                        return;
                    }

                    let html = '';

                    $.each(res.products.data, function (index, product) {
                        let description = truncateWords(stripHtml(product.sort_description), 10, '.......');
                        let image = product.image_url ?? "{{ asset('assets/images/product_4.png') }}";

                        let variationOptionIds = [];
                        let variationTotalPrice = 0;

                        if (product.variations && product.variations.length > 0) {
                            product.variations.forEach(function (variation) {
                                if (variation.options && variation.options.length > 0) {
                                    let firstOption = variation.options[0];
                                    variationOptionIds.push(firstOption.id);
                                    variationTotalPrice += parseFloat(firstOption.price || 0);
                                }
                            });
                        }

                        let priceHtml = '';
                        if (!product.variations || product.variations.length === 0) {
                            priceHtml = `
                                Rs. ${product.total_price}/-
                                ${product.product_type === 'gems'
                                    ? `<span class="per-carat">Per ${product.carat} Carat</span>`
                                    : ''
                                }
                            `;
                        } else {
                            priceHtml = `Rs. ${variationTotalPrice.toFixed(2)}/-`;
                        }

                        html += `
                        <div class="gem-card">
                            <div class="gem-img-box">
                                <a href="/product/details/${product.slug}">
                                    <img src="${image}" alt="${product.name}">
                                </a>
                            </div>

                            <h3>${product.name}</h3>
                            <p class="gem-desc">${description}</p>

                            <div class="product-meta">
                                <span><i class="fas fa-certificate"></i> Certified</span>
                                ${
                                    product.categories
                                        ? product.categories.map(cat =>
                                            `<span><i class="fas fa-gem"></i> ${cat.name}</span>`
                                        ).join('')
                                        : ''
                                }
                            </div>

                            <div class="price">
                                ${priceHtml}
                            </div>

                            <div class="gem-footer">
                                <button class="icon-btn add-to-wishlist"
                                    data-id="${product.id}"
                                    data-carat="${product.carat ?? ''}"
                                    data-variation-id='${JSON.stringify(variationOptionIds)}'>
                                    <i class="far fa-heart"></i>
                                </button>

                                <button class="buy-btn add-to-cart"
                                    data-id="${product.id}"
                                    data-carat="${product.carat ?? ''}"
                                    data-variation-id='${JSON.stringify(variationOptionIds)}'>
                                    Add to Cart
                                </button>
                            </div>
                        </div>`;
                    });

                    $('#productGrid').html(html);

                    renderPagination(res.products, slug);
                },
                error: function() {
                    $('#productGrid').html('<p>Something went wrong</p>');
                }
            });
        }

        function renderPagination(pagination, slug) {

            let html = '';

            if (pagination.last_page <= 1) {
                $('#paginationWrapper').html('');
                return;
            }

            html += `<ul class="pagination">`;

            for (let i = 1; i <= pagination.last_page; i++) {
                html += `
                <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                    <a href="#" class="page-link ajax-page" data-page="${i}" data-slug="${slug}">
                        ${i}
                    </a>
                </li>
            `;
            }

            html += `</ul>`;

            $('#paginationWrapper').html(html);
        }

        // Category click
        $(document).on('click', '.category-search', function() {
            $('.category-search').removeClass('active');
            $(this).addClass('active');

            let slug = $(this).data('slug');
            loadProducts(slug);
        });

        // Pagination click
        $(document).on('click', '.ajax-page', function(e) {
            e.preventDefault();

            let page = $(this).data('page');
            let slug = $(this).data('slug');

            loadProducts(slug, page);
        });

        function stripHtml(html) {
            if (!html) return '';
            return html.replace(/<\/?[^>]+(>|$)/g, "");
        }

        function truncateWords(text, limit, suffix) {
            if (!text) return '';
            let words = text.split(/\s+/);
            return words.length > limit ?
                words.slice(0, limit).join(' ') + suffix :
                text;
        }
    });
</script>
@endsection