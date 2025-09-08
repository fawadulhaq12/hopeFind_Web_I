<?php
include 'db_connect.php';

if (isset($_GET['report_id'])) {
    $id = intval($_GET['report_id']);
    $sql = "DELETE FROM reports WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: http://localhost/project_3.0/admin_panel/manage_reports.php");
        exit;
    } else {
        echo "Error deleting report: " . mysqli_error($conn);
    }
} elseif (isset($_GET['user_id'])) {
    $id = intval($_GET['user_id']);
    $sql = "DELETE FROM users WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: http://localhost/project_3.0/admin_panel/manage_users.php");
        exit;
    } else {
        echo "Error deleting user: " . mysqli_error($conn);
    }
} else {
    echo "No valid ID given.";
}

mysqli_close($conn);
