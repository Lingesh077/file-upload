<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST["name"];
    $email   = $_POST["email"];
    $website = $_POST["website"];
    $comment = $_POST["comment"];
    $gender  = $_POST["gender"];

    // File upload handling
    $file = $_FILES["file"]["name"];
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($file);

    if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
        // ✅ Insert all fields into DB
        $sql = "INSERT INTO users (name, email, website, comment, gender, file_name)
                VALUES ('$name', '$email', '$website', '$comment', '$gender', '$file')";

        if ($conn->query($sql) === TRUE) {
            echo "✅ New record created successfully! <a href='read.php'>View Records</a>";
        } else {
            echo "❌ Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "❌ Sorry, file not uploaded.";
    }
}
?>
