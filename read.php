<?php
include 'db.php';

$sql = "SELECT * FROM users";
$result = $conn->query($sql);

echo "<h2>User Records</h2>";
echo "<table border='1' cellspacing='0' cellpadding='8'>
<tr>
  <th>ID</th>
  <th>Name</th>
  <th>Email</th>
  <th>Website</th>
  <th>Comment</th>
  <th>Gender</th>
  <th>File</th>
  <th>Actions</th>
</tr>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row["id"]."</td>";
        echo "<td>".$row["name"]."</td>";
        echo "<td>".$row["email"]."</td>";
        echo "<td>".$row["website"]."</td>";
        echo "<td>".$row["comment"]."</td>";
        echo "<td>".$row["gender"]."</td>";

        // File column
        echo "<td>";
        if (!empty($row["file_name"])) {
            $ext = strtolower(pathinfo($row["file_name"], PATHINFO_EXTENSION));
            $filePath = "uploads/" . $row["file_name"];

            if (in_array($ext, ["jpg", "jpeg", "png", "gif"])) {
                echo "<img src='$filePath' width='80' style='border:1px solid #ccc'><br>";
            }
            echo "<a href='$filePath' target='_blank'>".$row["file_name"]."</a>";
        } else {
            echo "No File";
        }
        echo "</td>";

        // Action buttons
        echo "<td>
                <a href='update.php?id=".$row["id"]."'>Edit</a> | 
                <a href='delete.php?id=".$row["id"]."' onclick=\"return confirm('Are you sure?')\">Delete</a>
              </td>";
        echo "</tr>";
    }
}
echo "</table>";
?>
