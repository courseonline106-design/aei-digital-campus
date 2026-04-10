<?php
/**
 * Admin Dashboard - AEI Digital Campus
 * Main dashboard for administrator
 */

session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'php/config.php';

// Get statistics
$stats = array();

// Total students
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM students");
$row = mysqli_fetch_assoc($result);
$stats['students'] = $row['count'];

// Total teachers
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM teachers");
$row = mysqli_fetch_assoc($result);
$stats['teachers'] = $row['count'];

// Total subjects
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM subjects");
$row = mysqli_fetch_assoc($result);
$stats['subjects'] = $row['count'];

// Total notices
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM notices");
$row = mysqli_fetch_assoc($result);
$stats['notices'] = $row['count'];

// Get recent notices
$recent_notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY created_at DESC LIMIT 5");

// Get recent students
$recent_students = mysqli_query($conn, 
    "SELECT s.*, u.name, u.email 
     FROM students s 
     JOIN users u ON s.user_id = u.id 
     ORDER BY s.id DESC LIMIT 5");

$page_title = "Admin Dashboard";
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
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="php/logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Dashboard -->
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="admin_students.php">Manage Students</a></li>
                <li><a href="admin_teachers.php">Manage Teachers</a></li>
                <li><a href="admin_subjects.php">Manage Subjects</a></li>
                <li><a href="admin_notices.php">Manage Notices</a></li>
                <li><a href="admin_reports.php">View Reports</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Admin Dashboard</h1>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <h3>Total Students</h3>
                    <div class="number"><?php echo $stats['students']; ?></div>
                </div>
                <div class="stat-card green">
                    <h3>Total Teachers</h3>
                    <div class="number"><?php echo $stats['teachers']; ?></div>
                </div>
                <div class="stat-card orange">
                    <h3>Total Subjects</h3>
                    <div class="number"><?php echo $stats['subjects']; ?></div>
                </div>
                <div class="stat-card red">
                    <h3>Total Notices</h3>
                    <div class="number"><?php echo $stats['notices']; ?></div>
                </div>
            </div>

            <!-- Recent Students -->
            <div class="card">
                <div class="card-header">
                    <h2>Recent Students</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Semester</th>
                                    <th>Roll Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($student = mysqli_fetch_assoc($recent_students)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['course']); ?></td>
                                    <td><?php echo $student['semester']; ?></td>
                                    <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Recent Notices -->
            <div class="card">
                <div class="card-header">
                    <h2>Recent Notices</h2>
                </div>
                <div class="card-body">
                    <div class="notice-board">
                        <?php while ($notice = mysqli_fetch_assoc($recent_notices)): ?>
                        <div class="notice-item">
                            <h3><?php echo htmlspecialchars($notice['title']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($notice['message'], 0, 150)); ?>...</p>
                            <div class="date">
                                Posted: <?php echo date('d M Y', strtotime($notice['created_at'])); ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
