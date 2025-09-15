<?php
include 'config.php';

// Check if user is admin
if (!isAdmin()) {
    header("Location: admin_login.php");
    exit();
}

$error = '';
$success = '';

// Get student ID from URL
if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$student_id = $_GET['id'];

// Get student data
$query = "SELECT * FROM tbl_students WHERE id = ?";
$student = fetchSingle($query, [$student_id]);

if (!$student) {
    header("Location: admin_dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $student_id_num = trim($_POST['student_id']);
    
    // Validate inputs
    if (empty($name) || empty($email) || empty($student_id_num)) {
        $error = 'Please fill all required fields.';
    } else {
        // Check if email already exists (excluding current student)
        $check_query = "SELECT id FROM tbl_students WHERE email = ? AND id != ?";
        $existing_email = fetchSingle($check_query, [$email, $student_id]);
        
        // Check if student ID already exists (excluding current student)
        $check_query2 = "SELECT id FROM tbl_students WHERE student_id = ? AND id != ?";
        $existing_student_id = fetchSingle($check_query2, [$student_id_num, $student_id]);
        
        if ($existing_email) {
            $error = 'Email already exists.';
        } elseif ($existing_student_id) {
            $error = 'Student ID already exists.';
        } else {
            // Update student
            $query = "UPDATE tbl_students SET name = ?, email = ?, student_id = ? WHERE id = ?";
            $stmt = executeQuery($query, [$name, $email, $student_id_num, $student_id]);
            
            $success = 'Student updated successfully!';
            // Refresh student data
            $student = fetchSingle("SELECT * FROM tbl_students WHERE id = ?", [$student_id]);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #006400;">
        <div class="container">
            <a class="navbar-brand" href="#">Student Portal Admin</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_student.php">Add Student</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_course.php">Add Course</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_grade.php">Add Grade</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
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
                        <h3 class="text-center">Edit Student</h3>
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
                                <label for="name" class="form-label">Name *</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                    value="<?php echo htmlspecialchars($student['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                    value="<?php echo htmlspecialchars($student['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="student_id" class="form-label">Student ID *</label>
                                <input type="text" class="form-control" id="student_id" name="student_id" 
                                    value="<?php echo htmlspecialchars($student['student_id']); ?>" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Update Student</button>
                            <a href="admin_dashboard.php" class="btn btn-secondary w-100 mt-2">Back to Dashboard</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>