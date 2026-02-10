<?php

// Get form data
$fullName = $_POST['full_name'];
$studentId = $_POST['student_id'];
$category = $_POST['action_category'];
$description = $_POST['impact_description'];

// Validation flags
$errors = [];

// Validate Student ID
if (empty($studentId)) {
    $errors[] = "Student ID must not be empty.";
}

// Validate Impact Description length
if (strlen($description) < 20) {
    $errors[] = "Impact Description must be at least 20 characters long.";
}

// Display results
if (!empty($errors)) {
    echo "<h3 style='color:red;'>Submission Failed</h3>";
    foreach ($errors as $error) {
        echo "<p style='color:red;'>$error</p>";
    }
} else {
    echo "<h3>Submission Successful</h3>";
    echo "<p><strong>Full Name:</strong> $fullName</p>";
    echo "<p><strong>Student ID:</strong> $studentId</p>";
    echo "<p><strong>Action Category:</strong> $category</p>";
    echo "<p><strong>Impact Description:</strong> $description</p>";
}

?>