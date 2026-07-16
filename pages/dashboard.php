<?php
// Route to appropriate dashboard based on role
if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'admin':
            include 'admin_dashboard.php';
            break;
        case 'teacher':
            include 'teacher_dashboard.php';
            break;
        case 'student':
            include 'student_dashboard.php';
            break;
        default:
            echo '<p>Unknown role. Please contact administrator.</p>';
    }
} else {
    echo '<p>Session error. Please log in again.</p>';
}
?>