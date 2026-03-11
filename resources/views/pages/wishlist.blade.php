@extends('app')
@section('title','Wishlist')

@section('style')
<style>
    .add-to-cart.buy-btn {
        background: #ff9a35;
        color: #fff;
        border: none;
    }

    .add-to-cart.buy-btn:hover {
        background: #ff9a35;
    }

    .dashboard-list {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            gap: 10px;
        }

        @media (max-width:768px) {
            .dashboard-list{
                flex-direction: column;
            }
        }

        @media (max-width:375px) {
            .add-to-cart.buy-btn
            {
                font-size: 14px;
            }
        }
</style>
@endsection

@section('content')

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
            <div class="title">Wishlist</div>
            <div class="subtitle">Saved products you can add to cart anytime.</div>
        </div>

        <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-8">
                <div class="sidebar-card dashboard-card">
                    <div class="dashboard-section-head">
                        <h3>Saved Items</h3>
                        <div class="dashboard-section-actions">
                            <a class="btn btn-outline-secondary btn-sm" href="{{route('products')}}">Browse Products</a>
                        </div>
                    </div>

                    <div class="dashboard-list">
                       @foreach($data as $row)
                            <a class="dashboard-list-item" href="javascript:void(0)">

                                <div class="left">
                                    <div class="avatar">
                                        <img 
                                            src="{{ $row['product']['image_url'] ?? asset('images/no-image.png') }}" 
                                            alt="Product" 
                                            height="30"
                                        >
                                    </div>

                                    <div>
                                        <div class="title">
                                            {{ $row['product']['name'] }}
                                        </div>

                                        <div class="sub">
                                            @if(!empty($row['variations']) && count($row['variations']) > 0)
                                                @foreach($row['variations'] as $variation)
                                                    <div class="d-flex align-items-center gap-2 mb-1">

                                                        {{-- IMAGE variation --}}
                                                        @if($variation['variation_type'] === 'image')
                                                            <img src="{{ $variation['value'] }}"
                                                                alt="{{ $variation['variation_name'] }}"
                                                                style="width:28px;height:28px;border-radius:4px;object-fit:cover;">
                                                            <span>{{ $variation['variation_name'] }}</span>

                                                        {{-- COLOR variation --}}
                                                        @elseif($variation['variation_type'] === 'color')
                                                            <span style="
                                                                width:18px;
                                                                height:18px;
                                                                background-color: {{ $variation['value'] }};
                                                                border-radius:50%;
                                                                display:inline-block;
                                                                border:1px solid #ccc;">
                                                            </span>
                                                            <span>{{ $variation['variation_name'] }}</span>

                                                        {{-- TEXT variation --}}
                                                        @else
                                                            <strong>{{ $variation['variation_name'] }}:</strong>
                                                            <span>{{ $variation['value'] }}</span>
                                                        @endif

                                                    </div>
                                                @endforeach
                                            @else
                                                <span>-</span>
                                            @endif
                                        </div>

                                        
                                    </div>
                                </div>

                                <!-- RIGHT SIDE -->
                                <div class="right" style="display:flex; align-items:center; gap:12px;">

                                    <!-- PRICE -->
                                    <span>₹ 
                                        @if($row['product']['product_type'] == 'attribute')
                                            {{ $row['variation_price']}}
                                        @else
                                            {{ $row['product']['total_price']}}
                                        @endif
                                    </span>

                                    <!-- ADD TO CART -->
                                    <button class="buy-btn add-to-cart" data-id="{{$row['product_id']}}" data-variation-id='@json($row["product_variation_options_id"])' data-carat="{{$row['carat']}}">
                                        Add to Cart
                                    </button>

                                    <!-- DELETE FROM WISHLIST -->
                                    <a 
                                        href="{{ route('delete.from.wishlist', $row['id']) }}" 
                                        title="Remove from Wishlist"
                                        onclick="return confirm('Remove this item from wishlist?')"
                                    >
                                        <i class="fas fa-trash"></i>
                                    </a>

                                </div>

                            </a>
                        @endforeach
                    </div>

                    <div class="d-flex gap-2 flex-wrap" style="margin-top: 14px;">
                        <a class="btn btn-primary" href="{{route('cart')}}"><i class="fas fa-shopping-bag me-1"></i> Go to Cart</a>
                        <button type="button" class="btn btn-outline-secondary">Remove Selected</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 d-none">
                <div class="sidebar-card dashboard-card">
                    <div class="dashboard-section-head">
                        <h3>Recommendations</h3>
                        <div class="dashboard-section-actions">
                            <a class="btn btn-outline-secondary btn-sm" href="{{route('products')}}">Shop</a>
                        </div>
                    </div>

                    <div class="dashboard-list">
                        <a class="dashboard-list-item" href="product-details.php">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-star"></i></div>
                                <div>
                                    <div class="title">Ruby (Manik)</div>
                                    <div class="sub">Health • Fame</div>
                                </div>
                            </div>
                            <div class="right">₹3,500</div>
                        </a>
                        <a class="dashboard-list-item" href="product-details.php">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-star"></i></div>
                                <div>
                                    <div class="title">Rudraksha</div>
                                    <div class="sub">Energized • Authentic</div>
                                </div>
                            </div>
                            <div class="right">₹1,299</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')

@include('scripts.product')
@endsection