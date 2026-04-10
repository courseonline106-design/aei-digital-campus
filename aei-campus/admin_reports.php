<?php
/**
 * Admin - View Reports - AEI Digital Campus
 * Generate and view various reports
 */

session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'php/config.php';

$page_title = "View Reports";

// Get report type
$report_type = isset($_GET['type']) ? $_GET['type'] : 'overview';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - AEI Digital Campus</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        @media print {
            .sidebar, .navbar-menu, .no-print { display: none !important; }
            .main-content { padding: 0 !important; }
            .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        }
    </style>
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
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="admin_students.php">Manage Students</a></li>
                <li><a href="admin_teachers.php">Manage Teachers</a></li>
                <li><a href="admin_subjects.php">Manage Subjects</a></li>
                <li><a href="admin_notices.php">Manage Notices</a></li>
                <li><a href="admin_reports.php" class="active">View Reports</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Institution Reports</h1>
            </div>

            <!-- Report Type Selection -->
            <div class="card no-print">
                <div class="card-header">
                    <h2>Select Report Type</h2>
                </div>
                <div class="card-body">
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="?type=overview" class="btn <?php echo $report_type === 'overview' ? 'btn-success' : ''; ?>" 
                           style="width: auto; padding: 10px 20px;">Overview</a>
                        <a href="?type=students" class="btn <?php echo $report_type === 'students' ? 'btn-success' : ''; ?>" 
                           style="width: auto; padding: 10px 20px;">Student Report</a>
                        <a href="?type=teachers" class="btn <?php echo $report_type === 'teachers' ? 'btn-success' : ''; ?>" 
                           style="width: auto; padding: 10px 20px;">Teacher Report</a>
                        <a href="?type=attendance" class="btn <?php echo $report_type === 'attendance' ? 'btn-success' : ''; ?>" 
                           style="width: auto; padding: 10px 20px;">Attendance Report</a>
                        <a href="?type=results" class="btn <?php echo $report_type === 'results' ? 'btn-success' : ''; ?>" 
                           style="width: auto; padding: 10px 20px;">Result Report</a>
                        <button onclick="printReport()" class="btn btn-warning" 
                                style="width: auto; padding: 10px 20px;">Print Report</button>
                    </div>
                </div>
            </div>

            <?php
            // Display selected report
            switch ($report_type) {
                case 'overview':
                    // Overview statistics
                    $total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"))['count'];
                    $total_teachers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM teachers"))['count'];
                    $total_subjects = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM subjects"))['count'];
                    $total_notices = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM notices"))['count'];
                    
                    echo '<div class="stats-grid">';
                    echo '<div class="stat-card blue"><h3>Total Students</h3><div class="number">' . $total_students . '</div></div>';
                    echo '<div class="stat-card green"><h3>Total Teachers</h3><div class="number">' . $total_teachers . '</div></div>';
                    echo '<div class="stat-card orange"><h3>Total Subjects</h3><div class="number">' . $total_subjects . '</div></div>';
                    echo '<div class="stat-card red"><h3>Total Notices</h3><div class="number">' . $total_notices . '</div></div>';
                    echo '</div>';
                    
                    echo '<div class="card"><div class="card-header"><h2>Institution Overview</h2></div>';
                    echo '<div class="card-body"><p>This report provides a comprehensive overview of the institution\'s statistics including total students, teachers, subjects, and notices.</p></div></div>';
                    break;
                    
                case 'students':
                    $students = mysqli_query($conn, "SELECT s.*, u.name, u.email FROM students s JOIN users u ON s.user_id = u.id ORDER BY s.course, s.semester");
                    echo '<div class="card"><div class="card-header"><h2>Student List</h2></div>';
                    echo '<div class="card-body"><div class="table-responsive"><table>';
                    echo '<thead><tr><th>Name</th><th>Email</th><th>Course</th><th>Semester</th><th>Roll Number</th></tr></thead><tbody>';
                    while ($row = mysqli_fetch_assoc($students)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['course']) . '</td>';
                        echo '<td>' . $row['semester'] . '</td>';
                        echo '<td>' . htmlspecialchars($row['roll_number']) . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table></div></div></div>';
                    break;
                    
                case 'teachers':
                    $teachers = mysqli_query($conn, "SELECT t.*, u.name, u.email FROM teachers t JOIN users u ON t.user_id = u.id ORDER BY t.department");
                    echo '<div class="card"><div class="card-header"><h2>Teacher List</h2></div>';
                    echo '<div class="card-body"><div class="table-responsive"><table>';
                    echo '<thead><tr><th>Name</th><th>Email</th><th>Department</th><th>Designation</th></tr></thead><tbody>';
                    while ($row = mysqli_fetch_assoc($teachers)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['department']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['designation']) . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table></div></div></div>';
                    break;
                    
                case 'attendance':
                    $attendance = mysqli_query($conn, 
                        "SELECT s.roll_number, u.name as student_name, sub.name as subject_name, 
                                COUNT(*) as total_classes,
                                SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count
                         FROM attendance a
                         JOIN students s ON a.student_id = s.id
                         JOIN users u ON s.user_id = u.id
                         JOIN subjects sub ON a.subject_id = sub.id
                         GROUP BY a.student_id, a.subject_id
                         ORDER BY u.name");
                    echo '<div class="card"><div class="card-header"><h2>Attendance Report</h2></div>';
                    echo '<div class="card-body"><div class="table-responsive"><table>';
                    echo '<thead><tr><th>Student</th><th>Roll No</th><th>Subject</th><th>Total Classes</th><th>Present</th><th>Percentage</th></tr></thead><tbody>';
                    while ($row = mysqli_fetch_assoc($attendance)) {
                        $percentage = ($row['total_classes'] > 0) ? round(($row['present_count'] / $row['total_classes']) * 100, 2) : 0;
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['roll_number']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['subject_name']) . '</td>';
                        echo '<td>' . $row['total_classes'] . '</td>';
                        echo '<td>' . $row['present_count'] . '</td>';
                        echo '<td>' . $percentage . '%</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table></div></div></div>';
                    break;
                    
                case 'results':
                    $results = mysqli_query($conn, 
                        "SELECT r.*, s.roll_number, u.name as student_name, sub.name as subject_name
                         FROM results r
                         JOIN students s ON r.student_id = s.id
                         JOIN users u ON s.user_id = u.id
                         JOIN subjects sub ON r.subject_id = sub.id
                         ORDER BY u.name, sub.name");
                    echo '<div class="card"><div class="card-header"><h2>Results Report</h2></div>';
                    echo '<div class="card-body"><div class="table-responsive"><table>';
                    echo '<thead><tr><th>Student</th><th>Roll No</th><th>Subject</th><th>Marks</th><th>Grade</th><th>Exam Type</th></tr></thead><tbody>';
                    while ($row = mysqli_fetch_assoc($results)) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars($row['student_name']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['roll_number']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['subject_name']) . '</td>';
                        echo '<td>' . $row['marks_obtained'] . '/' . $row['total_marks'] . '</td>';
                        echo '<td>' . $row['grade'] . '</td>';
                        echo '<td>' . htmlspecialchars($row['exam_type']) . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody></table></div></div></div>';
                    break;
                    
                default:
                    echo '<div class="alert alert-info">Please select a report type from the options above.</div>';
            }
            ?>
        </main>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
