<?php
include 'db.php';

$id = $_GET['id']; // get id from URL

// First fetch the record to get file name
$sql = "SELECT file_name FROM users WHERE id=$id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $file = $row['file_name'];

    // Delete file from uploads/ if exists
    if (!empty($file)) {
        $filePath = "uploads/" . $file;
        if (file_exists($filePath)) {
            unlink($filePath); // delete file
        }
    }

    // Now delete record from DB
    $sql = "DELETE FROM users WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "✅ Record (and file) deleted successfully! <a href='read.php'>View Records</a>";
    } else {
        echo "❌ Error deleting record: " . $conn->error;
    }

} else {
    echo "❌ Record not found!";
}
?>
