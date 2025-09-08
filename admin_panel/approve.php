<?php
include 'db_connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "UPDATE reports SET status='approved' WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_reports.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid ID.";
}
