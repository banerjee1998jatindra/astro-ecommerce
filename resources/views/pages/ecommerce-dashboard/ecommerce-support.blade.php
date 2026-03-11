@extends('app')
@section('title','Support')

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
                    <div class="title">Support</div>
                    <div class="subtitle">Get help with orders, returns, and payments (static preview).</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Create Ticket</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-primary btn-sm">Submit</button>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Topic</label>
                            <select class="form-select">
                                <option selected>Order Tracking</option>
                                <option>Return / Refund</option>
                                <option>Payment Issue</option>
                                <option>Account</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Order (optional)</label>
                            <input class="form-control" type="text" value="#ORD-2481">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="4">Hi, I want an update on my shipment.</textarea>
                        </div>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>

                <div class="sidebar-card dashboard-card mt-4" data-aos="fade-up" data-aos-delay="130">
                    <div class="dashboard-section-head">
                        <h3>Recent Tickets</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Refresh</button>
                        </div>
                    </div>

                    <div class="dashboard-list">
                        <a class="dashboard-list-item" href="#">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-headset"></i></div>
                                <div>
                                    <div class="title">Ticket #TCK-301</div>
                                    <div class="sub">Awaiting reply • Order Tracking</div>
                                </div>
                            </div>
                            <div class="right">1d</div>
                        </a>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>

            </div>
        </div>
    </div>
</section>


@endsection

@section('script')
@endsection
