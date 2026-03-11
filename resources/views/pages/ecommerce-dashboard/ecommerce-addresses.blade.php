@extends('app')
@section('title','Addess')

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
                    <div class="title">Addresses</div>
                    <div class="subtitle">Manage shipping addresses.</div>
                </div>

               

                @foreach($address as $row)
                

                <div class="col-md-12">
                        <div class="sidebar-card dashboard-card">
                            
                            <div class="dashboard-muted" style="margin-top: 0;">
                             <input type="radio" name="address_id" id="address_id" value="{{ $row['id'] }}" {{$row['is_default'] == 1 ? 'checked' : ''}}>   <strong>{{$row['shipping_first_name'].' '. $row['shipping_last_name']}}, {{$row['shipping_phone_number']}}</strong> 
                                {{$row['shipping_address']}}, {{$row['shipping_zip_code']}}, {{$row['shipping_country']['name']}}, {{$row['shipping_state']['name']}}, {{$row['shipping_city']['name']}} 
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="sidebar-card dashboard-card mt-4" data-aos="fade-up" data-aos-delay="130">
                    <div class="dashboard-section-head">
                        <h3>Add New Address</h3>
                    </div>

                    <form id="addressForm" action="{{route('address.save')}}" method="POST">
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
        </div>
    </div>
</section>


@endsection

@section('script')
@endsection
