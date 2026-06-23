<?php
include 'database.php';

// Get student ID from URL
$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($student_id == 0) {
    header("Location: view_students.php");
    exit;
}

// Get student name for confirmation message
$result = $conn->query("SELECT first_name, last_name FROM students WHERE id=$student_id");

if ($result->num_rows == 0) {
    header("Location: view_students.php");
    exit;
}

$student = $result->fetch_assoc();
$student_name = $student['first_name'] . ' ' . $student['last_name'];

// Delete student
$sql = "DELETE FROM students WHERE id=$student_id";

if ($conn->query($sql) === TRUE) {
    // Set success message in session
    session_start();
    $_SESSION['message'] = "Student '$student_name' has been deleted successfully.";
    $_SESSION['messageType'] = 'success';
} else {
    // Set error message in session
    session_start();
    $_SESSION['message'] = "Error deleting student: " . $conn->error;
    $_SESSION['messageType'] = 'danger';
}

// Redirect to view students page
header("Location: view_students.php");
exit;
?>
