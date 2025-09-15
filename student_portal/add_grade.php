<?php
include 'config.php';

// Check if user is admin
if (!isAdmin()) {
    header("Location: admin_login.php");
    exit();
}

$error = '';
$success = '';

// Get all students and courses for dropdowns
$students = fetchAll("SELECT id, name, student_id FROM tbl_students ORDER BY name");
$courses = fetchAll("SELECT id, course_code, course_name FROM tbl_courses ORDER BY course_code");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $student_id = trim($_POST['student_id']);
    $course_id = trim($_POST['course_id']);
    $grade = trim($_POST['grade']);
    $semester = trim($_POST['semester']);
    
    // Validate inputs
    if (empty($student_id) || empty($course_id) || empty($grade) || empty($semester)) {
        $error = 'Please fill all required fields.';
    } else {
        // Check if grade already exists for this student and course
        $check_query = "SELECT id FROM tbl_grades WHERE student_id = ? AND course_id = ?";
        $existing_grade = fetchSingle($check_query, [$student_id, $course_id]);
        
        if ($existing_grade) {
            $error = 'Grade already exists for this student and course.';
        } else {
            // Insert new grade
            $query = "INSERT INTO tbl_grades (student_id, course_id, grade, semester) VALUES (?, ?, ?, ?)";
            $stmt = executeQuery($query, [$student_id, $course_id, $grade, $semester]);
            
            $success = 'Grade added successfully!';
            // Clear form
            $_POST = array();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Grade</title>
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
                    <div class="card-header bg-success text-white">
                        <h3 class="text-center">Add New Grade</h3>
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
                                <label for="student_id" class="form-label">Student *</label>
                                <select class="form-select" id="student_id" name="student_id" required>
                                    <option value="">Select Student</option>
                                    <?php foreach ($students as $student): ?>
                                        <option value="<?php echo $student['id']; ?>" 
                                            <?php echo (isset($_POST['student_id']) && $_POST['student_id'] == $student['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($student['name'] . ' (' . $student['student_id'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="course_id" class="form-label">Course *</label>
                                <select class="form-select" id="course_id" name="course_id" required>
                                    <option value="">Select Course</option>
                                    <?php foreach ($courses as $course): ?>
                                        <option value="<?php echo $course['id']; ?>" 
                                            <?php echo (isset($_POST['course_id']) && $_POST['course_id'] == $course['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="grade" class="form-label">Grade *</label>
                                <select class="form-select" id="grade" name="grade" required>
                                    <option value="">Select Grade</option>
                                    <option value="A" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'A') ? 'selected' : ''; ?>>A</option>
                                    <option value="A-" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'A-') ? 'selected' : ''; ?>>A-</option>
                                    <option value="B+" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'B+') ? 'selected' : ''; ?>>B+</option>
                                    <option value="B" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'B') ? 'selected' : ''; ?>>B</option>
                                    <option value="B-" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'B-') ? 'selected' : ''; ?>>B-</option>
                                    <option value="C+" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'C+') ? 'selected' : ''; ?>>C+</option>
                                    <option value="C" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'C') ? 'selected' : ''; ?>>C</option>
                                    <option value="D" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'D') ? 'selected' : ''; ?>>D</option>
                                    <option value="F" <?php echo (isset($_POST['grade']) && $_POST['grade'] == 'F') ? 'selected' : ''; ?>>F</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="semester" class="form-label">Semester *</label>
                                <input type="text" class="form-control" id="semester" name="semester" 
                                    value="<?php echo isset($_POST['semester']) ? htmlspecialchars($_POST['semester']) : ''; ?>" 
                                    placeholder="e.g., Fall 2023" required>
                            </div>
                            <button type="submit" class="btn btn-success text-white w-100">Add Grade</button>
                            <a href="admin_dashboard.php" class="btn btn-secondary w-100 mt-2">Back to Dashboard</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>