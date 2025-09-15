<?php
include 'config.php';

// Check if user is admin
if (!isAdmin()) {
    header("Location: admin_login.php");
    exit();
}

// Handle student deletion
if (isset($_GET['delete_student'])) {
    $student_id = $_GET['delete_student'];
    $query = "DELETE FROM tbl_students WHERE id = ?";
    $stmt = executeQuery($query, [$student_id]);
    header("Location: admin_dashboard.php?message=Student+deleted");
    exit();
}

// Handle course deletion
if (isset($_GET['delete_course'])) {
    $course_id = $_GET['delete_course'];
    $query = "DELETE FROM tbl_courses WHERE id = ?";
    $stmt = executeQuery($query, [$course_id]);
    header("Location: admin_dashboard.php?message=Course+deleted");
    exit();
}

// Handle grade deletion
if (isset($_GET['delete_grade'])) {
    $grade_id = $_GET['delete_grade'];
    $query = "DELETE FROM tbl_grades WHERE id = ?";
    $stmt = executeQuery($query, [$grade_id]);
    header("Location: admin_dashboard.php?message=Grade+deleted");
    exit();
}

// Get all students
$students_query = "SELECT * FROM tbl_students ORDER BY created_at DESC";
$students = fetchAll($students_query);

// Get all courses
$courses_query = "SELECT * FROM tbl_courses ORDER BY course_code";
$courses = fetchAll($courses_query);

// Get all grades with student and course info
$grades_query = "
    SELECT g.*, s.name as student_name, s.student_id, c.course_code, c.course_name 
    FROM tbl_grades g 
    JOIN tbl_students s ON g.student_id = s.id 
    JOIN tbl_courses c ON g.course_id = c.id 
    ORDER BY g.created_at DESC
";
$grades = fetchAll($grades_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #006400;">
        <div class="container">
            <a class="navbar-brand" href="#">Student Portal Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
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
        <?php if (isset($_GET['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_GET['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-12">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5>Students Management</h5>
                        <a href="add_student.php" class="btn btn-light btn-sm">Add New Student</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Student ID</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td><?php echo $student['id']; ?></td>
                                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                                            <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                            <td><?php echo date('M j, Y', strtotime($student['created_at'])); ?></td>
                                            <td>
                                                <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                <a href="admin_dashboard.php?delete_student=<?php echo $student['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5>Courses Management</h5>
                        <a href="add_course.php" class="btn btn-light btn-sm">Add New Course</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Course Code</th>
                                        <th>Course Name</th>
                                        <th>Credits</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($courses as $course): ?>
                                        <tr>
                                            <td><?php echo $course['id']; ?></td>
                                            <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                            <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                            <td><?php echo $course['credits']; ?></td>
                                            <td>
                                                <a href="edit_course.php?id=<?php echo $course['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                <a href="admin_dashboard.php?delete_course=<?php echo $course['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5>Grades Management</h5>
                        <a href="add_grade.php" class="btn btn-light btn-sm">Add New Grade</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Student</th>
                                        <th>Course</th>
                                        <th>Grade</th>
                                        <th>Semester</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($grades as $grade): ?>
                                        <tr>
                                            <td><?php echo $grade['id']; ?></td>
                                            <td><?php echo htmlspecialchars($grade['student_name'] . ' (' . $grade['student_id'] . ')'); ?></td>
                                            <td><?php echo htmlspecialchars($grade['course_code'] . ' - ' . $grade['course_name']); ?></td>
                                            <td><strong><?php echo htmlspecialchars($grade['grade']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($grade['semester']); ?></td>
                                            <td>
                                                <a href="edit_grade.php?id=<?php echo $grade['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                                <a href="admin_dashboard.php?delete_grade=<?php echo $grade['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this grade?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>