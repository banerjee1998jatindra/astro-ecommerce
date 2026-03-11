@extends('app')
@section('title','Cart')

@section('style')
<style>
    /* Turn the container into the visual "input box" */
    .qty-box {
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        border: 1px solid #ced4da; /* Standard gray border */
        border-radius: 4px;
        background-color: #fff;
        width: 120px; /* Fixed width for consistency */
        height: 38px; /* Standard input height */
        overflow: hidden;
    }

    /* Style the Minus and Plus buttons (anchor tags) */
    .qty-box a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 35px; /* Width of the button area */
        height: 100%;
        text-decoration: none;
        color: #333;
        font-size: 18px;
        font-weight: 500;
        background-color: #f8f9fa; /* Light gray background for buttons */
        border-right: 1px solid #eee; /* Divider for minus */
        transition: all 0.2s ease;
    }

    /* Specific border for the Plus button */
    .qty-box a:last-child {
        border-right: none;
        border-left: 1px solid #eee;
    }

    /* Hover effect for buttons */
    .qty-box a:hover {
        background-color: #e2e6ea;
        color: #000;
    }

    /* Style the input field to remove its own borders */
    .qty-box input {
        border: none;
        outline: none;
        text-align: center;
        width: 100%;
        height: 100%;
        font-weight: 600;
        color: #333;
        background-color: transparent;
        padding: 0;
        margin: 0;
        flex: 1; /* Takes up remaining space between buttons */
    }

    /* Force the Price/Total cell to stay on one line */
    .dashboard-table td.fw-semibold {
        white-space: nowrap;
    }
</style>
@endsection

@section('content')

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
            <div class="title">Shopping Cart</div>
            <div class="subtitle">Review items, update quantity, and proceed to checkout.</div>
        </div>

        <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-8">
                <div class="sidebar-card dashboard-card">
                    <div class="dashboard-section-head">
                        <h3>Items</h3>
                        <div class="dashboard-section-actions">
                            <a class="btn btn-outline-secondary btn-sm" href="{{route('products')}}"><i class="fas fa-bag-shopping me-1"></i> Continue Shopping</a>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle dashboard-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th style="width: 150px;">Qty</th>
                                    <th>Total</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $row)
                                @php
                                    $image = null;

                                    if (!empty($row['product']['media'])) {
                                    foreach ($row['product']['media'] as $media) {
                                    if (!empty($media['custom_properties']['is_main'])) {
                                    $image = $media['original_url'];
                                    break;
                                    }
                                    }
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="dashboard-pill"><img src="{{ $image ?? asset('images/no-image.png') }}" alt="Product" height="15"></span>
                                            <div>
                                                <div class="fw-semibold">{{$row['product']['name']}}</div>
                                                <div class="text-muted small">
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
                                                    @endif
                                                     @if($row['product']['product_type'] == 'gems')
                                                        <span> {{ $row['carat']}} Carat</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($row['product']['product_type'] == 'attribute')
                                            {{ $row['variation_price']}}
                                        @else
                                            {{ $row['product']['total_price']}}
                                        @endif
                                    </td>
                                    <td>
                                        <div class="qty-box">
                                            <a href="{{route('update.cart.quantity', [$row['id'], 'minus', $row['quantity']])}}">-</a>
                                            <input type="text" value="{{ $row['quantity'] }}">
                                            <a href="{{route('update.cart.quantity', [$row['id'], 'plus', $row['quantity']])}}">+</a>
                                        </div>
                                    </td>
                                    <td class="fw-semibold">₹ 
                                        {{ $row['amount'] }}
                                    </td>
                                    <td class="text-end"><a href="{{route('delete.cart.item', $row['id']) }}" type="button" class="btn btn-outline-secondary btn-sm">Remove</a></td>
                                </tr>
                                @endforeach
                               
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @php
                $subtotal = 0;
                foreach ($data as $row) {
                    $subtotal += $row['amount'];
                }
                $grandTotal = $subtotal;
            @endphp

            <div class="col-lg-4">
                <div class="sidebar-card dashboard-card">
                    <div class="dashboard-section-head">
                        <h3>Summary</h3>
                        <div class="dashboard-section-actions">
                            <a class="btn btn-outline-secondary btn-sm" href="{{route('wishlist')}}"><i class="far fa-heart me-1"></i> Wishlist</a>
                        </div>
                    </div>

                    <div class="dashboard-metric2" style="margin-top: 0;">
                        <div class="label">Subtotal</div>
                        <div class="value">₹{{ number_format($subtotal, 2) }}</div>
                        <div class="bar"><span style="width: 70%"></span></div>
                    </div>
                    <div class="dashboard-metric2">
                        <div class="label">Shipping</div>
                        <div class="value">₹0</div>
                        <div class="bar"><span style="width: 40%"></span></div>
                    </div>
                    <div class="dashboard-metric2">
                        <div class="label">Total</div>
                        <div class="value">₹{{ number_format($grandTotal, 2) }}</div>
                        <div class="bar"><span style="width: 85%"></span></div>
                    </div>

                    <div class="d-grid gap-2" style="margin-top: 14px;">
                        <a class="btn btn-primary" href="{{route('checkout')}}"><i class="fas fa-lock me-1"></i> Proceed to Checkout</a>
                        <button type="button" class="btn btn-outline-secondary d-none">Apply Coupon</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')
@endsection