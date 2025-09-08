<?php
session_start();

$msg = "";
$server = "localhost";
$username = "root";
$password = "";
$database = "hopefind";

$conn = mysqli_connect($server, $username, $password, $database);

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email']) && isset($_POST['password'])) {
  $email = $_POST['email'];
  $password = $_POST['password'];

  // Prepare statement to get user info
  $sql = "SELECT id, name, password FROM users WHERE email = ?";
  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "s", $email);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);

  if (mysqli_stmt_num_rows($stmt) == 1) {
    mysqli_stmt_bind_result($stmt, $id, $name, $hashed_password);
    mysqli_stmt_fetch($stmt);

    if (password_verify($password, $hashed_password)) {
      // Password is correct, start session and redirect or display success
      $_SESSION['user_id'] = $id;
      $_SESSION['user_name'] = $name;
      $msg = "Login successful!";
      header("Location: http://localhost/project_3.0/home_page/index.php");
      exit();
    } else {
      $msg = "Invalid password!";
    }
  } else {
    $msg = "No user found with that email!";
  }

  mysqli_stmt_close($stmt);
}

mysqli_close($conn);
