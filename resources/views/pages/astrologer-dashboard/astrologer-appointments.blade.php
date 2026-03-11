<?php
include 'header.php';
$dashboardActive = 'appointments';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'astrologer-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Appointments</div>
                    <div class="subtitle">Review and manage upcoming sessions.</div>
                </div>
                <div class="sidebar-card dashboard-section" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Upcoming Appointments</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Filter</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle dashboard-table">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="dashboard-pill"><i class="fas fa-user"></i></span>
                                            <div>
                                                <div class="fw-semibold">Priya Singh</div>
                                                <div class="text-muted small">Love & Relationship</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Video Call</td>
                                    <td>Jan 12, 2026</td>
                                    <td>4:00 PM</td>
                                    <td><span class="badge text-bg-warning">Pending</span></td>
                                    <td class="text-end"><button type="button" class="btn btn-primary btn-sm">Confirm</button></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="dashboard-pill"><i class="fas fa-user"></i></span>
                                            <div>
                                                <div class="fw-semibold">Rahul Sharma</div>
                                                <div class="text-muted small">Career Guidance</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Phone Call</td>
                                    <td>Jan 13, 2026</td>
                                    <td>11:00 AM</td>
                                    <td><span class="badge text-bg-success">Confirmed</span></td>
                                    <td class="text-end"><button type="button" class="btn btn-outline-secondary btn-sm">Details</button></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="dashboard-pill"><i class="fas fa-user"></i></span>
                                            <div>
                                                <div class="fw-semibold">Meena Patel</div>
                                                <div class="text-muted small">Health</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>Video Call</td>
                                    <td>Jan 14, 2026</td>
                                    <td>1:00 PM</td>
                                    <td><span class="badge text-bg-secondary">Completed</span></td>
                                    <td class="text-end"><button type="button" class="btn btn-outline-secondary btn-sm">Notes</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-muted small mt-2">Static UI only (no database layer in this repo yet).</div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
