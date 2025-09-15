<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get student information
$student_id = $_SESSION['user_id'];
$query = "SELECT name, email, student_id FROM tbl_students WHERE id = ?";
$student = fetchSingle($query, [$student_id]);

// Get grades with course information
$grades_query = "
    SELECT c.course_code, c.course_name, g.grade, g.semester 
    FROM tbl_grades g 
    JOIN tbl_courses c ON g.course_id = c.id 
    WHERE g.student_id = ?
    ORDER BY g.semester DESC, c.course_code
";
$grades = fetchAll($grades_query, [$student_id]);

// Calculate GPA
$grade_points = 0;
$total_credits = 0;
$grade_values = [
    'A' => 1.0, 'A-' => 1.7, 'B+' => 2.0, 'B' => 2.5, 
    'B-' => 2.7, 'C+' => 3.0, 'C' => 3.5, 'D' => 4.0, 'F' => 5.0
];

foreach ($grades as $grade) {
    if (isset($grade_values[$grade['grade']])) {
        $grade_points += $grade_values[$grade['grade']] * 3; // Assuming all courses are 3 credits
        $total_credits += 3;
    }
}

$gpa = $total_credits > 0 ? $grade_points / $total_credits : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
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
            <a class="navbar-brand fw-bold" href="dashboard.php">
                <i class="bi bi-mortarboard-fill me-2"></i>Student Portal
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ms-auto">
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
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5>Student Profile</h5>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle" style="font-size: 3rem;"></i>
                        </div>
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></p>
                        <p><strong>Student ID:</strong> <?php echo htmlspecialchars($student['student_id']); ?></p>
                        <p><strong>GPA:</strong> <?php echo number_format($gpa, 2); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>Academic Record</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($grades) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Name</th>
                                            <th>Grade</th>
                                            <th>Semester</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $current_semester = '';
                                        foreach ($grades as $grade): 
                                            if ($current_semester != $grade['semester']):
                                                $current_semester = $grade['semester'];
                                        ?>
                                        <tr class="table-info">
                                            <td colspan="4"><strong>Semester: <?php echo htmlspecialchars($current_semester); ?></strong></td>
                                        </tr>
                                        <?php endif; ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($grade['course_code']); ?></td>
                                            <td><?php echo htmlspecialchars($grade['course_name']); ?></td>
                                            <td><strong><?php echo htmlspecialchars($grade['grade']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($grade['semester']); ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-center">No grades available at this time.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>