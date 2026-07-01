<div class="sidebar">

    <h2>Student Portal</h2>

    <a href="dashboard.php"
    class="<?php echo basename($_SERVER['PHP_SELF'])=='dashboard.php' ? 'active' : ''; ?>">
    Dashboard
    </a>

    <a href="month_attendance.php"
    class="<?php echo basename($_SERVER['PHP_SELF'])=='month_attendance.php' ? 'active' : ''; ?>">
    View Attendance
    </a>

    <a href="change_password.php"
    class="<?php echo basename($_SERVER['PHP_SELF'])=='change_password.php' ? 'active' : ''; ?>">
    Change Password
    </a>

    <a href="logout.php">Logout</a>

</div>