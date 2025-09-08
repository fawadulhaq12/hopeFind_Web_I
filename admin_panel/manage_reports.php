<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db_connect.php';
?>
<!DOCTYPE html>
<html>

<head>
  <title>Manage Reports</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <h1>Manage Reports</h1>
  <a href="admin.php">← Back to Dashboard</a>
  <br><br>

  <?php
  $sql = "SELECT * FROM reports";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Type</th>
            <th>Submitted At</th>
            <th>Actions</th>
          </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>";
      echo "<td>" . $row['id'] . "</td>";
      echo "<td>" . htmlspecialchars($row['title']) . "</td>";
      echo "<td>" . htmlspecialchars($row['description']) . "</td>";
      echo "<td>" . htmlspecialchars($row['report_type']) . "</td>";
      echo "<td>" . $row['created_at'] . "</td>";
      echo "<td>
              <a href='approve.php?id=" . $row['id'] . "'>Approve</a> |
              <a href='delete.php?report_id=" . $row['id'] . "' onclick=\"return confirm('Are you sure?')\">Delete</a>
            </td>";
      echo "</tr>";
    }

    echo "</table>";
  } else {
    echo "No reports found.";
  }

  mysqli_close($conn);
  ?>
</body>

</html>