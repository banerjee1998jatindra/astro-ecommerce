<?php
include 'header.php';
$studentActive = 'quizzes';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'student-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Quizzes</div>
                    <div class="subtitle">Attempt quizzes and review results (static preview).</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Available</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Rules</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle dashboard-table">
                            <thead>
                                <tr>
                                    <th>Quiz</th>
                                    <th>Course</th>
                                    <th>Questions</th>
                                    <th>Time</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">Lesson 12 Quiz</td>
                                    <td>Vedic Astrology Foundations</td>
                                    <td>15</td>
                                    <td>20 min</td>
                                    <td class="text-end"><a class="btn btn-primary btn-sm" href="#">Start</a></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Energy Zones Basics</td>
                                    <td>Professional Vastu Shastra</td>
                                    <td>10</td>
                                    <td>15 min</td>
                                    <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="#">Open</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>

                <div class="sidebar-card dashboard-card mt-4" data-aos="fade-up" data-aos-delay="130">
                    <div class="dashboard-section-head">
                        <h3>Results</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Export</button>
                        </div>
                    </div>

                    <div class="dashboard-list">
                        <a class="dashboard-list-item" href="#">
                            <div class="left">
                                <div class="avatar"><i class="fas fa-circle-check"></i></div>
                                <div>
                                    <div class="title">Numerology Basics Quiz</div>
                                    <div class="sub">Score: 90% • Completed 2 weeks ago</div>
                                </div>
                            </div>
                            <div class="right">Details</div>
                        </a>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
