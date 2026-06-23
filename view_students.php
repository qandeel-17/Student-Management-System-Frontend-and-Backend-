<?php
include 'database.php';

// Get all students
$result = $conn->query("SELECT * FROM students ORDER BY roll_number ASC");
$students = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students - Student Management System</title>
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
        <h1><i class="bi bi-people"></i> Student Directory</h1>
        <p>Manage all student records in the system</p>
    </div>
</div>

<!-- Main Content -->
<div class="container my-5">
    <!-- Search and Export Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="search-container">
                <div class="search-box">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search by name, email, roll number...">
                </div>
            </div>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-success me-2" onclick="exportToCSV()">
                <i class="bi bi-download"></i> Export CSV
            </button>
            <button class="btn btn-info" onclick="printStudents()">
                <i class="bi bi-printer"></i> Print
            </button>
        </div>
    </div>

    <!-- Student Table -->
    <div class="card">
        <div class="card-header">
            <i class="bi bi-table"></i> All Students (<?php echo count($students); ?> records)
        </div>
        <div class="card-body">
            <?php if (count($students) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Roll Number</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Department</th>
                                <th>Semester</th>
                                <th>GPA</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($student['roll_number']); ?></strong></td>
                                    <td>
                                        <i class="bi bi-person-circle"></i>
                                        <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                    <td><?php echo htmlspecialchars($student['department']); ?></td>
                                    <td><?php echo $student['semester']; ?></td>
                                    <td>
                                        <?php if ($student['gpa']): ?>
                                            <span class="badge bg-info"><?php echo $student['gpa']; ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($student['status'] == 'Active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $student['id']; ?>)">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <div class="empty-state-text">
                        <p>No students found in the system.</p>
                        <a href="add_student.php" class="btn btn-primary mt-3">
                            <i class="bi bi-person-plus"></i> Add First Student
                        </a>
                    </div>
                </div>
            <?php endif; ?>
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
