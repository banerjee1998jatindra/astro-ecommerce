@extends('app')
@section('title','Cart')

@section('style')
<style>
    .cart-page .container {
        max-width: 1200px;
        margin: 0px auto;
        background: #fff;
        padding: 20px;
    }

    .cart-page .breadcrumb {
        font-size: 14px;
        color: #666;
        margin-bottom: 10px;
    }


    .cart-page .page-title {
        margin-bottom: 20px;
    }

    .cart-page .cart-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cart-page .cart-table th,
    .cart-page .cart-table td {
        border-bottom: 1px solid #ddd;
        padding: 15px;
        text-align: center;
    }

    .cart-page .cart-table th {
        background: #f1f1f1;
        font-weight: bold;
    }

    .cart-page .product-img img {
        width: 80px;
    }

    .cart-page .product-desc {
        text-align: left;
    }

    .cart-page .product-desc h4 {
        margin-bottom: 5px;
    }

    .cart-page .product-desc p {
        font-size: 12px;
        color: #666;
    }

    .cart-page .qty-box {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .cart-page .qty-box a {
        width: 30px;
        height: 30px;
        border: 1px solid #ccc;
        background: #fff;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: bold;
        color: #333;
    }

    .cart-page .qty-box input {
        width: 40px;
        height: 30px;
        text-align: center;
        border: 1px solid #ccc;
        margin: 0 5px;
    }

    .cart-page .price-bold {
        font-weight: bold;
    }

    .cart-page .cart-actions {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }

    .cart-page .btn-outline {
        border: 1px solid #000;
        background: transparent;
        padding: 10px 20px;
        cursor: pointer;
    }

    .cart-page .btn-dark {
        background: #000;
        color: #fff;
        padding: 10px 20px;
        border: none;
        cursor: pointer;
    }

    .cart-page .cart-summary {
        display: flex;
        justify-content: space-between;
        margin-top: 40px;
    }

    .cart-page .coupon-box,
    .cart-page .total-box {
        width: 45%;
        border: 1px solid #ddd;
        padding: 20px;
    }

    .cart-page .coupon-box input {
        width: 100%;
        padding: 8px;
        margin: 10px 0;
    }

    .cart-page .total-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .cart-page .total-row.grand {
        font-weight: bold;
        font-size: 18px;
    }

    .cart-page .btn-primary {
        width: 100%;
        background: #000;
        color: #fff;
        padding: 12px;
        border: none;
        margin-top: 15px;
        cursor: pointer;
    }
</style>
@endsection

@section('content')


<div class="cart-page">
    <div class="container">

        <!-- Breadcrumb -->
        <div class="breadcrumb">
            <a href="{{route('home')}}">Home</a> / <span>Cart</span>
        </div>

        <h2 class="page-title">Cart</h2>


        @if(count($data) != 0)

        <!-- Cart Table -->
        <div class="cart-box">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Description</th>
                        <th>Variation</th>
                        <th>Quantity</th>
                        <th>Action</th>
                        <th>Unit Price</th>
                        <th>Total</th>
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
                        <td class="product-img">
                            <img src="{{ $image ?? asset('images/no-image.png') }}" alt="Product">
                        </td>
                        <td class="product-desc">
                            <h4>{{$row['product']['name']}}</h4>
                            <p>

                            </p>
                        </td>
                        <td>{{ $row['variation_name'] == '' ? '-' : $row['variation_name'] }}</td>
                        <td>
                            <div class="qty-box">
                                <a href="{{route('update.cart.quantity', [$row['id'], 'minus', $row['quantity']])}}">-</a>
                                <input type="text" value="{{ $row['quantity'] }}">
                                <a href="{{route('update.cart.quantity', [$row['id'], 'plus', $row['quantity']])}}">+</a>
                            </div>
                        </td>
                        <td><a href="{{route('delete.cart.item', $row['id']) }}"><i class="fas fa-trash"></i></a></td>
                        <td>₹ {{ $row['product']['total_price']}}</td>
                        <td class="price-bold">₹ {{ $row['product']['total_price'] * $row['quantity'] }} </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Cart Actions -->
            <div class="cart-actions">
                <button class="btn-outline">Continue Shopping</button>
                <button class="btn-dark">Update Shopping Cart</button>
            </div>
        </div>

        <!-- Cart Summary -->
        <div class="cart-summary">
            <div class="coupon-box">
                <h4>Discount Code</h4>
                <p>Enter your coupon code if you have one.</p>
                <input type="text" placeholder="Coupon code">
                <button class="btn-dark">Apply</button>
            </div>

            @php
            $subtotal = 0;

            foreach ($data as $row) {
            $price = $row['product']['total_price'];
            $qty = $row['quantity'];

            $subtotal += ($price * $qty);
            }

            $grandTotal = $subtotal;
            @endphp
            <div class="total-box">
                <div class="total-row">
                    <span>Subtotal</span>
                    <span>₹ {{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="total-row grand">
                    <span>Grand Total</span>
                    <span>₹ {{ number_format($grandTotal, 2) }}</span>
                </div>
                <a href="{{route('checkout')}}" class="btn-primary">Proceed to Checkout</a>
            </div>
        </div>

        @else
        <h3 style="text-align: center;"> Your Cart Is Empty</h3>
        <button class="btn-outline" >Continue Shopping</button>
        @endif
        
    </div>
</div>

@endsection

@section('script')
@endsection