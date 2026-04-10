<?php
/**
 * Student Dashboard - AEI Digital Campus
 * Main dashboard for students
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
    "SELECT s.*, u.name, u.email FROM students s 
     JOIN users u ON s.user_id = u.id 
     WHERE s.user_id = " . $_SESSION['user_id']));

$student_id = $student['id'];

// Get attendance statistics
$attendance_stats = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as total, 
            SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present
     FROM attendance WHERE student_id = $student_id"));
$attendance_percentage = ($attendance_stats['total'] > 0) 
    ? round(($attendance_stats['present'] / $attendance_stats['total']) * 100, 2) 
    : 0;

// Get recent notices
$notices = mysqli_query($conn, 
    "SELECT * FROM notices 
     WHERE target_audience IN ('all', 'students') 
     ORDER BY created_at DESC LIMIT 5");

// Get results
$results = mysqli_query($conn, 
    "SELECT r.*, sub.name as subject_name 
     FROM results r 
     JOIN subjects sub ON r.subject_id = sub.id 
     WHERE r.student_id = $student_id");

// Get assignments
$assignments = mysqli_query($conn, 
    "SELECT a.*, sub.name as subject_name, t.designation as teacher_designation
     FROM assignments a
     JOIN subjects sub ON a.subject_id = sub.id
     JOIN teachers t ON a.teacher_id = t.id
     ORDER BY a.deadline ASC");

$page_title = "Student Dashboard";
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
                <li><a href="student_dashboard.php" class="active">Dashboard</a></li>
                <li><a href="student_profile.php">My Profile</a></li>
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
                <h1>Student Dashboard</h1>
            </div>

            <!-- Student Info & Stats -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <h3>Course</h3>
                    <div class="number" style="font-size: 20px;"><?php echo htmlspecialchars($student['course']); ?></div>
                </div>
                <div class="stat-card green">
                    <h3>Semester</h3>
                    <div class="number"><?php echo $student['semester']; ?></div>
                </div>
                <div class="stat-card orange">
                    <h3>Roll Number</h3>
                    <div class="number" style="font-size: 20px;"><?php echo htmlspecialchars($student['roll_number']); ?></div>
                </div>
                <div class="stat-card <?php echo $attendance_percentage >= 75 ? 'green' : 'red'; ?>">
                    <h3>Attendance</h3>
                    <div class="number"><?php echo $attendance_percentage; ?>%</div>
                </div>
            </div>

            <!-- Notices -->
            <div class="card">
                <div class="card-header">
                    <h2>Recent Notices</h2>
                </div>
                <div class="card-body">
                    <div class="notice-board">
                        <?php while ($notice = mysqli_fetch_assoc($notices)): ?>
                        <div class="notice-item">
                            <h3><?php echo htmlspecialchars($notice['title']); ?></h3>
                            <p><?php echo htmlspecialchars($notice['message']); ?></p>
                            <div class="date"><?php echo date('d M Y', strtotime($notice['created_at'])); ?></div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>

            <!-- Upcoming Assignments -->
            <div class="card">
                <div class="card-header">
                    <h2>Upcoming Assignments</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Title</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($assignment = mysqli_fetch_assoc($assignments)): 
                                    $submitted = mysqli_fetch_assoc(mysqli_query($conn, 
                                        "SELECT COUNT(*) as count FROM submissions 
                                         WHERE assignment_id = {$assignment['id']} AND student_id = $student_id"))['count'];
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($assignment['subject_name']); ?></td>
                                    <td><?php echo htmlspecialchars($assignment['title']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($assignment['deadline'])); ?></td>
                                    <td>
                                        <?php if ($submitted > 0): ?>
                                            <span style="color: #27ae60;">Submitted</span>
                                        <?php else: ?>
                                            <span style="color: #e74c3c;">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Results Summary -->
            <div class="card">
                <div class="card-header">
                    <h2>Recent Results</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Marks</th>
                                    <th>Grade</th>
                                    <th>Exam Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($result = mysqli_fetch_assoc($results)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($result['subject_name']); ?></td>
                                    <td><?php echo $result['marks_obtained']; ?>/<?php echo $result['total_marks']; ?></td>
                                    <td><?php echo $result['grade']; ?></td>
                                    <td><?php echo htmlspecialchars($result['exam_type']); ?></td>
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
