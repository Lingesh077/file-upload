<?php
include 'db.php';

$id = $_GET['id']; // get id from URL

// If form submitted, update record
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $website = $_POST["website"];
    $comment = $_POST["comment"];
    $gender = $_POST["gender"];

    $fileUpdateSQL = ""; // will hold file update part

    // Handle file upload if new file is chosen
    if (isset($_FILES["upload"]) && $_FILES["upload"]["error"] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $targetFile = $targetDir . basename($_FILES["upload"]["name"]);
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowedTypes = ["jpg", "jpeg", "png", "gif", "pdf"];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["upload"]["tmp_name"], $targetFile)) {
                $fileName = basename($_FILES["upload"]["name"]);
                $fileUpdateSQL = ", file_name='$fileName'";
            }
        }
    }

    $sql = "UPDATE users SET 
            name='$name', 
            email='$email', 
            website='$website', 
            comment='$comment', 
            gender='$gender'
            $fileUpdateSQL
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Record updated successfully! <a href='read.php'>View Records</a>";
    } else {
        echo "❌ Error updating record: " . $conn->error;
    }
    exit;
}

// Fetch existing record
$sql = "SELECT * FROM users WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<h2>Update Record</h2>
<form method="post" enctype="multipart/form-data">
  Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
  Email: <input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>
  Website: <input type="text" name="website" value="<?php echo $row['website']; ?>"><br><br>
  Comment: <textarea name="comment"><?php echo $row['comment']; ?></textarea><br><br>
  Gender:
  <input type="radio" name="gender" value="female" <?php if($row['gender']=="female") echo "checked"; ?>>Female
  <input type="radio" name="gender" value="male" <?php if($row['gender']=="male") echo "checked"; ?>>Male
  <input type="radio" name="gender" value="other" <?php if($row['gender']=="other") echo "checked"; ?>>Other
  <br><br>

  Current File: 
  <?php if (!empty($row['file_name'])): ?>
      <a href="uploads/<?php echo $row['file_name']; ?>" target="_blank"><?php echo $row['file_name']; ?></a>
      <?php
      $ext = strtolower(pathinfo($row['file_name'], PATHINFO_EXTENSION));
      if (in_array($ext, ["jpg","jpeg","png","gif"])) {
          echo "<br><img src='uploads/".$row['file_name']."' width='100'>";
      }
      ?>
  <?php else: ?>
      No file uploaded.
  <?php endif; ?>
  <br><br>

  Upload New File (optional): <input type="file" name="upload"><br><br>

  <input type="submit" value="Update">
</form>
