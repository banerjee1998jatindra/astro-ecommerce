@extends('app')
@section('title','Products')

@section('style')
<style>
    .wishlist:hover {
        background-color: #ffe6e6;
    }

    .wishlist:hover i {
        color: red;
    }

    /* Grid layout */
    .gemstones-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 24px;
    }

    /* Card */
    .gem-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        background: #fff;
        border-radius: 14px;
        padding: 18px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    }

    /* Image box */
    .gem-img-box {
        height: 220px;
        /* SAME image box height */
        width: 100%;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .gem-img-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
    }

    /* Title */
    .gem-card h3 {
        font-size: 18px;
        font-weight: 600;
        min-height: 48px;
        /* SAME title position */
        margin-bottom: 8px;
    }

    /* Description */
    .gem-desc {
        font-size: 14px;
        color: #666;
        min-height: 60px;
        /* SAME description position */
        margin-bottom: 12px;
    }

    /* Meta info */
    .product-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 13px;
        margin-bottom: 10px;
    }

    /* Price */
    .price {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 14px;
    }

    .per-carat {
        font-size: 13px;
        color: #888;
    }

    /* Footer always at bottom */
    .gem-footer {
        margin-top: auto;
        /* KEY POINT */
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    /* Buttons */
    .icon-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        background: #f3f3f3;
        cursor: pointer;
    }

    .buy-btn {
        flex: 1;
        padding: 10px 14px;
        border-radius: 8px;
        background: #ff9a35;
        color: #fff;
        border: none;
        cursor: pointer;
    }

    /* Hover effect */
    .gem-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
    }

    /* ---------- Responsive ---------- */

    @media (max-width: 992px) {
        .gem-img-box {
            height: 200px;
        }
    }

    @media (max-width: 768px) {
        .gemstones-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .gem-img-box {
            height: 180px;
        }
    }

    @media (max-width: 480px) {
        .gemstones-grid {
            grid-template-columns: 1fr;
        }

        .gem-img-box {
            height: 160px;
        }

        .gem-card h3 {
            font-size: 16px;
        }
    }

    /* css by tufan */
    html,
    body {
        overflow-x: hidden !important;
        width: 100%;
    }

    /* ===== Category Slider Section (NO BOOTSTRAP CONFLICT) ===== */

    .category-section {
        padding: 40px 0;
        background: #fff;
        font-family: Arial, sans-serif;
        /* overflow: hidden; */
    }

    .category-container {
        width: 90%;
        max-width: 1200px;
        margin: auto;
        overflow: hidden;
    }

    /* Header */
    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .category-header h2 {
        font-size: 24px;
        font-weight: 700;
    }

    /* Buttons */
    .arrow-btns {
        display: flex;
        gap: 10px;
    }

    .arrow-btn {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        border: none;
        cursor: pointer;
        font-size: 18px;
        background: #f2f2f2;
        transition: 0.3s;
    }

    .arrow-btn.next {
        background: #22c55e;
        color: #fff;
    }

    /* Slider */
    .category-slider {
        overflow: hidden;
        padding: 10px 0;
    }


/* 1. Container Layout (The Slider Track) */
    .category-track {
        display: flex;
        gap: 16px; /* Space between the circles */
        padding: 20px 0; /* Space for shadow breathing room */
        overflow-x: auto; /* Allows scrolling if no JS slider is active yet */
        scrollbar-width: none; /* Hide scrollbar for cleaner look */
        transition: transform 0.4s ease;
    }
    
    /* 2. Reset the Card Box */
    /* We remove background/border so it looks like floating circles */
    .category-card {
        min-width: 140px; /* Fixed width for consistency */
        background: transparent !important; /* Override any existing bg colors */
        border: none !important;
        box-shadow: none !important;
        text-align: center; /* Center the text below image */
    }

    .category-card a {
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        color: inherit;
    }

    /* 3. The Circular Image Design */
    .category-card img {
        width: 140px;        /* Fixed size */
        height: 140px;       /* Must match width for perfect circle */
        border-radius: 50%;  /* Makes it a circle */
        object-fit: contain;   /* PREVENTS distortion/stretching */
        object-position: center;
        background-color: #f1f1f1; /* Placeholder color while loading */
        
        /* Optional: Add the soft shadow seen in your example */
        box-shadow: 0 8px 20px rgba(0,0,0,0.08); 
        transition: all 0.3s ease;
    }

    /* 4. The Text Styling */
    .category-card h4 {
        margin-top: 15px;
        font-size: 16px;
        font-weight: 600;
        color: #333;
        text-transform: capitalize;
        letter-spacing: 0.5px;
    }

    /* 5. Hover Effects */
    .category-card:hover img {
        transform: translateY(-5px); /* Float up slightly */
        box-shadow: 0 12px 25px rgba(0,0,0,0.15); /* Deepen shadow */
    }
    
    .category-card:hover h4 {
        color: #000; /* Darken text on hover */
    }

    /* Hover effect */
    .category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }


    /* Colors (soft & premium) */
    .bg1 {
        background: #c7e7df;
    }

    .bg2 {
        background: #cfd9ff;
    }

    .bg3 {
        background: #ffdcc7;
    }

    .bg4 {
        background: #f5f0b5;
    }

    .bg5 {
        background: #f7c6d0;
    }


    /* ---------------- Responsive ---------------- */


    @media (max-width: 992px) {
        .category-card {
            min-width: 160px;
            height: 190px;
        }


        .category-card img {
            width: 64px;
            height: 64px;
        }
    }


    @media (max-width: 768px) {
        .category-card {
            min-width: 140px;
            height: 180px;
        }


        .category-card h4 {
            font-size: 15px;
        }
    }


    @media (max-width: 480px) {
        .category-card {
            min-width: 130px;
            height: 170px;
            padding: 15px;
        }


        .category-card img {
            width: 58px;
            height: 58px;
        }


        .category-card h4 {
            font-size: 14px;
        }
    }
</style>
@endsection

@section('content')


<section class="category-section">
    <div class="category-container">

        <div class="category-header">
            <h2>Shop by Category</h2>
            <div class="arrow-btns">
                <button class="arrow-btn prev">‹</button>
                <button class="arrow-btn next">›</button>
            </div>
        </div>

        <div class="category-slider">
            <div class="category-track" id="categoryTrack">
                @foreach($categories['data'] as $row)
                <div class="category-card bg1">
                    <a href="#">
                        <img src="{{$row['image_url']}}" alt="{{$row['slug']}}">
                        <h4>{{$row['name']}}</h4>
                    </a>
                </div>
                @endforeach

            </div>
        </div>

    </div>
</section>

<section class="section-padding">
    <div class="container">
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
        <div class="section-header">
            <div class="header-text">
                <h2>Buy Gemstones <span class="highlight-text">Online</span></h2>
                <p class="sub-heading">Products Of Trusted Excellence</p>
            </div>
            <a href="#" class="view-all-btn">View All</a>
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

                    $.each(res.products.data, function(index, product) {

                        let description = truncateWords(stripHtml(product.sort_description), 15, '.');
                        let image = product.image_url ?? "{{ asset('assets/images/product_4.png') }}";

                        html += `
                    <div class="gem-card">
                        <div class="gem-img-box">
                            <a href="/product/details/${product.slug}">
                                <img src="${image}" alt="${product.name}">
                            </a>
                        </div>

                        <h3>${product.name}</h3>
                        <p class="gem-desc">>${description}</p>

                        <div class="product-meta">
                            <span><i class="fas fa-certificate"></i> Certified</span>
                        </div>

                        <div class="price">
                            Rs. ${product.total_price}/-
                            <span class="per-carat">per carat</span>
                        </div>

                        <div class="gem-footer">
                            <button class="icon-btn add-to-wishlist" data-id="${product.id}">
                                <i class="far fa-heart"></i>
                            </button>

                            <button class="buy-btn add-to-cart" data-id="${product.id}">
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

    // Slider Work

    $(document).ready(function () {

        const $track = $('#categoryTrack');
        const $prevBtn = $('.arrow-btn.prev');
        const $nextBtn = $('.arrow-btn.next');

        if (!$track.length) return;

        const cardWidth = 216; // card width + gap
        let currentPosition = 0;

        $nextBtn.on('click', function () {
            const maxScroll = $track[0].scrollWidth - $track.parent().outerWidth();

            currentPosition += cardWidth;
            if (currentPosition > maxScroll) {
                currentPosition = maxScroll;
            }

            $track.css('transform', `translateX(-${currentPosition}px)`);
        });

        $prevBtn.on('click', function () {
            currentPosition -= cardWidth;
            if (currentPosition < 0) {
                currentPosition = 0;
            }

            $track.css('transform', `translateX(-${currentPosition}px)`);
        });

    });
</script>
@endsection