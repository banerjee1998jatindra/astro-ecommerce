@extends('app')
@section('title','Orders')

@section('style')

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
                    <div class="title">Orders</div>
                    <div class="subtitle">Order history, invoices, and tracking.</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Order History</h3>
                        <div class="dashboard-section-actions d-none">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Filter</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle dashboard-table">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['data'] as $row)
                                <tr>
                                    <td class="fw-semibold">{{$row['order_number']}}</td>
                                    <td>{{ \Carbon\Carbon::parse($row['created_at'])->format('M d, Y') }}</td>
                                    <td>{{count($row['items'])}}</td>
                                    <td>₹{{$row['total_amount']}}</td>
                                    <td><span class="badge text-bg-info">{{$row['order_status']}}</span></td>
                                    <td class="text-end">
                                        <a class="btn btn-outline-secondary btn-sm" href="{{route('customer.orders.track',$row['order_number'])}}">Track</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection

@section('script')
@endsection
