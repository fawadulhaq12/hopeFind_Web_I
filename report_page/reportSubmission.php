<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Submit Report - HopeFind</title>
  <link rel="stylesheet" href="reportSubmission.css">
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
      <a href="http://localhost/project_3.0/home_page/index.php">Home</a>
      <a href="http://localhost/project_3.0/report_page/reportSubmission.php" class="active">Submit Report</a>
      <a href="http://localhost/project_3.0/about_us/index.html">About us</a>
      <div class="profile-pic">
        <a href="http://localhost/project_3.0/profile/profile.php">
          <img src="pfp.png" alt="Profile Picture">
        </a>
      </div>
    </nav>
  </header>


  <main class="report-form">
    <h1>Submit Your Report</h1>

    <?php if (!empty($_SESSION['error'])): ?>
      <div style="color: red; font-weight: bold; text-align: center; margin-bottom: 20px;">
        <?= $_SESSION['error'];
        unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($_SESSION['success'])): ?>
      <div style="color: green; font-weight: bold; text-align: center; margin-bottom: 20px;">
        <?= $_SESSION['success'];
        unset($_SESSION['success']); ?>
      </div>
    <?php endif; ?>

    <div class="toggle-buttons">
      <button type="button" class="active" onclick="setReportType('lost', this)">Report Lost Item</button>
      <button type="button" onclick="setReportType('found', this)">Report Found Item</button>
    </div>

    <form id="reportForm" method="POST" action="submit_report.php" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="report_type" id="report_type" value="lost" />

      <div class="form-group">
        <label for="title">Title <span class="required">*</span></label>
        <input type="text" id="title" name="title" required />
        <small class="error" id="titleError"></small>
      </div>

      <div class="form-group">
        <label for="upload">Upload File <span class="required">*</span></label>
        <div class="upload-wrapper">
          <input type="text" id="upload" readonly />
          <button type="button" onclick="document.getElementById('fileInput').click()">Browse Files</button>
          <input type="file" id="fileInput" name="fileInput" style="display:none" accept=".png,.jpg,.jpeg" />
        </div>
        <small class="error" id="uploadError"></small>
      </div>

      <div class="form-group full-width">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5"></textarea>
        <small class="error" id="descError"></small>
      </div>

      <button type="submit" class="submit-btn">Submit</button>
    </form>
  </main>

  <script>
    fileInput.addEventListener('change', () => {
      if (fileInput.files.length > 0) {
        upload.value = fileInput.files[0].name;
      }
    });

    reportForm.addEventListener("submit", (e) => {
      let valid = true;

      if (title.value.trim() === "") {
        titleError.textContent = "Title is required";
        valid = false;
      } else {
        titleError.textContent = "";
      }

      if (fileInput.files.length === 0) {
        uploadError.textContent = "File is required";
        valid = false;
      } else {
        uploadError.textContent = "";
      }

      if (description.value.length > 0 && (description.value.length < 5 || description.value.length > 500)) {
        descError.textContent = "Description should be between 5 and 500 characters";
        valid = false;
      } else {
        descError.textContent = "";
      }

      if (!valid) {
        e.preventDefault();
      }
    });

    function setReportType(type, btn) {
      document.getElementById('report_type').value = type;

      // Toggle button active class
      const buttons = document.querySelectorAll('.toggle-buttons button');
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    }
  </script>
</body>

</html>