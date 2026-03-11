@extends('app')
@section('title','Checkout')

@section('style')
    <style>
        .payment-details .add-new {
                border: 1px solid rgba(17, 24, 39, 0.1);
                background: #ff9a35;
                border-radius: 14px;
                padding: 10px;
              
                
            }

            .payment-details .add-new:hover {
                background: #ff5722;
            }

        .dashboard-list-item .title {
            font-weight: 700;
            color: #2d334a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dashboard-list-item .right {
            margin-top: 20px;
            font-size: 0.85rem;
            color: #6c757d;
            font-weight: 700;
        }

        @media (max-width:1024px) {
            .dashboard-list-item .title {
            font-weight: 700;
            font-size: 13px;
        }
        }

        @media (max-width:320px) {
            .dashboard-list-item .title {
            font-weight: 700;
            font-size: 12px;
        }
        }

    </style>
@endsection

@section('content')

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
            <div class="title">Checkout</div>
            <div class="subtitle">Enter address and place your order.</div>
        </div>

        <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-8">
                <div class="sidebar-card dashboard-card">
                    <div class="dashboard-section-head">
                        <h3>Shipping Details</h3>
                        <div class="dashboard-section-actions">
                            <a class="btn btn-outline-secondary btn-sm" href="{{route('cart')}}">Back to Cart</a>
                        </div>
                    </div>

                    @php
                        $address = $address ?? collect();
                    @endphp

                    @foreach($address as $row)
                    <label class="address-card">
                        <input type="radio" name="address_id" id="address_id" value="{{ $row['id'] }}" {{$row['is_default'] == 1 ? 'checked' : ''}}>
                        <div class="address-card"> 
                            <strong>{{$row['shipping_first_name'].' '. $row['shipping_last_name']}}, {{$row['shipping_phone_number']}}</strong> 
                            {{$row['shipping_address']}}, {{$row['shipping_zip_code']}}, {{$row['shipping_country']['name']}}, {{$row['shipping_state']['name']}}, {{$row['shipping_city']['name']}} 
                        </div>
                    </label>
                    @endforeach

                    <div class="payment-details" style="margin-top: 14px;">
                        <div class="row g-3 align-items-center">
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <div class="add-new" id="addNewAddress"><label class="form-check-label" for="billingSame">+ Add New Address </label></div>
                                    
                                </div>
                            </div>
                        </div>

                        <form id="addressForm" action="{{route('address.save')}}" method="POST" style="display:none;">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">First name</label>
                                    <input class="form-control" type="text" name="first_name" id="first_name">
                                </div>
                                 <div class="col-md-6">
                                    <label class="form-label">Last name</label>
                                    <input class="form-control" type="text" name="last_name" id="last_name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input class="form-control" type="tel" name="phone" id="phone">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input class="form-control" type="email" name="email" id="email">
                                </div>
                               
                                <div class="col-md-4">
                                    <label class="form-label">Country</label>
                                    <select class="form-select" name="country" id="country_id">
                                        <option>Choose...</option>
                                        @foreach($countrys as $row)
                                        <option value="{{$row['id']}}">{{$row['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="col-md-4">
                                    <label class="form-label">State</label>
                                    <select class="form-select" id="states_id" name="state">
                                       <option>Select State</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City</label>
                                    <select class="form-select" id="citys_id" name="city">
                                        <option>Choose...</option>
                                    </select>
                                </div>
                                 <div class="col-md-12">
                                    <label class="form-label">Pincode</label>
                                    <input class="form-control" type="text" name="pincode" id="pincode">
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" rows="3" name="address" id="address" placeholder="Near landmark, preferred time..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-outline-secondary">Save Address</button>
                            </div>
                        </form>

                      
                    </div>
                </div>

                <div class="sidebar-card dashboard-card mt-4">
                    <div class="dashboard-section-head">
                        <h3>Payment</h3>
                        <div class="dashboard-section-actions">
                            <span class="dashboard-status"><span class="dot"></span> Secure</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-lg-7">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="payment-method" for="pay1">
                                        <input class="payment-method-input" type="radio" name="pay" id="pay1" value="razorpay" checked>
                                        <span class="payment-method-body">
                                            <span class="icon"><i class="fas fa-qrcode"></i></span>
                                            <span class="title">Razorpay</span>
                                            <span class="sub">Click & pay</span>
                                        </span>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="payment-method" for="pay3">
                                        <input class="payment-method-input" type="radio" name="pay" id="pay3" value="cod">
                                        <span class="payment-method-body">
                                            <span class="icon"><i class="fas fa-money-bill-wave"></i></span>
                                            <span class="title">COD</span>
                                            <span class="sub">Pay on delivery</span>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div class="payment-details" style="margin-top: 14px;">
                                

                                <div class="payment-panel" data-panel="pay2" style="display:none;">
                                    <div class="payment-subhead">
                                        <div class="label">Saved Cards</div>
                                        <div class="payment-brands" aria-label="Card brands">
                                            <i class="fab fa-cc-visa" title="Visa"></i>
                                            <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                                            <i class="fab fa-cc-amex" title="AmEx"></i>
                                        </div>
                                    </div>

                                    <div class="saved-cards">
                                        <label class="saved-card" for="cardSaved1">
                                            <input class="saved-card-input" type="radio" name="savedCard" id="cardSaved1" checked>
                                            <span class="saved-card-body">
                                                <span class="title">Visa •••• 4242</span>
                                                <span class="sub">Expires 09/28</span>
                                            </span>
                                        </label>
                                        <label class="saved-card" for="cardSaved2">
                                            <input class="saved-card-input" type="radio" name="savedCard" id="cardSaved2">
                                            <span class="saved-card-body">
                                                <span class="title">Mastercard •••• 8890</span>
                                                <span class="sub">Expires 01/29</span>
                                            </span>
                                        </label>
                                    </div>

                                    <div class="payment-divider"><span>or pay with a new card</span></div>

                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label">Card Number</label>
                                            <input class="form-control" type="text" placeholder="1234 5678 9012 3456">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Name on Card</label>
                                            <input class="form-control" type="text" placeholder="Customer Name">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Expiry</label>
                                            <input class="form-control" type="text" placeholder="MM/YY">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">CVV</label>
                                            <input class="form-control" type="password" placeholder="***">
                                        </div>
                                    </div>
                                </div>

                                <div class="payment-panel" data-panel="pay3" style="display:none;">
                                    <div class="alert alert-secondary mb-0" role="alert">
                                        Cash on Delivery available for eligible pin codes. (Demo)
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <label class="form-label">Promo Code</label>
                            <div class="input-group">
                                <input class="form-control" id="coupon-code" type="text" placeholder="SAVE10">
                                <button class="btn btn-outline-secondary" id="apply-coupon" type="button">Apply</button>
                            </div>

                            <div class="payment-trust">
                                <div class="item"><i class="fas fa-lock"></i> Encrypted checkout</div>
                                <div class="item"><i class="fas fa-rotate-left"></i> Easy returns policy</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-card dashboard-card">
                    <div class="dashboard-section-head">
                        <h3>Order Summary</h3>
                        <div class="dashboard-section-actions">
                            <a class="btn btn-outline-secondary btn-sm" href="{{route('wishlist')}}">Wishlist</a>
                        </div>
                    </div>

                    <div class="dashboard-list">
                        @php
                            $grandTotal = 0;
                        @endphp
                        @foreach($cart_items as $item)
                        @php
                            $itemTotal = $item['amount'];
                            $grandTotal += $itemTotal;
                        @endphp
                        <div class="dashboard-list-item" style="cursor: default;">
                            <div class="left">
                                <div class="avatar"><img src="{{ $item['product']['image_url'] }}" alt="" height="15"></div>
                                <div>
                                    <div class="title">{{ $item['product']['name'] }}</div>
                                        <div class="text-muted small">
                                            @if(!empty($item['variations']) && count($item['variations']) > 0)
                                                @foreach($item['variations'] as $variation)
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
                                                @if($item['product']['product_type'] == 'gems')
                                                <span> {{ $item['carat']}} Carat</span>
                                            @endif
                                        </div>
                                    <div class="sub">Qty: {{ $item['quantity'] }}</div>
                                </div>
                            </div>
                            <div class="right">₹{{ number_format($itemTotal, 2) }}</div>
                        </div>
                        @endforeach
                    </div>

                    <div class="dashboard-metric2">
                        <div class="label">Subtotal</div>
                        <div class="value">₹{{ number_format($grandTotal, 2) }}</div>
                        <div class="bar"><span style="width: 70%"></span></div>
                    </div>
                    <div class="dashboard-metric2">
                        <div class="label">Shipping</div>
                        <div class="value">₹0</div>
                        <div class="bar"><span style="width: 40%"></span></div>
                    </div>
                    <div class="dashboard-metric2">
                        <div class="label">Discount</div>
                        <div class="value discount_rate">₹0</div>
                        <div class="discount-text"></div>
                    </div>
                    <div class="dashboard-metric2">
                        <div class="label">Total</div>
                        <div class="value total">₹{{ number_format($grandTotal, 2) }}</div>
                        <div class="bar"><span style="width: 85%"></span></div>
                    </div>

                    <div class="d-grid gap-2" style="margin-top: 14px;">
                        <button type="button" class="btn btn-primary" id="placeOrderBtn"><i class="fas fa-lock me-1"></i> Place Order</button>
                        <a class="btn btn-outline-secondary" href="{{route('cart')}}">Edit Cart</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@section('script')
<script>
    $(document).ready(function () {

        $('#addNewAddress').on('click', function () {
            $('#addressForm').toggle();
        });

        // Place Order
        $('#placeOrderBtn').on('click', function (e) {
            e.preventDefault();

            let paymentMethod = $('input[name="pay"]:checked').val();
            let addressId = $('input[name="address_id"]:checked').val();
            let coupon_code = $('#coupon-code').val();

            if (!addressId) {
                toastr.error("Please select an address");
                return;
            }

            $.ajax({
                url: "{{ route('process.checkout') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    payment_method: paymentMethod,
                    address_id: addressId,
                    coupon_code: coupon_code
                },
                beforeSend: function () {
                    $('#placeOrderBtn').text('Processing...').prop('disabled', true);
                },
                success: function (response) {
                    if (response.razorpay) {
                        let options = {
                            key: response.key,
                            amount: response.amount,
                            currency: 'INR',
                            name: 'BUY PRODUCT',
                            description: 'Complete your order payment',
                            image: "{{ asset('assets/site-assets/img/fab.png') }}",
                            order_id: response.order_id,
                            prefill: {
                                name: 'Demo', // response.user.name
                                email: 'demo@gmail.com', // response.user.email
                                contact: '1234567896', //response.user.phone
                            },
                            handler: function(paymentResponse) {
                                $.ajax({
                                    url: '{{ route("callback") }}',
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    },
                                    data: {
                                        razorpay_payment_id: paymentResponse.razorpay_payment_id,
                                        coupon_code: coupon_code
                                    },
                                    success: function(response) {
                                        if (response.status == true) {
                                            toastr.success(response.message);
                                            setTimeout(function () {
                                                window.location.href = "{{route('ecommerce.orders')}}";
                                            }, 1000);
                                        } else {
                                            alert(response.message);
                                            
                                        }
                                    },
                                    error: function() {
                                        alert('An error occurred while verifying the payment.');
                                        
                                    }
                                });
                            },
                            theme: {
                                color: '#93c84a'
                            },
                            modal: {
                                ondismiss: function() {
                                    // placeOrderBtn.prop('disabled', false);
                                }
                            }
                        };
                        let rzp = new Razorpay(options);
                        rzp.open();
                    } else {
                        toastr.success(response.message);
                        window.location.href = "{{route('ecommerce.orders')}}";
                    }
                },
                error: function (xhr) {
                    toastr.error("Something went wrong. Please try again.");
                },
                complete: function () {
                    $('#placeOrderBtn').text('Place Order').prop('disabled', false);
                }
            });
        });

    });
    document.addEventListener('DOMContentLoaded', function() {
        // const addBtn = document.getElementById('addNewAddress');
        const form = document.getElementById('addressForm');

        // addBtn.addEventListener('click', function() {
        //     form.style.display = 'block';
        // });

        @if(empty($address))
            form.style.display = 'block';
        @endif
    });

    const radios = $('input[name="pay"]');
    const panels = $('.payment-panel');

    const billingSame = $('#billingSame');
    const billingFields = $('#billingFields');

    function syncPanels() {
        const selected = $('input[name="pay"]:checked');
        if (!selected.length) return;

        panels.each(function () {
            $(this).toggle(
                $(this).data('panel') === selected.attr('id')
            );
        });
    }

    radios.on('change', syncPanels);
    syncPanels();

    function syncBilling() {
        if (!billingSame.length || !billingFields.length) return;
        billingFields.toggle(!billingSame.is(':checked'));
    }

    if (billingSame.length) {
        billingSame.on('change', syncBilling);
        syncBilling();
    }

    $('#apply-coupon').on('click', function (e) {
        e.preventDefault();
        let coupon_code = $('#coupon-code').val();

        if (!coupon_code) {
            toastr.error("Please Put coupon code");
            return;
        }

        $.ajax({
            url: "{{ route('apply.coupon') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                coupon_code: coupon_code,
            },
            beforeSend: function () {
                $('#apply-coupon').text('applying...').prop('disabled', true);
            },
            success: function (response) {
                if (response.status === true) {
                    $('.discount_rate').text(response.discount_rate);
                    $('.discount-text').text(response.discount+"% discount on "+response.coupon_name);
                    $('.total').text(response.new_total);
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function (xhr) {
                toastr.error("Something went wrong. Please try again.");
            },
            complete: function () {
                $('#apply-coupon').text('apply').prop('disabled', false);
            }
        });
    });
</script>
@endsection
