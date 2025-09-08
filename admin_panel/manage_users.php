<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>

<head>
  <title>Manage Users</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <h1>Manage Users</h1>
  <a href="admin.php">← Back to Dashboard</a>
  <br><br>

  <?php
  $sql = "SELECT * FROM users";
  $result = mysqli_query($conn, $sql);

  if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
      echo "<tr>";
      echo "<td>" . $row['id'] . "</td>";
      echo "<td>" . $row['name'] . "</td>";
      echo "<td>" . $row['email'] . "</td>";
      echo "<td>
              <a href='delete.php?user_id=" . $row['id'] . "' onclick=\"return confirm('Are you sure?')\">Delete</a>
            </td>";
      echo "</tr>";
    }
    echo "</table>";
  } else {
    echo "No users found.";
  }

  mysqli_close($conn);
  ?>
</body>

</html>