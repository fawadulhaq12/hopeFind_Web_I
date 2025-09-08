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

// Create profiles table if not exists
$createProfilesTable = "
CREATE TABLE IF NOT EXISTS profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    name VARCHAR(100),
    location VARCHAR(100),
    email VARCHAR(100),
    bio TEXT,
    profile_pic VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
mysqli_query($conn, $createProfilesTable);
if (!mysqli_query($conn, $createProfilesTable)) {
    die("Error creating profiles table: " . mysqli_error($conn));
}

if (!isset($_SESSION['user_id'])) {
    header("Location: http://localhost/project_3.0/login/login.html");
    exit();
}

$user_id = $_SESSION['user_id'];

// Prepare and execute SELECT to get profile
$sql = "SELECT * FROM profiles WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$profile = mysqli_fetch_assoc($result);

$name = isset($profile['name']) ? $profile['name'] : '';
$location = isset($profile['location']) ? $profile['location'] : '';
$email = isset($profile['email']) ? $profile['email'] : '';
$bio = isset($profile['bio']) ? $profile['bio'] : '';
$profile_pic = isset($profile['profile_pic']) ? $profile['profile_pic'] : 'uploads/default.png';

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profile</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <header>
        <div class="logo">
            <img src="Logo.svg" alt="HopeFind Logo">
            <h><span style="color: rgb(6, 6, 143);">Hope</span>Find</h>
        </div>
        <nav>
            <a href="http://localhost/project_3.0/home_page/index.php">Home</a>
            <a href="http://localhost/project_3.0/report_page/reportSubmission.php">Submit Report</a>
            <a href="http://localhost/project_3.0/about_us/index.html">About us</a>
            <a href="http://localhost/project_3.0/admin_panel/admin_login.html">Login As Admin</a>
            <div class="profile-pic">
                <a href="http://localhost/project_3.0/profile/profile.php">
                    <img src="pfp.png" alt="Profile Picture">
                </a>
            </div>
        </nav>
    </header>
    <div class="profile-container">
        <form class="profile-form" action="update_profile.php" method="POST" enctype="multipart/form-data">
            <img class="profile-pict" src="<?php echo htmlspecialchars($profile_pic); ?>" alt="User" width="150" height="150" />
            <label>Change Profile Picture</label>
            <input type="file" name="profile_pic" accept="image/*" />

            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required />

            <label>Location</label>
            <input type="text" name="location" value="<?php echo htmlspecialchars($location); ?>" required />

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required />

            <label>Bio</label>
            <textarea name="bio" rows="5" required><?php echo htmlspecialchars($bio); ?></textarea>

            <button type="submit">Update</button>
        </form>
    </div>
</body>

</html>