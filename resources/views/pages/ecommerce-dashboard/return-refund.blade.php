@extends('app')
@section('title','Return / Refund Request')

@section('content')
<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-8 mx-auto">

                <div class="sidebar-card">

                    <h5 class="mb-4">{{ucfirst(request('type'))}} Request</h5>

                    {{-- ORDER INFO --}}
                    <div class="mb-3">
                        <strong>Order #{{ $order['order_number'] }}</strong><br>
                        <small class="text-muted">
                            @php
                            use Carbon\Carbon;
                            $deliveredHistory = collect($order['status_history'])->firstWhere('new_status', 'delivered');
                            $deliveredDate = $deliveredHistory? Carbon::parse($deliveredHistory['created_at']): null;
                            @endphp

                            @if($deliveredDate)
                            Delivered on {{ $deliveredDate->format('d M Y') }}
                            @endif
                        </small>
                    </div>

                    <form method="POST" action="{{ route('customer.order.return-refund.store', [$order['order_number'], request('type')]) }}" enctype="multipart/form-data">
                        @csrf

                        {{-- SELECT PRODUCTS --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Select Product(s)
                            </label>


                            @foreach($order['items'] as $item)
                            <div class="border rounded p-3 mb-2 d-flex align-items-center">


                                {{-- CHECKBOX --}}
                                <input type="checkbox"
                                    name="products[{{ $item['id'] }}][selected]"
                                    value="1"
                                    class="form-check-input me-3 product-check">


                                {{-- PRODUCT IMAGE --}}
                                <img src="{{ $item['product']['image_url'] ?? asset('assets/images/no-image.png') }}"
                                    width="60"
                                    class="rounded me-3">


                                {{-- PRODUCT INFO --}}
                                <div class="flex-grow-1">
                                    <div class="fw-semibold">
                                        {{ $item['product_name'] }}
                                    </div>
                                    <small class="text-muted">
                                        Price: ₹{{ number_format($item['price'], 2) }}
                                    </small>
                                </div>


                                {{-- QTY --}}
                                <div style="width:100px;">
                                    <label class="small text-muted">Qty</label>
                                    <select name="products[{{ $item['id'] }}][quantity]"
                                        class="form-select form-select-sm product-qty"
                                        disabled>
                                        @for($i = 1; $i <= $item['quantity']; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                    </select>
                                </div>


                            </div>
                            @endforeach
                        </div>

                        <input type="hidden" name="request_type" value="{{request('type')}}">

                        {{-- REASON --}}
                        <div class="mb-3">
                            <label class="form-label">Reason</label>
                            <select name="reason" class="form-select" required>
                                <option value="">Select reason</option>
                                <option>Damaged product</option>
                                <option>Wrong item received</option>
                                <option>Quality not as expected</option>
                                <option>Missing items</option>
                                <option>Other</option>
                            </select>
                        </div>

                        {{-- DESCRIPTION --}}
                        <div class="mb-3">
                            <label class="form-label">Description (optional)</label>
                            <textarea name="description"
                                rows="4"
                                class="form-control"
                                placeholder="Explain your issue briefly..."></textarea>
                        </div>

                        {{-- UPLOAD IMAGES --}}
                        <div class="mb-4">
                            <label class="form-label">
                                Upload Images <small class="text-muted">(Max 2MB each)</small>
                            </label>
                            <input type="file"
                                id="imageInput"
                                name="images[]"
                                class="form-control"
                                multiple
                                accept="image/*">
                        </div>
                        <div id="imagePreview"
                            class="d-flex flex-wrap gap-2 mt-3">
                        </div>

                        {{-- ACTION --}}
                        <div class="text-end">
                            <button class="btn btn-primary">
                                Submit Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@section('script')
<script>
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