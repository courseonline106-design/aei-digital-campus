<?php
/**
 * Admin - Manage Students - AEI Digital Campus
 * CRUD operations for student management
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

// Handle Add Student
if (isset($_POST['add_student'])) {
    $name = clean_input($_POST['name'], $conn);
    $email = clean_input($_POST['email'], $conn);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $course = clean_input($_POST['course'], $conn);
    $semester = (int)$_POST['semester'];
    $roll_number = clean_input($_POST['roll_number'], $conn);
    
    // Insert user
    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);
    
    if (mysqli_stmt_execute($stmt)) {
        $user_id = mysqli_insert_id($conn);
        
        // Insert student details
        $sql2 = "INSERT INTO students (user_id, course, semester, roll_number) VALUES (?, ?, ?, ?)";
        $stmt2 = mysqli_prepare($conn, $sql2);
        mysqli_stmt_bind_param($stmt2, "isis", $user_id, $course, $semester, $roll_number);
        
        if (mysqli_stmt_execute($stmt2)) {
            $success = "Student added successfully!";
        } else {
            $error = "Error adding student details: " . mysqli_error($conn);
        }
        
        mysqli_stmt_close($stmt2);
    } else {
        $error = "Error adding user: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
}

// Handle Delete Student
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $sql = "DELETE FROM students WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Student deleted successfully!";
    } else {
        $error = "Error deleting student: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
}

// Get all students
$students = mysqli_query($conn, 
    "SELECT s.*, u.name, u.email, u.created_at 
     FROM students s 
     JOIN users u ON s.user_id = u.id 
     ORDER BY s.id DESC");

$page_title = "Manage Students";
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
                <li><a href="admin_students.php" class="active">Manage Students</a></li>
                <li><a href="admin_teachers.php">Manage Teachers</a></li>
                <li><a href="admin_subjects.php">Manage Subjects</a></li>
                <li><a href="admin_notices.php">Manage Notices</a></li>
                <li><a href="admin_reports.php">View Reports</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Manage Students</h1>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Add Student Form -->
            <div class="card">
                <div class="card-header">
                    <h2>Add New Student</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="course">Course</label>
                                <input type="text" id="course" name="course" required placeholder="e.g., B.Tech CSE">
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
                                <label for="roll_number">Roll Number</label>
                                <input type="text" id="roll_number" name="roll_number" required>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_student" class="btn btn-success" style="margin-top: 10px;">
                            Add Student
                        </button>
                    </form>
                </div>
            </div>

            <!-- Students List -->
            <div class="card">
                <div class="card-header">
                    <h2>All Students</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Semester</th>
                                    <th>Roll Number</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($student = mysqli_fetch_assoc($students)): ?>
                                <tr>
                                    <td><?php echo $student['id']; ?></td>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['course']); ?></td>
                                    <td><?php echo $student['semester']; ?></td>
                                    <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                    <td>
                                        <a href="admin_students.php?delete=<?php echo $student['id']; ?>" 
                                           onclick="return confirmDelete('Are you sure you want to delete this student?')"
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
