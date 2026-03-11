<style>
    .cart-link {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
        color: #f1f1f1ff;
        font-weight: 500;
    }

    .cart-count {
        position: absolute;
        top: -8px;
        right: -10px;
        background: #e53935;
        color: #fff;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 6px;
        border-radius: 50%;
        min-width: 18px;
        text-align: center;
        line-height: 1;
    }
    .navbar-brand img {
        height: 90px !important;
    }

    /* ================= GLOBAL MOBILE FIX ================= */
@media (max-width: 576px) {
    body {
        overflow-x: hidden;
    }
}

/* ================= HEADER STACKING FIX ================= */
.main-header {
    position: relative;
    z-index: 1000;
}

/* ================= CART ICON FIX ================= */
.cart-wrapper {
    position: relative;
}

/* ================= MINI CART DEFAULT ================= */
.mini-cart {
    position: absolute;
    top: 100%;
    right: 0;
    width: 320px;
    max-width: 90vw;
    background: #fff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    border-radius: 8px;
    z-index: 9999;
    overflow-y: auto;
    max-height: 70vh;
}

/* ================= MOBILE MINI CART FIX ================= */
@media (max-width: 576px) {
    .mini-cart {
        position: fixed;
        top: 390px; /* below header */
        left: 0;
        right: 0;
        width: 60%;
        max-width: 100%;
        border-radius: 0;
        max-height: calc(100vh - 60px);
        z-index: 99999;
    }

    .mini-cart-header {
        text-align: center;
        font-size: 16px;
        padding: 12px;
        border-bottom: 1px solid #eee;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        gap: 6px;
        font-size: 14px;
    }

    .cart-footer a {
        display: block;
        width: 100%;
        text-align: center;
        padding: 12px;
    }
}

/* ================= ICON BADGE FIX ================= */
.cart-count {
    top: -6px;
    right: -6px;
}

/* ================= NAV ICON SPACING FIX ================= */
.nav-icons {
    display: flex;
    align-items: center;
    gap: 14px;
}

@media (max-width: 768px) and (min-width: 576px) {
    .mini-cart {
        position: fixed;
        top: 380px; /* below header */
        left: 0;
        right: 0;
        width: 60%;
        max-width: 100%;
        border-radius: 0;
        max-height: calc(100vh - 60px);
        z-index: 99999;
    }

    .mini-cart-header {
        text-align: center;
        font-size: 16px;
        padding: 12px;
        border-bottom: 1px solid #eee;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        gap: 6px;
        font-size: 14px;
    }

    .cart-footer a {
        display: block;
        width: 100%;
        text-align: center;
        padding: 12px;
    }
}

</style>
 <div class="top-bar">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="top-left">
            <i class="fas fa-phone-alt text-white"></i>
            <span><a href="tel:+919091840899">+91 9091840899</a></span>
            <span class="separator">•</span>
            <span class="currency">
                <a href="mailto:contact@astrorajumaharaj.com">
                    <i class="fa fa-envelope text-white"></i>
                    contact@astrorajumaharaj.com
                </a>
            </span>
        </div>
        <div class="top-right">
            @if(session('api_token'))
                <a href="#">{{session('auth_user')['first_name']}} {{session('auth_user')['last_name']}}</a>
                <span class="separator">|</span>
                <a href="{{route('ecommerce.dashboard')}}">Dashboard</a>
                <span class="separator">|</span>
                 <a href="{{route('logout')}}">Logout</a>
            @else
                <a href="{{route('login')}}">Login</a>
                <span class="separator">|</span>
                <a href="{{route('register')}}">Register</a>
            @endif
        </div>
    </div>
</div>

<!-- Main Header -->
<header class="main-header">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand" href="{{route('home')}}">
                <img src="{{asset('assets/images/Logo.png')}}" alt="Brand Logo">
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Navigation -->
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link {{ isActiveRoute('home') }}" href="{{route('home')}}">Home</a></li>
                    <li class="nav-item"><a class="nav-link {{ isActiveRoute('about') }}" href="{{route('about')}}">About</a></li>
                    <li class="nav-item"><a class="nav-link {{ isActiveRoute('products') }}" href="{{route('products')}}">Products</a></li>
                    <li class="nav-item"><a class="nav-link {{ isActiveRoute('contact') }}" href="{{route('contact')}}">Contact</a></li>

                    <!-- Action Icons -->
                    <li class="nav-item nav-icons">

                        <!-- Search Icon -->
                        <a href="javascript:void(0);" onclick="toggleSearch()">
                            <i class="fas fa-search search-icon"></i>
                        </a>

                        <!-- Search Input -->
                        <input type="text" class="search-box" id="searchBox" placeholder="Search here...">

                        <a href="{{route('wishlist')}}"><i class="far fa-heart"></i><span class="cart-count wishlis-count">{{ wishlist_items_count() }}</span></a>
                        <div class="cart-wrapper">
                            <!-- Your Icon -->
                            <div class="cart-icon"><span class="cart-count cart-count-cart">{{ cart_items_count() }}</span>
                                <a href="javascript:void(0)" onclick="toggleCart()">
                                    <i class="fas fa-shopping-bag"></i>
                                </a>
                            </div>

                            <!-- Mini Cart -->
                            <div class="mini-cart" id="miniCart">
                                <div class="mini-cart-header">My Cart</div>
                                <div id="miniCartItems">
                                    @php $cartItems = cart_items(); @endphp
                                    @foreach($cartItems as $row)
                                        <div class="cart-item">
                                            <span>{{$row['product']['name']}}</span>
                                            <span>(Qty:{{$row['quantity']}})</span>
                                            <span>₹ {{ $row['amount']  }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="cart-footer">
                                    <a href="{{route('cart')}}">View Cart</a>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>