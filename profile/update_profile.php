<?php
session_start();

$server = "localhost";
$username = "root";
$password = "";
$database = "hopefind";

$conn = mysqli_connect($server, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION['user_id'])) {
    header("Location: http://localhost/project_3.0/login/login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

$name = $_POST['name'] ?? '';
$location = $_POST['location'] ?? '';
$email = $_POST['email'] ?? '';
$bio = $_POST['bio'] ?? '';

// Get existing profile_pic if any
$sql = "SELECT profile_pic FROM profiles WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$profile = mysqli_fetch_assoc($result);
$current_pic = $profile['profile_pic'] ?? 'uploads/default.png';
mysqli_stmt_close($stmt);

$pic_path = $current_pic;

// Handle file upload
if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
    $tmp_name = $_FILES['profile_pic']['tmp_name'];
    $filename = uniqid() . "_" . basename($_FILES['profile_pic']['name']);
    $target_dir = "uploads/";

    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $target_path = $target_dir . $filename;

    if (move_uploaded_file($tmp_name, $target_path)) {
        $pic_path = $target_path;
    }
}

// Check if profile exists
$checkSql = "SELECT id FROM profiles WHERE user_id = ?";
$checkStmt = mysqli_prepare($conn, $checkSql);
mysqli_stmt_bind_param($checkStmt, "i", $user_id);
mysqli_stmt_execute($checkStmt);
mysqli_stmt_store_result($checkStmt);
$num_rows = mysqli_stmt_num_rows($checkStmt);
mysqli_stmt_close($checkStmt);

if ($num_rows > 0) {
    // Update
    $updateSql = "UPDATE profiles SET name=?, location=?, email=?, bio=?, profile_pic=? WHERE user_id=?";
    $updateStmt = mysqli_prepare($conn, $updateSql);
    mysqli_stmt_bind_param($updateStmt, "sssssi", $name, $location, $email, $bio, $pic_path, $user_id);
    mysqli_stmt_execute($updateStmt);
    mysqli_stmt_close($updateStmt);
} else {
    // Insert
    $insertSql = "INSERT INTO profiles (user_id, name, location, email, bio, profile_pic) VALUES (?, ?, ?, ?, ?, ?)";
    $insertStmt = mysqli_prepare($conn, $insertSql);
    mysqli_stmt_bind_param($insertStmt, "isssss", $user_id, $name, $location, $email, $bio, $pic_path);
    mysqli_stmt_execute($insertStmt);
    mysqli_stmt_close($insertStmt);
}

mysqli_close($conn);

header("Location: profile.php");
exit();
