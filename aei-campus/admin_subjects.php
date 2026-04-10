<?php
/**
 * Admin - Manage Subjects - AEI Digital Campus
 * CRUD operations for subject management
 */

session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'php/config.php';

$success = '';
$error = '';

// Handle Add Subject
if (isset($_POST['add_subject'])) {
    $name = clean_input($_POST['name'], $conn);
    $code = clean_input($_POST['code'], $conn);
    $semester = (int)$_POST['semester'];
    $course = clean_input($_POST['course'], $conn);
    
    $sql = "INSERT INTO subjects (name, code, semester, course) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssis", $name, $code, $semester, $course);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Subject added successfully!";
    } else {
        $error = "Error adding subject: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
}

// Handle Delete Subject
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $sql = "DELETE FROM subjects WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Subject deleted successfully!";
    } else {
        $error = "Error deleting subject: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
}

// Get all subjects
$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY id DESC");

$page_title = "Manage Subjects";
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
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="admin_students.php">Manage Students</a></li>
                <li><a href="admin_teachers.php">Manage Teachers</a></li>
                <li><a href="admin_subjects.php" class="active">Manage Subjects</a></li>
                <li><a href="admin_notices.php">Manage Notices</a></li>
                <li><a href="admin_reports.php">View Reports</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Manage Subjects</h1>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Add Subject Form -->
            <div class="card">
                <div class="card-header">
                    <h2>Add New Subject</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label for="name">Subject Name</label>
                                <input type="text" id="name" name="name" required placeholder="e.g., Data Structures">
                            </div>
                            
                            <div class="form-group">
                                <label for="code">Subject Code</label>
                                <input type="text" id="code" name="code" required placeholder="e.g., CS301">
                            </div>
                            
                            <div class="form-group">
                                <label for="semester">Semester</label>
                                <select id="semester" name="semester" required>
                                    <option value="">Select Semester</option>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="course">Course</label>
                                <input type="text" id="course" name="course" required placeholder="e.g., B.Tech CSE">
                            </div>
                        </div>
                        
                        <button type="submit" name="add_subject" class="btn btn-success" style="margin-top: 10px;">
                            Add Subject
                        </button>
                    </form>
                </div>
            </div>

            <!-- Subjects List -->
            <div class="card">
                <div class="card-header">
                    <h2>All Subjects</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Semester</th>
                                    <th>Course</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($subject = mysqli_fetch_assoc($subjects)): ?>
                                <tr>
                                    <td><?php echo $subject['id']; ?></td>
                                    <td><?php echo htmlspecialchars($subject['name']); ?></td>
                                    <td><?php echo htmlspecialchars($subject['code']); ?></td>
                                    <td><?php echo $subject['semester']; ?></td>
                                    <td><?php echo htmlspecialchars($subject['course']); ?></td>
                                    <td>
                                        <a href="admin_subjects.php?delete=<?php echo $subject['id']; ?>" 
                                           onclick="return confirmDelete('Are you sure you want to delete this subject?')"
                                           style="color: #e74c3c;">Delete</a>
                                    </td>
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
