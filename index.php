<?php
include 'database.php';

// Get statistics
$totalStudents = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$activeStudents = $conn->query("SELECT COUNT(*) as count FROM students WHERE status='Active'")->fetch_assoc()['count'];
$avgGPA = $conn->query("SELECT AVG(gpa) as avg FROM students WHERE gpa > 0")->fetch_assoc()['avg'];
$avgGPA = round($avgGPA, 2);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-mortarboard"></i> Student Management
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="bi bi-house"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="add_student.php"><i class="bi bi-person-plus"></i> Add Student</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_students.php"><i class="bi bi-people"></i> View Students</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-graph-up"></i> Dashboard</h1>
        <p>Welcome to Student Management System</p>
    </div>
</div>

<!-- Main Content -->
<div class="container my-5">
    <div class="row">
        <!-- Total Students Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Total Students</h6>
                            <h2 class="mb-0"><?php echo $totalStudents; ?></h2>
                        </div>
                        <i class="bi bi-people" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Students Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Active Students</h6>
                            <h2 class="mb-0"><?php echo $activeStudents; ?></h2>
                        </div>
                        <i class="bi bi-check-circle" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average GPA Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">Average GPA</h6>
                            <h2 class="mb-0"><?php echo $avgGPA ?: 'N/A'; ?></h2>
                        </div>
                        <i class="bi bi-graph-up" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status Card -->
        <div class="col-md-6 col-lg-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title">System Status</h6>
                            <h2 class="mb-0"><span class="badge bg-success">Online</span></h2>
                        </div>
                        <i class="bi bi-check2-square" style="font-size: 2.5rem; opacity: 0.5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-5">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-lightning"></i> Quick Actions
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <a href="add_student.php" class="btn btn-primary w-100">
                                <i class="bi bi-person-plus"></i> Add New Student
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="view_students.php" class="btn btn-info w-100">
                                <i class="bi bi-list-check"></i> View All Students
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="search_student.php" class="btn btn-warning w-100">
                                <i class="bi bi-search"></i> Search Students
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- System Information -->
    <div class="row mt-5">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-info-circle"></i> System Information
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Application:</strong> Student Management System v1.0</p>
                            <p><strong>Database:</strong> MySQL</p>
                            <p><strong>Backend:</strong> PHP</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Frontend:</strong> Bootstrap 5</p>
                            <p><strong>Server Time:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                            <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="mt-5">
    <p>&copy; 2024 Student Management System. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="validation.js"></script>

</body>
</html>
