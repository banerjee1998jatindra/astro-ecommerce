<?php
include 'header.php';
$studentActive = 'orders';
?>

<section class="section-padding dashboard-layout">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3">
                <?php include 'student-dashboard-sidebar.php'; ?>
            </div>

            <div class="col-lg-9">
                <div class="dashboard-pagehead" data-aos="fade-up" data-aos-delay="70">
                    <div class="title">Orders & Payments</div>
                    <div class="subtitle">Course purchases, invoices, and payment history (static preview).</div>
                </div>

                <div class="sidebar-card dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-section-head">
                        <h3>Recent Orders</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-outline-secondary btn-sm">Download Invoice</button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle dashboard-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Item</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">#INV-1023</td>
                                    <td>Vedic Astrology Foundations</td>
                                    <td>Jan 10, 2026</td>
                                    <td>₹1,999</td>
                                    <td><span class="badge text-bg-success">Paid</span></td>
                                    <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="#">Invoice</a></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">#INV-0998</td>
                                    <td>Palmistry Basics</td>
                                    <td>Dec 21, 2025</td>
                                    <td>₹999</td>
                                    <td><span class="badge text-bg-success">Paid</span></td>
                                    <td class="text-end"><a class="btn btn-outline-secondary btn-sm" href="#">Invoice</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="dashboard-muted">Static UI only.</div>
                </div>

                <div class="sidebar-card dashboard-card mt-4" data-aos="fade-up" data-aos-delay="130">
                    <div class="dashboard-section-head">
                        <h3>Saved Payment Method</h3>
                        <div class="dashboard-section-actions">
                            <button type="button" class="btn btn-primary btn-sm">Add</button>
                        </div>
                    </div>

                    <div class="dashboard-muted">Visa •••• 4242 (demo)</div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
