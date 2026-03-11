<?php
include 'header.php';
$dashboardActive = 'settings';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'astrologer-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Profile Settings</div>
                    <div class="subtitle">Update your public profile and consultation details.</div>
                </div>
                <div class="sidebar-card dashboard-section" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Update Profile</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-primary btn-sm">Save</button>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Display Name</label>
                            <input class="form-control" type="text" value="Astrologer Raju Maharaj">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Specialization</label>
                            <input class="form-control" type="text" value="Vedic Astrology">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Languages</label>
                            <input class="form-control" type="text" value="Hindi, English">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Consultation Fee (30 mins)</label>
                            <input class="form-control" type="text" value="₹999">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Bio</label>
                            <textarea class="form-control" rows="3">I help people find clarity in love, career, health, and finances through Vedic astrology.</textarea>
                        </div>
                    </div>

                    <div class="text-muted small mt-3">Static UI only (no save handler yet).</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
