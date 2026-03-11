<?php
include 'header.php';
$dashboardActive = 'earnings';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'astrologer-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Earnings</div>
                    <div class="subtitle">Track performance and payouts.</div>
                </div>
                <div class="sidebar-card dashboard-section" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Earnings Summary</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Export</button>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="dashboard-metric">
                                <div class="dashboard-metric-label">This Week</div>
                                <div class="dashboard-metric-value">₹4,200</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="dashboard-metric">
                                <div class="dashboard-metric-label">This Month</div>
                                <div class="dashboard-metric-value">₹18,450</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="dashboard-metric">
                                <div class="dashboard-metric-label">Pending Payout</div>
                                <div class="dashboard-metric-value">₹1,200</div>
                            </div>
                        </div>
                    </div>

                    <div class="text-muted small mt-3">Static UI only (no payout integration in this repo yet).</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
