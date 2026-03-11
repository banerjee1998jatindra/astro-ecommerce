<?php
/**
 * Shared sidebar for astrologer dashboard pages.
 * Usage:
 *   $dashboardActive = 'overview'|'appointments'|'availability'|'earnings'|'messages'|'settings';
 */
$dashboardActive = isset($dashboardActive) ? $dashboardActive : 'overview';
?>

<aside class="course-sidebar dashboard-sidebar">
    <div class="sidebar-sticky">
        <div class="sidebar-card">
            <div class="dashboard-profile">
                <div class="dashboard-avatar">
                    <img src="images/top 1 astrologer.png" alt="Astrologer profile" loading="lazy">
                </div>
                <div>
                    <h3 class="dashboard-name">Astrologer Raju Maharaj</h3>
                    <div class="dashboard-sub">Vedic Astrology • Hindi/English</div>
                </div>
            </div>
        </div>

        <div class="sidebar-card">
            <h3>Menu</h3>
            <nav class="dashboard-nav">
                <a class="<?php echo $dashboardActive === 'overview' ? 'active' : ''; ?>" href="astrologer-dashboard.php"><i class="fas fa-gauge"></i> Overview</a>
                <a class="<?php echo $dashboardActive === 'appointments' ? 'active' : ''; ?>" href="astrologer-appointments.php"><i class="fas fa-calendar-check"></i> Appointments</a>
                <a class="<?php echo $dashboardActive === 'availability' ? 'active' : ''; ?>" href="astrologer-availability.php"><i class="fas fa-clock"></i> Availability</a>
                <a class="<?php echo $dashboardActive === 'earnings' ? 'active' : ''; ?>" href="astrologer-earnings.php"><i class="fas fa-wallet"></i> Earnings</a>
                <a class="<?php echo $dashboardActive === 'messages' ? 'active' : ''; ?>" href="astrologer-messages.php"><i class="fas fa-comments"></i> Messages</a>
                <a class="<?php echo $dashboardActive === 'settings' ? 'active' : ''; ?>" href="astrologer-settings.php"><i class="fas fa-user-gear"></i> Profile Settings</a>
            </nav>
        </div>

        <div class="sidebar-card">
            <h3>Quick Actions</h3>
            <div class="d-grid gap-2">
                <a class="btn btn-primary" href="consultation_booking.php">Create Booking</a>
                <button type="button" class="btn btn-outline-secondary">Add Time Slot</button>
                <a class="btn btn-outline-secondary" href="index.php">Back to Website</a>
            </div>
        </div>
    </div>
</aside>
