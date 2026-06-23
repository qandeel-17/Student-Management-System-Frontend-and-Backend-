<?php
include 'database.php';

$message = '';
$messageType = '';
$student = null;

// Get student ID from URL
$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($student_id == 0) {
    header("Location: view_students.php");
    exit;
}

// Fetch student data
$result = $conn->query("SELECT * FROM students WHERE id=$student_id");

if ($result->num_rows == 0) {
    header("Location: view_students.php");
    exit;
}

$student = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize input
    $first_name = cleanInput($_POST['first_name']);
    $last_name = cleanInput($_POST['last_name']);
    $email = cleanInput($_POST['email']);
    $phone = cleanInput($_POST['phone']);
    $date_of_birth = cleanInput($_POST['date_of_birth']);
    $gender = cleanInput($_POST['gender']);
    $department = cleanInput($_POST['department']);
    $semester = cleanInput($_POST['semester']);
    $gpa = cleanInput($_POST['gpa']);
    $status = cleanInput($_POST['status']);

    // Validation
    $errors = [];

    if (empty($first_name)) $errors[] = "First Name is required";
    if (empty($last_name)) $errors[] = "Last Name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (!empty($phone) && !preg_match('/^(\+92|0)?[0-9]{10,}$/', $phone)) $errors[] = "Invalid phone number";
    if (!empty($gpa) && ($gpa < 0 || $gpa > 4.0)) $errors[] = "GPA must be between 0 and 4.0";

    if (count($errors) == 0) {
        // Check if email already exists (excluding current student)
        $checkEmail = $conn->query("SELECT id FROM students WHERE email='$email' AND id != $student_id");
        if ($checkEmail->num_rows > 0) {
            $errors[] = "Email already exists for another student";
        }
    }

    if (count($errors) == 0) {
        // Update database
        $sql = "UPDATE students SET 
                first_name='$first_name', 
                last_name='$last_name', 
                email='$email', 
                phone='$phone', 
                date_of_birth='$date_of_birth', 
                gender='$gender', 
                department='$department', 
                semester=$semester, 
                gpa=$gpa, 
                status='$status' 
                WHERE id=$student_id";

        if ($conn->query($sql) === TRUE) {
            $message = "Student updated successfully!";
            $messageType = "success";
            // Refresh student data
            $result = $conn->query("SELECT * FROM students WHERE id=$student_id");
            $student = $result->fetch_assoc();
        } else {
            $message = "Error: " . $conn->error;
            $messageType = "danger";
        }
    } else {
        $message = implode("<br>", $errors);
        $messageType = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - Student Management System</title>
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
        <h1><i class="bi bi-pencil-square"></i> Edit Student</h1>
        <p>Update student information</p>
    </div>
</div>

<!-- Main Content -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Message Display -->
            <?php if (!empty($message)): ?>
                <?php showAlert($message, $messageType); ?>
            <?php endif; ?>

            <!-- Student Info Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Roll Number:</strong> <?php echo htmlspecialchars($student['roll_number']); ?></p>
                            <p><strong>Enrollment Date:</strong> <?php echo date('M d, Y', strtotime($student['enrollment_date'])); ?></p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p>
                                <strong>Status:</strong>
                                <?php if ($student['status'] == 'Active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactive</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-form-check"></i> Update Student Information
                </div>
                <div class="card-body">
                    <form method="POST" id="editStudentForm" data-validate="true">
                        <!-- Row 1: First Name and Last Name -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">First Name *</label>
                                <input type="text" class="form-control" name="first_name" placeholder="Enter first name"
                                       value="<?php echo htmlspecialchars($student['first_name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Last Name *</label>
                                <input type="text" class="form-control" name="last_name" placeholder="Enter last name"
                                       value="<?php echo htmlspecialchars($student['last_name']); ?>" required>
                            </div>
                        </div>

                        <!-- Row 2: Email and Phone -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" placeholder="student@gcuf.edu.pk"
                                       value="<?php echo htmlspecialchars($student['email']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" placeholder="+92 300 1234567"
                                       value="<?php echo htmlspecialchars($student['phone']); ?>">
                            </div>
                        </div>

                        <!-- Row 3: Date of Birth and Gender -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date of Birth *</label>
                                <input type="date" class="form-control" name="date_of_birth"
                                       value="<?php echo $student['date_of_birth']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Gender *</label>
                                <select class="form-select" name="gender" required>
                                    <option value="">-- Select Gender --</option>
                                    <option value="Male" <?php echo $student['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $student['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo $student['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>

                        <!-- Row 4: Department and Semester -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department *</label>
                                <input type="text" class="form-control" name="department" placeholder="e.g., Computer Science"
                                       value="<?php echo htmlspecialchars($student['department']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester *</label>
                                <select class="form-select" name="semester" required>
                                    <option value="">-- Select Semester --</option>
                                    <?php for ($i = 1; $i <= 8; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo $student['semester'] == $i ? 'selected' : ''; ?>>
                                            Semester <?php echo $i; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Row 5: GPA and Status -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">GPA (0-4.0)</label>
                                <input type="number" class="form-control" name="gpa" placeholder="3.50" step="0.01" min="0" max="4"
                                       value="<?php echo $student['gpa']; ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status *</label>
                                <select class="form-select" name="status" required>
                                    <option value="Active" <?php echo $student['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?php echo $student['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="bi bi-check-circle"></i> Update Student
                                </button>
                                <a href="view_students.php" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </form>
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
