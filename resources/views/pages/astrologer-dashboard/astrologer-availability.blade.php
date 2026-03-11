<?php
include 'header.php';
$dashboardActive = 'availability';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'astrologer-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Availability</div>
                    <div class="subtitle">Set your consultation slots and preferences.</div>
                </div>
                <div class="sidebar-card dashboard-section" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Set Your Availability</h3>
                        <div class="dashboard-section-actions">
                            <span class="badge text-bg-success">Online</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Default Consultation Type</label>
                            <select class="form-select">
                                <option selected>Video Call</option>
                                <option>Phone Call</option>
                                <option>In-person</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Session Duration</label>
                            <select class="form-select">
                                <option>15 minutes</option>
                                <option selected>30 minutes</option>
                                <option>60 minutes</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Available Slots (example)</label>
                            <div class="dashboard-slots">
                                <button type="button" class="dashboard-slot active">10:00 AM</button>
                                <button type="button" class="dashboard-slot">11:00 AM</button>
                                <button type="button" class="dashboard-slot">1:00 PM</button>
                                <button type="button" class="dashboard-slot">4:00 PM</button>
                                <button type="button" class="dashboard-slot">6:00 PM</button>
                            </div>
                            <div class="text-muted small mt-2">Static UI only (no save action wired yet).</div>
                        </div>

                        <div class="col-12">
                            <button type="button" class="btn btn-primary">Save Availability</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
