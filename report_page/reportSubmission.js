let title = document.getElementById("title");
let upload = document.getElementById("upload");
let fileInput = document.getElementById("fileInput");
let description = document.getElementById("description");
let reportForm = document.getElementById("reportForm");

let uploadError = document.getElementById("uploadError");
let descError = document.getElementById("descError");
let titleError = document.getElementById("titleError");

fileInput.addEventListener('change', () => {
  if (fileInput.files.length > 0) {
    upload.value = fileInput.files[0].name;
  }
});

reportForm.addEventListener("submit", (e) => {
  e.preventDefault();

  let valid = true; 

  // Title validation
  if (title.value.trim() === "") {
    titleError.textContent = "Title is required";
    valid = false;
  } else {
    titleError.textContent = "";
  }

  // File validation
  if (fileInput.files.length === 0) { 
    uploadError.textContent = "File is required";
    valid = false;
  } else {
    uploadError.textContent = "";
  }

  // Description validation
  if (description.value.length < 5 || description.value.length > 500) {
    descError.textContent = "Description should be between 5 and 500 characters";
    valid = false;
  } else {
    descError.textContent = "";
  }

  if (valid) {
    alert("Form submitted successfully...");
    reportForm.reset();
    upload.value = ""; 
  } else {
    alert("Failed to submit form");
  }
});
