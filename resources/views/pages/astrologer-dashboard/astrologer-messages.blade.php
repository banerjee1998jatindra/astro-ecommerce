<?php
include 'header.php';
$dashboardActive = 'messages';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'astrologer-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Messages</div>
                    <div class="subtitle">Follow up quickly with clients.</div>
                </div>
                <div class="sidebar-card dashboard-section" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Recent Messages</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Open Inbox</button>
                        </div>
                    </div>

                    <div class="dashboard-message">
                        <div class="dashboard-message-left">
                            <span class="dashboard-pill"><i class="fas fa-user"></i></span>
                            <div>
                                <div class="fw-semibold">Priya Singh</div>
                                <div class="text-muted small">“Can we reschedule to 6 PM?”</div>
                            </div>
                        </div>
                        <div class="text-muted small">2h ago</div>
                    </div>

                    <div class="dashboard-message">
                        <div class="dashboard-message-left">
                            <span class="dashboard-pill"><i class="fas fa-user"></i></span>
                            <div>
                                <div class="fw-semibold">Rahul Sharma</div>
                                <div class="text-muted small">“Thank you for the guidance.”</div>
                            </div>
                        </div>
                        <div class="text-muted small">1d ago</div>
                    </div>

                    <div class="dashboard-message">
                        <div class="dashboard-message-left">
                            <span class="dashboard-pill"><i class="fas fa-user"></i></span>
                            <div>
                                <div class="fw-semibold">Meena Patel</div>
                                <div class="text-muted small">“Please share remedies for anxiety.”</div>
                            </div>
                        </div>
                        <div class="text-muted small">3d ago</div>
                    </div>

                    <div class="text-muted small mt-3">Static UI only (no chat backend in this repo yet).</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
