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
        <div class="row g-4">
            <div class="col-lg-3">
                @include('pages.ecommerce-dashboard.ecommerce-dashboard-sidebar')
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Wishlist</div>
                    <div class="subtitle">Saved products.</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Saved Items</h3>
                        <div class="dashboard-section-actions">
                            <a class="btn btn-primary btn-sm" href="{{route('products')}}">Shop</a>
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
                                            {{ $row['variation_name'] == '' ? '-' : $row['variation_name'] }}
                                        </div>

                                        
                                    </div>
                                </div>

                                <!-- RIGHT SIDE -->
                                <div class="right" style="display:flex; align-items:center; gap:12px;">

                                    <!-- PRICE -->
                                    <span>₹ {{ $row['product']['total_price'] }}</span>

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

                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')

@include('scripts.product')
@endsection
