<?php
include 'header.php';
$studentActive = 'messages';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'student-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Messages</div>
                    <div class="subtitle">Chat with instructors or support.</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Inbox</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">New message</button>
                        </div>
                    </div>

                    <div class="dashboard-list">
                        <a class="dashboard-list-item" href="#">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-user"></i></div>
                                <div>
                                    <div class="title">Course Support</div>
                                    <div class="sub">Your access has been updated.</div>
                                </div>
                            </div>
                            <div class="right">1d</div>
                        </a>
                        <a class="dashboard-list-item" href="#">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-user"></i></div>
                                <div>
                                    <div class="title">Astro Tungeesh</div>
                                    <div class="sub">Please complete Lesson 12 quiz.</div>
                                </div>
                            </div>
                            <div class="right">3d</div>
                        </a>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
