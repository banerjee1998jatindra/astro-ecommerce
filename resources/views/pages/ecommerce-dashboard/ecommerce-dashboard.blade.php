@extends('app')
@section('title','Dashboard')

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

                <div class="sidebar-card dashboard-card dashboard-header" data-aos="fade-up" data-aos-delay="80">
                    <div class="dashboard-header-left">
                        <div class="dashboard-title">My Account</div>
                        <div class="dashboard-subtitle">Orders, wishlist, addresses, and support.</div>
                    </div>
                    <div class="dashboard-header-right">
                        <a class="btn btn-primary btn-sm" href="{{route('ecommerce.orders')}}"><i class="fas fa-box me-1"></i> Orders</a>
                        <a class="btn btn-outline-secondary btn-sm" href="{{route('cart')}}"><i class="fas fa-shopping-bag me-1"></i> Cart</a>
                        <a class="btn btn-outline-secondary btn-sm" href="{{route('ecommerce.wishlist')}}"><i class="fas fa-lock me-1"></i> Wishlist</a>
                        <a class="btn btn-outline-secondary btn-sm" href="{{route('products')}}"><i class="fas fa-bag-shopping me-1"></i> Shop</a>
                    </div>
                </div>

                <div class="row g-4" data-aos="fade-up" data-aos-delay="110">
                    <div class="col-md-6 col-xl-3">
                        <div class="sidebar-card dashboard-card dashboard-kpi">
                            <div class="dashboard-kpi-top">
                                <div>
                                    <div class="dashboard-kpi-label">Total Orders</div>
                                    <div class="dashboard-kpi-value">{{count($data['data'])}}</div>
                                </div>
                                <div class="dashboard-kpi-icon"><i class="fas fa-box"></i></div>
                            </div>
                            <div class="dashboard-kpi-note">2 active shipments</div>
                            <div class="dashboard-kpi-bar"><span style="width: 70%"></span></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="sidebar-card dashboard-card dashboard-kpi">
                            <div class="dashboard-kpi-top">
                                <div>
                                    <div class="dashboard-kpi-label">Wishlist</div>
                                    <div class="dashboard-kpi-value">{{$wishlist_count}}</div>
                                </div>
                                <div class="dashboard-kpi-icon"><i class="fas fa-heart"></i></div>
                            </div>
                            <div class="dashboard-kpi-note">2 price drops</div>
                            <div class="dashboard-kpi-bar"><span style="width: 45%"></span></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="sidebar-card dashboard-card dashboard-kpi">
                            <div class="dashboard-kpi-top">
                                <div>
                                    <div class="dashboard-kpi-label">Wallet / Credits</div>
                                    <div class="dashboard-kpi-value">₹0.00</div>
                                </div>
                                <div class="dashboard-kpi-icon"><i class="fas fa-wallet"></i></div>
                            </div>
                            <div class="dashboard-kpi-note">Promo credits</div>
                            <div class="dashboard-kpi-bar"><span style="width: 0%"></span></div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div class="sidebar-card dashboard-card dashboard-kpi">
                            <div class="dashboard-kpi-top">
                                <div>
                                    <div class="dashboard-kpi-label">Support Tickets</div>
                                    <div class="dashboard-kpi-value">0</div>
                                </div>
                                <div class="dashboard-kpi-icon"><i class="fas fa-headset"></i></div>
                            </div>
                            <div class="dashboard-kpi-note">No Tickets reply</div>
                            <div class="dashboard-kpi-bar"><span style="width: 0%"></span></div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 dashboard-section" data-aos="fade-up" data-aos-delay="150">
                    <div class="col-lg-12">
                        <div class="sidebar-card dashboard-card">
                            <div class="dashboard-section-head">
                                <h3>Recent Orders</h3>
                                <div class="dashboard-section-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="{{route('ecommerce.orders')}}">View all</a>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table align-middle dashboard-table">
                                    <thead>
                                        <tr>
                                            <th>Order</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <!-- <th class="text-end">Action</th> -->
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($data['data'] as $row)
                                        <tr>
                                            <td class="fw-semibold">{{$row['order_number']}}</td>
                                            <td>{{ \Carbon\Carbon::parse($row['created_at'])->format('M d, Y') }}</td>
                                            <td>₹{{$row['total_amount']}}</td>
                                            <td><span class="badge text-bg-info">{{$row['order_status']}}</span></td>
                                            <!-- <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="#">Track</a></td> -->
                                        </tr>
                                        @endforeach
                                        
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 d-none">
                        <div class="sidebar-card dashboard-card">
                            <div class="dashboard-section-head">
                                <h3>Saved Address</h3>
                                <div class="dashboard-section-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="ecommerce-addresses.php">Manage</a>
                                </div>
                            </div>

                            <div class="dashboard-metric2" style="margin-top: 0;">
                                <div class="label">Home</div>
                                <div class="value">Bangalore</div>
                                <div class="text-muted small mt-2">#123, MG Road, Karnataka • 560001</div>
                            </div>
                        </div>

                        <div class="sidebar-card dashboard-card mt-4">
                            <div class="dashboard-section-head">
                                <h3>Quick Links</h3>
                                <div class="dashboard-section-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="ecommerce-support.php">Help</a>
                                </div>
                            </div>

                            <div class="dashboard-list">
                                <a class="dashboard-list-item" href="ecommerce-wishlist.php">
                                    <div class="left">
                                        <div class="avatar"><i class="fas fa-heart"></i></div>
                                        <div>
                                            <div class="title">Wishlist</div>
                                            <div class="sub">Saved products</div>
                                        </div>
                                    </div>
                                    <div class="right">Open</div>
                                </a>
                                <a class="dashboard-list-item" href="ecommerce-profile.php">
                                    <div class="left">
                                        <div class="avatar"><i class="fas fa-user-gear"></i></div>
                                        <div>
                                            <div class="title">Profile</div>
                                            <div class="sub">Personal info</div>
                                        </div>
                                    </div>
                                    <div class="right">Edit</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection

@section('script')
@endsection