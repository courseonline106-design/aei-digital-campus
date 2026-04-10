<?php
/**
 * Index Page - AEI Digital Campus
 * Landing page with redirect to login
 */

session_start();

// If already logged in, redirect to appropriate dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } elseif ($_SESSION['role'] === 'teacher') {
        header("Location: teacher_dashboard.php");
    } else {
        header("Location: student_dashboard.php");
    }
    exit();
}

// Otherwise, redirect to login
header("Location: login.php");
exit();
?>
