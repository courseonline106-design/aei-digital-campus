<?php
/**
 * Admin - Manage Teachers - AEI Digital Campus
 * CRUD operations for teacher management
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

// Handle Add Teacher
if (isset($_POST['add_teacher'])) {
    $name = clean_input($_POST['name'], $conn);
    $email = clean_input($_POST['email'], $conn);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $department = clean_input($_POST['department'], $conn);
    $designation = clean_input($_POST['designation'], $conn);
    
    // Insert user
    $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'teacher')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);
    
    if (mysqli_stmt_execute($stmt)) {
        $user_id = mysqli_insert_id($conn);
        
        // Insert teacher details
        $sql2 = "INSERT INTO teachers (user_id, department, designation) VALUES (?, ?, ?)";
        $stmt2 = mysqli_prepare($conn, $sql2);
        mysqli_stmt_bind_param($stmt2, "iss", $user_id, $department, $designation);
        
        if (mysqli_stmt_execute($stmt2)) {
            $success = "Teacher added successfully!";
        } else {
            $error = "Error adding teacher details: " . mysqli_error($conn);
        }
        
        mysqli_stmt_close($stmt2);
    } else {
        $error = "Error adding user: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
}

// Handle Delete Teacher
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $sql = "DELETE FROM teachers WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Teacher deleted successfully!";
    } else {
        $error = "Error deleting teacher: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
}

// Get all teachers
$teachers = mysqli_query($conn, 
    "SELECT t.*, u.name, u.email, u.created_at 
     FROM teachers t 
     JOIN users u ON t.user_id = u.id 
     ORDER BY t.id DESC");

$page_title = "Manage Teachers";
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
                <li><a href="admin_teachers.php" class="active">Manage Teachers</a></li>
                <li><a href="admin_subjects.php">Manage Subjects</a></li>
                <li><a href="admin_notices.php">Manage Notices</a></li>
                <li><a href="admin_reports.php">View Reports</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Manage Teachers</h1>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Add Teacher Form -->
            <div class="card">
                <div class="card-header">
                    <h2>Add New Teacher</h2>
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
                                <label for="department">Department</label>
                                <input type="text" id="department" name="department" required placeholder="e.g., Computer Science">
                            </div>
                            
                            <div class="form-group">
                                <label for="designation">Designation</label>
                                <select id="designation" name="designation" required>
                                    <option value="">Select Designation</option>
                                    <option value="Professor">Professor</option>
                                    <option value="Associate Professor">Associate Professor</option>
                                    <option value="Assistant Professor">Assistant Professor</option>
                                    <option value="Lecturer">Lecturer</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" name="add_teacher" class="btn btn-success" style="margin-top: 10px;">
                            Add Teacher
                        </button>
                    </form>
                </div>
            </div>

            <!-- Teachers List -->
            <div class="card">
                <div class="card-header">
                    <h2>All Teachers</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($teacher = mysqli_fetch_assoc($teachers)): ?>
                                <tr>
                                    <td><?php echo $teacher['id']; ?></td>
                                    <td><?php echo htmlspecialchars($teacher['name']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['department']); ?></td>
                                    <td><?php echo htmlspecialchars($teacher['designation']); ?></td>
                                    <td>
                                        <a href="admin_teachers.php?delete=<?php echo $teacher['id']; ?>" 
                                           onclick="return confirmDelete('Are you sure you want to delete this teacher?')"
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
