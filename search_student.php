<?php
include 'database.php';

$searchResults = [];
$searchPerformed = false;
$searchQuery = '';

// Handle search
if ($_SERVER['REQUEST_METHOD'] == 'POST' || isset($_GET['q'])) {
    $searchQuery = isset($_GET['q']) ? cleanInput($_GET['q']) : cleanInput($_POST['search_query'] ?? '');
    $searchField = isset($_POST['search_field']) ? cleanInput($_POST['search_field']) : 'all';

    if (!empty($searchQuery)) {
        $searchPerformed = true;

        if ($searchField == 'all') {
            // Search in all fields
            $sql = "SELECT * FROM students WHERE 
                    roll_number LIKE '%$searchQuery%' OR 
                    first_name LIKE '%$searchQuery%' OR 
                    last_name LIKE '%$searchQuery%' OR 
                    email LIKE '%$searchQuery%' OR 
                    phone LIKE '%$searchQuery%' OR 
                    department LIKE '%$searchQuery%'
                    ORDER BY roll_number ASC";
        } else {
            // Search in specific field
            $sql = "SELECT * FROM students WHERE $searchField LIKE '%$searchQuery%' ORDER BY roll_number ASC";
        }

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $searchResults[] = $row;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students - Student Management System</title>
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
        <h1><i class="bi bi-search"></i> Search Students</h1>
        <p>Find students by various criteria</p>
    </div>
</div>

<!-- Main Content -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Search Form Card -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="bi bi-funnel"></i> Advanced Search
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label class="form-label">Search Query *</label>
                                <input type="text" class="form-control" name="search_query" placeholder="Enter search term..."
                                       value="<?php echo htmlspecialchars($searchQuery); ?>" required>
                                <small class="text-muted">Search by name, email, roll number, department, etc.</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Search In</label>
                                <select class="form-select" name="search_field">
                                    <option value="all">All Fields</option>
                                    <option value="roll_number">Roll Number</option>
                                    <option value="first_name">First Name</option>
                                    <option value="last_name">Last Name</option>
                                    <option value="email">Email</option>
                                    <option value="phone">Phone</option>
                                    <option value="department">Department</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i> Search
                                </button>
                                <a href="search_student.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-counterclockwise"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Search Results -->
            <?php if ($searchPerformed): ?>
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-list-check"></i> 
                        Search Results 
                        <?php if (count($searchResults) > 0): ?>
                            <span class="badge bg-info"><?php echo count($searchResults); ?> found</span>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php if (count($searchResults) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Roll Number</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Department</th>
                                            <th>Semester</th>
                                            <th>GPA</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($searchResults as $student): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($student['roll_number']); ?></strong></td>
                                                <td>
                                                    <i class="bi bi-person-circle"></i>
                                                    <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($student['email']); ?></td>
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
                                                        <a href="delete_student.php?id=<?php echo $student['id']; ?>" class="btn btn-danger btn-sm" 
                                                           onclick="return confirm('Are you sure?')">
                                                            <i class="bi bi-trash"></i> Delete
                                                        </a>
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
                                    <i class="bi bi-search"></i>
                                </div>
                                <div class="empty-state-text">
                                    <p>No students found matching: <strong><?php echo htmlspecialchars($searchQuery); ?></strong></p>
                                    <p class="text-muted">Try a different search term or browse all students</p>
                                    <a href="view_students.php" class="btn btn-primary mt-3">
                                        <i class="bi bi-people"></i> View All Students
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- Empty State -->
                <div class="card">
                    <div class="card-body text-center py-5">
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="bi bi-search"></i>
                            </div>
                            <div class="empty-state-text">
                                <p>Use the search form above to find students</p>
                            </div>
                        </div>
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
