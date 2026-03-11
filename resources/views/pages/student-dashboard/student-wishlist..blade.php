<?php
include 'header.php';
$studentActive = 'wishlist';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'student-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Wishlist</div>
                    <div class="subtitle">Saved courses you may enroll later (static preview).</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Saved Items</h3>
                        <div class="dashboard-section-actions">
                            <a class="btn btn-primary btn-sm" href="courses.php">Browse Courses</a>
                        </div>
                    </div>

                    <div class="dashboard-list">
                        <a class="dashboard-list-item" href="course-details.php">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-heart"></i></div>
                                <div>
                                    <div class="title">Advanced Kundali Matching</div>
                                    <div class="sub">Intermediate • 12 modules</div>
                                </div>
                            </div>
                            <div class="right">₹2,499</div>
                        </a>
                        <a class="dashboard-list-item" href="course-details.php">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-heart"></i></div>
                                <div>
                                    <div class="title">Business Astrology</div>
                                    <div class="sub">Advanced • 9 modules</div>
                                </div>
                            </div>
                            <div class="right">₹3,999</div>
                        </a>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
