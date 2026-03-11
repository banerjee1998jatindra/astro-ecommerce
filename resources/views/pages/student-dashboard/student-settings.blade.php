<?php
include 'header.php';
$studentActive = 'settings';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'student-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Settings</div>
                    <div class="subtitle">Update profile and learning preferences.</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Profile</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-primary btn-sm">Save</button>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input class="form-control" type="text" value="Student Name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input class="form-control" type="email" value="student@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input class="form-control" type="tel" value="+91 98765 43210">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Timezone</label>
                            <select class="form-select">
                                <option selected>Asia/Kolkata</option>
                                <option>UTC</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Learning Goal</label>
                            <input class="form-control" type="text" value="8 hours/week">
                        </div>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
