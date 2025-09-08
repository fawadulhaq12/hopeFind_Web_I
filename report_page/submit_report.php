<?php
session_start();

$server = "localhost";
$username = "root";
$password = "";
$database = "hopefind";

$connection = mysqli_connect($server, $username, $password, $database);
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Create reports table if it doesn't exist
$createReportsTable = "
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    filename VARCHAR(255) NOT NULL,
    report_type ENUM('lost', 'found') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!mysqli_query($connection, $createReportsTable)) {
    die("Error creating reports table: " . mysqli_error($connection));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $report_type = ($_POST['report_type'] === 'found') ? 'found' : 'lost';

    if (empty($title)) {
        $_SESSION['error'] = "Title is required.";
        header("Location: reportSubmission.php");
        exit;
    }

    if (!isset($_FILES['fileInput']) || $_FILES['fileInput']['error'] != 0) {
        $_SESSION['error'] = "File upload is required.";
        header("Location: reportSubmission.php");
        exit;
    }

    $allowed_types = ['image/png', 'image/jpeg'];
    $max_size = 1 * 1024 * 1024; // 1MB

    $file = $_FILES['fileInput'];

    if (!in_array($file['type'], $allowed_types)) {
        $_SESSION['error'] = "Only PNG and JPG files are allowed.";
        header("Location: reportSubmission.php");
        exit;
    }

    if ($file['size'] > $max_size) {
        $_SESSION['error'] = "File size must be less than 1MB.";
        header("Location: reportSubmission.php");
        exit;
    }

    $upload_dir = "uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = uniqid() . "." . $ext;
    $target_file = $upload_dir . $new_filename;

    if (!move_uploaded_file($file['tmp_name'], $target_file)) {
        $_SESSION['error'] = "Failed to upload the file.";
        header("Location: reportSubmission.php");
        exit;
    }

    $title_esc = mysqli_real_escape_string($connection, $title);
    $description_esc = mysqli_real_escape_string($connection, $description);
    $report_type_esc = mysqli_real_escape_string($connection, $report_type);
    $filename_esc = mysqli_real_escape_string($connection, $new_filename);

    $query = "INSERT INTO reports (title, description, filename, report_type) VALUES ('$title_esc', '$description_esc', '$filename_esc', '$report_type_esc')";
    $result = mysqli_query($connection, $query);

    if ($result) {
        $_SESSION['success'] = "Report submitted successfully.";
    } else {
        unlink($target_file);
        $_SESSION['error'] = "Database error: " . mysqli_error($connection);
    }

    mysqli_close($connection);
    header("Location: reportSubmission.php");
    exit;
}
