<?php
/**
 * Admin - Manage Notices - AEI Digital Campus
 * CRUD operations for notice management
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

// Handle Add Notice
if (isset($_POST['add_notice'])) {
    $title = clean_input($_POST['title'], $conn);
    $message = clean_input($_POST['message'], $conn);
    $posted_by = $_SESSION['user_id'];
    $target_audience = clean_input($_POST['target_audience'], $conn);
    
    $sql = "INSERT INTO notices (title, message, posted_by, target_audience) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssis", $title, $message, $posted_by, $target_audience);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Notice posted successfully!";
    } else {
        $error = "Error posting notice: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
}

// Handle Delete Notice
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    
    $sql = "DELETE FROM notices WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $success = "Notice deleted successfully!";
    } else {
        $error = "Error deleting notice: " . mysqli_error($conn);
    }
    
    mysqli_stmt_close($stmt);
}

// Get all notices
$notices = mysqli_query($conn, 
    "SELECT n.*, u.name as posted_by_name 
     FROM notices n 
     LEFT JOIN users u ON n.posted_by = u.id 
     ORDER BY n.created_at DESC");

$page_title = "Manage Notices";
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
                <li><a href="admin_subjects.php">Manage Subjects</a></li>
                <li><a href="admin_notices.php" class="active">Manage Notices</a></li>
                <li><a href="admin_reports.php">View Reports</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="page-header">
                <h1>Manage Notices</h1>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Add Notice Form -->
            <div class="card">
                <div class="card-header">
                    <h2>Post New Notice</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="title">Notice Title</label>
                            <input type="text" id="title" name="title" required placeholder="Enter notice title">
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Notice Message</label>
                            <textarea id="message" name="message" rows="5" required 
                                      placeholder="Enter notice message"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="target_audience">Target Audience</label>
                            <select id="target_audience" name="target_audience" required>
                                <option value="all">All (Students & Teachers)</option>
                                <option value="students">Students Only</option>
                                <option value="teachers">Teachers Only</option>
                                <option value="admin">Admin Only</option>
                            </select>
                        </div>
                        
                        <button type="submit" name="add_notice" class="btn btn-success">
                            Post Notice
                        </button>
                    </form>
                </div>
            </div>

            <!-- Notices List -->
            <div class="card">
                <div class="card-header">
                    <h2>All Notices</h2>
                </div>
                <div class="card-body">
                    <div class="notice-board">
                        <?php while ($notice = mysqli_fetch_assoc($notices)): ?>
                        <div class="notice-item" style="position: relative;">
                            <h3><?php echo htmlspecialchars($notice['title']); ?> 
                                <span style="font-size: 12px; color: #95a5a6; font-weight: normal;">
                                    (For: <?php echo ucfirst($notice['target_audience']); ?>)
                                </span>
                            </h3>
                            <p><?php echo htmlspecialchars($notice['message']); ?></p>
                            <div class="date">
                                Posted by: <?php echo htmlspecialchars($notice['posted_by_name'] ?? 'Admin'); ?> | 
                                <?php echo date('d M Y, h:i A', strtotime($notice['created_at'])); ?>
                            </div>
                            <a href="admin_notices.php?delete=<?php echo $notice['id']; ?>" 
                               onclick="return confirmDelete('Are you sure you want to delete this notice?')"
                               style="position: absolute; top: 15px; right: 15px; color: #e74c3c; font-size: 14px;">Delete</a>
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
