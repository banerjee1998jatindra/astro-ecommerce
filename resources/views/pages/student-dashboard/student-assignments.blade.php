<?php
include 'header.php';
$studentActive = 'assignments';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'student-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Assignments</div>
                    <div class="subtitle">Upcoming tasks and submissions (static preview).</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Due Soon</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Upload</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle dashboard-table">
                            <thead>
                                <tr>
                                    <th>Assignment</th>
                                    <th>Course</th>
                                    <th>Due</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">Chart Reading Practice #2</td>
                                    <td>Vedic Astrology Foundations</td>
                                    <td>In 2 days</td>
                                    <td><span class="badge text-bg-warning">Pending</span></td>
                                    <td class="text-end"><a class="btn btn-primary btn-sm" href="#">Submit</a></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Vastu Home Audit Checklist</td>
                                    <td>Professional Vastu Shastra</td>
                                    <td>In 5 days</td>
                                    <td><span class="badge text-bg-secondary">Not started</span></td>
                                    <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="#">View</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>

                <div class="sidebar-card dashboard-card mt-4" data-aos="fade-up" data-aos-delay="130">
                    <div class="dashboard-section-head">
                        <h3>Recent Submissions</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Download</button>
                        </div>
                    </div>

                    <div class="dashboard-list">
                        <a class="dashboard-list-item" href="#">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-file-arrow-up"></i></div>
                                <div>
                                    <div class="title">Numerology Worksheet</div>
                                    <div class="sub">Submitted 1 week ago • Score: 85%</div>
                                </div>
                            </div>
                            <div class="right">View</div>
                        </a>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
