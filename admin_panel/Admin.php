<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>HopeFind Admin Panel</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <div class="sidebar">
      <h2 class="logo">Hope<span>Find</span></h2>
      <ul class="nav">
        <li><a class="active" href="http://localhost/project_3.0/admin_panel/Admin.php">Dashboard</a></li>
        <li><a href="http://localhost/project_3.0/admin_panel/manage_reports.php">Reports</a></li>
        <li><a href="http://localhost/project_3.0/admin_panel/pmanage_users.php">Users</a></li>
        <li><a href="http://localhost/project_3.0/admin_panel/logout.php">Logout</a></li>

      </ul>
    </div>

    <div class="main">
      <h3>Admin Panel</h3>
      <h1>Dashboard Overview</h1>

      <div class="cards">
        <div class="card">
          <h2>Manage Reports</h2>
          <p>View, approve or delete person reports</p>
          <button onclick="window.location.href='manage_reports.php'">View Reports</button>
        </div>
        <div class="card">
          <h2>Manage Users</h2>
          <p>Ban, view or delete registered users</p>
          <button onclick="window.location.href='manage_users.php'">View Users</button>
        </div>
      </div>
    </div>
  </div>
</body>

</html>