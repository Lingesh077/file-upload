<!DOCTYPE HTML>  
<html>
<head>
</head>
<body>  

<?php
$name = $email = $gender = $comment = $website = "";
$fileErr = "";
$uploadedFile = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = test_input($_POST["name"]);
  $email = test_input($_POST["email"]);
  $website = test_input($_POST["website"]);
  $comment = test_input($_POST["comment"]);
  $gender = test_input($_POST["gender"]);

  // File upload handling
  if (isset($_FILES["upload"]) && $_FILES["upload"]["error"] == 0) {
      $targetDir = "uploads/";
      if (!is_dir($targetDir)) {
          mkdir($targetDir, 0777, true); // create folder if not exists
      }

      $targetFile = $targetDir . basename($_FILES["upload"]["name"]);
      $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

      // Allowed file types
      $allowedTypes = ["jpg", "jpeg", "png", "gif", "pdf"];
      if (!in_array($fileType, $allowedTypes)) {
          $fileErr = "Only JPG, JPEG, PNG, GIF, and PDF files allowed.";
      } else {
          if (move_uploaded_file($_FILES["upload"]["tmp_name"], $targetFile)) {
              $uploadedFile = basename($_FILES["upload"]["name"]); // save only file name
          } else {
              $fileErr = "Error uploading file.";
          }
      }
  } else {
      $fileErr = "Please upload a file.";
  }

  // If no errors → insert into database
  if (empty($fileErr)) {
      include "insert.php"; // call DB insert file
  }
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
<form method="post" action="insert.php" enctype="multipart/form-data">
  <h2>PHP Form Validation</h2>

  Name: <input type="text" name="name"><br><br>
  E-mail: <input type="text" name="email"><br><br>
  Website: <input type="text" name="website"><br><br>
  Comment: <textarea name="comment" rows="5" cols="40"></textarea><br><br>
  Gender:
  <input type="radio" name="gender" value="female">Female
  <input type="radio" name="gender" value="male">Male
  <input type="radio" name="gender" value="other">Other
  <br><br>

  Upload File: <input type="file" name="file"><br><br>

  <input type="submit" name="submit" value="Submit">
</form>



</body>
</html>
