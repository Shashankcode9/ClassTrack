
<aside class="sidebar">
    

    <h2>Admin Panel</h2>
    <?php
    $adminType = $_SESSION['admin_type'] ?? 'normal';
     if ($_SESSION['admin_type'] === 'super'): ?>
    <a href="manage_admins.php">Manage Admins</a>
<?php endif; ?>
    <a href="dashboard.php">Dashboard</a>
    <a href="add_course.php">Add Course</a>
    <a href="manage_courses.php">Manage Courses</a>
    <a href="change_password.php">Change Password</a>
    <a href="auth/admin_logout.php">Logout</a>
</aside>
