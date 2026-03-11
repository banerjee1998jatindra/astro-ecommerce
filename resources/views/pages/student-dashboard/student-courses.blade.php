<?php
include 'header.php';
$studentActive = 'courses';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'student-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">My Courses</div>
                    <div class="subtitle">Your enrolled courses and learning status.</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>In Progress</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Filter</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle dashboard-table">
                            <thead>
                                <tr>
                                    <th>Course</th>
                                    <th>Instructor</th>
                                    <th>Progress</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="dashboard-pill"><i class="fas fa-book"></i></span>
                                            <div>
                                                <div class="fw-semibold">Vedic Astrology Foundations</div>
                                                <div class="text-muted small">Lesson 12 • Houses & Aspects</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Astro Tungeesh</td>
                                    <td>
                                        <div class="dashboard-kpi-bar" style="max-width: 220px;"><span style="width: 62%"></span></div>
                                        <div class="text-muted small mt-1">62%</div>
                                    </td>
                                    <td class="text-end"><a class="btn btn-primary btn-sm" href="course-details.php">Continue</a></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="dashboard-pill"><i class="fas fa-book"></i></span>
                                            <div>
                                                <div class="fw-semibold">Professional Vastu Shastra</div>
                                                <div class="text-muted small">Lesson 5 • Home Energy Zones</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Pt. Rajesh Kumar</td>
                                    <td>
                                        <div class="dashboard-kpi-bar" style="max-width: 220px;"><span style="width: 28%"></span></div>
                                        <div class="text-muted small mt-1">28%</div>
                                    </td>
                                    <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="course-details.php">Open</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
