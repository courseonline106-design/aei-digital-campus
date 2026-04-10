<?php
/**
 * Teacher Dashboard - AEI Digital Campus
 * Main dashboard for teachers
 */

session_start();

// Check if user is logged in and is teacher
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

require_once 'php/config.php';

// Get teacher details
$teacher_id = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT id FROM teachers WHERE user_id = " . $_SESSION['user_id']))['id'];

// Get statistics
$total_subjects = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(DISTINCT subject_id) as count FROM materials WHERE teacher_id = $teacher_id"))['count'];
$total_materials = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM materials WHERE teacher_id = $teacher_id"))['count'];
$total_assignments = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM assignments WHERE teacher_id = $teacher_id"))['count'];

// Get recent submissions
$recent_submissions = mysqli_query($conn, 
    "SELECT sub.*, a.title as assignment_title, u.name as student_name 
     FROM submissions sub
     JOIN assignments a ON sub.assignment_id = a.id
     JOIN students s ON sub.student_id = s.id
     JOIN users u ON s.user_id = u.id
     WHERE a.teacher_id = $teacher_id
     ORDER BY sub.submitted_at DESC LIMIT 5");

$page_title = "Teacher Dashboard";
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
                <li><a href="teacher_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="teacher_materials.php">Study Materials</a></li>
                <li><a href="teacher_assignments.php">Assignments</a></li>
                <li><a href="teacher_attendance.php">Mark Attendance</a></li>
                <li><a href="teacher_results.php">Upload Results</a></li>
                <li><a href="teacher_notices.php">Post Notices</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Teacher Dashboard</h1>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <h3>My Subjects</h3>
                    <div class="number"><?php echo $total_subjects; ?></div>
                </div>
                <div class="stat-card green">
                    <h3>Materials Uploaded</h3>
                    <div class="number"><?php echo $total_materials; ?></div>
                </div>
                <div class="stat-card orange">
                    <h3>Assignments Created</h3>
                    <div class="number"><?php echo $total_assignments; ?></div>
                </div>
                <div class="stat-card red">
                    <h3>Total Submissions</h3>
                    <div class="number"><?php echo mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM submissions"))['count']; ?></div>
                </div>
            </div>

            <!-- Recent Submissions -->
            <div class="card">
                <div class="card-header">
                    <h2>Recent Assignment Submissions</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Assignment</th>
                                    <th>Submitted Date</th>
                                    <th>File</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($sub = mysqli_fetch_assoc($recent_submissions)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($sub['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['assignment_title']); ?></td>
                                    <td><?php echo date('d M Y, h:i A', strtotime($sub['submitted_at'])); ?></td>
                                    <td><a href="<?php echo htmlspecialchars($sub['file_path']); ?>" target="_blank" style="color: #3498db;">Download</a></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
