<aside class="course-sidebar dashboard-sidebar">
    <div class="sidebar-sticky">
        <div class="sidebar-card">
            <div class="dashboard-profile">
                <div class="dashboard-avatar">
                    <img src="images/hs8.png" alt="Customer profile" loading="lazy">
                </div>
                <div>
                    <h3 class="dashboard-name">{{session('auth_user')['first_name']}} {{session('auth_user')['last_name']}}</h3>
                    <div class="dashboard-sub">Member • Since {{ \Carbon\Carbon::parse(session('auth_user')['created_at'])->format('Y') }} </div>
                </div>
            </div>
        </div>

        <div class="sidebar-card">
            <h3>Account</h3>
            <nav class="dashboard-nav">
                <a class="{{ request()->routeIs('ecommerce.dashboard') ? 'active' : '' }}" href="{{route('ecommerce.dashboard')}}"><i class="fas fa-gauge"></i> Overview</a>
                <a class="{{ request()->routeIs('ecommerce.orders') ? 'active' : '' }}" href="{{route('ecommerce.orders')}}"><i class="fas fa-box"></i> Orders</a>
                <a class="{{ request()->routeIs('ecommerce.wishlist') ? 'active' : '' }}" href="{{route('ecommerce.wishlist')}}"><i class="fas fa-heart"></i> Wishlist</a>
                <a class="{{ request()->routeIs('ecommerce.addresses') ? 'active' : '' }}" href="{{route('ecommerce.addresses')}}"><i class="fas fa-location-dot"></i> Addresses</a>
                <a class="{{ request()->routeIs('ecommerce.profile') ? 'active' : '' }} d-none" href="{{route('ecommerce.profile')}}"><i class="fas fa-user-gear"></i> Profile</a>
                <a class="{{ request()->routeIs('ecommerce.support') ? 'active' : '' }} d-none" href="{{route('ecommerce.support')}}"><i class="fas fa-headset"></i> Support</a>
            </nav>
        </div>

        <div class="sidebar-card d-none">
            <h3>Quick Actions</h3>
            <div class="d-grid gap-2">
                <a class="btn btn-primary" href="products.php">Shop Products</a>
                <a class="btn btn-outline-secondary" href="cart.php">View Cart</a>
                <a class="btn btn-outline-secondary" href="checkout.php">Checkout</a>
                <button type="button" class="btn btn-outline-secondary" onclick="toggleCart()">Quick Cart Popup</button>
                <a class="btn btn-outline-secondary" href="index.php">Back to Website</a>
            </div>
        </div>
    </div>
</aside>
