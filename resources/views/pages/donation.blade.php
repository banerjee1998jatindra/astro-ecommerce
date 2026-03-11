@extends('app')
@section('title','donations')

@section('style')

@endsection

@section('content')
<section class="page-hero">
    <div class="container">
        <h1>Support Our Mission</h1>
        <p class="breadcrumb">Home / Donation</p>
    </div>
</section>

<section class="donation-section">
    <div class="container">
        <div class="section-header">
            <h2>Make a <span>Difference</span></h2>
            <p>Your contribution helps preserve ancient wisdom and support those in need</p>
        </div>

        <div class="donation-wrapper">

            <!-- Left Content -->
            <div class="donation-info">
                <h3>Why Donate?</h3>
                <p>Your generous support helps us to:</p>

                <ul class="donation-list">
                    <li><i class="fas fa-check-circle"></i> Provide free consultations for the needy</li>
                    <li><i class="fas fa-check-circle"></i> Preserve ancient astrological scriptures</li>
                    <li><i class="fas fa-check-circle"></i> Conduct free rural workshops</li>
                    <li><i class="fas fa-check-circle"></i> Support Vedic research initiatives</li>
                    <li><i class="fas fa-check-circle"></i> Offer astrology scholarships</li>
                    <li><i class="fas fa-check-circle"></i> Build temples & spiritual centers</li>
                </ul>

                <div class="impact-stats">
                    <div class="stat-box">
                        <h4>5000+</h4>
                        <p>Free Consultations</p>
                    </div>
                    <div class="stat-box">
                        <h4>200+</h4>
                        <p>Scholarships</p>
                    </div>
                    <div class="stat-box">
                        <h4>50+</h4>
                        <p>Rural Workshops</p>
                    </div>
                </div>

                <div class="pic">
                    <img src="images/donation.png" alt="About Us">
                </div>

            </div>

            <!-- Right Form -->
            <div class="donation-form-box">
                <h3>Make Your Donation</h3>

                <div class="donation-amounts">
                    <button type="button">₹500</button>
                    <button type="button">₹1,000</button>
                    <button type="button">₹2,500</button>
                    <button type="button">₹5,000</button>
                    <button type="button" class="active">Custom</button>
                </div>

                <form class="donation-form">
                    <input type="number" placeholder="Donation Amount (INR) *" required>
                    <input type="text" placeholder="Your Name *" required>
                    <input type="email" placeholder="Your Email *" required>
                    <input type="tel" placeholder="Phone Number *">

                    <select>
                        <option>General Fund</option>
                        <option>Education Scholarships</option>
                        <option>Temple Construction</option>
                        <option>Vedic Research</option>
                        <option>Rural Outreach</option>
                    </select>

                    <textarea rows="3" placeholder="Message (Optional)"></textarea>

                    <label class="checkbox">
                        <input type="checkbox"> Make this donation anonymous
                    </label>

                    <button class="donate-btn">
                        <i class="fas fa-heart"></i> Donate Now
                    </button>

                    <p class="donation-note">
                        All donations are eligible for tax exemption under Section 80G
                    </p>
                </form>
            </div>


        </div>
    </div>
</section>



<section class="sale-banner-wrapper">
    <div class="container">
        <div class="sale-banner-placeholder">
            <div class="banner-content">
                <h2>20% OFF <br> SUPER SALE</h2>
                <button>SHOP NOW</button>
            </div>
        </div>
    </div>
</section>



<section class="section-padding light-bg donors-section">
    <div class="container">

        <div class="section-header text-center">
            <h2>Recent <span class="highlight-text">Contributors</span></h2>
            <p class="sub-heading">We gratefully acknowledge the generosity of our donors</p>
        </div>

        <div class="donors-list">

            <div class="donor-row">
                <div class="donor-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="donor-details">
                    <h4>Rajesh Sharma</h4>
                    <p>Education Scholarships</p>
                </div>
                <div class="donor-amount">
                    ₹10,000
                </div>
                <div class="donor-date">
                    2 days ago
                </div>
            </div>

            <div class="donor-row">
                <div class="donor-avatar">
                    <i class="fas fa-user-secret"></i>
                </div>
                <div class="donor-details">
                    <h4>Anonymous</h4>
                    <p>Temple Construction</p>
                </div>
                <div class="donor-amount">
                    ₹25,000
                </div>
                <div class="donor-date">
                    5 days ago
                </div>
            </div>

            <div class="donor-row">
                <div class="donor-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="donor-details">
                    <h4>Priya Patel</h4>
                    <p>General Fund</p>
                </div>
                <div class="donor-amount">
                    ₹5,000
                </div>
                <div class="donor-date">
                    1 week ago
                </div>
            </div>

            <div class="donor-row">
                <div class="donor-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="donor-details">
                    <h4>Amit Kumar</h4>
                    <p>Vedic Research</p>
                </div>
                <div class="donor-amount">
                    ₹15,000
                </div>
                <div class="donor-date">
                    2 weeks ago
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')
@endsection