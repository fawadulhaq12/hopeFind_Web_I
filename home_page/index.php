<?php
session_start();
require_once 'conn.php';

// Fetch reports from the database
$query = "SELECT * FROM reports ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>HopeFind</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>

<body>
    <header>
        <div class="logo">
            <img src="Logo.svg" alt="HopeFind Logo">
            <h><span style="color: rgb(6, 6, 143);">Hope</span>Find</h>
        </div>
        <nav>
            <a href="http://localhost/project_3.0/home_page/index.php" class="active">Home</a>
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

    <main class="content">
        <h1>Welcome to HopeFind</h1>
        <p class="subtitle">Lost or Found an item? Report here</p>
        <div class="buttons">
            <a href="http://localhost/project_3.0/report_page/reportSubmission.php"><button>Report Lost</button></a>
            <a href="http://localhost/project_3.0/report_page/reportSubmission.php"><button>Report Found</button></a>
        </div>

        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
                <div class="report-card <?php if ($row['report_type'] === 'found') {
                                            echo 'found';
                                        } ?>">
                    <div class="report-text">
                        <h2><?php echo ucfirst($row['report_type']) . ' : ' . $row['title']; ?></h2>

                        <p><?php echo nl2br($row['description']); ?></p>
                    </div>
                    <div class="report-img">
                        <?php
                        if (!empty($row['filename'])) {
                            echo '<img src="../report_page/uploads/' . $row['filename'] . '" alt="' . htmlspecialchars($row['title']) . '">';
                        } else {
                            echo '<img src="placeholder.jpg" alt="No Image Available">';
                        }
                        ?>
                    </div>

                </div>

        <?php
            }
        } else {
            echo "<p>No reports found.</p>";
        }
        ?>
    </main>

    <script src="script.js"></script>
</body>

</html>