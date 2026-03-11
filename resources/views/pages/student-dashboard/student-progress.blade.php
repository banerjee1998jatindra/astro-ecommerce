<?php
include 'header.php';
$studentActive = 'progress';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'student-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Progress</div>
                    <div class="subtitle">Track learning goals and completion status.</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Weekly Goals</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Edit goals</button>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="dashboard-metric2">
                                <div class="label">Study Time</div>
                                <div class="value">5 / 8 hrs</div>
                                <div class="bar"><span style="width: 62%"></span></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="dashboard-metric2">
                                <div class="label">Lessons Completed</div>
                                <div class="value">7 / 10</div>
                                <div class="bar"><span style="width: 70%"></span></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="dashboard-metric2">
                                <div class="label">Quizzes</div>
                                <div class="value">2 / 3</div>
                                <div class="bar"><span style="width: 66%"></span></div>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
