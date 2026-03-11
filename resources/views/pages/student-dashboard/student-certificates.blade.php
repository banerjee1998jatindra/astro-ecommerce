<?php
include 'header.php';
$studentActive = 'certificates';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'student-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Certificates</div>
                    <div class="subtitle">Download or view earned certificates.</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Earned</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Download all</button>
                        </div>
                    </div>

                    <div class="dashboard-list">
                        <a class="dashboard-list-item" href="#">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-award"></i></div>
                                <div>
                                    <div class="title">Numerology Mastery</div>
                                    <div class="sub">Issued: Jan 2026</div>
                                </div>
                            </div>
                            <div class="right">PDF</div>
                        </a>
                        <a class="dashboard-list-item" href="#">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-award"></i></div>
                                <div>
                                    <div class="title">Palmistry Basics</div>
                                    <div class="sub">Issued: Dec 2025</div>
                                </div>
                            </div>
                            <div class="right">PDF</div>
                        </a>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
