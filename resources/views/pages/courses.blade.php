@extends('app')
@section('title','home')

@section('style')

@endsection

@section('content')

<section class="page-hero">
    <div class="container">
        <h1>Online Astrology Classes</h1>
        <p class="breadcrumb">Home / Online Classes</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="text-center">
            <h2>Learn <span class="highlight-text">Astrology</span> from Experts</h2>
            <p class="sub-heading">Master the ancient science with comprehensive courses</p>
        </div>

        <div class="courses-grid">
            <div class="course-card">
                <div class="course-thumb">
                    <a href="course-details.php"><img src="images/courses post.png" alt="Vedic Astrology Course"></a>
                    <div class="course-badge">Beginner</div>
                </div>
                <div class="course-body">
                    <div class="stars text-yellow">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3>Complete Vedic Astrology Course</h3>
                    <p>Learn the fundamentals of Vedic astrology from scratch. Understand planets, houses, signs, and chart reading.</p>
                    <div class="course-info">
                        <span><i class="fas fa-book"></i> 50 Lessons</span>
                        <span><i class="fas fa-clock"></i> 40 Hours</span>
                        <span><i class="fas fa-users"></i> 2500+ Students</span>
                    </div>
                    <div class="instructor">
                        <div class="inst-icon"><i class="fas fa-user-circle"></i></div>
                        <span>Astro Tungeesh</span>
                    </div>
                    <div class="course-footer">
                        <div class="price">Rs. 15,999/-</div>
                        <button class="enroll-btn">Enroll Course</button>
                    </div>
                </div>
            </div>

            <div class="course-card">
                <div class="course-thumb">
                    <a href="course-details.php"><img src="images/courses post.png" alt="Numerology Course"></a>
                    <div class="course-badge">Intermediate</div>
                </div>
                <div class="course-body">
                    <div class="stars text-yellow">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3>Advanced Numerology Mastery</h3>
                    <p>Dive deep into the mystical world of numbers and their influence on life events and personality.</p>
                    <div class="course-info">
                        <span><i class="fas fa-book"></i> 30 Lessons</span>
                        <span><i class="fas fa-clock"></i> 25 Hours</span>
                        <span><i class="fas fa-users"></i> 1800+ Students</span>
                    </div>
                    <div class="instructor">
                        <div class="inst-icon"><i class="fas fa-user-circle"></i></div>
                        <span>Dr. Meera Sharma</span>
                    </div>
                    <div class="course-footer">
                        <div class="price">Rs. 12,999/-</div>
                        <button class="enroll-btn">Enroll Course</button>
                    </div>
                </div>
            </div>

            <div class="course-card">
                <div class="course-thumb">
                    <a href="course-details.php"><img src="images/courses post.png" alt="Vastu Course"></a>
                    <div class="course-badge">Advanced</div>
                </div>
                <div class="course-body">
                    <div class="stars text-yellow">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3>Professional Vastu Shastra</h3>
                    <p>Master Vastu principles for residential and commercial spaces. Create harmonious environments.</p>
                    <div class="course-info">
                        <span><i class="fas fa-book"></i> 40 Lessons</span>
                        <span><i class="fas fa-clock"></i> 35 Hours</span>
                        <span><i class="fas fa-users"></i> 1200+ Students</span>
                    </div>
                    <div class="instructor">
                        <div class="inst-icon"><i class="fas fa-user-circle"></i></div>
                        <span>Pt. Rajesh Kumar</span>
                    </div>
                    <div class="course-footer">
                        <div class="course-price">
                            <span>Rs. 1000/-</span>
                            <small>Inclusive of 18% GST</small>
                        </div>
                        <button class="icon-btn-outline"><i class="fas fa-shopping-bag"></i></button>
                    </div>
                </div>
            </div>

            <div class="course-card">
                <div class="course-thumb">
                    <a href="course-details.php"><img src="images/courses post.png" alt="Palmistry Course"></a>
                    <div class="course-badge">Beginner</div>
                </div>
                <div class="course-body">
                    <div class="stars text-yellow">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3>Practical Palmistry & Hand Reading</h3>
                    <p>Learn to read palms and understand the secrets hidden in the lines and mounts.</p>
                    <div class="course-info">
                        <span><i class="fas fa-book"></i> 25 Lessons</span>
                        <span><i class="fas fa-clock"></i> 20 Hours</span>
                        <span><i class="fas fa-users"></i> 1500+ Students</span>
                    </div>
                    <div class="instructor">
                        <div class="inst-icon"><i class="fas fa-user-circle"></i></div>
                        <span>Acharya Vikram</span>
                    </div>
                    <div class="course-footer">
                        <div class="price">Rs. 9,999/-</div>
                        <button class="enroll-btn">Enroll Course</button>
                    </div>
                </div>
            </div>

            <div class="course-card">
                <div class="course-thumb">
                    <a href="course-details.php"><img src="images/courses post.png" alt="Tarot Course"></a>
                    <div class="course-badge">Intermediate</div>
                </div>
                <div class="course-body">
                    <div class="stars text-yellow">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <h3>Tarot Card Reading Mastery</h3>
                    <p>Unlock the wisdom of tarot cards and develop your intuitive reading skills.</p>
                    <div class="course-info">
                        <span><i class="fas fa-book"></i> 35 Lessons</span>
                        <span><i class="fas fa-clock"></i> 30 Hours</span>
                        <span><i class="fas fa-users"></i> 2000+ Students</span>
                    </div>
                    <div class="instructor">
                        <div class="inst-icon"><i class="fas fa-user-circle"></i></div>
                        <span>Dr. Meera Sharma</span>
                    </div>
                    <div class="course-footer">
                        <div class="course-price">
                            <span>Rs. 1000/-</span>
                            <small>Inclusive of 18% GST</small>
                        </div>
                        <button class="icon-btn-outline"><i class="fas fa-shopping-bag"></i></button>
                    </div>
                </div>
            </div>

            <div class="course-card">
                <div class="course-thumb">
                    <a href="course-details.php"><img src="images/courses post.png" alt="Gemology Course"></a>
                    <div class="course-badge">Advanced</div>
                </div>
                <div class="course-body">
                    <div class="stars text-yellow">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <h3>Gemology & Crystal Healing</h3>
                    <p>Understand gemstone properties, remedies, and their astrological significance.</p>
                    <div class="course-info">
                        <span><i class="fas fa-book"></i> 45 Lessons</span>
                        <span><i class="fas fa-clock"></i> 38 Hours</span>
                        <span><i class="fas fa-users"></i> 900+ Students</span>
                    </div>
                    <div class="instructor">
                        <div class="inst-icon"><i class="fas fa-user-circle"></i></div>
                        <span>Pt. Rajesh Kumar</span>
                    </div>
                    <div class="course-footer">
                        <div class="price">Rs. 16,999/-</div>
                        <button class="enroll-btn">Enroll Course</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="pagination-wrapper">
            <ul class="pagination">
                <li class="page-item disabled">
                    <a href="#" class="page-link"><i class="fas fa-angle-left"></i></a>
                </li>

                <li class="page-item active">
                    <a href="#" class="page-link">1</a>
                </li>
                <li class="page-item">
                    <a href="#" class="page-link">2</a>
                </li>
                <li class="page-item">
                    <a href="#" class="page-link">3</a>
                </li>

                <li class="page-item dots">
                    <span>…</span>
                </li>

                <li class="page-item">
                    <a href="#" class="page-link">10</a>
                </li>

                <li class="page-item">
                    <a href="#" class="page-link"><i class="fas fa-angle-right"></i></a>
                </li>
            </ul>
        </div>




    </div>
</section>


<section class="donation-section">
    <div class="container">
        <div class="donation-banner" style="background-image: url('images/donate-now-banner.png');">
            <div class="donation-overlay"></div>

            <div class="donation-content">
                <h2>Small Acts. Big Change.</h2>
                <p>Join hands with us to support meaningful causes and create a brighter future.</p>
                <a href="#" class="donate-btn">Make a Donation</a>
            </div>
        </div>

    </div>


</section>



<section class="section-padding light-bg">
    <div class="container">
        <div class="text-center">
            <h2>Why Choose Our <span class="highlight-text">Courses</span></h2>
        </div>

        <div class="benefits-grid">

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-certificate"></i>
                </div>
                <h3>Certified Learning Programs</h3>
                <p>
                    Earn industry-recognized certification that adds value
                    and credibility to your professional journey.
                </p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h3>Learn from Expert Mentors</h3>
                <p>
                    Get trained by seasoned practitioners with over
                    15+ years of real-world experience.
                </p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-laptop"></i>
                </div>
                <h3>Lifetime Course Access</h3>
                <p>
                    Revisit lessons anytime with unlimited access
                    across all your devices.
                </p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Strong Community Support</h3>
                <p>
                    Be part of an active learning community
                    with expert guidance and peer interaction.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
@endsection