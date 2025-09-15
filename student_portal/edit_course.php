<?php
include 'config.php';

// Check if user is admin
if (!isAdmin()) {
    header("Location: admin_login.php");
    exit();
}

$error = '';
$success = '';

// Get course ID from URL
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$course_id = $_GET['id'];

// Get course data
$query = "SELECT * FROM tbl_courses WHERE id = ?";
$course = fetchSingle($query, [$course_id]);

if (!$course) {
    header("Location: admin_dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $course_code = trim($_POST['course_code']);
    $course_name = trim($_POST['course_name']);
    $credits = trim($_POST['credits']);
    
    // Validate inputs
    if (empty($course_code) || empty($course_name) || empty($credits)) {
        $error = 'Please fill all required fields.';
    } else {
        // Check if course code already exists (excluding current course)
        $check_query = "SELECT id FROM tbl_courses WHERE course_code = ? AND id != ?";
        $existing_course = fetchSingle($check_query, [$course_code, $course_id]);
        
        if ($existing_course) {
            $error = 'Course code already exists.';
        } else {
            // Update course
            $query = "UPDATE tbl_courses SET course_code = ?, course_name = ?, credits = ? WHERE id = ?";
            $stmt = executeQuery($query, [$course_code, $course_name, $credits, $course_id]);
            
            $success = 'Course updated successfully!';
            // Refresh course data
            $course = fetchSingle("SELECT * FROM tbl_courses WHERE id = ?", [$course_id]);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .bg-dark-green {
            background-color: #1a472a !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-green py-2">
        <div class="container">
            <a class="navbar-brand fw-bold" href="admin_dashboard.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Student Portal Admin
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="text-center">Edit Course</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        
                        <form method="post" action="">
                            <div class="mb-3">
                                <label for="course_code" class="form-label">Course Code *</label>
                                <input type="text" class="form-control" id="course_code" name="course_code" 
                                    value="<?php echo htmlspecialchars($course['course_code']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="course_name" class="form-label">Course Name *</label>
                                <input type="text" class="form-control" id="course_name" name="course_name" 
                                    value="<?php echo htmlspecialchars($course['course_name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="credits" class="form-label">Credits *</label>
                                <input type="number" class="form-control" id="credits" name="credits" min="1" max="6" 
                                    value="<?php echo htmlspecialchars($course['credits']); ?>" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Update Course</button>
                            <a href="admin_dashboard.php" class="btn btn-secondary w-100 mt-2">Back to Dashboard</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>