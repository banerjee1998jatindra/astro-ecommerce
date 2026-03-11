@extends('app')
@section('title','Track Order')

<style>
    .order-timeline {
        list-style: none;
        padding-left: 0;
    }

    .order-timeline li {
        padding-left: 25px;
        margin-bottom: 18px;
        position: relative;
        color: #adb5bd;
        /* secondary by default */
    }

    .order-timeline li::before {
        content: '';
        position: absolute;
        left: 0;
        top: 6px;
        width: 12px;
        height: 12px;
        background: #adb5bd;
        /* secondary */
        border-radius: 50%;
    }

    /* COMPLETED → GREEN */
    .order-timeline li.completed {
        color: #198754;
    }

    .order-timeline li.completed::before {
        background: #198754;
    }

    /* ACTIVE → PRIMARY */
    .order-timeline li.active {
        color: #0d6efd;
        font-weight: 600;
    }

    .order-timeline li.active::before {
        background: #0d6efd;
    }

    /* REVIEW FORM RIGHT SIDE */
    .review-form-box {
        flex: 1;
        min-width: 300px;
        background: #fff;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 20px;
        display: none;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .review-form-box h3 {
        font-size: 18px;
        margin-bottom: 12px;
    }

    .review-form input,
    .review-form textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .review-form input:focus,
    .review-form textarea:focus {
        border-color: #f4b400;
        outline: none;
    }

    /* STAR RATING */
    .star-rating {
        font-size: 22px;
        color: #ccc;
        cursor: pointer;
        margin-bottom: 10px;
    }

    .star-rating span.active {
        color: #f4b400;
    }

    /* UPLOAD LABEL */
    .upload-label {
        font-size: 13px;
        color: #555;
        margin-bottom: 5px;
        display: block;
    }

    /* SUBMIT BUTTON */
    .submit-review-btn {
        width: 100%;
        background: #f4b400;
        border: none;
        padding: 12px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #000;
        cursor: pointer;
        transition: 0.3s;
    }

    .submit-review-btn:hover {
        background: #e0a800;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .review-form-box {
            margin-top: 20px;
        }
    }
</style>


@section('content')

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">

            {{-- SIDEBAR --}}
            <div class="col-lg-3">
                @include('pages.ecommerce-dashboard.ecommerce-dashboard-sidebar')
            </div>

            <div class="col-lg-9">

                {{-- HEADER --}}
                <div class="dashboard-pagehead mb-4">
                    <div class="title">Track Order</div>
                    <div class="subtitle">Order #{{ $order['order_number'] }}</div>
                </div>

                {{-- ORDER SUMMARY --}}
                <div class="sidebar-card mb-4">
                    <h5 class="mb-3">Order Summary</h5>

                    <div class="row">
                        <div class="col-md-4">
                            <strong>Status:</strong>
                            <span class="text-primary">
                                {{ ucfirst($order['order_status']) }}
                            </span>
                        </div>
                        <div class="col-md-4">
                            <strong>Payment:</strong>
                            {{ ucfirst($order['payment_status']) }}
                        </div>
                        <div class="col-md-4">
                            <strong>Total:</strong>
                            ₹{{ number_format($order['total_amount'], 2) }}
                        </div>
                    </div>
                </div>

                {{-- ORDER TIMELINE --}}
                <div class="sidebar-card mb-4">
                    <h5 class="mb-3">Order Progress</h5>

                    <ul class="order-timeline">

                        @php
                        $statusList = array_column($statuses, 'status');
                        $currentStatusIndex = array_search($order['order_status'], $statusList);

                        if ($currentStatusIndex === false) {
                        $currentStatusIndex = -1;
                        }
                        @endphp

                        @foreach($statuses as $index => $step)

                        @php
                        $history = collect($order['status_history'])
                        ->firstWhere('new_status', $step['status']);

                        $hasHistory = !is_null($history);
                        $isCompleted = $hasHistory && $index < $currentStatusIndex;
                            $isActive=$index===$currentStatusIndex;

                            if (in_array($order['order_status'], ['cancelled', 'refunded' ])
                            && $index> $currentStatusIndex) {
                            continue;
                            }
                            @endphp

                            <li class="
                        {{ $isCompleted ? 'completed' : '' }}
                        {{ $isActive ? 'active' : '' }}
                        {{$step['status'] == 'pending' ? 'completed' : ''}}
                    ">
                                <div>{{ ucfirst($step['status']) }}</div>

                                @if($history)
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($history['created_at'])->format('d M Y, h:i A') }}
                                </small>

                                @if($history['remark'])
                                <div class="small mt-1">{{ $history['remark'] }}</div>
                                @endif
                                @endif
                            </li>

                            @endforeach

                    </ul>
                </div>

                {{-- ORDER ITEMS --}}
                <div class="sidebar-card mb-4">
                    <h5 class="mb-3">Items</h5>

                    @foreach($order['items'] as $item)
                    <div class="d-flex align-items-center justify-content-between border-bottom py-3 flex-wrap">

                        {{-- LEFT: Product Info --}}
                        <div class="d-flex align-items-center flex-grow-1">
                            <img src="{{ $item['product']['image_url'] ?? asset('assets/images/no-image.png') }}"
                                width="60"
                                height="60"
                                class="me-3 rounded"
                                >

                            <div>
                                <div class="fw-semibold">
                                    {{ $item['product_name'] }}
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
                                </div>
                                <small class="text-muted">Qty: {{ $item['quantity'] }}</small>
                            </div>
                        </div>

                        {{-- RIGHT: Price + Action --}}
                        <div class="text-end ms-3">
                            ₹{{ number_format($item['price'], 2) }} * {{ $item['quantity'] }}
                            <div class="fw-semibold mb-1">
                                ₹{{ number_format($item['subtotal'], 2) }}
                            </div>

                            @if($order['order_status'] =='delivered' )
                            <button
                                class="btn btn-outline-warning btn-sm rate-btn"
                                onclick="openReviewForm({{ $item['product_id'] }}, {{ $order['id'] }})">
                                Rate Product
                            </button>
                            @endif
                        </div>

                    </div>
                    @endforeach
                    <!-- RIGHT SIDE REVIEW FORM -->
                    <div class="review-form-box" id="reviewFormBox">
                        <h3>Add a Review</h3>

                        <form class="review-form" id="review-submit" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="product_id" id="reviewProductId">
                            <input type="hidden" name="order_id" id="reviewOrderId">
                            <!-- Rating Stars -->
                            <div class="star-rating">
                                <span data-value="1">★</span>
                                <span data-value="2">★</span>
                                <span data-value="3">★</span>
                                <span data-value="4">★</span>
                                <span data-value="5">★</span>
                                <input type="hidden" name="rating" id="ratingValue">
                            </div>

                            <textarea name="review" placeholder="Write your review..." rows="4" required></textarea>

                            <!-- Image Upload -->
                            <label class="upload-label">Upload Product Image</label>
                            <div class="mb-4">
                                <label class="form-label">
                                    Upload Images <small class="text-muted">(Max 2MB each)</small>
                                </label>
                                <input type="file" id="imageInput" name="images[]" class="form-control" multiple accept="image/*">
                            </div>
                            <div id="imagePreview"
                                class="d-flex flex-wrap gap-2 mt-3">
                            </div>

                            <button type="submit" class="submit-review-btn">Submit Review</button>
                        </form>
                    </div>
                </div>
                <div class="sidebar-card mb-4">
                    <h5 class="mb-3">Price Details</h5>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($order['price_subtotal'], 2) }}</span>
                    </div>

                    @if(!empty($order['coupone_code']))
                    <div class="d-flex justify-content-between mb-2 text-success">
                        <span>
                            Discount Coupon ({{ $order['coupone_code'] }})
                        </span>
                        <span>- ₹{{ number_format($order['coupone_discount'], 2) }}</span>
                    </div>
                    @endif

                    <div class="d-flex justify-content-between mb-2">
                        <span>GST</span>
                        <span>₹{{ number_format($order['price_gst'], 2) }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping Charges</span>
                        <span>
                            {{ $order['price_shipping'] > 0 
                        ? '₹' . number_format($order['price_shipping'], 2) 
                        : 'Free' }}
                        </span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total Amount</span>
                        <span>₹{{ number_format($order['total_amount'], 2) }}</span>
                    </div>
                </div>


                {{-- CUSTOMER ACTIONS --}}
                <div class="sidebar-card">
                    <h5 class="mb-3">Actions</h5>

                    {{-- CANCEL ORDER --}}
                    @if(in_array($order['order_status'], ['pending','confirmed','processing']) && count($order['support_tickets']) == 0)
                    <a href="{{ route('customer.order.return-refund', [$order['order_number'], 'cancellation']) }}"
                        class="btn btn-danger btn-sm me-2">
                        Cancel Order
                    </a>
                    @endif

                    {{-- RETURN / REFUND --}}
                    @php
                    use Carbon\Carbon;
                    $deliveredHistory = collect($order['status_history'])->firstWhere('new_status', 'delivered');
                    $showReturnRefund = false;
                    if ($deliveredHistory) {
                    $deliveredDate = Carbon::parse($deliveredHistory['created_at']);
                    $daysPassed = $deliveredDate->diffInDays(Carbon::now());
                    $showReturnRefund = $daysPassed <= 7;
                        }
                        @endphp

                        @if($order['order_status']==='delivered' && $showReturnRefund && count($order['support_tickets'])==0)
                        <a href="{{ route('customer.order.return-refund', [$order['order_number'], 'return']) }}"
                        class="btn btn-warning btn-sm me-2">
                        Request Return
                        </a>

                        <a href="{{ route('customer.order.return-refund', [$order['order_number'], 'refund']) }}"
                            class="btn btn-outline-secondary btn-sm">
                            Request Refund
                        </a>
                        @endif

                        @php
                        $ticket = collect($order['support_tickets'])->first();
                        @endphp
                        @if( count($order['support_tickets']) > 0)
                        <div class="alert alert-info">
                            Your {{ ucfirst($ticket['category']) }} request is currently
                            <strong>{{ ucfirst($ticket['status']) }}</strong>.
                            Our team will contact you shortly.
                        </div>
                        @endif
                </div>
            </div>
        </div>
    </div>
</section>
@section('script')
<script>
    function openReviewForm(productId, orderId) {
        $('#reviewProductId').val(productId);
        $('#reviewOrderId').val(orderId);
        $('#reviewFormBox').show();
    }
    $(document).on('click', '.star-rating span', function() {
        let value = $(this).data('value');
        $('#ratingValue').val(value);


        $('.star-rating span').removeClass('active');
        $(this).prevAll().addBack().addClass('active');
    });

    $('#review-submit').on('submit', function(e) {
        e.preventDefault();
        let formData = new FormData(this);
        $.ajax({
            url: "{{route('submit.review')}}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('.submit-review-btn').prop('disabled', true).text('Submitting...');
            },
            success: function(response) {
                if (response.message == 'validation') {
                    $.each(response.errors, function (field, messages) {
                        messages.forEach(function (msg) {
                            toastr.error(msg);
                        });
                    });
                    return;
                }
                if(response.status == true){
                    toastr.success(response.message);
                    $('#review-submit')[0].reset();
                    $('#ratingValue').val('');
                    $('.star-rating span').removeClass('active');
                    $('#reviewFormBox').hide();
                }
                if(response.status == false){
                    toastr.error(response.message);
                    $('#review-submit')[0].reset();
                    $('#ratingValue').val('');
                    $('.star-rating span').removeClass('active');
                    $('#reviewFormBox').hide();
                }
                
            },
            error: function(xhr) {
                toastr.error('Something went wrong. Please try again.');
                console.error(xhr.responseText);
            },
            complete: function() {
                $('.submit-review-btn').prop('disabled', false).text('Submit Review');
            }
        });
    });

    $(document).ready(function() {

        let selectedFiles = new DataTransfer();

        $('#imageInput').on('change', function(e) {

            let files = e.target.files;

            for (let i = 0; i < files.length; i++) {

                let file = files[i];

                // Add file to global list
                selectedFiles.items.add(file);

                // Create preview
                let reader = new FileReader();

                reader.onload = function(e) {
                    $('#imagePreview').append(`
                    <div class="position-relative">
                        <img src="${e.target.result}"
                             class="rounded border"
                             width="90"
                             height="90"
                             style="object-fit:cover">
                    </div>
                `);
                };

                reader.readAsDataURL(file);
            }

            // Update input files
            this.files = selectedFiles.files;
        });

    });
</script>
@endsection

@endsection