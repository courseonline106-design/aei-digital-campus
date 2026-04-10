<?php
/**
 * Student Profile - AEI Digital Campus
 * View student profile information
 */

session_start();

// Check if user is logged in and is student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit();
}

require_once 'php/config.php';

// Get student details
$student = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT s.*, u.name, u.email, u.created_at FROM students s 
     JOIN users u ON s.user_id = u.id 
     WHERE s.user_id = " . $_SESSION['user_id']));

$page_title = "My Profile";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - AEI Digital Campus</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">AEI <span>Digital Campus</span></div>
            <div class="navbar-menu">
                <span>Welcome, <?php echo htmlspecialchars($student['name']); ?></span>
                <a href="php/logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Dashboard -->
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="student_dashboard.php">Dashboard</a></li>
                <li><a href="student_profile.php" class="active">My Profile</a></li>
                <li><a href="student_materials.php">Study Materials</a></li>
                <li><a href="student_assignments.php">Assignments</a></li>
                <li><a href="student_attendance.php">My Attendance</a></li>
                <li><a href="student_results.php">My Results</a></li>
                <li><a href="student_notices.php">Notices</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>My Profile</h1>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Personal Information</h2>
                </div>
                <div class="card-body">
                    <table style="width: 100%;">
                        <tr>
                            <td style="padding: 10px; font-weight: bold; width: 200px;">Name:</td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($student['name']); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; font-weight: bold;">Email:</td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($student['email']); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; font-weight: bold;">Roll Number:</td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($student['roll_number']); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; font-weight: bold;">Course:</td>
                            <td style="padding: 10px;"><?php echo htmlspecialchars($student['course']); ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; font-weight: bold;">Semester:</td>
                            <td style="padding: 10px;"><?php echo $student['semester']; ?></td>
                        </tr>
                        <tr>
                            <td style="padding: 10px; font-weight: bold;">Account Created:</td>
                            <td style="padding: 10px;"><?php echo date('d M Y', strtotime($student['created_at'])); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
