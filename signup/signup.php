<?php
$msg = "";
$server = "localhost";
$username = "root";
$password = "";
$database = "hopefind";

$conn = mysqli_connect($server, $username, $password, $database);


if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Create users table if it doesn't exist
$createUsersTable = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!mysqli_query($conn, $createUsersTable)) {
  die("Error creating users table: " . mysqli_error($conn));
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['name'])) {

  $email = $_POST['email'];
  $name = $_POST['name'];
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  if ($password !== $confirm_password) {
    $msg = "Passwords do not match!";
  }


  $hashed_password = password_hash($password, PASSWORD_DEFAULT);


  $sql = "INSERT INTO `hopefind`.`users` (`email`, `name`, `password`) VALUES (?,?,?)";

  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "sss", $email, $name, $hashed_password);

  if (mysqli_stmt_execute($stmt)) {
    $msg = "Signup successful!";
  } else {
    $msg = "Error: Server Error";
  }

  mysqli_stmt_close($stmt);
}

mysqli_close($conn);
?>










<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>HopeFind SignUp</title>
  <script src="https://kit.fontawesome.com/5cb6828d26.js" crossorigin="anonymous"></script>
</head>
<style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Inter', sans-serif;
  }

  body,
  html {
    width: 100%;
    height: 100%;
    overflow: hidden;
  }

  .container {
    display: flex;
    height: 100vh;
    width: 100%;
  }

  .left-panel {
    width: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: white;
  }

  .form-container {
    width: 320px;
  }

  .form-container h2 {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 600;
    font-size: 20px;
  }

  form {
    display: flex;
    flex-direction: column;
  }

  .input-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 12px;
  }

  label {
    font-size: 12px;
    color: #333;
    margin-bottom: 4px;
  }

  input {
    padding: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 4px;
  }

  button {
    margin-top: 12px;
    padding: 10px;
    background-color: #0a5fd8;
    color: white;
    border: none;
    border-radius: 4px;
    font-weight: bold;
    cursor: pointer;
  }

  .separator {
    text-align: center;
    margin: 20px 0 10px;
    font-size: 14px;
    color: #555;
  }

  .social-icons {
    display: flex;
    justify-content: center;
    gap: 25px;
    font-size: 20px;
    margin-bottom: 20px;
    /* color: #333; */
  }

  .login-text {
    text-align: center;
    font-size: 13px;
  }

  .login-text a {
    color: #0a5fd8;
    text-decoration: none;
    font-weight: 500;
  }

  .right-panel {
    width: 50%;
    height: 100%;
    background-image: url('background.png');
    background-size: cover;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
  }


  .overlay {
    text-align: left;
    color: #000;
  }

  .lock-icon {
    width: 48px;
    margin-bottom: 20px;
  }

  .heading {
    font-size: 40px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #000;
  }

  .brand {
    font-size: 40px;
    font-weight: 600;
    color: #114BA2;
  }

  .error {
    background-color: #ffe6e6;
    color: #d8000c;
    border: 1px solid #d8000c;
    padding: 10px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    font-size: 14px;
    font-weight: 500;
    text-align: center;
  }

  .success {
    background-color: #e6ffea;
    color: #2e7d32;
    border: 1px solid #2e7d32;
    padding: 10px 15px;
    border-radius: 5px;
    margin-bottom: 15px;
    font-size: 14px;
    font-weight: 500;
    text-align: center;
  }
</style>

<body>
  <div class="container">

    <div class="left-panel">
      <div class="form-container">
        <h2>SignUp</h2>

        <?php if ($msg): ?>
          <p class="<?= strpos($msg, 'success') !== false ? 'success' : 'error' ?>"><?= $msg ?></p>
        <?php endif; ?>


        <form action="signup.php" method="POST">
          <div class="input-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="abc@gmail.com" required />
          </div>

          <div class="input-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" placeholder="abc" required />
          </div>

          <div class="input-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required />
          </div>

          <div class="input-group">
            <label for="confirm-password">Confirm Password</label>
            <input type="password" name="confirm_password" id="confirm-password" required />
          </div>

          <button type="submit">Sign Up</button>
        </form>

        <div class="separator">or</div>

        <div class="social-icons">
          <i class="fa-brands fa-google" style="color: black;"></i>
          <i class="fa-brands fa-apple" style="color: black;"></i>
          <i class="fa-brands fa-facebook"></i>
        </div>

        <p class="login-text">Already have an account? <a href="http://localhost/project_3.0/login/login.html">Login Instead</a></p>
      </div>
    </div>


    <div class="right-panel">
      <div class="overlay">
        <img src="logo.svg" class="lock-icon" alt="lock icon" />
        <h1 class="heading">Get Started With</h1>
        <h1 class="brand">HopeFind.</h1>
      </div>
    </div>

  </div>
</body>

</html>