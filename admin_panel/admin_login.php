<?php
session_start();

$correct_username = "admin";
$correct_password = "aleena123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === $correct_username && $password === $correct_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: Admin.php");
        exit();
    } else {
        echo "Invalid username or password.";
    }
}
