@extends('app')
@section('title','Products Details')

@section('style')
<style>
    .product-card {
        text-align: center;
    }

    .product-img {
        width: 100%;
        height: 150px !important;
        object-fit: contain;
        object-position: center;
        border-radius: 8px;
    }

    .related-products .swiper-slide {
        height: auto;
        /* allow equal height */
        display: flex;
    }

    .product-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 16px;
        border: 1px solid #eee;
        border-radius: 10px;
        background: #fff;
    }

    /* Image container */
    .product-card .product-img {
        display: block;
        height: 200px;
        /* SAME image height */
        overflow: hidden;
        margin-bottom: 12px;
    }

    .product-card .product-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        /* crop image properly */
    }

    /* Title */
    .product-card h3 {
        font-size: 18px;
        margin-bottom: 8px;
        min-height: 44px;
        /* keeps titles aligned */
    }

    /* Description */
    .product-card .desc {
        font-size: 14px;
        color: #666;
        min-height: 60px;
        /* keeps description aligned */
        margin-bottom: 12px;
    }

    /* Price */
    .product-card .price {
        font-weight: bold;
        margin-bottom: 15px;
    }

    /* Button stays at bottom */
    .product-card .btn-cart {
        margin-top: auto;
        text-align: center;
    }

    /* Review css */
    /* ================= REVIEWS SECTION ================= */

    #reviews {
        width: 100%;
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 15px;
        font-family: Arial, sans-serif;
    }

    /* TOP FLEX BOX */
    .review-top {
        display: flex;
        justify-content: space-between;
        gap: 40px;
        flex-wrap: wrap;
        border-bottom: 1px solid #eee;
        padding-bottom: 20px;
    }

    /* LEFT SUMMARY */
    .rating-summary {
        flex: 1;
        min-width: 280px;
    }

    .rating-summary h2 {
        font-size: 20px;
        margin-bottom: 10px;
    }

    .rating-score {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .rating-score .score {
        font-size: 38px;
        font-weight: bold;
        color: #212121;
    }

    .rating-score p {
        font-size: 13px;
        color: #666;
    }

    /* RATING BARS */
    .rating-bars .bar-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 6px 0;
        font-size: 13px;
    }

    .rating-bars .bar {
        flex: 1;
        height: 6px;
        background: #eee;
        border-radius: 5px;
        overflow: hidden;
    }

    .rating-bars .bar span {
        display: block;
        height: 100%;
        background: #f57c00;
    }

    /* RIGHT IMAGE GALLERY */
    .review-images {
        flex: 1;
        min-width: 280px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: flex-end;
    }

    .review-images img {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: 6px;
        cursor: pointer;
        border: 1px solid #ddd;
        transition: 0.2s;
    }

    .review-images img:hover {
        transform: scale(1.05);
    }

    .more-images {
        width: 70px;
        height: 70px;
        background: #000;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 14px;
        cursor: pointer;
    }

    /* REVIEW LIST */
    .review-list {
        margin-top: 25px;
    }

    .single-review {
        padding: 18px 0;
        border-bottom: 1px solid #eee;
    }

    .review-star {
        background: #f57c00;
        color: #fff;
        padding: 3px 7px;
        border-radius: 4px;
        font-size: 12px;
        display: inline-block;
        margin-bottom: 6px;
    }

    .single-review h4 {
        margin: 6px 0;
        font-size: 16px;
    }

    .single-review p {
        font-size: 14px;
        color: #444;
    }

    .single-review img {
        width: 90px;
        margin-top: 8px;
        border-radius: 6px;
        cursor: pointer;
        border: 1px solid #ddd;
    }

    .review-user {
        font-size: 12px;
        color: #777;
        margin-top: 6px;
    }

    /* IMAGE MODAL (POPUP) */
    .review-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.8);
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .review-modal img {
        max-width: 90%;
        max-height: 90%;
        border-radius: 10px;
    }

    .scroll-hint {
        text-align: center;
        font-size: 13px;
        color: #888;
        margin-top: 8px;
    }

    .review-list.scrollable {
        max-height: 520px;
        /* adjust height if needed */
        overflow-y: auto;
        padding-right: 10px;
    }

    /* Scrollbar styling (modern browsers) */
    .review-list.scrollable::-webkit-scrollbar {
        width: 6px;
    }

    .review-list.scrollable::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 10px;
    }

    .review-list.scrollable::-webkit-scrollbar-thumb:hover {
        background: #999;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .review-top {
            flex-direction: column;
        }

        .review-images {
            justify-content: flex-start;
        }

        .rating-score .score {
            font-size: 30px;
        }

        .review-images img,
        .more-images {
            width: 60px;
            height: 60px;
        }
    }

    /* HEADER ROW (TITLE + BUTTON) */
    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .review-header h2 {
        font-size: 20px;
        font-weight: 600;
    }


    /* ALL REVIEWS LINK */
    .all-reviews {
        margin-top: 15px;
        font-size: 14px;
    }

    .all-reviews a {
        color: #2874f0;
        text-decoration: none;
        font-weight: 500;
    }

    .all-reviews a:hover {
        text-decoration: underline;
    }

    /* MOBILE FIX */
    @media (max-width: 768px) {
        .review-header {
            flex-direction: row;
        }
    }

    .price {
        margin: -4px 0 !important;
    }

    /* Variation css */
    .variation-wrapper {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .variation-option {
        border: 1px solid #ddd;
        padding: 6px 10px;
        cursor: pointer;
        background: #fff;
        border-radius: 6px;
        transition: 0.2s;
    }

    .variation-option img {
        width: 40px;
        height: 40px;
        object-fit: cover;
    }

    .variation-option.active {
        border-color: #000;
        box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.1);
    }

    .color-box {
        width: 26px;
        height: 26px;
        border-radius: 50%;
    }

    .variation-item {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }

    .variation-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
    }

    .color-box {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 1px solid #ddd;
    }

    .variation-value {
        font-size: 14px;
        font-weight: 500;
    }

    .variation-name {
        font-size: 11px;
        color: #6b7280;
        /* Tailwind gray-500 vibe */
    }

    .product-meta {
        margin-top: 17px;
        justify-content: start;
    }

    /* Base Grid Settings */
.product-grid {
    display: flex;
    flex-direction: column; /* Stack vertically by default (mobile) */
    gap: 20px;
    padding: 15px;
}

.product-gallery, .product-info {
    width: 100%; /* Take full width on mobile */
}

/* Main Image responsiveness */
.main-image img {
    width: 100%;
    height: auto;
    border-radius: 8px;
    object-fit: contain;
}

/* Thumbnail Slider */
.thumb-slider {
    margin-top: 10px;
}

.thumb-slider img {
    width: 100%;
    height: 60px; /* Consistent height for mobile thumbs */
    object-fit: cover;
    border-radius: 4px;
    cursor: pointer;
}

/* Price and Meta responsiveness */
.price-box {
    margin: 15px 0;
}

.product-meta {
    display: grid;
    grid-template-columns: 1fr 1fr; /* Two items per row on mobile */
    gap: 10px;
    font-size: 0.85rem;
}

.cta-buttons {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.btn-primary {
    flex: 1; /* Make "Add to Cart" take available space */
}

/* Desktop Styles */
@media (min-width: 768px) {
    .product-grid {
        flex-direction: row; /* Side-by-side for desktop */
        align-items: flex-start;
    }

    .product-gallery {
        flex: 1; /* 50% width */
        position: sticky;
        top: 20px;
    }

    .product-info {
        flex: 1; /* 50% width */
    }
}
</style>
@endsection

@section('content')


<section class="product-details">
    <div class="container product-grid">
        <!-- LEFT: PRODUCT GALLERY -->
        <div class="product-gallery">
            <!-- MAIN IMAGE -->
            <div class="main-image zoom-container">
                <img id="zoomImage" src="{{ $product['product']['media'][0]['original_url'] ?? asset('assets/images/product_4.png') }}" alt="{{ $product['product']['name'] }}">
            </div>
            <!-- THUMBNAILS SLIDER -->
            <div class="swiper thumb-slider">
                <div class="swiper-wrapper">

                    @foreach($product['product']['media'] as $media)
                    <div class="swiper-slide">
                        <img src="{{ $media['original_url'] }}" onclick="changeImage(this)">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- RIGHT: PRODUCT INFO -->
        <div class="product-info">

            <span class="product-badge">Certified • Natural • Energized</span>

            <h1 class="product-title">{{ $product['product']['name'] }}</h1>

            <p class="short-desc">
                {!! $product['product']['sort_description'] !!}
            </p>
            @php
            use Illuminate\Support\Collection;
            $reviews = $product['product']['reviews'] ?? [];
            $ratingDistribution = collect($reviews)->groupBy('rating')->map(fn($items) => $items->count())->toArray();
            $totalReviews = count($reviews);
            $averageRating = $totalReviews > 0 ? round(collect($reviews)->avg('rating'), 1) : 0;

            $fullStars = floor($averageRating); // full stars
            $halfStar = ($averageRating - $fullStars) >= 0.5;
            $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
            @endphp
            <div class="rating">
                <span class="stars">
                    {{-- Full Stars --}}
                    @for($i = 1; $i <= $fullStars; $i++)
                        ★
                        @endfor
                        {{-- Half Star --}}
                        @if($halfStar)
                        ☆
                        @endif

                        {{-- Empty Stars --}}
                        @for($i=1; $i <=$emptyStars; $i++)
                        ☆
                        @endfor
                        </span>
                        <span class="rating-text">
                            {{ number_format($averageRating, 1) }} / 5
                        </span>
                        <span class="review-count">
                            ({{ $totalReviews }} Verified Reviews)
                        </span>

            </div>

            <!-- PRICE -->
            <div class="price-box">
                
                @if($product['product']['product_type'] == 'simple')
                    <span class="price"
                        data-total-price="{{ $product['product']['total_price'] }}"
                        data-total-carat="{{ $product['product']['carat'] }}">
                        Rs {{ number_format($product['product']['total_price'], 2) }}
                    </span>
                    /-
                @elseif($product['product']['product_type'] == 'gems') 
                    <span class="price"
                        data-total-price="{{ $product['product']['total_price'] }}"
                        data-total-carat="{{ $product['product']['carat'] }}">
                        Rs {{ number_format($product['product']['total_price'], 2) }}
                    </span>
                     <span class="per-carat">/ Carat</span>
                @else
                    <span class="price" id="productPrice"
                        data-total-price="{{ $product['product']['product_price'] }}"
                        data-total-carat="{{ $product['product']['carat'] }}">
                        Rs {{ number_format($product['product']['product_price'], 2) }}
                    </span>
                    /-
                @endif
                <span class="tax-note">Inclusive of all taxes</span>
            </div>

            @if($product['product']['product_type'] == 'gems')
            <div class="product-options">
                <label for="carat">Select Carat Weight</label>
                <select id="carat">
                    @for($i = 1; $i <= $product['product']['carat']; $i++)
                        <option value="{{ $i }}" {{ $product['product']['carat'] == $i ? 'selected' : '' }}>{{ $i }} Carat</option>
                        @endfor
                </select>
            </div>
            @endif
            @if($product['product']['product_type'] == 'attribute')
            @foreach($product['product']['variations'] as $variation)
            <div class="pd_clr">
                <h4>{{ $variation['name'] }}:</h4>

                <div class="variation-wrapper" data-variation="{{ $variation['id'] }}">
                    @foreach ($variation['options'] as $option)
                    @php
                    $imageUrl = data_get($option, 'media.0.original_url');
                    $isFirst = $loop->first;
                    @endphp

                    <button type="button"
                        class="variation-option {{ $isFirst ? 'active' : '' }}"
                        data-option-id="{{ $option['id'] }}"
                        data-price="{{ $option['price'] }}"
                        data-stock="{{ $option['stock'] }}"
                        data-image="{{ $imageUrl }}">
                        <div class="variation-item text-center">
                            @if($option['variation_type'] === 'image' && $imageUrl)
                            <img
                                src="{{ $imageUrl }}"
                                alt="{{ $option['variation_name'] }}"
                                class="variation-image"
                                onclick="changeImage(this)">

                            <small class="variation-name" onclick="changeImage('{{ $imageUrl }}')">
                                {{ $option['variation_name'] }}
                            </small>

                            @elseif($option['variation_type'] === 'color')
                            <span
                                class="color-box"
                                style="background-color: {{ $option['value'] }};"></span>

                            <small class="variation-name">
                                {{ $option['variation_name'] }}
                            </small>

                            @else
                            <span class="variation-value">
                                {{ $option['value'] }}
                            </span>

                            <small class="variation-name">
                                {{ $option['variation_name'] }}
                            </small>
                            @endif
                        </div>
                    </button>
                    @endforeach
                </div>
            </div>
            @endforeach
            @endif

            <!-- TRUST META -->
            <div class="product-meta">
                <span><i class="fas fa-certificate"></i> Lab Certified</span>
                <span><i class="fas fa-gem"></i> 100% Natural Stone</span>
                <span><i class="fas fa-shield-alt"></i> Secure Payment</span>
            </div>

            <!-- CTA -->
            <div class="cta-buttons">
                <button class="btn-primary add-to-cart" data-id="{{$product['product']['id']}}" data-variation-id="" data-carat="{{$product['product']['carat']}}">
                    <i class="fas fa-shopping-cart"></i> Add to Cart
                </button>
                <button class="btn-outline add-to-wishlist" data-id="{{$product['product']['id']}}" data-variation-id="" data-carat="{{$product['product']['carat']}}">
                    <i class="far fa-heart"></i>
                </button>
            </div>

            <!-- DELIVERY -->
            <div class="delivery">
                <i class="fas fa-truck"></i>
                <span>Free Shipping Across India • 7-Day Easy Returns</span>
            </div>
        </div>

    </div>
</section>

<!-- PRODUCT DETAILS TABS -->
<section class="product-tabs">
    <div class="container">

        <!-- TAB HEADERS -->
        <div class="tabs">
            <button class="tab active" data-tab="desc">Description</button>
            <button class="tab" data-tab="review">Reviews</button>
        </div>

        <!-- TAB CONTENT -->
        <div class="tabs-content">

            <div class="tab-pane active" id="desc">
                <p>
                    {!! $product['product']['long_description'] !!}
                </p>
            </div>

            <div class="tab-pane" id="review">
                <div class="review-top">


                    <!-- LEFT SIDE -->
                    <div class="rating-summary">
                        <div class="review-header">
                            <h2>Ratings & Reviews</h2>

                        </div>


                        <div class="rating-score">
                            <span class="score">{{ number_format($averageRating, 1) }} ★</span>
                            <p>
                                {{ $totalReviews }} Ratings &
                                <br>{{ $totalReviews }} Reviews
                            </p>
                        </div>

                        <div class="rating-bars">
                            @for($star = 5; $star >= 1; $star--)
                            @php
                            $count = $ratingDistribution[$star] ?? 0;
                            $percent = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                            @endphp

                            <div class="bar-row">
                                <span>{{ $star }} ★</span>
                                <div class="bar">
                                    <span style="width: {{ $percent }}%"></span>
                                </div>
                                <span>{{ $count }}</span>
                            </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- REVIEWS LIST -->
                <div class="review-list {{ count($reviews) > 8 ? 'scrollable' : '' }}">
                    @forelse($reviews as $review)
                    <div class="single-review">

                        <span class="review-star">
                            {{ $review['rating'] }} ★
                        </span>

                        <p>{{ $review['comment'] }}</p>

                        {{-- REVIEW IMAGES --}}
                        @if(!empty($review['media']))
                        <div class="review-images">
                            @foreach($review['media'] as $img)
                            <img src="{{ asset('storage/'.$img) }}"
                                onclick="openReviewImage(this)">
                            @endforeach
                        </div>
                        @endif

                        <div class="review-user">
                            {{ $review['user']['first_name'] }} {{ $review['user']['last_name'] }}
                            • {{ \Carbon\Carbon::parse($review['created_at'])->format('M Y') }}
                        </div>

                    </div>
                    @empty
                    <p class="text-muted">No reviews yet.</p>
                    @endforelse

                </div>

                @if(count($reviews) > 8)
                <div class="scroll-hint">
                    ↓ Scroll down to read more reviews
                </div>
                @endif
            </div>

        </div>
    </div>
</section>


<section class="service-area">
    <div class="container">

        <div class="service-grid">

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <div class="service-content">
                    <h6>Standard Delivery</h6>
                    <p>Reliable and timely delivery for all orders.</p>
                </div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="service-content">
                    <h6>2-Hour Express Delivery</h6>
                    <p>Need it fast? Get your order within just 2 hours.</p>
                </div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-moon"></i>
                </div>
                <div class="service-content">
                    <h6>Midnight Delivery</h6>
                    <p>Surprise your loved ones with midnight delivery.</p>
                </div>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="service-content">
                    <h6>100% Secure Checkout</h6>
                    <p>Razorpay • Visa • MasterCard • UPI</p>
                </div>
            </div>

        </div>

    </div>
</section>



<section class="related-products">
    <div class="container">

        <div class="section-header">
            <h2>Related Products</h2>
            <p>You may also like these gemstones</p>
        </div>

        <div class="swiper relatedSwiper">
            <div class="swiper-wrapper">
                @foreach($product['relatedProducts'] as $row)
                <!-- Product Card -->
                <div class="swiper-slide">
                    <div class="product-card">
                        <a class="product-img" href="{{route('product.details',$row['slug'])}}"><img src="{{$row['image_url'] ?? asset('assets/images/product_4.png') }}" alt="{{$row['name']}}"></a>
                        <h3>{{$row['name']}}</h3>
                        <p class="desc">{{ \Illuminate\Support\Str::words(strip_tags($row['sort_description']), 15, '.......') }}</p>
                        <div class="price">₹
                            @if( empty($row['variations']))
                            {{ $row['total_price']}}
                            @else
                            {{'set variation price'}}
                            @endif/- <span>/carat</span>
                        </div>
                        <a href="{{route('product.details',$row['slug'])}}" class="btn-cart">View Product</a>
                    </div>
                </div>
                @endforeach

            </div>

            <!-- Navigation -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>

            <!-- Pagination -->
            <div class="swiper-pagination"></div>
        </div>

    </div>
</section>
@endsection

@section('script')
@include('scripts.product')
<script>
    $(document).ready(function() {

        /* STAR RATING FUNCTION */
        $('.star-rating span').on('click', function() {
            let value = $(this).data('value');

            $('#ratingValue').val(value);

            $('.star-rating span').removeClass('active');
            $('.star-rating span').each(function(index) {
                if (index < value) {
                    $(this).addClass('active');
                }
            });
        });

        /* CARAT / RATTI PRICE CALCULATION */
        $('#carat').on('change', function() {

            let selectedCarat = parseFloat($(this).val());
            if (isNaN(selectedCarat)) return;

            let priceEl = $('#productPrice');
            let totalPrice = parseFloat(priceEl.data('total-price')) || 0;
            let totalCarat = parseFloat(priceEl.data('total-carat')) || 1;

            let perCaratPrice = totalPrice / totalCarat;
            let finalPrice = perCaratPrice * selectedCarat;

            priceEl.text('₹' + finalPrice.toFixed(2));
            $('.add-to-cart, .add-to-wishlist').attr('data-carat', selectedCarat);
        });

        /* VARIATION HANDLING */
        /* VARIATION HANDLING */
        let selectedOptions = {};
        let selectedVariationIds = {};

        /* CLICK HANDLER */
        $('.variation-option').on('click', function () {

            let $this = $(this);
            let wrapper = $this.closest('.variation-wrapper');

            let variationId = wrapper.data('variation');
            let price = parseFloat($this.data('price')) || 0;
            let optionId = parseInt($this.data('option-id'));
            let image = $this.data('image');

            // Highlight active option
            wrapper.find('.variation-option').removeClass('active');
            $this.addClass('active');

            // Store selected values
            selectedOptions[variationId] = price;
            selectedVariationIds[variationId] = optionId;

            updatePriceAndData();

            // Update main image
            if (image) {
                let mainImg = $('.product-main-image img');
                if (mainImg.length) {
                    mainImg.attr('src', image);
                }
            }
        });

        /* INITIAL LOAD – SET FIRST VARIATION PRICE */
        $('.variation-wrapper').each(function () {

            let wrapper = $(this);
            let variationId = wrapper.data('variation');

            let firstActive = wrapper.find('.variation-option.active').first();

            if (firstActive.length) {
                let price = parseFloat(firstActive.data('price')) || 0;
                let optionId = parseInt(firstActive.data('option-id'));

                selectedOptions[variationId] = price;
                selectedVariationIds[variationId] = optionId;
            }
        });

        /* UPDATE PRICE + VARIATION IDS */
        function updatePriceAndData() {
            let finalPrice = 0;

            $.each(selectedOptions, function (_, p) {
                finalPrice += parseFloat(p) || 0;
            });

            let variationArray = Object.values(selectedVariationIds);

            $('.add-to-cart, .add-to-wishlist')
                .attr('data-variation-id', JSON.stringify(variationArray));

            $('#productPrice').text('Rs ' + finalPrice.toFixed(2));
        }

        /* CALL ON PAGE LOAD */
        updatePriceAndData();
    });
</script>
@endsection