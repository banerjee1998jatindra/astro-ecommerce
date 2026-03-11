@extends('app')
@section('title','home')

@section('style')

@endsection

@section('content')

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">

            <div class="col-lg-3">
               @include('pages.student-dashboard.student-dashboard-sidebar')
            </div>

            <div class="col-lg-9">

                <div class="sidebar-card dashboard-card dashboard-header" data-aos="fade-up" data-aos-delay="80">
                    <div class="dashboard-header-left">
                        <div class="dashboard-title">Student Dashboard</div>
                        <div class="dashboard-subtitle">Continue learning and track your course progress.</div>
                    </div>
                    <div class="dashboard-header-right">
                        <a class="btn btn-primary btn-sm" href="student-courses.php"><i class="fas fa-book-open me-1"></i> My Courses</a>
                        <a class="btn btn-outline-secondary btn-sm" href="student-progress.php"><i class="fas fa-chart-line me-1"></i> Progress</a>
                    </div>
                </div>

                <div class="row g-4" data-aos="fade-up" data-aos-delay="110">
                    <div class="col-md-6 col-xl-3">
                        <div class="sidebar-card dashboard-card dashboard-kpi">
                            <div class="dashboard-kpi-top">
                                <div>
                                    <div class="dashboard-kpi-label">Enrolled Courses</div>
                                    <div class="dashboard-kpi-value">6</div>
                                </div>
                                <div class="dashboard-kpi-icon"><i class="fas fa-layer-group"></i></div>
                            </div>
                            <div class="dashboard-kpi-note">2 in progress</div>
                            <div class="dashboard-kpi-bar"><span style="width: 60%"></span></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="sidebar-card dashboard-card dashboard-kpi">
                            <div class="dashboard-kpi-top">
                                <div>
                                    <div class="dashboard-kpi-label">Hours Learned</div>
                                    <div class="dashboard-kpi-value">18.5</div>
                                </div>
                                <div class="dashboard-kpi-icon"><i class="fas fa-clock"></i></div>
                            </div>
                            <div class="dashboard-kpi-note">Last 30 days</div>
                            <div class="dashboard-kpi-bar"><span style="width: 48%"></span></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="sidebar-card dashboard-card dashboard-kpi">
                            <div class="dashboard-kpi-top">
                                <div>
                                    <div class="dashboard-kpi-label">Certificates</div>
                                    <div class="dashboard-kpi-value">2</div>
                                </div>
                                <div class="dashboard-kpi-icon"><i class="fas fa-award"></i></div>
                            </div>
                            <div class="dashboard-kpi-note">1 pending</div>
                            <div class="dashboard-kpi-bar"><span style="width: 35%"></span></div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="sidebar-card dashboard-card dashboard-kpi">
                            <div class="dashboard-kpi-top">
                                <div>
                                    <div class="dashboard-kpi-label">Assignments</div>
                                    <div class="dashboard-kpi-value">3</div>
                                </div>
                                <div class="dashboard-kpi-icon"><i class="fas fa-clipboard-check"></i></div>
                            </div>
                            <div class="dashboard-kpi-note">Due this week</div>
                            <div class="dashboard-kpi-bar"><span style="width: 50%"></span></div>
                        </div>
                    </div>
                </div>

                <div class="row g-4 dashboard-section" data-aos="fade-up" data-aos-delay="150">
                    <div class="col-lg-8">
                        <div class="sidebar-card dashboard-card">
                            <div class="dashboard-section-head">
                                <h3>Continue Learning</h3>
                                <div class="dashboard-section-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="student-courses.php">View all</a>
                                </div>
                            </div>

                            <div class="dashboard-list">
                                <a class="dashboard-list-item" href="course-details.php">
                                    <div class="left">
                                        <div class="avatar"><i class="fas fa-book"></i></div>
                                        <div>
                                            <div class="title">Vedic Astrology Foundations</div>
                                            <div class="sub">Lesson 12 • Houses & Aspects</div>
                                        </div>
                                    </div>
                                    <div class="right">62%</div>
                                </a>
                                <a class="dashboard-list-item" href="course-details.php">
                                    <div class="left">
                                        <div class="avatar"><i class="fas fa-book"></i></div>
                                        <div>
                                            <div class="title">Professional Vastu Shastra</div>
                                            <div class="sub">Lesson 5 • Home Energy Zones</div>
                                        </div>
                                    </div>
                                    <div class="right">28%</div>
                                </a>
                            </div>

                            <div class="dashboard-muted">Static preview only (wire dynamic LMS data later).</div>
                        </div>

                        <div class="sidebar-card dashboard-card mt-4">
                            <div class="dashboard-section-head">
                                <h3>This Week</h3>
                                <div class="dashboard-section-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="student-progress.php">Goals</a>
                                </div>
                            </div>

                            <div class="dashboard-list">
                                <a class="dashboard-list-item" href="student-assignments.php">
                                    <div class="left">
                                        <div class="avatar"><i class="fas fa-clipboard-check"></i></div>
                                        <div>
                                            <div class="title">2 Assignments Due</div>
                                            <div class="sub">Next due in 2 days</div>
                                        </div>
                                    </div>
                                    <div class="right">Open</div>
                                </a>
                                <a class="dashboard-list-item" href="student-quizzes.php">
                                    <div class="left">
                                        <div class="avatar"><i class="fas fa-circle-question"></i></div>
                                        <div>
                                            <div class="title">1 Quiz Available</div>
                                            <div class="sub">Lesson 12 • 20 min</div>
                                        </div>
                                    </div>
                                    <div class="right">Start</div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="sidebar-card dashboard-card">
                            <div class="dashboard-section-head">
                                <h3>Announcements</h3>
                                <div class="dashboard-section-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="blog.php">News</a>
                                </div>
                            </div>

                            <div class="dashboard-metric2">
                                <div class="label">Live Session</div>
                                <div class="value">Sat • 6:00 PM</div>
                                <div class="bar"><span style="width: 80%"></span></div>
                            </div>
                            <div class="dashboard-metric2">
                                <div class="label">New Module</div>
                                <div class="value">Palmistry Basics</div>
                                <div class="bar"><span style="width: 45%"></span></div>
                            </div>
                        </div>

                        <div class="sidebar-card dashboard-card mt-4">
                            <div class="dashboard-section-head">
                                <h3>Shortcuts</h3>
                                <div class="dashboard-section-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="courses.php">Explore</a>
                                </div>
                            </div>

                            <div class="dashboard-list">
                                <a class="dashboard-list-item" href="student-wishlist.php">
                                    <div class="left">
                                        <div class="avatar"><i class="fas fa-heart"></i></div>
                                        <div>
                                            <div class="title">Wishlist</div>
                                            <div class="sub">Saved courses</div>
                                        </div>
                                    </div>
                                    <div class="right">View</div>
                                </a>
                                <a class="dashboard-list-item" href="student-orders.php">
                                    <div class="left">
                                        <div class="avatar"><i class="fas fa-receipt"></i></div>
                                        <div>
                                            <div class="title">Orders & Payments</div>
                                            <div class="sub">Invoices and history</div>
                                        </div>
                                    </div>
                                    <div class="right">Open</div>
                                </a>
                            </div>
                        </div>

                        <div class="sidebar-card dashboard-card mt-4">
                            <div class="dashboard-section-head">
                                <h3>Support</h3>
                                <div class="dashboard-section-actions">
                                    <a class="btn btn-outline-secondary btn-sm" href="contact.php">Contact</a>
                                </div>
                            </div>
                            <div class="dashboard-muted">Need help? Message support or check course FAQs.</div>
                            <div style="margin-top: 12px;">
                                <a class="btn btn-primary btn-sm" href="student-messages.php"><i class="fas fa-comments me-1"></i> Messages</a>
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