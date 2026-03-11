<?php
/**
 * Shared sidebar for LMS student dashboard pages.
 * Usage:
 *   $studentActive = 'overview'|'courses'|'progress'|'certificates'|'messages'|'settings';
 */
$studentActive = isset($studentActive) ? $studentActive : 'overview';
?>

<aside class="course-sidebar dashboard-sidebar">
    <div class="sidebar-sticky">
        <div class="sidebar-card">
            <div class="dashboard-profile">
                <div class="dashboard-avatar">
                    <img src="images/hs7.png" alt="Student profile" loading="lazy">
                </div>
                <div>
                    <h3 class="dashboard-name">Student Name</h3>
                    <div class="dashboard-sub">Learner • Joined Jan 2026</div>
                </div>
            </div>
        </div>

        <div class="sidebar-card">
            <h3>Student Menu</h3>
            <nav class="dashboard-nav">
                <a class="<?php echo $studentActive === 'overview' ? 'active' : ''; ?>" href="student-dashboard.php"><i class="fas fa-gauge"></i> Overview</a>
                <a class="<?php echo $studentActive === 'courses' ? 'active' : ''; ?>" href="student-courses.php"><i class="fas fa-book-open"></i> My Courses</a>
                <a class="<?php echo $studentActive === 'progress' ? 'active' : ''; ?>" href="student-progress.php"><i class="fas fa-chart-line"></i> Progress</a>
                <a class="<?php echo $studentActive === 'certificates' ? 'active' : ''; ?>" href="student-certificates.php"><i class="fas fa-award"></i> Certificates</a>
                <a class="<?php echo $studentActive === 'assignments' ? 'active' : ''; ?>" href="student-assignments.php"><i class="fas fa-clipboard-check"></i> Assignments</a>
                <a class="<?php echo $studentActive === 'quizzes' ? 'active' : ''; ?>" href="student-quizzes.php"><i class="fas fa-circle-question"></i> Quizzes</a>
                <a class="<?php echo $studentActive === 'wishlist' ? 'active' : ''; ?>" href="student-wishlist.php"><i class="fas fa-heart"></i> Wishlist</a>
                <a class="<?php echo $studentActive === 'orders' ? 'active' : ''; ?>" href="student-orders.php"><i class="fas fa-receipt"></i> Orders & Payments</a>
                <a class="<?php echo $studentActive === 'messages' ? 'active' : ''; ?>" href="student-messages.php"><i class="fas fa-comments"></i> Messages</a>
                <a class="<?php echo $studentActive === 'settings' ? 'active' : ''; ?>" href="student-settings.php"><i class="fas fa-user-gear"></i> Settings</a>
            </nav>
        </div>

        <div class="sidebar-card">
            <h3>Quick Actions</h3>
            <div class="d-grid gap-2">
                <a class="btn btn-primary" href="courses.php">Browse Courses</a>
                <a class="btn btn-outline-secondary" href="course-details.php">Open Course Details</a>
                <a class="btn btn-outline-secondary" href="index.php">Back to Website</a>
            </div>
        </div>
    </div>
</aside>
